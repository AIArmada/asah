<?php

namespace Database\Seeders;

use AIArmada\Events\Contracts\EventLifecycleWorkflow;
use AIArmada\Events\Features\Catalog\Actions\CreateEventOccurrenceAction;
use AIArmada\Events\Features\Catalog\Actions\UpdateEventOccurrenceAction;
use AIArmada\Events\Features\Catalog\Models\Event;
use AIArmada\Events\Features\Catalog\Models\EventOccurrence;
use AIArmada\Events\Features\Commerce\Actions\EnsureTicketTypeForOccurrenceAction;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if ($adminPassword = env('ASAH_ADMIN_PASSWORD')) {
            $admin = User::query()->firstOrNew(['email' => 'admin@asah.test']);
            $admin->forceFill([
                'name' => 'Asah Admin',
                'password' => Hash::make($adminPassword),
                'is_admin' => true,
            ])->save();
        }

        $awakeningGallery = [
            ['path' => '/images/courses/ai-awakening/new-way-to-see.webp', 'alt' => 'A clearer way to see AI', 'caption' => 'From too many tools to a clearer way to see.'],
            ['path' => '/images/courses/ai-awakening/navigation-map.webp', 'alt' => 'The AI Navigation Map with seven keys', 'caption' => 'The seven keys: Model, Context, Prompt, Capability, Process, Judgment and Leverage.'],
            ['path' => '/images/courses/ai-awakening/outthink-outcreate-outlead.webp', 'alt' => 'Outthink, outcreate, outlead with AI', 'caption' => 'Use AI to think clearer, create faster and lead further.'],
            ['path' => '/images/courses/ai-awakening/direction-visual.webp', 'alt' => 'A visual direction for working with AI', 'caption' => 'A practical direction for turning AI understanding into a next move.'],
            ['path' => '/images/courses/ai-awakening/speaker.webp', 'alt' => 'Asah AI training facilitator', 'caption' => 'A practical session led by someone who works across AI, transformation and growth.'],
        ];

        $brandMakeoverCaptions = [
            1 => 'The promise: bring your brand in. Leave with a brand that has been made over.',
            2 => 'Not a normal branding class: practical, AI-powered and outcome-first.',
            3 => 'AI Brand Scan: identify gaps, inconsistencies and blind spots.',
            4 => 'AI as a brand partner: from research and ideas to decisions.',
            5 => 'AI resets the advantage for small and large brands.',
            6 => 'A universal starting point for new and established teams.',
            7 => 'Branding does not have to stay slow, heavy or expensive.',
            8 => 'Scan the brand from a little further away and see what is easy to miss.',
            9 => 'A clearer read on what customers actually see.',
            10 => 'Before and after: when a brand stops feeling ordinary.',
            11 => 'Bring the existing brand; the work starts from what is real.',
            12 => 'Not only for owners: a working system for the whole team.',
            13 => 'Business and product owners: make the brand easier to grow.',
            14 => 'Service businesses and personal experts: make invisible value clear.',
            15 => 'Creators and influencers: turn a point of view into a brand.',
            16 => 'Organisations need a shared brand language too.',
            17 => 'Every makeover starts with the same foundations.',
            18 => 'The full journey: scan, value, persona, look, story, trust and growth.',
            19 => 'Step 1 — AI Brand Scan.',
            20 => 'Brand value: what people are really buying.',
            21 => 'Brand persona: decide who the brand is.',
            22 => 'Brand voice: make the brand sound like itself.',
            23 => 'Brand look: create a recognisable visual direction.',
            24 => 'Brand assets: turn direction into usable material.',
            25 => 'Brand story: give people a reason to remember.',
            26 => 'Story to content: turn meaning into repeatable communication.',
            27 => 'Brand trust: build proof, consistency and confidence.',
            28 => 'Brand feel: make every touchpoint belong to the same world.',
            29 => 'Brand-to-growth: connect clarity to a business outcome.',
            30 => 'Different growth goals need different next moves.',
            31 => 'The system is repeatable — return to it as the brand evolves.',
            32 => 'More speed, breadth, depth and iteration with AI in the room.',
            33 => 'Shorten the distance between idea and usable brand material.',
            34 => 'Clarity compounds: a better brand makes decisions easier.',
            35 => 'When brand and growth finally point in the same direction.',
            36 => 'Original event artwork — preserved locally as a visual reference.',
            37 => 'The invitation to begin the makeover.',
        ];

        $brandMakeoverGallery = array_map(
            fn (int $number): array => [
                'path' => "/images/courses/ai-brand-makeover/{$number}.webp",
                'alt' => "AI Brand Makeover 101 visual {$number}",
                'caption' => $brandMakeoverCaptions[$number],
            ],
            range(1, 37),
        );

        $courses = [
            [
                'slug' => 'ai-data-masterclass',
                'title' => 'Data to Decisions with AI',
                'category' => 'AI + Data',
                'level' => 'beginner',
                'short_description' => 'Use AI and existing data to find opportunities, solve problems and make better business decisions.',
                'description' => "From Raw Data to Insight, Decisions & Useful Outcomes.\n\nA flagship, one-day foundation for people who want to understand how AI can help them trust, explore, communicate and act on data — without losing human judgment.\n\nNo coding prerequisite. Bring real questions, everyday business data and the ambition to make something better.",
                'modules' => [
                    ['title' => 'Understanding AI + Data Opportunities', 'description' => 'What counts as data, what AI can do, the intelligence ladder and a high-level view of how data can become many kinds of useful outcomes.'],
                    ['title' => 'Building Trusted, AI-Ready Data', 'description' => 'Profile, clean, structure, join, define semantics, check recency, provenance, permissions and verify transformations.'],
                    ['title' => 'Ask, Analyse & Discover', 'description' => 'Conversational analysis, comparisons, trends, segmentation, Pareto, root-cause hypotheses and anomaly investigation.'],
                    ['title' => 'Predict, Compare & Decide', 'description' => 'Forecasting, scoring, segmentation, what-if scenarios, recommendations, uncertainty and decision trade-offs.'],
                    ['title' => 'Documents, Text & Unstructured Data', 'description' => 'Reviews, surveys, PDFs, reports, invoices, feedback, extraction, classification, summarisation and knowledge search concepts.'],
                    ['title' => 'Communicate Data', 'description' => 'Charts, dashboards, executive summaries, reports, presentation storylines, infographics and selected multimedia examples.'],
                    ['title' => 'Build Useful Data Tools & Applications with AI', 'description' => 'Dashboards, calculators, search tools and simple web apps. Learn requirements and logic, not programming syntax.'],
                    ['title' => 'Connect, Automate, Verify & Act', 'description' => 'APIs, MCP/connectors, recurring workflows, agents, approvals, verification, accountable action and advanced possibilities.'],
                ],
                'outcomes' => [
                    'Identify opportunities, problems and priorities in existing business information',
                    'Use evidence to support better decisions across growth, cost, customers and operations',
                    'Turn AI-assisted analysis into practical next actions with human judgment',
                    'Apply the workflow repeatedly across reports, spreadsheets, documents and operational data',
                ],
                'duration_hours' => 8,
                'price_per_pax' => 997,
                'hero_image_url' => '/images/site/ai-data-masterclass-cinematic-hero.webp',
                'is_featured' => true,
                'is_published' => true,
                'sessions' => [
                    ['mode' => 'offline', 'starts_at' => now()->addDays(12)->setTime(9, 0), 'ends_at' => now()->addDays(12)->setTime(17, 30), 'location' => 'Menara MATRADE, Kuala Lumpur', 'meeting_url' => null, 'capacity' => 40],
                    ['mode' => 'online', 'starts_at' => now()->addDays(26)->setTime(9, 0), 'ends_at' => now()->addDays(26)->setTime(17, 30), 'location' => 'Online via Zoom', 'meeting_url' => 'https://zoom.us/j/555666777', 'capacity' => 60],
                ],
            ],
            [
                'slug' => 'ai-awakening',
                'title' => 'AI Awakening',
                'category' => 'AI Foundations',
                'level' => 'beginner',
                'short_description' => 'Think clearer, create faster and lead further with AI — before the gap becomes painful.',
                'description' => "A four-hour foundation for people who are tired of AI noise and ready for a clearer way to think, learn, create and move.\n\nLearn the AI Navigation Map™ — Model, Context, Prompt, Capability, Process, Judgment and Leverage — then use it to find one practical move for your work or life.\n\nNo technical background required. Come with a real question and leave with a better way to approach it.",
                'modules' => [
                    ['title' => 'Model', 'description' => 'Choose the right AI model for the job instead of treating every tool as the same.'],
                    ['title' => 'Context', 'description' => 'Provide the background, constraints and point of view that drive better answers.'],
                    ['title' => 'Prompt', 'description' => 'Ask with precision and guide AI with a clear purpose.'],
                    ['title' => 'Capability', 'description' => 'Recognise the unique strengths of AI and match them to useful work.'],
                    ['title' => 'Process', 'description' => 'Structure a workflow that makes good results repeatable instead of accidental.'],
                    ['title' => 'Judgment', 'description' => 'Apply human insight, check the result and make the call responsibly.'],
                    ['title' => 'Leverage', 'description' => 'Turn understanding into a move that multiplies your usefulness and impact.'],
                ],
                'outcomes' => [
                    'Cut through AI noise and see what matters',
                    'Think clearer with AI in unfamiliar situations',
                    'Create faster without starting from zero',
                    'Build one practical leverage move into your work or life',
                ],
                'gallery' => $awakeningGallery,
                'duration_hours' => 4,
                'price_per_pax' => 97,
                'hero_image_url' => '/images/courses/ai-awakening/new-way-to-see.webp',
                'is_featured' => true,
                'is_published' => true,
                'sessions' => [
                    ['mode' => 'online', 'starts_at' => now()->addDays(9)->setTime(9, 0), 'ends_at' => now()->addDays(9)->setTime(13, 0), 'location' => 'Online via Zoom', 'meeting_url' => 'https://zoom.us/j/111222333', 'capacity' => 50],
                    ['mode' => 'offline', 'starts_at' => now()->addDays(23)->setTime(9, 0), 'ends_at' => now()->addDays(23)->setTime(13, 0), 'location' => 'Bangsar, Kuala Lumpur', 'meeting_url' => null, 'capacity' => 24],
                ],
            ],
            [
                'slug' => 'ai-brand-makeover-101',
                'title' => 'AI Brand Makeover 101',
                'category' => 'AI for Branding',
                'level' => 'beginner',
                'short_description' => 'Bring your brand in. Leave with a clearer voice, sharper look and a path from story to growth.',
                'description' => "A practical, AI-powered brand makeover for people who know their brand can be better — but need a clearer way to see what is missing.\n\nWork from the inside out: scan the brand, define its value and personality, shape the voice and look, build useful assets, tell a story people remember, then connect the brand to a real growth goal.\n\nBring an existing brand, offer or point of view. This is not a theory class; every step is designed to produce something you can use.",
                'modules' => [
                    ['title' => 'AI Brand Scan', 'description' => 'Find gaps, inconsistencies and blind spots across the brand you already have.'],
                    ['title' => 'Brand Value', 'description' => 'Clarify what people are really buying and what makes the brand worth choosing.'],
                    ['title' => 'Brand Persona & Voice', 'description' => 'Define who the brand is, how it behaves and how it sounds when it speaks.'],
                    ['title' => 'Brand Look & Assets', 'description' => 'Create a recognisable visual direction and turn it into usable, repeatable assets.'],
                    ['title' => 'Brand Story', 'description' => 'Shape the purpose, origin and point of view into a story people understand and remember.'],
                    ['title' => 'Story to Content', 'description' => 'Translate the story into content pillars and directions you can keep using.'],
                    ['title' => 'Brand Trust & Feel', 'description' => 'Build consistency, proof and a coherent experience across every touchpoint.'],
                    ['title' => 'Brand-to-Growth', 'description' => 'Connect brand clarity to the growth goal that matters now — awareness, demand, sales or loyalty.'],
                    ['title' => 'The Repeatable Makeover System', 'description' => 'Use AI as a brand partner and revisit the system as the brand, market and ambition evolve.'],
                ],
                'outcomes' => [
                    'See what is making the brand feel ordinary or unclear',
                    'Define a more distinctive brand persona, voice and visual direction',
                    'Create a practical set of brand assets and content directions',
                    'Connect brand clarity to a realistic growth goal',
                ],
                'gallery' => $brandMakeoverGallery,
                'duration_hours' => 8,
                'price_per_pax' => 997,
                'hero_image_url' => '/images/courses/ai-brand-makeover/1.webp',
                'is_featured' => true,
                'is_published' => true,
                'sessions' => [
                    ['mode' => 'offline', 'starts_at' => now()->addDays(16)->setTime(9, 0), 'ends_at' => now()->addDays(16)->setTime(17, 30), 'location' => 'Damansara Heights, Kuala Lumpur', 'meeting_url' => null, 'capacity' => 20],
                    ['mode' => 'online', 'starts_at' => now()->addDays(30)->setTime(9, 0), 'ends_at' => now()->addDays(30)->setTime(17, 30), 'location' => 'Online via Zoom', 'meeting_url' => 'https://zoom.us/j/444555666', 'capacity' => 40],
                ],
            ],
            [
                'slug' => 'ai-untuk-profesional',
                'title' => 'AI for Professionals',
                'category' => 'AI for Work',
                'level' => 'beginner',
                'short_description' => 'Build a faster, clearer and more confident workflow with AI.',
                'description' => "Learn to use AI as a daily working partner — from writing clearer prompts to producing outputs you can use right away.\n\nThis practical, welcoming session is for professionals who want to start with the right foundation.",
                'duration_hours' => 3,
                'price_per_pax' => 590,
                'hero_image_url' => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1400&q=85',
                'is_featured' => true,
                'is_published' => true,
                'sessions' => [
                    ['mode' => 'online', 'starts_at' => now()->addDays(8)->setTime(9, 30), 'ends_at' => now()->addDays(8)->setTime(12, 30), 'location' => 'Online via Zoom', 'meeting_url' => 'https://zoom.us/j/123456789', 'capacity' => 30],
                    ['mode' => 'offline', 'starts_at' => now()->addDays(18)->setTime(9, 30), 'ends_at' => now()->addDays(18)->setTime(12, 30), 'location' => 'Bangsar, Kuala Lumpur', 'meeting_url' => null, 'capacity' => 18],
                ],
            ],
            [
                'slug' => 'prompting-yang-menjadi',
                'title' => 'Prompting That Works',
                'category' => 'Productivity',
                'level' => 'beginner',
                'short_description' => 'Turn everyday questions into AI instructions that produce more useful answers.',
                'description' => "A good prompt is not about writing the longest sentence — it is about giving the right context.\n\nBuild prompts for real work such as research, email, summaries, ideas and document reviews.",
                'duration_hours' => 2,
                'price_per_pax' => 390,
                'hero_image_url' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1400&q=85',
                'is_featured' => true,
                'is_published' => true,
                'sessions' => [
                    ['mode' => 'online', 'starts_at' => now()->addDays(11)->setTime(14, 0), 'ends_at' => now()->addDays(11)->setTime(16, 0), 'location' => 'Online via Zoom', 'meeting_url' => 'https://zoom.us/j/987654321', 'capacity' => 40],
                ],
            ],
            [
                'slug' => 'automasi-operasi-dengan-ai',
                'title' => 'AI Operations Automation',
                'category' => 'Automation',
                'level' => 'intermediate',
                'short_description' => 'Find repetitive work to automate and design a lighter way of working.',
                'description' => "Bring one real workflow and we will break it down together. Leave with a clear automation map and realistic next steps.\n\nDesigned for operations teams, administrators and business owners.",
                'duration_hours' => 4,
                'price_per_pax' => 790,
                'hero_image_url' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1400&q=85',
                'is_featured' => true,
                'is_published' => true,
                'sessions' => [
                    ['mode' => 'offline', 'starts_at' => now()->addDays(15)->setTime(9, 0), 'ends_at' => now()->addDays(15)->setTime(13, 0), 'location' => 'Damansara Heights, Kuala Lumpur', 'meeting_url' => null, 'capacity' => 20],
                    ['mode' => 'online', 'starts_at' => now()->addDays(29)->setTime(9, 0), 'ends_at' => now()->addDays(29)->setTime(13, 0), 'location' => 'Online via Zoom', 'meeting_url' => 'https://zoom.us/j/222333444', 'capacity' => 30],
                ],
            ],
            [
                'slug' => 'ai-untuk-pemimpin-team',
                'title' => 'AI for Team Leaders',
                'category' => 'Leadership',
                'level' => 'intermediate',
                'short_description' => 'Help your team move faster with clear and responsible AI principles.',
                'description' => 'Build a workplace culture ready for AI. Explore team use cases, guardrails, output quality and ways to measure impact without adding complexity.',
                'duration_hours' => 3,
                'price_per_pax' => 690,
                'hero_image_url' => 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1400&q=85',
                'is_featured' => false,
                'is_published' => true,
                'sessions' => [
                    ['mode' => 'offline', 'starts_at' => now()->addDays(22)->setTime(10, 0), 'ends_at' => now()->addDays(22)->setTime(13, 0), 'location' => 'Petaling Jaya', 'meeting_url' => null, 'capacity' => 16],
                ],
            ],
        ];

        foreach ($courses as $courseData) {
            DB::transaction(function () use ($courseData): void {
                $sessions = $courseData['sessions'];
                unset($courseData['sessions']);

                $priceCents = isset($courseData['price_per_pax']) ? (int) round($courseData['price_per_pax'] * 100) : null;

                $event = Event::query()->firstOrNew(['slug' => $courseData['slug']]);
                $publish = ! $event->exists && ($courseData['is_published'] ?? false);

                $event->fill([
                    'title' => $courseData['title'],
                    'summary' => $courseData['short_description'],
                    'description' => $courseData['description'],
                    'type' => 'course',
                    'visibility' => 'public',
                    'timezone' => 'Asia/Kuala_Lumpur',
                    'pricing_mode' => 'paid',
                    'registration_mode' => 'required',
                    'metadata' => [
                        'category' => $courseData['category'] ?? null,
                        'level' => $courseData['level'] ?? 'beginner',
                        'duration_hours' => $courseData['duration_hours'] ?? null,
                        'price_cents' => $priceCents,
                        'hero_image_url' => $courseData['hero_image_url'] ?? null,
                        'is_featured' => (bool) ($courseData['is_featured'] ?? false),
                        'modules' => $courseData['modules'] ?? [],
                        'outcomes' => $courseData['outcomes'] ?? [],
                        'gallery' => $courseData['gallery'] ?? [],
                    ],
                ]);

                if (! $event->exists) {
                    $event->status = $publish ? 'scheduled' : 'draft';
                }

                $event->save();

                foreach ($sessions as $index => $session) {
                    $seedKey = $courseData['slug'].'-'.$index;

                    $attributes = [
                        'title' => $courseData['title'].' — '.$session['starts_at']->format('d M Y'),
                        'slug' => $seedKey,
                        'status' => 'scheduled',
                        'visibility' => 'public',
                        'capacity' => $session['capacity'] ?? 20,
                        'starts_at' => $session['starts_at'],
                        'ends_at' => $session['ends_at'] ?? null,
                        'timezone' => 'Asia/Kuala_Lumpur',
                        'pricing_mode' => 'paid',
                        'registration_mode' => 'required',
                        'metadata' => [
                            'seed_key' => $seedKey,
                            'mode' => $session['mode'] ?? 'online',
                            'location' => $session['location'] ?? null,
                            'meeting_url' => $session['meeting_url'] ?? null,
                        ],
                    ];

                    $existing = EventOccurrence::query()
                        ->where('event_id', $event->getKey())
                        ->where('metadata->seed_key', $seedKey)
                        ->first();

                    if ($existing instanceof EventOccurrence) {
                        unset($attributes['status']);
                        $occurrence = app(UpdateEventOccurrenceAction::class)->handle($existing, $attributes)['occurrence'];
                    } else {
                        $occurrence = app(CreateEventOccurrenceAction::class)->handle($event, $attributes);
                    }

                    if ($priceCents !== null) {
                        app(EnsureTicketTypeForOccurrenceAction::class)->handle(
                            'occurrence',
                            (string) $occurrence->getKey(),
                            [
                                'name' => $courseData['title'].' — Standard',
                                'price' => $priceCents,
                                'currency' => 'MYR',
                                'quota' => $session['capacity'] ?? 20,
                                'max_quantity' => $session['capacity'] ?? 20,
                            ],
                        );
                    }
                }

                if ($publish) {
                    app(EventLifecycleWorkflow::class)->publish((string) $event->getKey());
                }
            });
        }

        $this->call(TrainingEventSeeder::class);
    }
}
