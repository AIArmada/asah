<?php

namespace App\Http\Controllers;

use App\Models\TrainingEvent;
use App\Models\TrainingEventMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class TrainingEventController extends Controller
{
    public function index(): View
    {
        $events = TrainingEvent::query()
            ->published()
            ->with(['media' => fn ($query) => $query->where('is_published', true)])
            ->orderByDesc('is_featured')
            ->orderByDesc('event_date')
            ->orderBy('sort_order')
            ->get();

        return view('past-trainings.index', compact('events'))
            ->with('title', 'Past AI Trainings | Asah');
    }

    public function show(TrainingEvent $event): View
    {
        abort_unless($event->is_published, 404);

        $event->load([
            'trainingCourse',
            'media' => fn ($query) => $query->where('is_published', true),
        ]);

        return view('past-trainings.show', compact('event'))
            ->with('title', $event->title.' | Past AI Training | Asah');
    }

    public function media(TrainingEvent $event, TrainingEventMedia $media): BinaryFileResponse|RedirectResponse
    {
        abort_unless($event->is_published && $media->is_published && $media->training_event_id === $event->id, 404);

        if ($media->external_url && ! $media->storage_path) {
            return redirect()->away($media->external_url);
        }

        abort_unless($media->storage_path, 404);

        $disk = Storage::disk($media->storage_disk ?: 'local');
        abort_unless($disk->exists($media->storage_path), 404);

        return response()->file($disk->path($media->storage_path), [
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }
}
