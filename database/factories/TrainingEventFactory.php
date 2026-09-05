<?php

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
            'format' => 'Bersemuka',
            'summary' => fake()->sentence(14),
            'story' => fake()->paragraph(),
            'outcomes' => ['Outcome one', 'Outcome two'],
            'is_featured' => false,
            'is_published' => false,
            'sort_order' => 0,
        ];
    }
}
