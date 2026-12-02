<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Public course artwork
    |--------------------------------------------------------------------------
    |
    | Presentation-only mapping from a course slug to local artwork. Course
    | copy, dates, prices and availability always come from the database.
    |
    */

    'course_images' => [
        'ai-data-masterclass' => 'images/generated/asah-course-data-decisions-v1.webp',
        'ai-awakening' => 'images/generated/asah-course-ai-awakening-v1.webp',
        'ai-brand-makeover-101' => 'images/generated/asah-course-brand-makeover-v1.webp',
        'ai-untuk-profesional' => 'images/generated/asah-course-professionals-v1.webp',
        'ai-untuk-pemimpin-team' => 'images/generated/asah-course-team-leaders-v1.webp',
        'automasi-operasi-dengan-ai' => 'images/generated/asah-course-operations-automation-v1.webp',
        'prompting-yang-menjadi' => 'images/generated/asah-course-prompting-that-works-v1.webp',
    ],

    /*
    |--------------------------------------------------------------------------
    | Editorial story covers
    |--------------------------------------------------------------------------
    |
    | Used only when a published story has no approved event photography. These
    | are illustrations, never presented as photographs of the session.
    |
    */

    'story_covers' => [
        'ai-awakening' => 'images/generated/asah-story-ai-awakening-v1.webp',
        'ai-brand-makeover-101' => 'images/generated/asah-story-brand-makeover-v1.webp',
    ],

    /*
    |--------------------------------------------------------------------------
    | Checkout
    |--------------------------------------------------------------------------
    */

    'checkout' => [
        'confirmation_link_ttl' => (int) env('CHECKOUT_CONFIRMATION_LINK_TTL', 60 * 24),
    ],

];
