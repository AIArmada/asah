@php
    $isMasterclass = $course->slug === 'ai-data-masterclass';
    $isAwakening = $course->slug === 'ai-awakening';
    $isBrandMakeover = $course->slug === 'ai-brand-makeover-101';
    $curriculumHeading = $isMasterclass
        ? 'From data to decisions.'
        : ($isAwakening ? 'Seven keys to a clearer way forward.' : 'Make the brand clearer from the inside out.');
    $curriculumCopy = $isMasterclass
        ? 'A practical path from understanding the opportunity to making something useful with it.'
        : ($isAwakening
            ? 'A simple map for moving through AI with more clarity, judgment and intent.'
            : 'A practical makeover journey that turns brand uncertainty into a system you can use.');
    $audienceTitle = $isMasterclass
        ? "One foundation.<br><em>Many starting points.</em>"
        : ($isAwakening ? "One map.<br><em>Many starting points.</em>" : "One brand.<br><em>Many ways to grow.</em>");
    $audienceCopy = $isMasterclass
        ? 'You do not need to arrive as a data person. Arrive with a real question, an everyday workflow or a stubborn problem you want to make lighter.'
        : ($isAwakening
            ? 'You do not need to arrive as an AI person. Arrive with a real question, a work problem or the feeling that there must be a better way.'
            : 'You do not need a perfect brand before you begin. Bring the brand, offer or point of view you have now — we will make it clearer together.');
    $audienceItems = $isAwakening
        ? [
            ['01', 'Working professionals', 'Move from slow, blank-page work to clearer, faster progress.'],
            ['02', 'Business owners', 'See where AI can help you move before competitors do.'],
            ['03', 'Students', 'Build capability that complements your qualification.'],
            ['04', 'Life organisers', 'Use AI to learn, plan and make everyday decisions lighter.'],
            ['05', 'Career restarters', 'Prepare, practise, create and rebuild momentum.'],
            ['06', 'Curious beginners', 'Start with a way of thinking, not a pile of tools.'],
        ]
        : ($isBrandMakeover
            ? [
                ['01', 'Business & product owners', 'Make the value of what you sell easier to see and choose.'],
                ['02', 'Service & personal experts', 'Turn expertise into a brand people can understand and remember.'],
                ['03', 'Creators & influencers', 'Shape a point of view into a recognisable personal brand.'],
                ['04', 'Brand & marketing teams', 'Build a shared system for voice, look, story and content.'],
                ['05', 'Organisations', 'Give every touchpoint a clearer, more coherent direction.'],
                ['06', 'New & established brands', 'Find the next improvement without starting from zero.'],
            ]
            : [
                ['01', 'Managers & leaders', 'Make decisions with more evidence and less fog.'],
                ['02', 'Knowledge workers', 'Turn files, reports and recurring work into useful momentum.'],
                ['03', 'SMEs & entrepreneurs', 'Find value in the data your business already creates.'],
                ['04', 'Public-sector teams', 'Work with evidence responsibly, clearly and at scale.'],
                ['05', 'Operations & industry', 'See patterns, bottlenecks, risk and possible next moves.'],
                ['06', 'AI beginners', 'Build confidence without needing a coding background.'],
            ]);
    $faqItems = $isAwakening
        ? [
            ['Do I need technical or AI experience?', 'No. The session starts from first principles and focuses on judgment, context and practical use — not technical jargon.'],
            ['Is this just a prompt-writing class?', 'No. Prompting is one key in a larger map. You will also learn how to choose a model, provide context, structure a process and check the output.'],
            ['What should I bring?', 'Bring one real question, recurring task or decision you want to approach differently. Sensitive information can be replaced with a safe example.'],
            ['What will I leave with?', 'A clearer mental model of AI, a practical next move and a way to keep building capability after the session.'],
        ]
        : ($isBrandMakeover
            ? [
                ['Do I need an existing brand?', 'Bring whatever you have: a business, product, service, personal brand or even an early point of view. The scan starts from reality, not a blank canvas.'],
                ['Is this a theory-heavy branding class?', 'No. The work is practical and AI-assisted. Each step is designed to produce a clearer decision, direction or asset.'],
                ['What should I bring?', 'Bring your current brand materials, offer, website or social presence, plus the honest questions you have about what is not working yet.'],
                ['Will this work for a team?', 'Yes. A shared brand language is often more valuable than another isolated idea. Teams can use the outputs as a common reference for future work.'],
            ]
            : [
                ['Do I need coding or data skills?', 'No. The class is designed for a mixed audience. Where building is involved, the focus is on requirements, logic and verification — not memorising programming syntax.'],
                ['What should I bring?', 'Bring real questions, everyday business data and the ambition to make something better. Sensitive information can be replaced with a safe sample.'],
                ['Is this only about ChatGPT?', 'No. The class focuses on transferable ways of thinking with AI and data — from asking better questions to building useful workflows and checking the result.'],
                ['What can come after this masterclass?', 'Use the foundation to choose a deeper next step: communication, forecasting, dashboards, automation, knowledge systems or governance.'],
            ]);
