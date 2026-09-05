<?php

namespace App\Livewire;

use App\Models\CourseSession;
use App\Models\TrainingCourse;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class CourseShow extends Component
{
    public TrainingCourse $course;

    public ?int $selectedSessionId = null;

    public function mount(TrainingCourse $course): void
    {
        abort_unless($course->is_published, 404);

        $this->course = $course->load(['sessions' => fn ($query) => $query
            ->where('is_active', true)
            ->where('starts_at', '>', now())
            ->orderBy('starts_at')]);
        $this->selectedSessionId = $this->course->sessions->first()?->id;
    }

    public function selectSession(int $sessionId): void
    {
        if ($this->course->sessions->contains('id', $sessionId)) {
            $this->selectedSessionId = $sessionId;
        }
    }

    public function continueToCheckout(): void
    {
        $session = $this->course->sessions->firstWhere('id', $this->selectedSessionId);

        abort_unless($session instanceof CourseSession && $session->isAvailable(), 404);

        $this->redirect(route('checkout', $session), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.course-show')
            ->layout('layouts.app', ['title' => $this->course->title.' | AI Training | Asah']);
    }
}
