<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\ExternalVideoUrl;
use Database\Factories\TrainingEventMediaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'training_event_id',
    'media_type',
    'storage_disk',
    'storage_path',
    'external_url',
    'source_url',
    'original_name',
    'caption',
    'alt_text',
    'mime_type',
    'sort_order',
    'is_featured',
    'is_published',
])]
class TrainingEventMedia extends Model
{
    /**
     * @var array<int, string>
     */
    public const ALLOWED_INLINE_MIME_TYPES = [
        'image/gif',
        'image/jpeg',
        'image/png',
        'image/webp',
        'video/mp4',
        'video/quicktime',
        'video/webm',
    ];

    /** @use HasFactory<TrainingEventMediaFactory> */
    use HasFactory, HasUuids;

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeForPublicDisplay(Builder $query): void
    {
        $query->select(['id', 'training_event_id', 'media_type', 'alt_text', 'caption', 'external_url']);
    }

    public function trainingEvent(): BelongsTo
    {
        return $this->belongsTo(TrainingEvent::class);
    }

    public function getSafeExternalUrlAttribute(): ?string
    {
        $url = $this->external_url;

        return is_string($url) ? ExternalVideoUrl::normalize($url) : null;
    }
}
