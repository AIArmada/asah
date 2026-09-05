<?php

namespace Database\Seeders;

use App\Models\TrainingEvent;
use App\Models\TrainingEventMedia;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class TrainingEventSeeder extends Seeder
{
    public function run(): void
    {
        $event = TrainingEvent::query()->updateOrCreate(
            ['slug' => 'matrade-ai-training-19-august-2026'],
            [
                'title' => 'MATRADE AI Training',
                'organization' => 'MATRADE',
                'event_date' => '2026-08-19',
                'format' => 'In person',
                'audience' => 'Directors, deputy directors and staff from MATRADE, including international offices',
                'summary' => 'An in-person AI training session with MATRADE directors, deputy directors and staff from Malaysia and international offices.',
                'story' => "On 19 August 2026, Asah was in the room with MATRADE's leadership and staff for a focused AI training session.

This archive is a visual record of that shared learning space — people gathering around new questions, making sense of what AI can mean for their work, and creating a common starting point for what comes next.",
                'outcomes' => [
                    'Leadership and staff experienced a shared AI learning space',
                    'Real questions were brought into the room and explored together',
                    'A common starting point for future AI conversations and action',
                ],
                'source_folder_url' => 'https://drive.google.com/drive/folders/1RHWYTIe93aOZsAMBmy-OKPHqMIxAVpAJ',
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 1,
            ],
        );

        $paths = Storage::disk('local')->files('events/matrade-2026-08-19/optimized');
        rsort($paths, SORT_NATURAL);

        foreach ($paths as $index => $path) {
            TrainingEventMedia::query()->updateOrCreate(
                [
                    'training_event_id' => $event->id,
                    'storage_path' => $path,
                ],
                [
                    'media_type' => 'image',
                    'storage_disk' => 'local',
                    'original_name' => basename($path),
                    'source_url' => $event->source_folder_url,
                    'alt_text' => 'MATRADE AI Training — 19 August 2026',
                    'sort_order' => $index + 1,
                    'is_featured' => $index === 0,
                    'is_published' => true,
                ],
            );
        }

        TrainingEvent::query()->updateOrCreate(
            ['slug' => 'ai-awakening'],
            [
                'title' => 'AI Awakening',
                'organization' => 'Unfair Advantage',
                'event_date' => null,
                'event_period' => '4 or 5 June 2026',
                'venue' => 'Menara MATRADE, Kuala Lumpur',
                'format' => 'In person · Masterclass',
                'audience' => 'Working professionals, university students, business owners, homemakers and job seekers',
                'summary' => 'A practical masterclass that moved participants from AI confusion to AI clarity, using a map for thinking, choosing and acting with AI.',
                'story' => "AI Awakening was designed as a focused, high-impact masterclass for people who wanted to understand AI without chasing every new app. The experience introduced the AI Navigation Map™ and its seven keys: Model, Context, Prompt, Capability, Process, Judgment and Leverage.\n\nThe session connected AI to real work and daily life — from emails, meetings and research to planning, creativity, decisions and workflow improvement — so participants could leave with one clear next move.",
                'outcomes' => [
                    'Cut through AI noise and identify what actually matters',
                    'Think clearer and ask better questions with AI',
                    'Create faster without starting from zero',
                    'Make smarter decisions with judgment still in the lead',
                    'Build AI into real work and daily workflows',
                    'Gain career and business leverage',
                    'Leave with a clear first leverage move',
                ],
                'source_folder_url' => 'https://unfairadvantage.my/ai-awakening',
                'is_featured' => false,
                'is_published' => true,
                'sort_order' => 2,
            ],
        );

        TrainingEvent::query()->updateOrCreate(
            ['slug' => 'ai-brand-makeover-101'],
            [
                'title' => 'AI Brand Makeover 101',
                'organization' => 'Unfair Advantage',
                'event_date' => null,
                'event_period' => 'Past training · date to be confirmed',
                'format' => 'Hands-on brand lab',
                'audience' => 'Business / product / service, personal brand, NGO / association / organisation, programme / campaign / event',
                'summary' => 'A hands-on brand lab for seeing a brand more clearly, finding its blind spots and leaving with a direction that has already begun its makeover.',
                'story' => "AI Brand Makeover 101 was built around one practical principle: bring your own brand and work on the real thing. Instead of treating branding as theory, the lab moved through four phases — Define the Direction, Build the Brand Foundation, Translate the Brand, and Activate the Brand.\n\nAI acts as a thinking partner across the process, while human judgment sets the direction. Participants work towards a clearer, more consistent, more trusted and easier-to-market brand system.",
                'outcomes' => [
                    'Brand Makeover Target',
                    'AI Brand Scan Summary',
                    'Brand Value Statement',
                    'Voice Guide and Story Bank',
                    'Visual Direction and Asset Plan',
                    'Trust Flow and Growth Map',
                    'AI Brand Makeover Blueprint',
                ],
                'source_folder_url' => 'https://unfairadvantage.my/ai-brand-makeover-101',
                'is_featured' => false,
                'is_published' => true,
                'sort_order' => 3,
            ],
        );

    }
}
