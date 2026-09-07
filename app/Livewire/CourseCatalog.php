<?php

declare(strict_types=1);

namespace App\Livewire;

use AIArmada\Events\Models\Event;
use App\Support\EventPresenter;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class CourseCatalog extends Component
{
    public function render(): View
    {
        $events = EventPresenter::activeQuery()
            ->with(['occurrences' => fn ($query) => $query
                ->where('status', 'scheduled')
                ->where('starts_at', '>', now())
                ->with('ticketTypes')
                ->orderBy('starts_at')])
            ->orderBy('title')
            ->get();

        $courses = $events->map(fn (Event $event): EventPresenter => new EventPresenter($event));

        return view('livewire.course-catalog', compact('courses'))
            ->layout('layouts.app', ['title' => 'AI Training | Asah']);
    }
}
