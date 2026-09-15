<?php

declare(strict_types=1);

namespace App\Livewire;

use AIArmada\Events\Models\EventOccurrence;
use App\Support\EventPresenter;
use App\Support\OccurrenceBooking;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Component;

class CourseShow extends Component
{
    public string $slug = '';

    public function mount(string $slug): void
    {
        $this->slug = $slug;

        $presenter = $this->course;

        abort_unless($presenter instanceof EventPresenter, 404);

    }

    public function getCourseProperty(): ?EventPresenter
    {
        return EventPresenter::activeBySlug($this->slug);
    }

    /**
     * @return Collection<int, EventOccurrence>
     */
    public function getSessionsProperty(): Collection
    {
        $course = $this->course;

        if (! $course instanceof EventPresenter) {
            return collect();
        }

        $occurrences = $course->event->relationLoaded('occurrences')
            ? $course->event->occurrences
            : $course->event->occurrences()
                ->where('status', 'scheduled')
                ->where('starts_at', '>', now())
                ->with('ticketTypes')
                ->orderBy('starts_at')
                ->get();

        return $occurrences
            ->filter(fn (EventOccurrence $occurrence): bool => OccurrenceBooking::priceCents($occurrence) !== null)
            ->values();
    }

    public function render(): View
    {
        $course = $this->course;

        abort_unless($course instanceof EventPresenter, 404);

        $isMasterclass = $course->slug() === 'ai-data-masterclass';
        $isLetter = request()->routeIs('courses.letter');

        abort_if($isLetter && ! $isMasterclass, 404);

        return view($isLetter ? 'livewire.course-show-letter' : 'livewire.course-show', [
            'course' => $course,
            'sessions' => $this->sessions,
        ])->layout('layouts.app', [
            'title' => $isLetter
                ? 'Data to Decisions with AI | The Letter | Asah'
                : ($isMasterclass
                    ? 'Data to Decisions with AI | Practical AI & Data Masterclass | Asah'
                    : $course->title().' | AI Training | Asah'),
            'metaDescription' => $isMasterclass
                ? 'Learn how to use AI to analyse everyday data, uncover insights, compare options and make better decisions. A practical, hands-on masterclass for modern professionals.'
                : 'Asah practical AI training for real work, real questions and useful next steps.',
        ]);
    }
}
