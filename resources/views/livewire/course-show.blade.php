@php
    $isMasterclass = $course->slug === 'ai-data-masterclass';
    $isAwakening = $course->slug === 'ai-awakening';
    $isBrandMakeover = $course->slug === 'ai-brand-makeover-101';
    $defaultCourseHero = asset('images/generated/asah-catalog-hero-v1.webp');
    $heroImage = match ($course->slug) {
        'ai-data-masterclass' => asset('images/generated/asah-ai-data-hero-v3.webp'),
        'ai-awakening' => asset('images/generated/asah-ai-awakening-hero-v3.webp'),
        'ai-brand-makeover-101' => asset('images/generated/asah-brand-makeover-hero-v3.webp'),
        'ai-untuk-profesional' => asset('images/generated/asah-ai-professionals-card-v1.webp'),
        'ai-untuk-pemimpin-team' => asset('images/generated/asah-team-leaders-card-v1.webp'),
        'automasi-operasi-dengan-ai' => asset('images/generated/asah-operations-automation-card-v1.webp'),
        'prompting-yang-menjadi' => asset('images/generated/asah-prompting-that-works-card-v1.webp'),
        default => $defaultCourseHero,
    };
    $heroTitle = $isMasterclass
        ? ['You already have the data.', 'Learn how to get more out of it.']
        : ($isAwakening
            ? ['Understand AI.', 'Use it with intention.']
            : ($isBrandMakeover
                ? ['Make your brand clearer.', 'Create with more confidence.']
                : [$course->title, 'Make the next move.']));
    $heroLead = $isMasterclass
        ? 'A hands-on, practical masterclass for people who want to work smarter with data and AI — no coding required. Real tools. Real use cases. Real impact.'
        : ($isAwakening
            ? 'A practical foundation for people who want to understand what AI can really do, where it fits into their work and how to start using it confidently.'
            : ($isBrandMakeover
                ? 'Use AI to find the sharper idea, stronger story and more coherent brand that has been waiting inside your business.'
                : $course->short_description));
    $heroReassurance = $isMasterclass
        ? 'You do not need to be a data expert. You need a real question, a willingness to explore and a better way to turn information into action.'
        : 'Practical, guided learning that meets you where you are and gives you something useful to take back to work.';
    $outcomeCards = [
        ['icon' => '▥', 'title' => 'Work with data confidently', 'copy' => 'Clean, analyse and visualise data — even if you are not a data expert.'],
        ['icon' => '✦', 'title' => 'Use AI to find real insights', 'copy' => 'Turn data into meaningful insights with AI tools and prompts.'],
        ['icon' => '◎', 'title' => 'Make better decisions', 'copy' => 'Use data and AI to solve real business challenges.'],
        ['icon' => '▤', 'title' => 'Create real outputs', 'copy' => 'Build dashboards, reports, summaries and recommendations you can use.'],
        ['icon' => '♧', 'title' => 'Drive impact in your organisation', 'copy' => 'Improve processes, save time and create value with what you learn.'],
    ];
    $audienceItems = $isMasterclass
        ? [
            ['01', 'Managers & team leaders', 'Make better, faster decisions with data.'],
            ['02', 'Knowledge workers', 'Work smarter and be more productive.'],
            ['03', 'SMEs & business owners', 'Find new opportunities with data and AI.'],
            ['04', 'Public-sector teams', 'Improve services and outcomes.'],
            ['05', 'Operations teams', 'Solve real operational challenges.'],
            ['06', 'Beginners welcome', 'No coding required. Just curiosity.'],
        ]
        : ($isAwakening
            ? [
                ['01', 'Working professionals', 'Move from slow, blank-page work to clearer progress.'],
                ['02', 'Business owners', 'See where AI can help you move sooner.'],
                ['03', 'Students', 'Build capability that complements your qualification.'],
                ['04', 'Career restarters', 'Prepare, practise and rebuild momentum.'],
                ['05', 'Team leads', 'Give people a shared language for using AI.'],
                ['06', 'Curious beginners', 'Start with a way of thinking, not a pile of tools.'],
            ]
            : [
                ['01', 'Business & product owners', 'Make the value of what you sell easier to see.'],
                ['02', 'Service & personal experts', 'Turn expertise into a brand people remember.'],
                ['03', 'Creators & influencers', 'Shape a point of view into a recognisable brand.'],
                ['04', 'Brand & marketing teams', 'Build a shared system for voice and story.'],
                ['05', 'Organisations', 'Give every touchpoint a coherent direction.'],
                ['06', 'New & established brands', 'Find the next improvement without starting over.'],
            ]);
    $faqItems = $isMasterclass
        ? [
            ['Do I need to know how to code?', 'No. This masterclass is designed for non-technical professionals. We use user-friendly tools and simple language so you can focus on insights and impact.'],
            ['Is this only about ChatGPT?', 'No. You will learn a transferable way to work with data, choose AI tools, verify outputs and make responsible decisions.'],
            ['What happens after the masterclass?', 'You leave with a stronger foundation, a completed mini-project and a clearer next step for your work or team.'],
        ]
        : ($isAwakening
            ? [
                ['Do I need technical or AI experience?', 'No. The session starts from first principles and focuses on judgment, context and practical use.'],
                ['Is this only about ChatGPT?', 'No. You will learn a transferable way to choose, prompt, verify and use AI responsibly.'],
                ['What should I bring?', 'Bring one real question, recurring task or decision you want to approach differently.'],
            ]
            : [
                ['Do I need an existing brand?', 'Bring whatever you have: a business, product, service, personal brand or early point of view.'],
                ['Is this a theory-heavy class?', 'No. Each step is practical and designed to produce a clearer decision, direction or asset.'],
                ['Will this work for a team?', 'Yes. A shared language is often more valuable than another isolated idea.'],
            ]);
    $curriculumHeading = $isMasterclass
        ? 'A practical, hands-on learning journey.'
        : ($isAwakening ? 'Seven keys to a clearer way forward.' : ($isBrandMakeover ? 'Make the brand clearer from the inside out.' : 'A learning journey built around your work.'));
    $curriculumCopy = $isMasterclass
        ? 'Eight focused modules. Real tools. Real outcomes. Walk away knowing how to move from raw information to a useful decision.'
        : ($isAwakening ? 'A simple map for moving through AI with more clarity, judgment and intent.' : ($isBrandMakeover ? 'A practical makeover journey that turns brand uncertainty into a system you can use.' : 'A guided, practical journey from understanding to action.'));
