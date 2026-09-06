<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Support\OccurrenceBooking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class OccurrenceBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_uses_remaining_capacity_for_bookability(): void
    {
        $event = $this->createCourse();
        $occurrence = $this->createSession($event, ['capacity' => 3]);

        $this->assertSame(3, OccurrenceBooking::remainingSlots($occurrence));
        $this->assertTrue(OccurrenceBooking::isBookable($occurrence, 3));

        $occurrence->registrations()->create([
            'event_id' => $event->getKey(),
            'registration_type' => 'standard',
            'source' => 'test',
            'status' => 'confirmed',
            'total_participants' => 2,
        ]);

        $this->assertSame(1, OccurrenceBooking::remainingSlots($occurrence->fresh()));
        $this->assertTrue(OccurrenceBooking::isBookable($occurrence->fresh(), 1));
        $this->assertFalse(OccurrenceBooking::isBookable($occurrence->fresh(), 2));
    }

    public function test_it_rejects_invalid_requested_seats(): void
    {
        $occurrence = $this->createSession($this->createCourse());

        $this->assertFalse(OccurrenceBooking::isBookable($occurrence, 0));
        $this->assertFalse(OccurrenceBooking::isBookable($occurrence, -1));
    }
}