@endphp

<div>
    <section class="detail-hero">
        <div class="container-shell detail-hero__grid" data-reveal>
            <div class="detail-hero__image">
                <img src="{{ $course->hero_image_url }}" alt="{{ $course->title }}" data-parallax="0.1">
            </div>
            <div>
                <a href="{{ route('courses.index') }}" wire:navigate class="detail-hero__back">← All AI training</a>
                <span class="detail-hero__category">{{ $course->category }}</span>
                <h1>{{ $course->title }}</h1>
                <p class="detail-hero__description">{{ $course->short_description }}</p>
                <div class="detail-hero__chips">
                    <span>{{ $course->duration_label }}</span>
                    <span>{{ $course->level === 'beginner' ? 'Beginner friendly' : 'Intermediate' }}</span>
                    <span>{{ $course->price_label }}{{ $course->price_per_pax === null ? '' : ' / person' }}</span>
                </div>
                <div class="detail-hero__actions">
                    @if ($sessions->isNotEmpty())
                        <a href="#sessions" class="button-lime">Choose your session <span aria-hidden="true">↘</span></a>
                    @else
                        <a href="mailto:{{ config('services.asah.contact_email') }}?subject={{ rawurlencode($course->title.' interest') }}" class="button-lime">Register your interest <span aria-hidden="true">↗</span></a>
                    @endif
                    <a href="#curriculum" class="button-ghost">See the learning journey <span aria-hidden="true">↓</span></a>
                </div>
                <div class="mt-10 max-w-[580px] border-t border-[#14243e]/15 pt-7">
                    <p class="eyebrow text-[#2c5be7]">What you will make</p>
                    <div class="mt-4 whitespace-pre-line text-sm leading-7 text-[#536780]">{{ $course->description }}</div>
                </div>
            </div>
        </div>
    </section>

    @if ($isMasterclass)
        <section class="masterclass-approach-section">
            <div class="container-shell masterclass-approach-grid" data-reveal>
                <div>
                    <p class="eyebrow text-[#d76542]">The approach</p>
                    <h2 class="section-heading mt-4">Teach what people can use <em>now.</em></h2>
                    <p class="masterclass-approach-copy">Then show how far those foundations can go. This is a practical common language for people who work with information — not a tour of shiny tools.</p>
                    <p class="masterclass-approach-copy">We start with high-value, widely applicable workflows. Advanced possibilities are included for perspective; specialist depth comes later, when a real use case justifies it.</p>
                </div>

                <div class="masterclass-capability-list">
                    <p class="eyebrow text-[#d76542]">Participants become capable of</p>
                    @foreach ([
                        'Clean, structure and verify data before trusting AI output.',
                        'Ask better analytical questions and investigate patterns.',
                        'Work with spreadsheets, reports, PDFs, reviews and text.',
                        'Create charts, dashboards, reports and presentations.',
                        'Use forecasting, scenarios and recommendations responsibly.',
                        'Build useful data tools with AI-assisted coding capability.',
                        'Connect recurring work to automation, agents and approvals.',
                    ] as $capability)
                        <div class="masterclass-capability"><span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><p>{{ $capability }}</p></div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="masterclass-horizon-section">
            <div class="container-shell" data-reveal>
                <div class="masterclass-horizon-intro">
                    <div>
                        <p class="eyebrow text-[#e1f16b]">The intelligence ladder</p>
                        <h2 class="masterclass-horizon-title mt-4">Trust it. Understand it. <em>Make it useful.</em></h2>
                    </div>
                    <p>Every module moves one step closer to useful action — while keeping judgment, verification and human responsibility in the room.</p>
                </div>

                <div class="masterclass-ladder">
                    @foreach ([
                        ['Trust', 'Clean · define · verify'],
                        ['Understand', 'Analyse · discover · predict'],
                        ['Use', 'Report · present · decide'],
                        ['Build', 'Tools · dashboards · apps'],
                        ['Act', 'Connect · automate · govern'],
                    ] as $step)
                        <div class="masterclass-ladder__step"><span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><strong>{{ $step[0] }}</strong><small>{{ $step[1] }}</small></div>
                    @endforeach
                </div>

                <div class="masterclass-possibilities">
                    <div>
                        <p class="eyebrow text-[#e1f16b]">A wider horizon</p>
                        <h3>See what the foundations can unlock next.</h3>
                    </div>
                    <div class="masterclass-possibilities__tags">
                        @foreach (['Games', 'Advanced simulation', '3D & time-based visualisation', 'Digital twins', 'VR / AR', 'Advanced multimedia', 'Autonomous systems'] as $possibility)
                            <span>{{ $possibility }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if ($isAwakening)
        <section class="awakening-lens-section">
            <div class="container-shell awakening-lens-grid" data-reveal>
                <div>
                    <p class="eyebrow text-[#d76542]">The awakening</p>
                    <h2 class="section-heading mt-4">You do not need more AI tips.<br><em>You need a new way to see.</em></h2>
                    <p class="awakening-lens-copy">The first shift is not learning one more tool. It is understanding how to move through the noise: what to ask, what to provide, what to trust and where your own judgment matters most.</p>
                    <div class="awakening-lens-points">
                        @foreach (['Cut through the noise', 'Think with more clarity', 'Create without starting from zero', 'Build your first leverage move'] as $point)
                            <div><span>↗</span><strong>{{ $point }}</strong></div>
                        @endforeach
                    </div>
                </div>
                <figure class="awakening-map-card">
                    <img src="{{ asset('images/courses/ai-awakening/navigation-map.webp') }}" alt="The AI Navigation Map with seven keys">
                    <figcaption><span>The AI Navigation Map™</span><strong>Navigate AI with clarity. Decide with confidence.</strong></figcaption>
                </figure>
            </div>
        </section>
    @endif

    @if ($isBrandMakeover)
        <section class="brand-makeover-section">
            <div class="container-shell brand-makeover-grid" data-reveal>
                <figure class="brand-makeover-feature">
                    <img src="{{ asset('images/courses/ai-brand-makeover/18.webp') }}" alt="The seven-step AI Brand Makeover journey">
                    <figcaption><span>Inside-out makeover</span><strong>Seven moves.<br>One working brand.</strong></figcaption>
                </figure>
                <div>
                    <p class="eyebrow text-[#e1f16b]">The makeover journey</p>
                    <h2 class="brand-makeover-title mt-4">Make the brand clearer <em>before making more noise.</em></h2>
                    <p class="brand-makeover-copy">AI is not here to replace the point of view behind your brand. It helps you see the gaps, find the language, test the direction and make the next asset with far less friction.</p>
                    <div class="brand-makeover-steps">
                        @foreach (['Scan the brand', 'Clarify the value', 'Shape persona & voice', 'Build look & assets', 'Tell the story', 'Earn trust & feel', 'Connect to growth'] as $step)
                            <div><span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><strong>{{ $step }}</strong></div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if ($course->modules || $course->outcomes)
        <section id="curriculum" class="course-curriculum-section">
            <div class="container-shell course-curriculum-grid" data-reveal>
                <div>
                    <p class="eyebrow text-[#d76542]">What you will work through</p>
                    <h2 class="section-heading mt-4">{!! $curriculumHeading !!}</h2>
                    <p class="course-curriculum-copy">{{ $curriculumCopy }}</p>
                </div>
                <div class="course-module-list">
                    @foreach ($course->modules ?? [] as $module)
                        <article class="course-module">
                            <span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <div>
                                <h3>{{ $module['title'] }}</h3>
                                <p>{{ $module['description'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            @if ($course->outcomes)
                <div class="container-shell course-outcomes" data-reveal>
                    <p class="eyebrow text-[#d76542]">Participants leave able to</p>
                    <ul>
                        @foreach ($course->outcomes as $outcome)
                            <li><span aria-hidden="true">↗</span>{{ is_array($outcome) ? ($outcome['outcome'] ?? '') : $outcome }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </section>
    @endif

    @if ($course->gallery)
        <section id="visual-playbook" class="course-visuals-section {{ $isBrandMakeover ? 'course-visuals-section--makeover' : '' }}">
            <div class="container-shell" data-reveal>
                <div class="course-visuals-intro">
                    <div>
                        <p class="eyebrow {{ $isBrandMakeover ? 'text-[#e1f16b]' : 'text-[#d76542]' }}">{{ $isBrandMakeover ? 'The visual playbook' : 'A picture of the shift' }}</p>
                        <h2 class="section-heading mt-4">{{ $isBrandMakeover ? 'See the makeover take shape.' : 'A clearer map makes the next move easier.' }}</h2>
                    </div>
                    <p>{{ $isBrandMakeover ? 'The original visual sequence has been brought into Asah and stored locally, so the course story stays with the experience — not a remote page.' : 'A few of the ideas and images that frame the AI Awakening journey.' }}</p>
                </div>
                <div class="course-visuals-grid {{ $isBrandMakeover ? 'course-visuals-grid--dense' : '' }}">
                    @foreach ($course->gallery as $index => $visual)
                        <figure class="course-visual-card {{ $isBrandMakeover && in_array($index, [0, 17, 35], true) ? 'course-visual-card--feature' : '' }}">
                            <img src="{{ asset(ltrim($visual['path'], '/')) }}" alt="{{ $visual['alt'] ?? $course->title }}" loading="{{ $index > 1 ? 'lazy' : 'eager' }}">
                            <figcaption><span>{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span><p>{{ $visual['caption'] ?? '' }}</p></figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($isMasterclass || $isAwakening || $isBrandMakeover)
        <section class="masterclass-fit-section">
            <div class="container-shell masterclass-fit-grid" data-reveal>
                <div>
                    <p class="eyebrow text-[#d76542]">Who this is for</p>
                    <h2 class="section-heading mt-4">{!! $audienceTitle !!}</h2>
                    <p class="masterclass-fit-copy">{{ $audienceCopy }}</p>
                </div>
                <div class="masterclass-audience-grid">
                    @foreach ($audienceItems as $audience)
                        <article class="masterclass-audience-card"><span>{{ $audience[0] }}</span><h3>{{ $audience[1] }}</h3><p>{{ $audience[2] }}</p></article>
                    @endforeach
                </div>
            </div>
            <div class="container-shell masterclass-bring" data-reveal><span>Bring your real questions.</span><strong>Leave with a better next move.</strong><span>That is where the day becomes useful.</span></div>
        </section>
    @endif

    <section id="sessions" class="session-section">
        <div class="container-shell session-grid" data-reveal>
            <div class="session-copy">
                <p class="eyebrow text-[#d76542]">Choose your session</p>
                <h2 class="section-heading mt-4">Choose the time that <em>fits.</em></h2>
                <p><strong>A course</strong> is the topic. <strong>A session</strong> is the date, time and format you choose for this AI training. All prices are per person.</p>
            </div>
            <div class="session-list">
                @forelse ($sessions as $session)
                    <button type="button" wire:click="selectSession('{{ $session->getKey() }}')" class="session-option {{ $selectedSessionId === $session->getKey() ? 'is-selected' : '' }}">
                        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-start gap-4">
                                <div class="session-option__date">{{ $session->starts_at->format('d') }}<small>{{ $session->starts_at->format('M') }}</small></div>
                                <div>
                                    <div class="session-option__title"><h3>{{ $session->starts_at->format('l, d M Y') }}</h3><span>{{ \App\Support\OccurrenceBooking::modeLabel($session) }}</span></div>
                                    <p class="session-option__meta">{{ $session->starts_at->format('g:i A') }} – {{ $session->ends_at?->format('g:i A') }} · {{ \App\Support\OccurrenceBooking::location($session) }}</p>
                                </div>
                            </div>
                            <div class="session-option__action sm:text-right">{{ $selectedSessionId === $session->getKey() ? 'Selected ✓' : 'Choose session →' }}<span class="mt-2 block text-[9px] text-[#777a70]">{{ \App\Support\OccurrenceBooking::remainingSlots($session) }} spots left</span></div>
                        </div>
                    </button>
                @empty
                    <div class="empty-state">
                        <p class="font-bold text-[#151714]">The next public session is being prepared.</p>
                        <p class="mt-2">Bring this training to your team now by emailing <a href="mailto:{{ config('services.asah.contact_email') }}" class="font-bold text-[#d76542]">{{ config('services.asah.contact_email') }}</a>.</p>
                    </div>
                @endforelse

                @if ($sessions->isNotEmpty())
                    <div class="mt-6 flex flex-col items-start justify-between gap-5 bg-[#151714] p-5 text-white sm:flex-row sm:items-center sm:p-6">
                        <div><p class="font-bold">Ready to begin?</p><p class="mt-1 text-xs text-white/50">Your place is confirmed after checkout.</p></div>
                        <flux:button wire:click="continueToCheckout" variant="primary" icon-trailing="arrow-right" class="bg-[#e1f16b]! text-[#151714]! hover:bg-white!">Confirm your place</flux:button>
                    </div>
                @endif
            </div>
        </div>
    </section>

    @if ($isMasterclass || $isAwakening || $isBrandMakeover)
        <section class="masterclass-faq-section">
            <div class="container-shell masterclass-faq-grid" data-reveal>
                <div>
                    <p class="eyebrow text-[#d76542]">Before you begin</p>
                    <h2 class="section-heading mt-4">No perfect plan<br><em>required.</em></h2>
                    <p class="masterclass-fit-copy">{{ $isBrandMakeover ? 'The point is not to leave with a prettier moodboard. The point is to leave with a clearer brand and a direction you can keep using.' : ($isAwakening ? 'The point is not to leave knowing every tool. The point is to leave with a clearer way to think and one useful move to make next.' : 'The point is not to leave knowing every tool. The point is to leave knowing what is possible, what is useful and what to do next.') }}</p>
                </div>
                <div class="masterclass-faq-list">
                    @foreach ($faqItems as $faq)
                        <details {{ $loop->first ? 'open' : '' }}><summary>{{ $faq[0] }}</summary><p>{{ $faq[1] }}</p></details>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</div>
