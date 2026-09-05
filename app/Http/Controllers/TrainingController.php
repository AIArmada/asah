<?php

namespace App\Http\Controllers;

use App\Models\CourseSession;
use App\Models\TrainingEvent;
use App\Models\TrainingCourse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class TrainingController extends Controller
{
    public function home(): View
    {
        $featuredCourses = TrainingCourse::query()
            ->published()
            ->where('is_featured', true)
            ->with(['sessions' => fn ($query) => $query
                ->where('is_active', true)
                ->where('starts_at', '>', now())
                ->orderBy('starts_at')])
            ->orderByRaw("CASE
                WHEN slug = 'ai-data-masterclass' THEN 0
                WHEN slug = 'ai-awakening' THEN 1
                WHEN slug = 'ai-brand-makeover-101' THEN 2
                ELSE 3
            END")
            ->orderBy('title')
            ->take(3)
            ->get();

        $upcomingSessions = CourseSession::query()
            ->with('trainingCourse')
            ->where('is_active', true)
            ->where('starts_at', '>', now())
            ->whereHas('trainingCourse', fn (Builder $query) => $query->where('is_published', true))
            ->orderBy('starts_at')
            ->take(4)
            ->get();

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
