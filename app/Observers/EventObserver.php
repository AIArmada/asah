<?php

declare(strict_types=1);

namespace App\Observers;

use AIArmada\Events\Features\Catalog\Models\Event;
use AIArmada\Events\Features\Catalog\Models\EventOccurrence;
use AIArmada\Events\Features\Commerce\Actions\EnsureTicketTypeForOccurrenceAction;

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
            ->whereIn('status', ['scheduled', 'published', 'live'])
            ->get();

        foreach ($occurrences as $occurrence) {
            if ($newPriceCents === null) {
                $occurrence->ticketTypes()->update(['status' => 'cancelled']);

                continue;
            }

            $this->ensureTicket($event, $occurrence, $newPriceCents);
        }
    }

    private function ensureTicket(Event $event, EventOccurrence $occurrence, int $priceCents): void
    {
        app(EnsureTicketTypeForOccurrenceAction::class)->handle(
            'occurrence',
            (string) $occurrence->getKey(),
            [
                'name' => $event->title.' — Standard',
                'price' => $priceCents,
                'currency' => 'MYR',
                'quota' => $occurrence->capacity ?? 20,
                'max_quantity' => $occurrence->capacity ?? 20,
            ],
        );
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
