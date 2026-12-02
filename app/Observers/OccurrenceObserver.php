<?php

declare(strict_types=1);

namespace App\Observers;

use AIArmada\Events\Features\Catalog\Models\EventOccurrence;
use App\Support\StandardOccurrenceTicket;

final class OccurrenceObserver
{
    public function created(EventOccurrence $occurrence): void
    {
        $this->sync($occurrence);
    }

    public function updated(EventOccurrence $occurrence): void
    {
        if ($occurrence->wasChanged(['status', 'capacity'])) {
            $this->sync($occurrence);
        }
    }

    private function sync(EventOccurrence $occurrence): void
    {
        if (! $occurrence->status->equals(...StandardOccurrenceTicket::SYNCHRONIZABLE_STATUSES)) {
            return;
        }

        $event = $occurrence->event()->first();
        $metadata = $event?->metadata;
        $priceCents = is_array($metadata) ? ($metadata['price_cents'] ?? null) : null;

        if ($event === null) {
            return;
        }

        app(StandardOccurrenceTicket::class)->syncCapacity($event, $occurrence, is_numeric($priceCents) ? (int) $priceCents : null);
    }
}
