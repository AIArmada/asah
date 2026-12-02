<?php

declare(strict_types=1);

namespace App\Support;

use AIArmada\Events\Features\Catalog\Models\Event;
use AIArmada\Events\Features\Catalog\Models\EventOccurrence;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\Relation;

/**
 * Read-only view model over an AIArmada Event exposing the course
 * fields the storefront blades expect (title, category, pricing, curriculum).
 *
 * Course content lives on the event record: core columns plus metadata.
 */
final readonly class EventPresenter
{
    private array $metadata;

    public function __construct(public Event $event)
    {
        $metadata = $event->metadata;
        $this->metadata = is_array($metadata) ? $metadata : [];
    }

    public static function activeBySlug(string $slug): ?self
    {
        $event = self::activeQuery()
            ->select(['id', 'slug', 'title', 'summary', 'description', 'metadata'])
            ->where('slug', $slug)
            ->with(['occurrences' => function (Relation $query): void {
                self::constrainUpcomingOccurrences($query);
                $query->select(['id', 'event_id', 'starts_at', 'capacity', 'metadata'])
                    ->withSum(['registrations as blocking_participant_count' => fn (Builder $registrationQuery) => $registrationQuery->whereIn('status', config('events.lifecycle.registration.capacity_blocking_statuses'))], 'total_participants');
            }])
            ->first();

        return $event instanceof Event ? new self($event) : null;
    }

    /** @return Builder<Event> */
    public static function activeQuery(): Builder
    {
        return Event::query()->where('status', 'published')->public();
    }

    /** @return Builder<Event> */
    public static function cardQuery(): Builder
    {
        return self::activeQuery()->select(['id', 'slug', 'title', 'summary', 'metadata']);
    }

    public static function constrainCardOccurrences(Relation $query): void
    {
        self::constrainUpcomingOccurrences($query);

        $query->select(['id', 'event_id', 'starts_at'])
            ->limit(1);
    }

    public static function constrainUpcomingOccurrences(Relation $query): void
    {
        $query->whereIn('status', ['scheduled', 'published', 'live'])
            ->where('visibility', 'public')
            ->where('starts_at', '>', now())
            ->whereHas('ticketTypes', OccurrenceBooking::constrainEligibleTickets(...))
            ->with(['ticketTypes' => self::constrainDisplayTicket(...)])
            ->orderBy('starts_at')
            ->orderBy('id');
    }

    public static function constrainDisplayTicket(Relation $query): void
    {
        $query->select(['id', 'ticketable_id', 'ticketable_type', 'price', 'status', 'visibility', 'sort_order', 'sales_starts_at', 'sales_ends_at', 'min_quantity', 'max_quantity']);

        OccurrenceBooking::constrainSelectedTicket($query);
    }

    public function title(): string
    {
        return $this->event->title;
    }

    public function slug(): string
    {
        return $this->event->slug;
    }

    public function category(): ?string
    {
        $category = $this->meta('category');

        return is_string($category) && $category !== '' ? $category : null;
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
        $modules = $this->metadata['modules'] ?? [];

        return is_array($modules) ? array_values($modules) : [];
    }

    /**
     * @return array<int, mixed>
     */
    public function outcomes(): array
    {
        $outcomes = $this->metadata['outcomes'] ?? [];

        return is_array($outcomes) ? array_values($outcomes) : [];
    }

    /**
     * @return array<int, array{path: string, alt?: string, caption?: string}>
     */
    public function gallery(): array
    {
        $gallery = $this->metadata['gallery'] ?? [];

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
        foreach ($this->sessions() as $occurrence) {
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

    private function meta(string $key): mixed
    {
        return $this->metadata[$key] ?? null;
    }

    /**
     * @return Collection<int, EventOccurrence>
     */
    public function sessions(): Collection
    {
        if ($this->event->relationLoaded('occurrences')) {
            return $this->event->occurrences;
        }

        $this->event->load(['occurrences' => self::constrainUpcomingOccurrences(...)]);

        return $this->event->occurrences;
    }
}
