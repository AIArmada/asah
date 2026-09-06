<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\TrainingEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TrainingEvent>
 */
class TrainingEventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(),
            'title' => fake()->sentence(4),
            'organization' => fake()->company(),
            'event_date' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'event_period' => null,
            'venue' => fake()->city(),
            'format' => 'Bersemuka',
            'audience' => 'Leaders and teams working with AI.',
            'summary' => fake()->sentence(14),
            'story' => fake()->paragraph(),
            'outcomes' => ['Outcome one', 'Outcome two'],
            'testimonial_quote' => null,
            'testimonial_name' => null,
            'testimonial_role' => null,
            'testimonial_organization' => null,
            'testimonial_consent_at' => null,
            'source_folder_url' => null,
            'is_featured' => false,
            'is_published' => false,
            'sort_order' => 0,
        ];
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

    public function withTestimonial(): static
    {
        return $this->state(fn (array $attributes): array => [
            'testimonial_quote' => fake()->sentence(12),
            'testimonial_name' => fake()->name(),
            'testimonial_role' => fake()->jobTitle(),
            'testimonial_organization' => fake()->company(),
            'testimonial_consent_at' => now(),
        ]);
    }
}
