<?php

use AIArmada\Events\Features\Catalog\Models\Event;
use AIArmada\Events\Features\Catalog\Models\EventOccurrence;
use Database\Seeders\DatabaseSeeder;

test('course seeding publishes through the native lifecycle and preserves existing state', function () {
    $this->freezeSecond();
    $this->seed(DatabaseSeeder::class);

    $event = Event::query()->where('slug', 'ai-data-masterclass')->firstOrFail();
    $occurrences = EventOccurrence::query()->where('event_id', $event->getKey())->get();
    expect($event->status->getValue())->toBe('published')
        ->and($event->published_at)->not->toBeNull()
        ->and($occurrences)->toHaveCount(2);

    $ids = $occurrences->pluck('id')->sort()->values()->all();
    $event->status = 'draft';
    $event->save();

    $this->seed(DatabaseSeeder::class);

    expect($event->fresh()->status->getValue())->toBe('draft')
        ->and(EventOccurrence::query()->where('event_id', $event->getKey())->pluck('id')->sort()->values()->all())->toBe($ids);
});
