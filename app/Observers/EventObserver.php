<?php

declare(strict_types=1);

namespace App\Observers;

use AIArmada\Events\Features\Catalog\Models\Event;
use App\Support\StandardOccurrenceTicket;

final class EventObserver
{
    public function updated(Event $event): void
    {
        if (! $event->wasChanged('metadata')) {
            return;
        }

        $oldPriceCents = $this->priceCents($event->getOriginal('metadata'));
        $newPriceCents = $this->priceCents($event->metadata);

        if ($oldPriceCents === $newPriceCents) {
            return;
        }

        $occurrences = $event->occurrences()
            ->whereIn('status', StandardOccurrenceTicket::SYNCHRONIZABLE_STATUSES)
            ->lazyById();

        $tickets = app(StandardOccurrenceTicket::class);

        foreach ($occurrences as $occurrence) {
            $tickets->syncPrice($event, $occurrence, $newPriceCents, $oldPriceCents === null);
        }
    }

    private function priceCents(mixed $metadata): ?int
    {
        if (! is_array($metadata)) {
            return null;
        }

        $priceCents = $metadata['price_cents'] ?? null;

        return is_numeric($priceCents) ? (int) $priceCents : null;
    }
}
