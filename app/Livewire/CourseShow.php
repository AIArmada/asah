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

    public ?string $selectedSessionId = null;

    public function mount(string $slug): void
    {
        $this->slug = $slug;

        $presenter = $this->course;

        abort_unless($presenter instanceof EventPresenter, 404);

        $this->selectedSessionId = $this->sessions->first()?->getKey();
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

    public function selectSession(string $sessionId): void
    {
        if ($this->sessions->contains(fn (EventOccurrence $occurrence): bool => $occurrence->getKey() === $sessionId)) {
            $this->selectedSessionId = $sessionId;
        }
    }

    public function continueToCheckout(): void
    {
        $session = $this->sessions->firstWhere(fn (EventOccurrence $occurrence): bool => $occurrence->getKey() === $this->selectedSessionId);

        abort_unless($session instanceof EventOccurrence && OccurrenceBooking::isBookable($session), 404);

        $this->redirect(route('checkout', $session->getKey()), navigate: true);
    }

    public function render(): View
    {
        $course = $this->course;

        abort_unless($course instanceof EventPresenter, 404);

        return view('livewire.course-show', [
            'course' => $course,
            'sessions' => $this->sessions,
        ])->layout('layouts.app', ['title' => $course->title().' | AI Training | Asah']);
    }
}