@endphp

<div class="course-page">
    <section class="detail-hero detail-hero--immersive">
        <div class="detail-hero__backdrop" aria-hidden="true"><img src="{{ $heroImage }}" alt=""><span></span></div>
        <div class="container-shell detail-hero__inner" data-reveal>
            <a href="{{ route('courses.index') }}" wire:navigate class="detail-hero__back">← All AI training</a>
            <div class="detail-hero__copy">
                <p class="eyebrow eyebrow--lime">{{ $isMasterclass ? 'AI + Data Masterclass' : ($course->category ?: 'AI Training') }}</p>
                <h1>{{ $heroTitle[0] }}<br><em>{{ $heroTitle[1] }}</em></h1>
                <p class="detail-hero__description">{{ $heroLead }}</p>
                <p class="detail-hero__reassurance">{{ $heroReassurance }}</p>
                <div class="detail-hero__actions">
                    @if ($sessions->isNotEmpty())
                        <a href="#sessions" class="btn--lime">Choose Your Session <span aria-hidden="true">→</span></a>
                    @else
                        <a href="mailto:{{ config('services.asah.contact_email') }}?subject={{ rawurlencode($course->title.' interest') }}" class="btn--lime">Register Your Interest <span aria-hidden="true">→</span></a>
                    @endif
                    <a href="#curriculum" class="btn--outline">Get the learning outline <span aria-hidden="true">↓</span></a>
                </div>
                <div class="detail-hero__features"><span><strong>Hands-on</strong>Practical exercises</span><span><strong>Real-world</strong>From day one</span><span><strong>Certificate</strong>Of completion</span></div>
            </div>
            <aside class="detail-hero__price-card"><span>From</span><strong>{{ $course->price_label }}</strong><small>per participant</small><div class="detail-hero__price-meta"><span>{{ $course->duration_label ?: 'Practical session' }}</span><span>{{ $course->level === 'beginner' ? 'Beginner friendly' : 'Intermediate' }}</span></div></aside>
        </div>
    </section>

    @if ($isMasterclass)
        <section class="detail-outcome-section reference-light-section">
            <div class="container-shell">
                <div class="detail-section-heading" data-reveal><div><p class="eyebrow eyebrow--orange">What you’ll be able to do</p><h2 class="section-heading mt-4">From data to <em>real decisions.</em></h2></div><p>Walk away with practical skills you can apply immediately — at work, in your team and in your everyday decisions.</p></div>
                <div class="detail-outcome-grid" data-reveal data-reveal-delay="80">@foreach ($outcomeCards as $card)<article class="detail-outcome-card"><span class="detail-outcome-card__icon" aria-hidden="true">{{ $card['icon'] }}</span><h3>{{ $card['title'] }}</h3><p>{{ $card['copy'] }}</p></article>@endforeach</div>
            </div>
        </section>
        <section class="detail-statement-band"><div class="detail-statement-band__image" aria-hidden="true"></div><div class="container-shell detail-statement-band__inner" data-reveal><div><p class="eyebrow eyebrow--lime">A more useful relationship with AI</p><h2>Trust it.<br>Understand it.<br><em>Make it useful.</em></h2><p>AI gives you power. Your judgment gives it purpose. Learn to combine both — for bigger impact.</p></div><div class="detail-statement-band__side">REAL DATA.<br>REAL SKILLS.<br>REAL PEOPLE.<br><strong>A BRIGHTER TOMORROW.</strong></div></div></section>
    @elseif ($isAwakening)
        <section class="detail-story-section reference-light-section"><div class="container-shell detail-story-grid" data-reveal><div class="detail-story-art"><img src="{{ asset('images/courses/ai-awakening/navigation-map.webp') }}" alt="The AI Navigation Map with seven keys" loading="lazy"></div><div><p class="eyebrow eyebrow--orange">The awakening · The AI Navigation Map™</p><h2 class="section-heading mt-4">You do not need more AI tips.<br><em>You need a new way to see.</em></h2><p class="section-copy mt-5">The first shift is not learning one more tool. It is understanding how to move through the noise: what to ask, what to provide, what to trust and where your own judgment matters most.</p><ul class="detail-bullet-list mt-6"><li>Cut through the noise.</li><li>Think with more clarity.</li><li>Create without starting from zero.</li><li>Build your first leverage move.</li></ul></div></div></section>
    @elseif ($isBrandMakeover)
        <section class="detail-story-section detail-story-section--dark"><div class="container-shell detail-story-grid" data-reveal><div class="detail-story-art"><img src="{{ asset('images/courses/ai-brand-makeover/18.webp') }}" alt="The AI Brand Makeover journey" loading="lazy"></div><div><p class="eyebrow eyebrow--lime">The makeover journey</p><h2>Make the brand clearer <em>from the inside out.</em></h2><p>AI is not here to replace the point of view behind your brand. It helps you see the gaps, find the language, test the direction and make the next asset with far less friction.</p><ul class="detail-bullet-list"><li>Scan the brand and see what is missing.</li><li>Clarify value, persona, voice and look.</li><li>Build a practical set of reusable brand assets.</li><li>Connect brand clarity to growth.</li></ul></div></div></section>
    @endif

    <section id="curriculum" class="curriculum reference-light-section">
        <div class="container-shell">
            <div class="detail-section-heading" data-reveal><div><p class="eyebrow eyebrow--orange">What you’ll learn</p><h2 class="section-heading mt-4">{{ $curriculumHeading }}</h2></div><p>{{ $curriculumCopy }}</p></div>
            <div class="module-list course-module-grid" data-reveal data-reveal-delay="80">
                @foreach ($course->modules ?? [] as $module)
                    <article class="module-card"><span class="module-card__number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span class="module-card__icon" aria-hidden="true">{{ ['▥', '⌕', '▤', '✦', '◎', '♧', '◇', '↗'][$loop->index % 8] }}</span><h3>{{ $module['title'] }}</h3><p>{{ $module['description'] }}</p></article>
                @endforeach
            </div>
            @if ($course->outcomes)
                <div class="outcomes-strip" data-reveal><p class="eyebrow eyebrow--orange">By the end, you can</p><ul>@foreach ($course->outcomes as $outcome)<li><span aria-hidden="true">✓</span>{{ is_array($outcome) ? ($outcome['outcome'] ?? '') : $outcome }}</li>@endforeach</ul></div>
            @endif
        </div>
    </section>

    <section class="audience-section">
        <div class="container-shell" data-reveal>
            <div class="audience__intro"><div><p class="eyebrow eyebrow--orange">Who this is for</p><h2 class="section-heading mt-4">Different roles.<br><em>A more capable you.</em></h2></div><p>Whether you work with data every day or are just getting started, this training is designed for you.</p></div>
            <div class="audience-grid course-audience-grid">@foreach ($audienceItems as $audience)<article class="audience-card"><div class="audience-card__visual"><img src="{{ $loop->index % 2 === 0 ? asset('images/generated/asah-individual-training-v3.webp') : asset('images/generated/asah-team-training-v3.webp') }}" alt="" loading="lazy"></div><div class="audience-card__body"><span>{{ $audience[0] }}</span><h3>{{ $audience[1] }}</h3><p>{{ $audience[2] }}</p></div></article>@endforeach</div>
        </div>
    </section>

    <section id="sessions" class="session-section reference-light-section">
        <div class="container-shell session-grid" data-reveal><div class="session-copy"><p class="eyebrow eyebrow--orange">Upcoming sessions</p><h2 class="section-heading mt-4">Choose your session.<br><em>Make it happen.</em></h2><p>Small classes. Big possibilities. All prices are per person, with space for practical questions and hands-on work.</p></div><div class="session-list">@forelse ($sessions as $session)<button type="button" wire:click="selectSession('{{ $session->getKey() }}')" class="session-option {{ $selectedSessionId === $session->getKey() ? 'is-selected' : '' }}"><div class="session-option__date"><strong>{{ $session->starts_at->format('d') }}</strong><small>{{ $session->starts_at->format('M Y') }}</small></div><div class="session-option__main"><h3>{{ $session->starts_at->format('l, d M Y') }}</h3><p>{{ \App\Support\OccurrenceBooking::modeLabel($session) }} · {{ \App\Support\OccurrenceBooking::location($session) }}</p></div><div class="session-option__price"><strong>{{ $course->price_label }}</strong><span>{{ \App\Support\OccurrenceBooking::remainingSlots($session) }} spots left</span></div><span class="session-option__action">{{ $selectedSessionId === $session->getKey() ? 'Selected ✓' : 'Register →' }}</span></button>@empty<div class="empty-state"><strong>The next public session is being prepared.</strong><br>Bring this training to your team now by emailing <a href="mailto:{{ config('services.asah.contact_email') }}" class="arrow-link">{{ config('services.asah.contact_email') }}</a>.</div>@endforelse @if ($sessions->isNotEmpty())<div class="session-confirm"><div><strong>Ready to begin?</strong><p>Your place is confirmed after checkout.</p></div><button type="button" wire:click="continueToCheckout" class="btn--lime">Confirm Your Place <span aria-hidden="true">→</span></button></div>@endif</div></div>
    </section>

    <section class="faq-section">
        <div class="container-shell faq-grid" data-reveal><div class="faq-grid__copy"><p class="eyebrow eyebrow--orange">Frequently asked questions</p><h2 class="section-heading mt-4">Got questions?<br><em>We’ve got you.</em></h2><p>Still have questions? <a href="mailto:{{ config('services.asah.contact_email') }}" class="arrow-link">Contact our team →</a></p></div><div class="faq-list">@foreach ($faqItems as $faq)<details {{ $loop->first ? 'open' : '' }}><summary>{{ $faq[0] }}</summary><p>{{ $faq[1] }}</p></details>@endforeach</div></div>
    </section>

    <section class="cta-band"><div class="container-shell cta-band__inner" data-reveal><div><p class="eyebrow eyebrow--lime">A brighter tomorrow starts here</p><h2 class="cta-band__title">A brighter you.<br><em>A brighter tomorrow.</em></h2><p class="cta-band__copy">Turn your curiosity into capability — and your learning into real impact.</p></div><div class="flex flex-wrap gap-3">@if ($sessions->isNotEmpty())<a href="#sessions" class="btn--lime">Choose Your Session <span aria-hidden="true">→</span></a>@else<a href="mailto:{{ config('services.asah.contact_email') }}" class="btn--lime">Talk to Our Team <span aria-hidden="true">→</span></a>@endif<a href="{{ route('courses.index') }}" wire:navigate class="btn--outline">Explore All Training <span aria-hidden="true">→</span></a></div></div></section>
</div>
