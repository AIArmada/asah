<?php

namespace App\Models;

use Database\Factories\TrainingCourseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'slug',
    'title',
    'category',
    'level',
    'short_description',
    'description',
    'modules',
    'outcomes',
    'gallery',
    'duration_hours',
    'price_per_pax',
    'hero_image_url',
    'is_featured',
    'is_published',
])]
class TrainingCourse extends Model
{
    /** @use HasFactory<TrainingCourseFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'duration_hours' => 'decimal:1',
            'price_per_pax' => 'decimal:2',
            'modules' => 'array',
            'outcomes' => 'array',
            'gallery' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(CourseSession::class, 'training_course_id');
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getDurationLabelAttribute(): string
    {
        return (float) $this->duration_hours >= 7.5
            ? '1 day'
            : number_format((float) $this->duration_hours, 1).' hours';
    }

    public function getPriceLabelAttribute(): string
    {
        return $this->price_per_pax === null
            ? 'Price to be announced'
            : 'RM '.number_format((float) $this->price_per_pax, 0);
    }
}
