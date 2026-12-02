<?php

declare(strict_types=1);

namespace App\Support;

use AIArmada\Events\Features\Catalog\Models\Event;
use AIArmada\Events\Features\Catalog\Models\EventOccurrence;
use AIArmada\Events\Features\Commerce\Actions\EnsureTicketTypeForOccurrenceAction;
use AIArmada\Inventory\Features\Stock\Actions\SaveInventoryLocation;
use AIArmada\Inventory\Features\Stock\Models\InventoryLevel;
use AIArmada\Inventory\Features\Stock\Services\InventoryService;
use AIArmada\Inventory\Support\InventoryOwnerScope;
use AIArmada\Ticketing\Features\TicketTypes\Actions\EnsureTicketTypeAction;
use AIArmada\Ticketing\Features\TicketTypes\Models\TicketType;

final readonly class StandardOccurrenceTicket
{
    public const SYNCHRONIZABLE_STATUSES = ['draft', 'scheduled', 'published', 'live', 'delayed', 'postponed', 'rescheduled'];

    public function __construct(
        private EnsureTicketTypeForOccurrenceAction $create,
        private EnsureTicketTypeAction $ensure,
        private InventoryService $inventory,
        private SaveInventoryLocation $locations,
    ) {}

    public function syncPrice(Event $event, EventOccurrence $occurrence, ?int $priceCents, bool $restoringPrice): void
    {
        $occurrence->getConnection()->transaction(function () use ($event, $occurrence, $priceCents, $restoringPrice): void {
            $ticket = $this->find($occurrence);

            if ($ticket === null) {
                if ($priceCents !== null && $occurrence->status->equals('scheduled', 'published', 'live')) {
                    $this->create($event, $occurrence, $priceCents);
                }

                return;
            }

            $status = $ticket->status;

            if ($priceCents === null && $status === 'active') {
                $status = 'cancelled';
            } elseif ($priceCents !== null && $restoringPrice && $status === 'cancelled') {
                $status = 'active';
            }

            $this->ensure->handle($occurrence, array_replace($ticket->only($ticket->getFillable()), [
                'price' => $priceCents ?? $ticket->price,
                'status' => $status,
            ]));
        });
    }

    public function syncCapacity(Event $event, EventOccurrence $occurrence, ?int $priceCents): void
    {
        $occurrence->getConnection()->transaction(function () use ($event, $occurrence, $priceCents): void {
            $ticket = $this->find($occurrence);

            if ($ticket === null) {
                if ($priceCents !== null && $occurrence->status->equals('scheduled', 'published', 'live')) {
                    $this->create($event, $occurrence, $priceCents);
                }

                return;
            }

            if (! $occurrence->wasChanged('capacity')) {
                return;
            }

            $oldCapacity = $occurrence->getOriginal('capacity') ?? 20;
            $capacity = $occurrence->capacity ?? 20;
            $delta = $capacity - $oldCapacity;

            if ($delta === 0) {
                return;
            }

            if ($ticket->max_quantity === $oldCapacity) {
                $this->ensure->handle($occurrence, array_replace($ticket->only($ticket->getFillable()), [
                    'max_quantity' => $capacity,
                ]));
            }

            $location = $this->locations->getOrCreateDefault();
            $level = $this->inventory->getOrCreateLevel($ticket, $location->id);
            $level = InventoryOwnerScope::forMutation(InventoryLevel::query())
                ->whereKey($level->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $quantity = max($level->quantity_reserved, $level->quantity_on_hand + $delta);

            if ($quantity !== $level->quantity_on_hand) {
                $this->inventory->adjust($ticket, $location->id, $quantity, reason: 'occurrence-capacity-change');
            }
        });
    }

    private function find(EventOccurrence $occurrence): ?TicketType
    {
        return $occurrence->ticketTypes()
            ->where('code', (string) $occurrence->getKey())
            ->lockForUpdate()
            ->first();
    }

    private function create(Event $event, EventOccurrence $occurrence, int $priceCents): void
    {
        $this->create->handle('occurrence', (string) $occurrence->getKey(), [
            'name' => $event->title.' — Standard',
            'price' => $priceCents,
            'currency' => 'MYR',
            'quota' => $occurrence->capacity ?? 20,
            'max_quantity' => $occurrence->capacity ?? 20,
        ]);
    }
}
