<?php

declare(strict_types=1);

namespace App\Support;

use AIArmada\CommerceSupport\Support\MoneyFormatter;
use AIArmada\Events\Features\Catalog\Models\EventOccurrence;
use AIArmada\Ticketing\Features\TicketTypes\Models\TicketType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\DB;

/**
 * Booking helpers for occurrences: ticket lookup, pricing (minor units),
 * capacity, and storefront-facing display labels.
 */
final class OccurrenceBooking
{
    public static function ticketType(EventOccurrence $occurrence): ?TicketType
    {
        if ($occurrence->relationLoaded('ticketTypes')) {
            $now = now();

            return $occurrence->ticketTypes
                ->filter(fn (TicketType $type): bool => $type->status === 'active'
                    && $type->isPubliclyVisible()
                    && $type->price !== null
                    && ($type->sales_starts_at === null || $type->sales_starts_at->lte($now))
                    && ($type->sales_ends_at === null || $type->sales_ends_at->gte($now)))
                ->sortBy(['sort_order', 'id'])
                ->first();
        }

        $query = $occurrence->ticketTypes();
        self::constrainSelectedTicket($query);

        return $query->first();
    }

    public static function constrainEligibleTickets(Builder|Relation $query): void
    {
        $now = now();

        $query->public()
            ->where('status', 'active')
            ->whereNotNull('price')
            ->where(fn (Builder $tickets) => $tickets->whereNull('sales_starts_at')->orWhere('sales_starts_at', '<=', $now))
            ->where(fn (Builder $tickets) => $tickets->whereNull('sales_ends_at')->orWhere('sales_ends_at', '>=', $now));
    }

    public static function constrainSelectedTicket(Builder|Relation $query): void
    {
        self::constrainEligibleTickets($query);

        $query->withSum('inventoryLevels as available_inventory_quantity', DB::raw('CASE WHEN quantity_on_hand > quantity_reserved THEN quantity_on_hand - quantity_reserved ELSE 0 END'))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit(1);
    }

    public static function priceCents(EventOccurrence $occurrence): ?int
    {
        $price = self::ticketType($occurrence)?->price;

        return is_int($price) ? $price : null;
    }

    public static function remainingSlots(EventOccurrence $occurrence): int
    {
        return max(0, $occurrence->capacityRemaining() ?? 0);
    }

    public static function displayRemainingSlots(EventOccurrence $occurrence): int
    {
        if (! array_key_exists('blocking_participant_count', $occurrence->getAttributes())) {
            throw new \LogicException('Display capacity must be loaded with the occurrence query.');
        }

        return max(0, ($occurrence->capacity ?? 0) - (int) $occurrence->getAttribute('blocking_participant_count'));
    }

    public static function availableSlots(?TicketType $ticket, int $remainingSlots): int
    {
        if ($ticket === null) {
            return 0;
        }

        if (! array_key_exists('available_inventory_quantity', $ticket->getAttributes())) {
            throw new \LogicException('Ticket inventory availability must be loaded with the selected ticket.');
        }

        $inventory = $ticket->getAttribute('available_inventory_quantity');

        return max(0, $inventory === null ? $remainingSlots : min($remainingSlots, (int) $inventory));
    }

    public static function displayAvailableSlots(EventOccurrence $occurrence): int
    {
        return self::availableSlots(self::ticketType($occurrence), self::displayRemainingSlots($occurrence));
    }

    public static function minimumParticipants(?TicketType $ticket): int
    {
        return max(1, $ticket?->min_quantity ?? 1);
    }

    public static function maximumParticipants(?TicketType $ticket, int $remainingSlots): int
    {
        return $ticket === null ? 0 : max(0, min(
            self::availableSlots($ticket, $remainingSlots),
            $ticket->max_quantity ?? $remainingSlots,
            (int) config('ticketing.cart.max_participants', 100),
        ));
    }

    public static function displayBookable(EventOccurrence $occurrence): bool
    {
        $ticket = self::ticketType($occurrence);

        return self::acceptsBookings($occurrence)
            && self::maximumParticipants($ticket, self::displayRemainingSlots($occurrence)) >= self::minimumParticipants($ticket);
    }

    public static function priceLabel(EventOccurrence $occurrence): string
    {
        return self::formatPrice(self::priceCents($occurrence));
    }

    public static function formatPrice(?int $cents): string
    {
        return $cents === null
            ? 'Price to be announced'
            : 'RM '.MoneyFormatter::decimalFromMinor($cents, 'MYR', $cents % 100 === 0 ? 0 : 2);
    }

    public static function isBookable(EventOccurrence $occurrence, int $requestedSeats = 1): bool
    {
        if (! self::acceptsBookings($occurrence)) {
            return false;
        }

        $ticket = self::ticketType($occurrence);

        return $requestedSeats >= self::minimumParticipants($ticket)
            && $requestedSeats <= self::maximumParticipants($ticket, self::remainingSlots($occurrence));
    }

    public static function acceptsBookings(EventOccurrence $occurrence): bool
    {
        if (self::priceCents($occurrence) === null) {
            return false;
        }

        if ($occurrence->starts_at === null || $occurrence->starts_at->isPast()) {
            return false;
        }

        return $occurrence->status->equals('scheduled', 'published', 'live');
    }

    public static function mode(EventOccurrence $occurrence): string
    {
        $mode = is_array($occurrence->metadata) ? ($occurrence->metadata['mode'] ?? null) : null;

        return is_string($mode) && $mode !== '' ? $mode : 'online';
    }

    public static function modeLabel(EventOccurrence $occurrence): string
    {
        return self::mode($occurrence) === 'offline' ? 'In person' : 'Online';
    }

    public static function location(EventOccurrence $occurrence): ?string
    {
        $location = is_array($occurrence->metadata) ? ($occurrence->metadata['location'] ?? null) : null;

        return is_string($location) && $location !== '' ? $location : null;
    }
}
