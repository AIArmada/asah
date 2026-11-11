<?php

namespace Database\Factories;

use App\Models\TeamEnquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TeamEnquiry>
 */
class TeamEnquiryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'organisation' => fake()->company(),
            'team_size' => fake()->randomElement(['1-5', '6-15', '16-40', '41-100', '100+']),
            'work_challenge' => fake()->paragraph(),
            'preferred_format' => fake()->randomElement(['online', 'in_person', 'either']),
            'timing' => null,
            'consented_at' => now(),
            'source_page' => '/for-teams',
            'status' => 'new',
        ];
    }
}
