<?php

namespace App\Models;

use App\SessionMode;
use Database\Factories\CourseSessionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'training_course_id',
    'mode',
    'starts_at',
    'ends_at',
    'location',
    'meeting_url',
    'capacity',
    'is_active',
])]
class CourseSession extends Model
{
    /** @use HasFactory<CourseSessionFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'mode' => SessionMode::class,
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'capacity' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function trainingCourse(): BelongsTo
    {
        return $this->belongsTo(TrainingCourse::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function getBookedPaxAttribute(): int
    {
        return (int) $this->enrollments()
            ->whereIn('status', ['pending', 'paid'])
            ->sum('pax');
    }

    public function getRemainingSlotsAttribute(): int
    {
        return max(0, $this->capacity - $this->booked_pax);
    }

    public function isAvailable(int $requestedPax = 1): bool
    {
        return $this->is_active
            && $this->starts_at?->isFuture()
            && $this->remaining_slots >= $requestedPax;
    }
}
