<?php

namespace Database\Factories;

use App\Models\GalleryItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GalleryItem>
 */
class GalleryItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'caption' => fake()->sentence(12),
            'image_url' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=1200&q=80',
            'event_date' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'is_featured' => true,
            'is_published' => true,
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }
}
