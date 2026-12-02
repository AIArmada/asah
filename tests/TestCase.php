<?php

namespace Tests;

use AIArmada\Events\Contracts\RegistrationServiceInterface;
use AIArmada\Events\Features\Catalog\Models\Event;
use AIArmada\Events\Features\Catalog\Models\EventOccurrence;
use AIArmada\Events\Features\Commerce\Actions\EnsureTicketTypeForOccurrenceAction;
use AIArmada\Events\Features\Registrations\Models\EventRegistration;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Str;

abstract class TestCase extends BaseTestCase
{
    protected function createCourse(array $metadata = [], string $status = 'published'): Event
    {
        return Event::factory()->create([
            'title' => 'AI untuk kerja harian',
            'slug' => 'ai-untuk-kerja-harian-'.Str::random(6),
            'summary' => 'Learn AI for daily work.',
            'description' => 'A practical course.',
            'type' => 'course',
            'status' => $status,
            'visibility' => 'public',
            'timezone' => 'Asia/Kuala_Lumpur',
            'pricing_mode' => 'paid',
            'registration_mode' => 'required',
            'metadata' => array_merge([
                'category' => 'AI for Work',
                'level' => 'beginner',
                'duration_hours' => 3,
                'price_cents' => 59000,
                'hero_image_url' => '/images/site/test-hero.webp',
                'is_featured' => true,
            ], $metadata),
        ]);
    }

    protected function createSession(Event $event, array $overrides = []): EventOccurrence
    {
        $priceCents = $overrides['price_cents'] ?? data_get($event->metadata, 'price_cents', 59000);
        unset($overrides['price_cents']);

        $occurrence = EventOccurrence::factory()
            ->for($event)
            ->create(array_merge([
                'title' => 'Session',
                'slug' => 'session-'.Str::random(6),
                'status' => 'scheduled',
                'visibility' => 'public',
                'capacity' => 20,
                'starts_at' => now()->addDays(8),
                'ends_at' => now()->addDays(8)->addHours(3),
                'timezone' => 'Asia/Kuala_Lumpur',
                'pricing_mode' => 'paid',
                'registration_mode' => 'required',
                'metadata' => ['mode' => 'online', 'location' => 'Online via Zoom'],
            ], $overrides));

        app(EnsureTicketTypeForOccurrenceAction::class)->handle(
            'occurrence',
            (string) $occurrence->getKey(),
            [
                'name' => 'Standard',
                'price' => is_numeric($priceCents) ? (int) $priceCents : 59000,
                'currency' => 'MYR',
                'quota' => $occurrence->capacity ?? 20,
                'max_quantity' => $occurrence->capacity ?? 20,
            ],
        );

        return $occurrence;
    }

    protected function createRegistration(Event $event, EventOccurrence $occurrence, array $attributes = []): EventRegistration
    {
        $status = $attributes['status'] ?? 'pending';
        unset($attributes['status']);

        $registrationId = app(RegistrationServiceInterface::class)->register(array_merge([
            'event_id' => $event->getKey(),
            'event_occurrence_id' => $occurrence->getKey(),
            'registration_type' => 'standard',
            'source' => 'website',
            'total_participants' => 1,
        ], $attributes, ['status' => $status]));

        return EventRegistration::findOrFail($registrationId);
    }
}
