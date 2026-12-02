<?php

declare(strict_types=1);

namespace App\Support;

use AIArmada\Events\Features\Catalog\Models\Event;
use AIArmada\Events\Features\Catalog\Models\EventOccurrence;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * Read-only view model over an AIArmada Event exposing the course
 * fields the storefront blades expect (title, category, pricing, curriculum).
 *
 * Course content lives on the event record: core columns plus metadata.
 */
final readonly class EventPresenter
{
    public function __construct(public Event $event) {}

    public static function activeBySlug(string $slug): ?self
    {
        $event = Event::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->public()
            ->with(['occurrences' => function ($query): void {
                $query
                    ->where('status', 'scheduled')
                    ->where('starts_at', '>', now())
                    ->with('ticketTypes')
                    ->orderBy('starts_at');
            }])
            ->first();

        return $event instanceof Event ? new self($event) : null;
    }

    /** @return Builder<Event> */
    public static function activeQuery(): Builder
    {
        return Event::query()->where('status', 'published')->public();
    }

    public function title(): string
    {
        return $this->slug() === 'ai-data-masterclass'
            ? 'Data to Decisions with AI'
            : $this->event->title;
    }

    public function slug(): string
    {
        return $this->event->slug;
    }

    public function category(): ?string
    {
        return $this->meta('category');
    }

    public function level(): ?string
    {
        $level = $this->meta('level');

        return is_string($level) && $level !== '' ? $level : null;
    }

    public function levelLabel(): string
    {
        return match ($this->level()) {
            'intermediate' => 'Intermediate',
            'advanced' => 'Advanced',
            'beginner' => 'Beginner',
            default => '',
        };
    }

    public function imageUrl(): ?string
    {
        $path = config('asah.course_images.'.$this->slug());

        if (is_string($path) && $path !== '') {
            return asset($path);
        }

        return $this->heroImageUrl();
    }

    public function cardImageUrl(): ?string
    {
        $path = config('asah.course_images.'.$this->slug());

        if (is_string($path) && $path !== '') {
            $cardPath = preg_replace('/\.webp$/', '-card.webp', $path);

            if (is_string($cardPath) && file_exists(public_path($cardPath))) {
                return asset($cardPath);
            }

            return asset($path);
        }

        return $this->imageUrl();
    }

    public function shortDescription(): string
    {
        return (string) ($this->event->summary ?? '');
    }

    public function description(): string
    {
        return (string) ($this->event->description ?? '');
    }

    /**
     * @return array<int, array{title: string, description: string}>
     */
    public function modules(): array
    {
        $modules = $this->event->metadata['modules'] ?? [];

        return is_array($modules) ? array_values($modules) : [];
    }

    /**
     * @return array<int, mixed>
     */
    public function outcomes(): array
    {
        $outcomes = $this->event->metadata['outcomes'] ?? [];

        return is_array($outcomes) ? array_values($outcomes) : [];
    }

    /**
     * @return array<int, array{path: string, alt?: string, caption?: string}>
     */
    public function gallery(): array
    {
        $gallery = $this->event->metadata['gallery'] ?? [];

        return is_array($gallery) ? array_values($gallery) : [];
    }

    public function heroImageUrl(): ?string
    {
        $url = $this->meta('hero_image_url');

        return is_string($url) && $url !== '' ? $url : null;
    }

    public function durationHours(): ?float
    {
        $value = $this->meta('duration_hours');

        return is_numeric($value) ? (float) $value : null;
    }

    public function durationLabel(): string
    {
        $hours = $this->durationHours();

        if ($hours === null) {
            return '';
        }

        return $hours >= 7.5 ? '1 day' : number_format($hours, 1).' hours';
    }

    public function pricePerPax(): ?float
    {
        $cents = $this->priceCents();

        return $cents === null ? null : $cents / 100;
    }

    public function priceCents(): ?int
    {
        foreach ($this->upcomingOccurrences() as $occurrence) {
            $cents = OccurrenceBooking::priceCents($occurrence);

            if ($cents !== null) {
                return $cents;
            }
        }

        return null;
    }

    public function priceLabel(): string
    {
        $price = $this->pricePerPax();

        return $price === null
            ? 'Price to be announced'
            : 'RM '.number_format($price, 0);
    }

    public function isFeatured(): bool
    {
        return (bool) ($this->meta('is_featured') ?? false);
    }

    /**
     * Blade compatibility: lets existing templates keep using
     * $course->title, $course->price_label, $course->sessions, ...
     */
    public function __get(string $name): mixed
    {
        return match ($name) {
            'title' => $this->title(),
            'slug' => $this->slug(),
            'category' => $this->category(),
            'level' => $this->level(),
            'level_label' => $this->levelLabel(),
            'image_url' => $this->imageUrl(),
            'short_description' => $this->shortDescription(),
            'description' => $this->description(),
            'modules' => $this->modules(),
            'outcomes' => $this->outcomes(),
            'gallery' => $this->gallery(),
            'hero_image_url' => $this->heroImageUrl(),
            'duration_hours' => $this->durationHours(),
            'duration_label' => $this->durationLabel(),
            'price_per_pax' => $this->pricePerPax(),
            'price_label' => $this->priceLabel(),
            'is_featured' => $this->isFeatured(),
            'sessions' => $this->event->occurrences,
            default => null,
        };
    }

    public function __isset(string $name): bool
    {
        return $this->__get($name) !== null;
    }

    private function meta(string $key): mixed
    {
        $metadata = $this->event->metadata;

        return is_array($metadata) ? ($metadata[$key] ?? null) : null;
    }

    /**
     * @return Collection<int, EventOccurrence>
     */
    private function upcomingOccurrences(): Collection
    {
        if ($this->event->relationLoaded('occurrences')) {
            return $this->event->occurrences;
        }

        return $this->event->occurrences()
            ->where('status', 'scheduled')
            ->where('starts_at', '>', now())
            ->with('ticketTypes')
            ->orderBy('starts_at')
            ->get();
    }
}
