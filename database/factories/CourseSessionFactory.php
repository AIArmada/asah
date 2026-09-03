<?php

namespace Database\Factories;

use App\Models\CourseSession;
use App\Models\TrainingCourse;
use App\SessionMode;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CourseSession>
 */
class CourseSessionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startsAt = now()->addDays(fake()->numberBetween(7, 45))->setTime(9, 30);

        return [
            'training_course_id' => TrainingCourse::factory(),
            'mode' => fake()->randomElement(SessionMode::cases())->value,
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addHours(3),
            'location' => fake()->randomElement(['Online via Zoom', 'Kuala Lumpur', 'Petaling Jaya']),
            'meeting_url' => 'https://zoom.us/j/123456789',
            'capacity' => 20,
            'is_active' => true,
        ];
    }
}
