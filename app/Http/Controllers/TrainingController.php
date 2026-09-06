<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use AIArmada\Events\Models\EventOccurrence;
use App\Models\TrainingEvent;
use App\Support\EventPresenter;
use App\Support\OccurrenceBooking;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class TrainingController extends Controller
{
    public function home(): View
    {
        $featuredCourses = EventPresenter::activeQuery()
            ->where('metadata->is_featured', 'true')
            ->with(['occurrences' => fn ($query) => $query
                ->where('status', 'scheduled')
                ->where('starts_at', '>', now())
                ->with('ticketTypes')
                ->orderBy('starts_at')])
            ->orderByRaw("CASE WHEN slug = 'ai-data-masterclass' THEN 0 WHEN slug = 'ai-awakening' THEN 1 WHEN slug = 'ai-brand-makeover-101' THEN 2 ELSE 3 END")
            ->orderBy('title')
            ->take(3)
            ->get()
            ->map(fn ($event): EventPresenter => new EventPresenter($event));

        $upcomingSessions = EventOccurrence::query()
            ->with(['event', 'ticketTypes'])
            ->where('status', 'scheduled')
            ->where('starts_at', '>', now())
            ->whereHas('event', fn (Builder $query) => $query->where('status', 'published')->public())
            ->orderBy('starts_at')
            ->take(4)
            ->get()
            ->filter(fn (EventOccurrence $occurrence): bool => OccurrenceBooking::priceCents($occurrence) !== null)
            ->values();

        $featuredPastTrainings = TrainingEvent::query()
            ->published()
            ->where('is_featured', true)
            ->with(['media' => fn ($query) => $query->where('is_published', true)])
            ->orderByDesc('event_date')
            ->take(3)
            ->get();

        return view('home', compact('featuredCourses', 'upcomingSessions', 'featuredPastTrainings'))
            ->with('title', 'Asah | AI Training for Real Work');
    }
}
