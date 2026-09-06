<?php

declare(strict_types=1);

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
            'media_type' => 'video',
            'storage_disk' => 'local',
            'storage_path' => null,
            'external_url' => 'https://www.youtube.com/watch?v=asah',
            'original_name' => fake()->word().'.jpg',
            'mime_type' => 'image/jpeg',
            'caption' => null,
            'alt_text' => null,
            'sort_order' => 0,
            'is_featured' => false,
            'is_published' => true,
        ];
    }

    public function image(string $path = 'events/example.jpg'): static
    {
        return $this->state(fn (array $attributes): array => [
            'media_type' => 'image',
            'storage_path' => $path,
            'external_url' => null,
            'mime_type' => 'image/jpeg',
        ]);
    }

    public function video(string $url = 'https://www.youtube.com/watch?v=asah'): static
    {
        return $this->state(fn (array $attributes): array => [
            'media_type' => 'video',
            'storage_path' => null,
            'external_url' => $url,
        ]);
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes): array => ['is_published' => true]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_featured' => true,
            'is_published' => true,
        ]);
    }
}
