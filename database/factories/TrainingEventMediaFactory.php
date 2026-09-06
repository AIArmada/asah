<?php

namespace Database\Factories;

use App\Models\TrainingEventMedia;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TrainingEventMedia>
 */
class TrainingEventMediaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'media_type' => 'image',
            'storage_disk' => 'local',
            'storage_path' => null,
            'external_url' => null,
            'original_name' => fake()->word().'.jpg',
            'mime_type' => 'image/jpeg',
            'caption' => null,
            'alt_text' => null,
            'sort_order' => 0,
            'is_featured' => false,
            'is_published' => false,
        ];
    }
}
