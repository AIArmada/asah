<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use AIArmada\Events\Features\Catalog\Models\EventOccurrence;
use App\Models\TrainingEvent;
use App\Models\TrainingEventMedia;
use App\Support\EventPresenter;
use App\Support\OccurrenceBooking;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class TrainingController extends Controller
{
    public function why(): View
    {
        $story = TrainingEvent::query()
            ->published()
            ->where('is_featured', true)
            ->with(['media' => fn ($query) => $query->where('is_published', true)])
            ->orderByDesc('event_date')
            ->first();

        $media = $story?->media
            ?->where('media_type', 'image')
            ->values()
            ->get(2);

        $storyPhoto = $media instanceof TrainingEventMedia
            ? route('past-trainings.media', [$story, $media])
            : null;

        return view('why-asah', [
            'story' => $story,
            'storyPhoto' => $storyPhoto,
            'storyTitle' => $story?->organization ?: $story?->title,
        ])
            ->with('title', 'Why ASAH | Asah')
            ->with('metaDescription', 'The thinking behind ASAH: practical AI learning, human judgement and a method for turning intention into useful action.');
    }

    public function home(): View
    {
        $featuredCourses = EventPresenter::activeQuery()
            ->where('metadata->is_featured', true)
            ->orderBy('title')
            ->take(3)
            ->get();

        if ($featuredCourses->isEmpty()) {
            $featuredCourses = EventPresenter::activeQuery()
                ->orderBy('title')
                ->take(3)
                ->get();
        }

        $featuredCourses->load(['occurrences' => EventPresenter::constrainUpcomingOccurrences(...)]);

        $featuredCourses = $featuredCourses
            ->map(fn ($event): EventPresenter => new EventPresenter($event));

        $upcomingSessions = EventOccurrence::query()
            ->with(['event', 'ticketTypes' => fn ($query) => $query->public()->where('status', 'active')->orderBy('sort_order')->orderBy('id')])
            ->withSum(['registrations as blocking_participant_count' => fn (Builder $query) => $query->whereIn('status', config('events.lifecycle.registration.capacity_blocking_statuses'))], 'total_participants')
            ->where('status', 'scheduled')
            ->where('visibility', 'public')
            ->where('starts_at', '>', now())
            ->whereHas('event', fn (Builder $query) => $query->where('status', 'published')->public())
            ->whereHas('ticketTypes', fn (Builder $query) => $query->public()->where('status', 'active'))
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
            ->take(1)
            ->get();

        return view('home', compact('featuredCourses', 'upcomingSessions', 'featuredPastTrainings'))
            ->with('title', 'Asah | Practical AI training for real work')
            ->with('metaDescription', 'Practical AI training for people and organisations doing real work. Build the judgement, confidence and skills to use AI on the work in front of you.');
    }
}
