<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\TrainingEvent;
use App\Models\TrainingEventMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class TrainingEventController extends Controller
{
    public function index(): View
    {
        $events = TrainingEvent::query()
            ->select(['id', 'slug', 'title', 'organization', 'event_date', 'event_period', 'format', 'summary', 'testimonial_quote', 'testimonial_name', 'testimonial_role', 'testimonial_consent_at'])
            ->published()
            ->with(['publishedImages' => fn ($query) => $query->forPublicDisplay()->limit(1)])
            ->orderByDesc('is_featured')
            ->orderByDesc('event_date')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(12);

        $events->getCollection()->first()?->load(['publishedImages' => fn ($query) => $query->forPublicDisplay()->limit(2)]);

        return view('past-trainings.index', compact('events'))
            ->with('title', 'Real AI Stories | Asah');
    }

    public function show(TrainingEvent $event): View
    {
        abort_unless($event->is_published, 404);

        $event->load([
            'publishedImages' => fn ($query) => $query->forPublicDisplay()->limit(9),
            'publishedMedia' => fn ($query) => $query->forPublicDisplay()->where('media_type', 'video')->whereNotNull('external_url'),
        ]);

        return view('past-trainings.show', compact('event'))
            ->with('title', $event->title.' | Real AI Stories | Asah');
    }

    public function media(Request $request, TrainingEvent $event, TrainingEventMedia $media): BinaryFileResponse|RedirectResponse
    {
        abort_unless($event->is_published && $media->is_published && $media->training_event_id === $event->getKey(), 404);

        $externalUrl = $media->safe_external_url;

        if ($externalUrl !== null && ! $media->storage_path) {
            return redirect()->away($externalUrl, 302, ['Cache-Control' => 'private, no-store']);
        }

        abort_unless(is_string($media->storage_path) && $media->storage_path !== '', 404);

        $diskName = is_string($media->storage_disk) && $media->storage_disk !== ''
            ? $media->storage_disk
            : 'local';
        $diskConfig = config('filesystems.disks.'.$diskName);

        abort_unless(
            in_array($diskName, ['local', 'public'], true)
                && is_array($diskConfig)
                && ($diskConfig['driver'] ?? null) === 'local',
            404,
        );

        $disk = Storage::disk($diskName);
        abort_unless($disk->exists($media->storage_path), 404);

        $detectedMimeType = $disk->mimeType($media->storage_path);
        $mimeType = is_string($detectedMimeType) && $detectedMimeType !== ''
            ? $detectedMimeType
            : $media->mime_type;

        abort_unless(is_string($mimeType) && in_array($mimeType, TrainingEventMedia::ALLOWED_INLINE_MIME_TYPES, true), 404);
        abort_unless(
            ($media->media_type === 'image' && str_starts_with($mimeType, 'image/'))
                || ($media->media_type === 'video' && str_starts_with($mimeType, 'video/')),
            404,
        );

        $response = response()->file($disk->path($media->storage_path), [
            'Content-Security-Policy' => "default-src 'none'; img-src 'self'; media-src 'self';",
            'Content-Type' => $mimeType,
            'X-Content-Type-Options' => 'nosniff',
        ]);

        $response->headers->set('Cache-Control', 'private, no-cache, must-revalidate');
        $response->setLastModified(max($response->getLastModified(), $media->updated_at, $event->updated_at));
        $response->isNotModified($request);

        return $response;
    }
}
