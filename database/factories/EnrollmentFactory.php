<?php

namespace Database\Factories;

use App\EnrollmentStatus;
use App\Models\CourseSession;
use App\Models\Enrollment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Enrollment>
 */
class EnrollmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $unitPrice = fake()->randomFloat(2, 300, 1500);
        $pax = fake()->numberBetween(1, 4);

        return [
            'course_session_id' => CourseSession::factory(),
            'reference' => 'ASAH-'.Str::upper(Str::random(8)),
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->numerify('+601########'),
            'company' => fake()->optional()->company(),
            'pax' => $pax,
            'unit_price' => $unitPrice,
            'total_amount' => $unitPrice * $pax,
            'notes' => fake()->optional()->sentence(),
            'status' => EnrollmentStatus::Paid->value,
            'payment_status' => 'paid',
            'payment_method' => 'fpx',
            'payment_reference' => 'DEMO-'.Str::upper(Str::random(10)),
            'paid_at' => now(),
        ];
    }
}
