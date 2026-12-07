<?php

declare(strict_types=1);

namespace Tests\Unit;

use AIArmada\Events\Features\Catalog\Models\EventOccurrence;
use App\Support\OccurrenceBooking;
use Illuminate\Support\Facades\DB;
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

        $this->createRegistration($event, $occurrence, [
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
    public function test_display_capacity_uses_aggregated_registration_counts_without_more_queries(): void
    {
        $event = $this->createCourse();
        $occurrence = $this->createSession($event, ['capacity' => 5]);

        $this->createRegistration($event, $occurrence, [
            'status' => 'confirmed',
            'total_participants' => 2,
        ]);

        $loaded = EventOccurrence::query()
            ->withSum(['registrations as blocking_participant_count' => fn ($query) => $query->whereIn('status', config('events.lifecycle.registration.capacity_blocking_statuses'))], 'total_participants')
            ->findOrFail($occurrence->getKey());

        DB::enableQueryLog();

        try {
            $this->assertSame(3, OccurrenceBooking::displayRemainingSlots($loaded));
            $this->assertSame([], DB::getQueryLog());
        } finally {
            DB::disableQueryLog();
        }
    }

    public function test_ticket_sales_windows_are_inclusive(): void
    {
        $this->freezeSecond();

        $occurrence = $this->createSession($this->createCourse());
        $ticket = OccurrenceBooking::ticketType($occurrence);
        $this->assertNotNull($ticket);

        $ticket->update(['sales_starts_at' => now(), 'sales_ends_at' => now()]);

        $freshTicket = $ticket->fresh();
        $this->assertSame(now()->getTimestamp(), $freshTicket->sales_starts_at->getTimestamp());
        $this->assertSame(now()->getTimestamp(), $freshTicket->sales_ends_at->getTimestamp());

        if (DB::connection()->getDriverName() === 'pgsql') {
            $this->assertSame(config('app.timezone'), DB::selectOne('SHOW TIME ZONE')->TimeZone);
        }

        $this->assertSame($ticket->getKey(), OccurrenceBooking::ticketType($occurrence->fresh())?->getKey());
        $this->assertSame($ticket->getKey(), OccurrenceBooking::ticketType($occurrence->fresh()->load('ticketTypes'))?->getKey());
    }

    public function test_bookability_enforces_ticket_quantity_limits(): void
    {
        $occurrence = $this->createSession($this->createCourse(), ['capacity' => 10]);
        $ticket = OccurrenceBooking::ticketType($occurrence);
        $this->assertNotNull($ticket);
        $ticket->update(['min_quantity' => 2, 'max_quantity' => 4]);

        $this->assertFalse(OccurrenceBooking::isBookable($occurrence->fresh(), 1));
        $this->assertTrue(OccurrenceBooking::isBookable($occurrence->fresh(), 2));
        $this->assertTrue(OccurrenceBooking::isBookable($occurrence->fresh(), 4));
        $this->assertFalse(OccurrenceBooking::isBookable($occurrence->fresh(), 5));
    }

    public function test_hidden_tickets_are_not_available_to_public_checkout(): void
    {
        $occurrence = $this->createSession($this->createCourse());
        $ticket = OccurrenceBooking::ticketType($occurrence);
        $this->assertNotNull($ticket);
        $ticket->update(['visibility' => 'hidden']);

        $this->assertNull(OccurrenceBooking::ticketType($occurrence->fresh()));
        $this->assertNull(OccurrenceBooking::ticketType($occurrence->fresh()->load('ticketTypes')));
    }
}
