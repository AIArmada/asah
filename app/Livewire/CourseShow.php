<?php

declare(strict_types=1);

namespace App\Livewire;

use AIArmada\Events\Features\Catalog\Models\Event;
use AIArmada\Events\Features\Catalog\Models\EventOccurrence;
use App\Support\EventPresenter;
use App\Support\OccurrenceBooking;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

class CourseShow extends Component
{
    #[Locked]
    public string $slug = '';

    public function mount(string $slug): void
    {
        $this->slug = $slug;

        abort_unless($this->course instanceof EventPresenter, 404);
    }

    #[Computed]
    public function course(): ?EventPresenter
    {
        return EventPresenter::activeBySlug($this->slug);
    }

    /**
     * @return Collection<int, EventOccurrence>
     */
    #[Computed]
    public function sessions(): Collection
    {
        $course = $this->course;

        if (! $course instanceof EventPresenter) {
            return collect();
        }

        return $course->sessions()
            ->filter(fn (EventOccurrence $occurrence): bool => OccurrenceBooking::priceCents($occurrence) !== null)
            ->values();
    }

    /**
     * @return Collection<int, EventPresenter>
     */
    #[Computed]
    public function related(): Collection
    {
        $course = $this->course;

        if (! $course instanceof EventPresenter) {
            return collect();
        }

        return EventPresenter::cardQuery()
            ->whereKeyNot($course->event->getKey())
            ->with(['occurrences' => EventPresenter::constrainCardOccurrences(...)])
            ->orderBy('title')
            ->orderBy('id')
            ->take(3)
            ->get()
            ->map(fn (Event $event): EventPresenter => new EventPresenter($event));
    }

    public function render(): View
    {
        $course = $this->course;

        abort_unless($course instanceof EventPresenter, 404);

        $isLetter = request()->routeIs('courses.letter');

        abort_if($isLetter && $course->slug() !== 'ai-data-masterclass', 404);

        return view($isLetter ? 'livewire.course-show-letter' : 'livewire.course-show', [
            'course' => $course,
            'sessions' => $this->sessions,
            'related' => $isLetter ? collect() : $this->related,
        ])->layout('layouts.app', [
            'title' => $isLetter
                ? 'Data to Decisions with AI | The Letter | Asah'
                : $course->title().' | AI Training | Asah',
            'metaDescription' => $course->shortDescription()
                ?: 'Practical AI training from Asah for real work, real questions and useful next steps.',
        ]);
    }
}
