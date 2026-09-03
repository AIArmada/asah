<?php

namespace App\Http\Controllers;

use App\Models\CourseSession;
use App\Models\GalleryItem;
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

        $galleryItems = GalleryItem::query()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->latest('event_date')
            ->take(6)
            ->get();

        return view('home', compact('featuredCourses', 'upcomingSessions', 'galleryItems'));
    }
}
