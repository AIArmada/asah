<?php

declare(strict_types=1);

namespace App\Observers;

use AIArmada\Events\Features\Catalog\Models\EventOccurrence;
use AIArmada\Events\Features\Commerce\Actions\EnsureTicketTypeForOccurrenceAction;
use App\Support\OccurrenceBooking;

final class OccurrenceObserver
{
    public function created(EventOccurrence $occurrence): void
    {
        $this->ensureTicket($occurrence);
    }

    public function updated(EventOccurrence $occurrence): void
    {
        if (OccurrenceBooking::ticketType($occurrence) === null) {
            $this->ensureTicket($occurrence);

            return;
        }

        if (! $occurrence->wasChanged(['status', 'capacity'])) {
            return;
        }

        $this->ensureTicket($occurrence);
    }

    private function ensureTicket(EventOccurrence $occurrence): void
    {
        if (! $occurrence->status->equals('scheduled', 'published', 'live')) {
            return;
        }

        $metadata = $occurrence->event?->metadata;
        $priceCents = is_array($metadata) ? ($metadata['price_cents'] ?? null) : null;

        if (! is_numeric($priceCents)) {
            return;
        }

        app(EnsureTicketTypeForOccurrenceAction::class)->handle(
            'occurrence',
            (string) $occurrence->getKey(),
            [
                'name' => $occurrence->event->title.' — Standard',
                'price' => (int) $priceCents,
                'currency' => 'MYR',
                'quota' => $occurrence->capacity ?? 20,
                'max_quantity' => $occurrence->capacity ?? 20,
            ],
        );
    }
}
