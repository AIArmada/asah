<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\TrainingEventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'slug',
    'title',
    'organization',
    'event_date',
    'event_period',
    'venue',
    'format',
    'audience',
    'summary',
    'story',
    'outcomes',
    'testimonial_quote',
    'testimonial_name',
    'testimonial_role',
    'testimonial_organization',
    'testimonial_consent_at',
    'source_folder_url',
    'is_featured',
    'is_published',
    'sort_order',
])]
class TrainingEvent extends Model
{
    /** @use HasFactory<TrainingEventFactory> */
    use HasFactory, HasUuids;

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'outcomes' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
            'testimonial_consent_at' => 'datetime',
        ];
    }

    public function media(): HasMany
    {
        return $this->hasMany(TrainingEventMedia::class)->orderByDesc('is_featured')->orderBy('sort_order')->orderBy('id');
    }

    public function publishedMedia(): HasMany
    {
        return $this->media()->where('is_published', true);
    }

    public function publishedImages(): HasMany
    {
        return $this->publishedMedia()->where('media_type', 'image');
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getDateLabelAttribute(): ?string
    {
        return $this->event_date?->format('d M Y') ?: $this->event_period;
    }
}
