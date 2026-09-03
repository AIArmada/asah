<?php

namespace Database\Factories;

use App\Models\TrainingCourse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TrainingCourse>
 */
class TrainingCourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(3),
            'title' => fake()->sentence(4),
            'category' => fake()->randomElement(['AI untuk kerja', 'Automasi', 'Produktiviti']),
            'level' => fake()->randomElement(['beginner', 'intermediate']),
            'short_description' => fake()->sentence(12),
            'description' => fake()->paragraphs(3, true),
            'duration_hours' => fake()->randomElement([2, 3, 4, 6]),
            'price_per_pax' => fake()->randomElement([390, 590, 790, 1290]),
            'hero_image_url' => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1200&q=80',
            'is_featured' => false,
            'is_published' => true,
        ];
    }
}
