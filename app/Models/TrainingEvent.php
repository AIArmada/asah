<?php

namespace App\Models;

use Database\Factories\TrainingEventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'training_course_id',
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
    'source_folder_url',
    'is_featured',
    'is_published',
    'sort_order',
])]
class TrainingEvent extends Model
{
    /** @use HasFactory<TrainingEventFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'outcomes' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function trainingCourse(): BelongsTo
    {
        return $this->belongsTo(TrainingCourse::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(TrainingEventMedia::class)->orderByDesc('is_featured')->orderBy('sort_order');
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function getFeaturedMediaAttribute(): ?TrainingEventMedia
    {
        return $this->media->first();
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
