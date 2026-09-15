@php
    $heroImage = asset('images/generated/asah-ai-data-hero-v4.webp');
    $outcomeCards = [
        ['number' => '01', 'title' => 'See what deserves attention', 'copy' => 'Understand what changed, where it changed and why it may matter before deciding what to do next.'],
        ['number' => '02', 'title' => 'Find opportunities worth pursuing', 'copy' => 'Spot stronger products, customer segments, demand shifts and signals that can inform growth decisions.'],
        ['number' => '03', 'title' => 'Reduce waste and leakage', 'copy' => 'Surface bottlenecks, repeated work, unusual spending and resource use that may be costing time or money.'],
        ['number' => '04', 'title' => 'Improve customer and team performance', 'copy' => 'Group feedback, compare performance and decide where service, productivity or operations could improve.'],
        ['number' => '05', 'title' => 'Compare options with more confidence', 'copy' => 'Explore alternatives, test assumptions, examine trade-offs and prioritise the next action.'],
        ['number' => '06', 'title' => 'Turn evidence into action', 'copy' => 'Communicate what matters, align people around a priority and make follow-through easier.'],
    ];
    $businessImpactCards = [
        ['number' => '01', 'label' => 'GROW', 'title' => 'Discover opportunities', 'copy' => 'Use existing information to spot stronger products, segments, demand patterns and opportunities worth investigating.'],
        ['number' => '02', 'label' => 'SAVE', 'title' => 'Reduce waste and leakage', 'copy' => 'Find inefficient processes, unnecessary spending, repeated manual work and resource use that may deserve attention.'],
        ['number' => '03', 'label' => 'IMPROVE', 'title' => 'Raise performance', 'copy' => 'Use evidence to improve customer experience, service quality, productivity, planning and operational performance.'],
        ['number' => '04', 'label' => 'DECIDE', 'title' => 'Move with more confidence', 'copy' => 'Compare options, test assumptions, explore scenarios and focus attention where it matters first.'],
    ];
    $modulePractices = [
        'Spot the opportunity',
        'Clean and prepare',
        'Ask and investigate',
        'Compare and decide',
        'Extract and organise',
        'Explain clearly',
        'Build something useful',
        'Verify and act',
    ];
    $moduleBusinessReasons = [
        'Choose questions with a realistic path to better growth, cost, performance or service.',
        'Give your analysis a trustworthy foundation before acting on what it shows.',
        'Find what changed, what looks unusual and what deserves attention before it becomes a bigger problem.',
        'Compare trade-offs and prioritise the action that best fits the situation.',
        'Turn feedback, reports and documents into themes, signals and issues worth addressing.',
        'Help decision-makers understand what matters and what they should do next.',
        'Move from an idea to a practical tool that supports a real workflow.',
        'Make AI-assisted work repeatable, reviewable and connected to accountable action.',
    ];
    $endOutcomes = [
        'Identify opportunities, problems and priorities in the information you already have',
        'Use evidence to support better decisions across growth, cost, customers and operations',
        'Turn AI-assisted analysis into practical next actions with human judgment',
        'Apply the workflow repeatedly across reports, spreadsheets, documents and operational data',
    ];
    $beforeAfterItems = [
        ['Sales changed unexpectedly.', 'Know where to focus attention instead of staring at a monthly total.'],
        ['Complaints are piling up.', 'See recurring problems and decide what to improve first.'],
        ['The process feels slower.', 'Find bottlenecks, delays and waste worth investigating.'],
        ['Spending is hard to explain.', 'Spot unusual increases and areas where cost optimisation may be worthwhile.'],
        ['Every report tells part of the story.', 'Bring the right signals together for a clearer management decision.'],
        ['The team keeps repeating manual work.', 'Identify work that may be simplified or automated.'],
        ['Data sits in files.', 'Turn evidence into a concrete next step and a way to follow up.'],
    ];
    $audienceItems = [
        ['01', 'Managers & team leaders', 'See what needs attention, align priorities and make more evidence-informed calls.'],
        ['02', 'Business owners & entrepreneurs', 'Find opportunities, cost pressure and performance signals without building a data team first.'],
        ['03', 'Knowledge workers', 'Spend less time assembling information and more time moving decisions forward.'],
        ['04', 'Sales & business teams', 'Understand changes in demand, customers and opportunities worth pursuing.'],
        ['05', 'Public-sector teams', 'Use evidence to prioritise services, resources and issues that need action.'],
        ['06', 'Operations teams', 'Find bottlenecks, delays, waste and recurring problems earlier.'],
        ['07', 'Finance & admin teams', 'Surface unusual spending, recurring work and areas worth investigating.'],
        ['08', 'Engineers & technical teams', 'Make technical information easier to compare, explain and act on.'],
    ];
    $useCaseGroups = [
        [
            'number' => '01',
            'label' => 'Sales',
            'title' => 'Sales changed unexpectedly.',
            'steps' => ['Compare products, customer segments, locations and time periods.', 'Investigate when the change started and what else changed around it.'],
            'outcome' => 'Know where to focus attention instead of staring at a monthly total.',
        ],
        [
            'number' => '02',
            'label' => 'Customer experience',
            'title' => 'Complaints are piling up.',
            'steps' => ['Group recurring issues and detect emerging problems in feedback.', 'Compare periods and identify which issues affect customers most.'],
            'outcome' => 'Know what to fix first to improve customer experience.',
        ],
        [
            'number' => '03',
            'label' => 'Operations',
            'title' => 'A process is slower or more expensive.',
            'steps' => ['Find bottlenecks, repeated delays and abnormal patterns.', 'Explore where time, money or resources may be used inefficiently.'],
            'outcome' => 'Find opportunities to improve efficiency and reduce unnecessary cost.',
        ],
        [
            'number' => '04',
            'label' => 'Management',
            'title' => 'Reports are multiplying, but the picture is still unclear.',
            'steps' => ['Bring relevant information together and surface key changes.', 'Ask follow-up questions around unusual findings and priorities.'],
            'outcome' => 'Move from reading reports to deciding what needs attention.',
        ],
        [
            'number' => '05',
            'label' => 'Finance & spending',
            'title' => 'Spending is difficult to explain.',
            'steps' => ['Categorise, compare and investigate unusual increases or anomalies.', 'Identify areas where further review or cost optimisation may be worthwhile.'],
            'outcome' => 'See where a closer look could support better resource decisions.',
        ],
    ];
    $faqItems = [
        ['Is this a data-science course?', 'No. It is not a programming bootcamp, statistics course or machine-learning class. It is a practical course about using AI and everyday business information to support better decisions and action.'],
        ['Do I need to know data analysis or coding?', 'No. The masterclass is designed for working professionals, not only analysts or programmers. Familiarity with everyday spreadsheets, reports or business information is enough to make it useful.'],
        ['What business problems can this help me work on?', 'You can apply the workflow to questions around growth opportunities, customer feedback, operational delays, spending, reporting, resource use, productivity and other decisions where better evidence could help.'],
        ['Is this mainly a ChatGPT course?', 'No. AI tools are part of the learning experience, but the course is about a broader capability: using modern AI to understand, analyse, communicate and act on data. The exact tools may change as the technology evolves.'],
        ['What kind of data will we work with?', 'Examples include spreadsheets, CSV files, reports, documents, text, survey responses and other common business information. Exercises should use appropriate non-sensitive training data unless otherwise stated.'],
        ['Will AI make decisions for me?', 'No. AI can help you explore information, compare options and surface questions faster. You still apply context, judgment and responsibility before deciding what action is appropriate.'],
        ['What should I bring?', 'Bring a laptop and charger. If you plan to use a work file or a particular AI account, check with the Asah team before the session and do not bring confidential, personal or regulated information.'],
        ['What happens after the masterclass?', 'You should leave with a repeatable way to approach AI-assisted data work, so you can keep applying the framework to reports, spreadsheets, documents and decisions.'],
        ['Can organisations register a team?', 'Yes. For multiple participants or an in-house version of the programme, contact us to discuss team training arrangements.'],
    ];
    $structuredData = [
        '@context' => 'https://schema.org',
        '@type' => 'Course',
        'name' => $course->title,
        'description' => $course->short_description,
        'url' => route('courses.show', $course->slug),
        'image' => $heroImage,
        'provider' => [
            '@type' => 'Organization',
            'name' => 'Asah',
            'url' => route('home'),
        ],
        'hasCourseInstance' => $sessions->map(fn ($session): array => [
            '@type' => 'CourseInstance',
            'courseMode' => \App\Support\OccurrenceBooking::mode($session) === 'offline' ? 'Onsite' : 'Online',
            'startDate' => $session->starts_at?->toIso8601String(),
            'endDate' => $session->ends_at?->toIso8601String(),
            'location' => \App\Support\OccurrenceBooking::location($session) ?? 'Online',
        ])->values()->all(),
        'offers' => $sessions->map(fn ($session): array => [
            '@type' => 'Offer',
            'price' => number_format(\App\Support\OccurrenceBooking::priceCents($session) / 100, 2, '.', ''),
            'priceCurrency' => 'MYR',
            'availability' => \App\Support\OccurrenceBooking::remainingSlots($session) > 0
                ? 'https://schema.org/InStock'
                : 'https://schema.org/SoldOut',
            'url' => route('checkout', $session->getKey()),
        ])->values()->all(),
    ];
    $enablerImage = asset('images/generated/asah-masterclass-enabler-v2.webp');
    $closingImage = asset('images/generated/asah-masterclass-close-v1.webp');
    $nextSession = $sessions->first(fn ($session): bool => \App\Support\OccurrenceBooking::remainingSlots($session) > 0) ?? $sessions->first();
    $nextSessionPlaces = $nextSession ? \App\Support\OccurrenceBooking::remainingSlots($nextSession) : 0;
@endphp

<script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

<svg class="ui-sprite" width="0" height="0" aria-hidden="true" focusable="false">
    <defs>
        <symbol id="i-arrow-r" viewBox="0 0 24 24"><path d="M4 12h15M13 6l6 6-6 6"/></symbol>
        <symbol id="i-database" viewBox="0 0 24 24"><ellipse cx="12" cy="5.75" rx="6.5" ry="2.75"/><path d="M5.5 5.75v12.5c0 1.52 2.91 2.75 6.5 2.75s6.5-1.23 6.5-2.75V5.75"/><path d="M5.5 12c0 1.52 2.91 2.75 6.5 2.75s6.5-1.23 6.5-2.75"/></symbol>
        <symbol id="i-search" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5 20 20"/><path d="M8 13.25v-1.75M10.5 13.25V7.75M13 13.25v-3"/></symbol>
        <symbol id="i-branch" viewBox="0 0 24 24"><circle cx="6.5" cy="5" r="2.25"/><circle cx="17.5" cy="19" r="2.25"/><path d="M6.5 7.25V19"/><path d="M6.5 11.5h5.5a5.5 5.5 0 0 1 5.5 5.5"/></symbol>
        <symbol id="i-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.25"/><circle cx="12" cy="12" r="3.25"/></symbol>
        <symbol id="i-trend" viewBox="0 0 24 24"><path d="M4 17.5 9.5 12l3.5 3.5L20 8"/><path d="M14.5 8H20v5.5"/></symbol>
        <symbol id="i-scan" viewBox="0 0 24 24"><path d="M4 8V6.5A2.5 2.5 0 0 1 6.5 4H8M16 4h1.5A2.5 2.5 0 0 1 20 6.5V8M20 16v1.5a2.5 2.5 0 0 1-2.5 2.5H16M8 20H6.5A2.5 2.5 0 0 1 4 17.5V16"/><circle cx="12" cy="12" r="3"/></symbol>
        <symbol id="i-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"/><path d="M5.5 19.5c.8-3.3 3.4-5 6.5-5s5.7 1.7 6.5 5"/></symbol>
        <symbol id="i-alert" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.25"/><path d="M12 7.75v5M12 15.9h.01"/></symbol>
        <symbol id="i-check-c" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.25"/><path d="m8.4 12.3 2.4 2.4 4.8-5.1"/></symbol>
        <symbol id="i-minus-c" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.25"/><path d="M8 12h8"/></symbol>
        <symbol id="i-gauge" viewBox="0 0 24 24"><path d="M4.25 15.75a8 8 0 1 1 15.5 0"/><path d="m12 15.75 3.6-3.6"/></symbol>
        <symbol id="i-calendar" viewBox="0 0 24 24"><rect x="4" y="5.75" width="16" height="14.25" rx="2.5"/><path d="M4 10.25h16M8.5 3.5v4.5M15.5 3.5v4.5"/></symbol>
        <symbol id="i-loop" viewBox="0 0 24 24"><path d="M4.5 12a7.5 7.5 0 0 1 12.8-5.3M19.5 12a7.5 7.5 0 0 1-12.8 5.3"/><path d="M17.5 3.2v3.6h-3.6M6.5 20.8v-3.6h3.6"/></symbol>
        <symbol id="i-chart-line" viewBox="0 0 24 24"><path d="M4 19h16M4 15.5l4-3.5 3.5 3 4.5-7 4 3.5"/></symbol>
        <symbol id="i-chart-bars" viewBox="0 0 24 24"><path d="M4 19h16M6.5 19v-4M10.5 19V9.5M14.5 19v-6.5M18.5 19v-9.5"/></symbol>
        <symbol id="i-chart-funnel" viewBox="0 0 24 24"><path d="M4.5 5.5h15M7.5 11h9M10.5 16.5h3"/><path d="M12 19.5v-1"/></symbol>
        <symbol id="i-chart-dashboard" viewBox="0 0 24 24"><rect x="4" y="4.5" width="7" height="7" rx="1.5"/><rect x="13" y="4.5" width="7" height="4" rx="1.5"/><rect x="13" y="10.5" width="7" height="9" rx="1.5"/><rect x="4" y="13.5" width="7" height="6" rx="1.5"/></symbol>
        <symbol id="i-chart-pie" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><path d="M12 4v8h8"/></symbol>
    </defs>
</svg>

<div class="course-sales-page">
    <header id="top" class="detail-hero--immersive">
        <div class="detail-hero__backdrop" aria-hidden="true"><img src="{{ $heroImage }}" alt="" fetchpriority="high"><span></span></div>
        <div class="container-shell detail-hero__inner" data-reveal>
            <a href="{{ route('courses.index') }}" wire:navigate class="detail-hero__back">← All AI training</a>
            <div class="detail-hero__copy">
                <p class="eyebrow eyebrow--lime">Data to Decisions with AI</p>
                <h1>You already have the data.<br><em>Now turn it into better business results.</em></h1>
                <p class="detail-hero__description">Use AI to understand what is happening, uncover opportunities, reduce waste, improve customer experience and decide what to do next — using the information your organisation already has.</p>
                <p class="detail-hero__reassurance"><strong>No data-science background required.</strong> Built around spreadsheets, reports, documents, text, business records and everyday operational data.</p>
                <div class="detail-hero__actions">
                    <a href="#sessions" class="btn--lime">Choose Your Session <span aria-hidden="true">→</span></a>
                    <a href="#outcomes" class="btn--outline">See What You’ll Learn <span aria-hidden="true">↓</span></a>
                </div>
                <div class="detail-hero__features"><span><strong>1 day</strong>Practical masterclass</span><span><strong>Built for professionals</strong>Not data scientists</span><span><strong>{{ $course->price_label }}</strong>Per participant</span></div>
            </div>
            <aside class="detail-hero__price-card"><span>One-day capability</span><strong>{{ $course->price_label }}</strong><small>per participant</small><div class="detail-hero__price-meta"><span>{{ $course->duration_label ?: '1 day' }}</span><span>No coding required</span></div></aside>
        </div>
    </header>

    <section class="sales-journey-band" aria-label="The course transformation">
        <div class="container-shell">
            <p class="eyebrow eyebrow--lime">The value chain you’re building</p>
            <div class="sales-journey-band__path" data-reveal>
                <div><span><svg class="icon" aria-hidden="true"><use href="#i-database"/></svg>01</span><strong>Data</strong><small>What do we already have?</small></div>
                <i aria-hidden="true"><svg class="icon"><use href="#i-arrow-r"/></svg></i>
                <div><span><svg class="icon" aria-hidden="true"><use href="#i-search"/></svg>02</span><strong>Understand</strong><small>What is happening?</small></div>
                <i aria-hidden="true"><svg class="icon"><use href="#i-arrow-r"/></svg></i>
                <div><span><svg class="icon" aria-hidden="true"><use href="#i-branch"/></svg>03</span><strong>Decide</strong><small>What matters now?</small></div>
                <i aria-hidden="true"><svg class="icon"><use href="#i-arrow-r"/></svg></i>
                <div><span><svg class="icon" aria-hidden="true"><use href="#i-check-c"/></svg>04</span><strong>Act</strong><small>What will we do?</small></div>
                <i aria-hidden="true"><svg class="icon"><use href="#i-arrow-r"/></svg></i>
                <div><span><svg class="icon" aria-hidden="true"><use href="#i-trend"/></svg>05</span><strong>Impact</strong><small>What could improve?</small></div>
            </div>
            <p class="sales-journey-band__note">AI is the enabler. Better business action is the outcome.</p>
        </div>
    </section>

    <div class="course-sales-content">
        <section id="recognition" class="sales-section sales-section--paper">
            <div class="container-shell sales-recognition-grid">
                <div data-reveal>
                    <p class="eyebrow eyebrow--orange">The real problem isn’t lack of data</p>
                    <h2>Your data is not the problem.<br><em>The missed opportunity is what happens next.</em></h2>
                    <figure class="sales-recognition-visual" data-reveal>
                        <img src="{{ asset('images/generated/asah-audience-03-v1.webp') }}" alt="A business owner checking his operation on a tablet in his shop" loading="lazy">
                    </figure>
                </div>
                <div class="sales-recognition-copy" data-reveal data-reveal-delay="80">
                    <p class="sales-section__intro">Most organisations already have the information they need to see more clearly, act earlier and use resources better.</p>
                    <div class="sales-recognition-list">
                        <p><span aria-hidden="true">01</span>Reports get produced, but decisions still take too long.</p>
                        <p><span aria-hidden="true">02</span>Spreadsheets grow, but no one can see what deserves attention.</p>
                        <p><span aria-hidden="true">03</span>Customer, cost and operational signals sit in separate places.</p>
                        <p><span aria-hidden="true">04</span>Teams act on part of the picture, and recurring problems return.</p>
                    </div>
                    <p class="sales-bridge"><strong>From “we have the data”</strong><span aria-hidden="true">→</span><strong>to “we know what to do next.”</strong></p>
                </div>
            </div>
        </section>

        <section class="sales-impact-section">
            <div class="container-shell">
                <div class="sales-section-heading sales-impact-heading" data-reveal>
                    <div>
                        <p class="eyebrow eyebrow--orange">The business impact lens</p>
                        <h2>Make data valuable <em>after the insight.</em></h2>
                    </div>
                    <p>The goal is not to produce more analysis. It is to use evidence to influence growth, cost, customer experience and performance.</p>
                </div>
                <div class="sales-impact-grid" data-reveal data-reveal-delay="80">
                    @foreach ($businessImpactCards as $card)
                        <article class="sales-impact-card">
                            <div class="sales-impact-card__top"><span><svg class="icon" aria-hidden="true"><use href="#i-{{ ['trend', 'minus-c', 'gauge', 'branch'][$loop->index] }}"/></svg>{{ $card['label'] }}</span><small>{{ $card['number'] }}</small></div>
                            <h3>{{ $card['title'] }}</h3>
                            <p>{{ $card['copy'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="outcomes" class="sales-section sales-section--white">
            <div class="container-shell">
                <div class="sales-section-heading" data-reveal>
                    <div>
                        <p class="eyebrow eyebrow--orange">What you’ll be able to do at work</p>
                        <h2>Use AI to move from <em>questions to action.</em></h2>
                    </div>
                    <p>After the masterclass, you’ll have a clearer way to connect everyday information to the opportunity, problem or priority in front of you.</p>
                </div>
                <div class="sales-outcome-grid" data-reveal data-reveal-delay="80">
                    @foreach ($outcomeCards as $card)
                        <article class="sales-outcome-card">
                            <span class="sales-outcome-card__number">{{ $card['number'] }}</span>
                            <h3>{{ $card['title'] }}</h3>
                            <p>{{ $card['copy'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="sales-judgment-section">
            <div class="container-shell sales-judgment-grid">
                <div class="sales-judgment-visual" data-reveal>
                    <img src="{{ $enablerImage }}" alt="A professional using an AI assistant alongside a data dashboard on her laptop" loading="lazy">
                    <span>Real questions.<br>Real decisions.</span>
                </div>
                <div class="sales-judgment-copy" data-reveal data-reveal-delay="80">
                    <p class="eyebrow eyebrow--lime">AI is the enabler</p>
                    <h2>AI can move faster.<br><em>You make the call.</em></h2>
                    <p>AI can process information quickly. Better business decisions still require context, judgment and responsibility.</p>
                    <p>Use it to investigate what changed, compare options, challenge assumptions and prepare a clearer next step — without handing over the decision blindly.</p>
                    <div class="sales-judgment-flow">
                        <div class="sales-judgment-step">
                            <span class="sales-judgment-step__icon" aria-hidden="true"><svg class="icon"><use href="#i-scan"/></svg></span>
                            <div><strong>AI helps you see patterns</strong><small>Explore, compare and summarise at speed.</small></div>
                        </div>
                        <div class="sales-judgment-step">
                            <span class="sales-judgment-step__icon" aria-hidden="true"><svg class="icon"><use href="#i-user"/></svg></span>
                            <div><strong>You apply business context</strong><small>Bring what the numbers cannot know.</small></div>
                        </div>
                        <div class="sales-judgment-step">
                            <span class="sales-judgment-step__icon" aria-hidden="true"><svg class="icon"><use href="#i-target"/></svg></span>
                            <div><strong>You choose the action</strong><small>Decide, assign and follow through.</small></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="fit" class="sales-section sales-section--soft">
            <div class="container-shell sales-fit-grid">
                <div data-reveal>
                    <p class="eyebrow eyebrow--orange">No technical background required</p>
                    <h2>Not data science.<br><em>Better work with data.</em></h2>
                    <p class="sales-section__copy">This is not a statistics-heavy course, programming bootcamp or machine-learning class. It is for people who already work with information and need a better way to improve decisions, performance and follow-through.</p>
                    <div class="sales-not-list">
                        <span>Not a programming bootcamp</span>
                        <span>Not a statistics course</span>
                        <span>Not a machine-learning class</span>
                    </div>
                </div>
                <div class="sales-starting-card" data-reveal data-reveal-delay="80">
                    <p class="eyebrow">Bring the information already in your work</p>
                    <h3>Bring a real business question.</h3>
                    <div class="sales-data-chips" aria-label="Examples of everyday data">
                        <span>Excel / spreadsheets</span><span>CSV exports</span><span>Reports</span><span>Survey results</span><span>Sales or customer information</span><span>Operational records</span><span>Documents and text</span><span>Tables from internal systems</span><span>Public datasets</span><span>Mixed information</span>
                    </div>
                    <p>Start with the files, questions and decisions you recognise. You do not need a technical background — you need a willingness to explore.</p>
                </div>
            </div>
        </section>

        <section id="curriculum" class="sales-section sales-section--paper sales-curriculum-section">
            <div class="container-shell">
                <div class="sales-section-heading sales-section-heading--curriculum" data-reveal>
                    <div>
                        <p class="eyebrow eyebrow--orange">Course journey</p>
                        <h2>One workflow.<br><em>Eight business-minded modules.</em></h2>
                    </div>
                    <p>Each module answers two questions: what capability are you learning, and how could it help you make a stronger decision or take a better action at work?</p>
                </div>
                <div class="sales-day-arc" data-reveal data-reveal-delay="80">
                    <div class="sales-day-phase">
                        <div class="sales-day-phase__head"><span class="sales-day-phase__time">9:00 AM – 12:00 PM</span><svg class="icon" aria-hidden="true"><use href="#i-search"/></svg></div>
                        <strong>Build the foundation</strong>
                        <p>Understand what deserves attention, trust the data and start asking better questions.</p>
                        <div class="sales-day-phase__modules"><span>01</span><span>02</span><span>03</span></div>
                    </div>
                    <div class="sales-day-phase">
                        <div class="sales-day-phase__head"><span class="sales-day-phase__time">1:00 – 3:00 PM</span><svg class="icon" aria-hidden="true"><use href="#i-branch"/></svg></div>
                        <strong>Decide &amp; communicate</strong>
                        <p>Compare options, extract meaning and explain it clearly enough to act on.</p>
                        <div class="sales-day-phase__modules"><span>04</span><span>05</span><span>06</span></div>
                    </div>
                    <div class="sales-day-phase">
                        <div class="sales-day-phase__head"><span class="sales-day-phase__time">3:00 – 5:30 PM</span><svg class="icon" aria-hidden="true"><use href="#i-target"/></svg></div>
                        <strong>Build &amp; act</strong>
                        <p>Turn the workflow into something useful, repeatable and connected to action.</p>
                        <div class="sales-day-phase__modules"><span>07</span><span>08</span></div>
                    </div>
                </div>
                <ol class="sales-module-list" data-reveal data-reveal-delay="80">
                    @foreach ($course->modules ?? [] as $module)
                        <li class="sales-module-card">
                            <div class="sales-module-card__marker"><span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><small>{{ $modulePractices[$loop->index] ?? 'Practise and apply' }}</small></div>
                            <div class="sales-module-card__copy">
                                <h3>{{ $module['title'] }}</h3>
                                <p class="sales-module-card__purpose">{{ $moduleBusinessReasons[$loop->index] ?? 'Connect the capability to a useful decision or action.' }}</p>
                                <p class="sales-module-card__detail">{{ $module['description'] }}</p>
                            </div>
                            <span class="sales-module-card__arrow" aria-hidden="true">↗</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        <section class="sales-before-after-section">
            <div class="container-shell">
                <div class="sales-section-heading" data-reveal>
                    <div>
                        <p class="eyebrow eyebrow--lime">What changes after the course?</p>
                        <h2>Same data.<br><em>Better business moves.</em></h2>
                    </div>
                    <p>What changes is not the data. It is your ability to see the priority, explain it clearly and act on it responsibly.</p>
                </div>
                <div class="sales-before-after-list" data-reveal data-reveal-delay="80">
                    @foreach ($beforeAfterItems as $item)
                        <article class="sales-before-after-card">
                            <div><span><svg class="icon" aria-hidden="true"><use href="#i-alert"/></svg>Before</span><p>{{ $item[0] }}</p></div>
                            <div><span><svg class="icon" aria-hidden="true"><use href="#i-check-c"/></svg>After</span><p>{{ $item[1] }}</p></div>
                        </article>
                    @endforeach
                </div>
                @if ($course->outcomes)
                    <div class="sales-end-outcome" data-reveal>
                        <p class="eyebrow eyebrow--lime">By the end of the masterclass</p>
                        <ul>
                            @foreach ($endOutcomes as $outcome)
                                <li><span aria-hidden="true">✓</span>{{ $outcome }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </section>

        <section id="audience" class="sales-section sales-section--white">
            <div class="container-shell">
                <div class="sales-section-heading" data-reveal>
                    <div>
                        <p class="eyebrow eyebrow--orange">Built for people who make things happen</p>
                        <h2>If information affects your decisions, <em>this is for you.</em></h2>
                    </div>
                    <p>Managers, owners, operators, specialists and public-sector professionals can use the same workflow to find opportunities, solve problems and improve performance.</p>
                </div>
                <div class="sales-audience-strip" data-reveal>
                    <figure><img src="{{ asset('images/generated/asah-audience-06-v1.webp') }}" alt="A senior manager reviewing work on a tablet in a bright office" loading="lazy"></figure>
                    <figure><img src="{{ asset('images/generated/asah-audience-02-v1.webp') }}" alt="Two colleagues comparing analysis on a laptop" loading="lazy"></figure>
                    <figure><img src="{{ asset('images/generated/asah-audience-04-v1.webp') }}" alt="A team mapping priorities on a glass wall with sticky notes" loading="lazy"></figure>
                    <figure><img src="{{ asset('images/generated/asah-audience-05-v1.webp') }}" alt="A specialist reviewing visual work at a desk" loading="lazy"></figure>
                </div>
                <div class="sales-audience-grid" data-reveal data-reveal-delay="80">
                    @foreach ($audienceItems as $audience)
                        <article class="sales-audience-card">
                            <span>{{ $audience[0] }}</span>
                            <h3>{{ $audience[1] }}</h3>
                            <p>{{ $audience[2] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="sales-usecase-section">
            <div class="container-shell">
                <div class="sales-section-heading" data-reveal>
                    <div>
                        <p class="eyebrow eyebrow--orange">Real work. Real use cases.</p>
                        <h2>See the decision <em>behind the data.</em></h2>
                    </div>
                    <p>Here is how the workflow can turn familiar business questions into a clearer priority and a more useful next action.</p>
                </div>
                <div class="sales-usecase-grid sales-usecase-grid--scenarios" data-reveal data-reveal-delay="80">
                    @foreach ($useCaseGroups as $useCase)
                        <article class="sales-usecase-card">
                            <div class="sales-usecase-card__top"><span>{{ $useCase['number'] }}</span><p>{{ $useCase['label'] }}</p><svg class="icon sales-usecase-card__glyph" aria-hidden="true"><use href="#i-{{ ['chart-line', 'chart-bars', 'chart-funnel', 'chart-dashboard', 'chart-pie'][$loop->index] }}"/></svg></div>
                            <h3>{{ $useCase['title'] }}</h3>
                            <p class="sales-usecase-card__prompt">Use AI to investigate:</p>
                            <ul>
                                @foreach ($useCase['steps'] as $step)
                                    <li>{{ $step }}</li>
                                @endforeach
                            </ul>
                            <div class="sales-usecase-card__outcome"><span>What changes</span><p>{{ $useCase['outcome'] }}</p></div>
                        </article>
                    @endforeach
                </div>
                <p class="sales-usecase-note">The exact tools and exercises may evolve as AI capabilities change. The underlying thinking and workflow remain the focus.</p>
            </div>
        </section>

        <section class="sales-difference-section">
            <div class="container-shell sales-difference-grid">
                <div data-reveal>
                    <p class="eyebrow eyebrow--lime">Why this masterclass is different</p>
                    <h2>Learn the workflow that <em>connects data to action.</em></h2>
                </div>
                <div data-reveal data-reveal-delay="80">
                    <p class="sales-difference-copy">AI tools change quickly. The business questions remain: what changed, why does it matter, what should we do next and how will we review the result?</p>
                    <p class="sales-difference-copy">You will use modern AI tools hands-on, but the durable capability is moving from evidence to an accountable next step.</p>
                    <div class="sales-workflow-line" aria-label="The durable data and AI workflow">
                        <span>Data</span><i aria-hidden="true">→</i><span>Understand</span><i aria-hidden="true">→</i><span>Decide</span><i aria-hidden="true">→</i><span>Act</span><i aria-hidden="true">→</i><span>Review</span>
                    </div>
                    <p class="sales-workflow-loop"><svg class="icon" aria-hidden="true"><use href="#i-loop"/></svg>Then you run it again — every report, every month, every decision.</p>
                </div>
            </div>
        </section>

        <section class="sales-proof-section sales-section--soft">
            <div class="container-shell sales-proof-grid">
                <figure class="sales-proof-visual" data-reveal>
                    <img src="{{ asset('images/generated/asah-matrade-hero-v2.webp') }}" alt="MATRADE staff attending an in-person AI training day in Kuala Lumpur" loading="lazy">
                    <figcaption><span>19 August 2026</span><strong>MATRADE · Kuala Lumpur</strong></figcaption>
                </figure>
                <div class="sales-proof-copy" data-reveal data-reveal-delay="80">
                    <p class="eyebrow eyebrow--orange">Proof from a real room</p>
                    <h2>This is not theory. <em>It has been run in real rooms.</em></h2>
                    <p>In August 2026, Asah delivered an in-person AI training day for MATRADE — Malaysia’s national trade promotion agency — with directors, deputy directors and staff in the same room, working on real questions.</p>
                    <ul class="sales-proof-points">
                        <li><svg class="icon" aria-hidden="true"><use href="#i-check-c"/></svg>In-house training day for a national agency</li>
                        <li><svg class="icon" aria-hidden="true"><use href="#i-check-c"/></svg>Directors, deputy directors and staff learning together</li>
                        <li><svg class="icon" aria-hidden="true"><use href="#i-check-c"/></svg>Practical workflows, not slideware</li>
                    </ul>
                    <a href="{{ route('past-trainings.show', 'matrade-ai-training-19-august-2026') }}" wire:navigate class="sales-inline-link">Read the MATRADE story <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </section>

        <section id="sessions" class="sales-offer-section">
            <div class="container-shell">
                <div class="sales-offer-header" data-reveal>
                    <div>
                        <p class="eyebrow eyebrow--orange">Upcoming sessions</p>
                        <h2>Choose your session.<br><em>Build a reusable capability.</em></h2>
                        <p>Pick the format and date that fit your work. Registration takes you to checkout for the selected session.</p>
                    </div>
                    <div class="sales-price-anchor"><span>A reusable business capability</span><strong>{{ $course->price_label }}</strong><small>per participant</small></div>
                </div>
                <div class="sales-offer-layout" data-reveal data-reveal-delay="80">
                    <div class="sales-session-list">
                        @forelse ($sessions as $session)
                            @php($remainingPlaces = \App\Support\OccurrenceBooking::remainingSlots($session))
                            <article class="sales-session-card {{ $loop->first ? 'sales-session-card--next' : '' }}">
                                <div class="sales-session-card__label">
                                    <span>Session {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="sales-session-card__label-meta">
                                        @if ($loop->first && $remainingPlaces > 0)
                                            <span class="sales-session-card__badge">Next available</span>
                                        @endif
                                        <strong>{{ \App\Support\OccurrenceBooking::modeLabel($session) }}</strong>
                                    </span>
                                </div>
                                    <div class="sales-session-card__date">
                                        <div class="sales-session-card__calendar"><strong>{{ $session->starts_at->format('d') }}</strong><span>{{ $session->starts_at->format('M') }}</span></div>
                                        <div><h3>{{ $session->starts_at->format('l, d M Y') }}</h3><p>{{ \App\Support\OccurrenceBooking::location($session) }}</p><p class="sales-session-card__time">{{ $session->starts_at->format('g:i A') }}@if ($session->ends_at) – {{ $session->ends_at->format('g:i A') }}@endif · {{ $session->timezone === 'Asia/Kuala_Lumpur' ? 'Kuala Lumpur time' : ($session->timezone ?: 'Local time') }}</p></div>
                                </div>
                                <div class="sales-session-card__footer">
                                    <div><strong>{{ $course->price_label }}</strong><span>{{ number_format((int) $remainingPlaces) }} places available</span></div>
                                    @if ($remainingPlaces > 0)
                                        <a href="{{ route('checkout', $session->getKey()) }}" wire:navigate class="btn--lime">Register for This Session <span aria-hidden="true">→</span></a>
                                    @else
                                        <span class="sales-session-card__full">Currently full</span>
                                    @endif
                                </div>
                            </article>
                        @empty
                            <div class="sales-empty-state"><strong>The next public session is being prepared.</strong><p>Bring this training to your team now by emailing <a href="mailto:{{ config('services.asah.contact_email') }}">{{ config('services.asah.contact_email') }}</a>.</p></div>
                        @endforelse
                    </div>
                    <aside class="sales-offer-card">
                        <p class="eyebrow eyebrow--orange">What the day is built for</p>
                        <h3>Learn a capability you can apply again and again.</h3>
                        <p>The value is not one report, one dashboard or one AI trick. It is learning how to use information you already have to spot opportunities, investigate problems, compare options, reduce waste and make stronger decisions.</p>
                        <ul><li>Find opportunities worth pursuing</li><li>Surface cost, waste and performance signals</li><li>Improve customer and operational decisions</li><li>Keep human judgment in the loop</li></ul>
                        <a href="mailto:{{ config('services.asah.contact_email') }}?subject={{ rawurlencode('Data to Decisions with AI team training') }}" class="btn--dark">Enquire About Team Training <span aria-hidden="true">→</span></a>
                    </aside>
                </div>
            </div>
        </section>

        <section id="faq" class="sales-faq-section">
            <div class="container-shell sales-faq-grid">
                <div data-reveal>
                    <p class="eyebrow eyebrow--orange">Frequently asked questions</p>
                    <h2>Good questions.<br><em>Clear answers.</em></h2>
                    <p>Still deciding? <a href="mailto:{{ config('services.asah.contact_email') }}" class="sales-inline-link">Contact our team <span aria-hidden="true">→</span></a></p>
                </div>
                <div class="sales-faq-list" data-reveal data-reveal-delay="80">
                    @foreach ($faqItems as $faq)
                        <details {{ $loop->first ? 'open' : '' }}>
                            <summary>{{ $faq[0] }}</summary>
                            <p>{{ $faq[1] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="sales-final-cta">
            <div class="sales-final-cta__backdrop" aria-hidden="true"><img src="{{ $closingImage }}" alt="" loading="lazy"><span></span></div>
            <div class="sales-final-cta__grid container-shell" data-reveal>
                <div>
                    <p class="eyebrow eyebrow--lime">Your data is already there</p>
                    <h2>Turn the next decision into <em>better action.</em></h2>
                    <p>You do not need more information for the sake of having more information. You need a better way to understand what you already have, choose what matters and move work forward.</p>
                    <div class="sales-final-cta__recap" aria-label="What happens on the day">
                        <span>Bring your data</span>
                        <i aria-hidden="true"><svg class="icon"><use href="#i-arrow-r"/></svg></i>
                        <span>See the pattern</span>
                        <i aria-hidden="true"><svg class="icon"><use href="#i-arrow-r"/></svg></i>
                        <span>Make the call</span>
                        <i aria-hidden="true"><svg class="icon"><use href="#i-arrow-r"/></svg></i>
                        <span>Leave with a workflow</span>
                    </div>
                    <div class="sales-final-cta__actions">
                        <a href="#sessions" class="btn--lime">Choose Your Session <span aria-hidden="true">→</span></a>
                        <a href="mailto:{{ config('services.asah.contact_email') }}?subject={{ rawurlencode('Data to Decisions with AI team training') }}" class="btn--outline">Enquire About Team Training <span aria-hidden="true">→</span></a>
                        <span>{{ $course->price_label }} / participant · 1-day practical masterclass</span>
                    </div>
                </div>
                @if ($nextSession)
                    <aside class="sales-final-cta__session">
                        <div class="sales-final-cta__session-top">
                            <span class="sales-final-cta__session-badge">Next session</span>
                            <span class="sales-final-cta__session-icon" aria-hidden="true"><svg class="icon"><use href="#i-calendar"/></svg></span>
                        </div>
                        <strong>{{ $nextSession->starts_at->format('l') }}</strong>
                        <h3>{{ $nextSession->starts_at->format('d M Y') }}</h3>
                        <p>{{ \App\Support\OccurrenceBooking::modeLabel($nextSession) }} · {{ \App\Support\OccurrenceBooking::location($nextSession) }}</p>
                        <p class="sales-final-cta__session-places">{{ $nextSessionPlaces > 0 ? number_format($nextSessionPlaces).' places available' : 'Currently full' }}</p>
                        @if ($nextSessionPlaces > 0)
                            <a href="{{ route('checkout', $nextSession->getKey()) }}" wire:navigate class="btn--lime">Reserve Your Place <span aria-hidden="true">→</span></a>
                        @else
                            <a href="#sessions" class="btn--outline">View All Sessions <span aria-hidden="true">→</span></a>
                        @endif
                        <small>{{ $course->price_label }} per participant · no coding required</small>
                    </aside>
                @endif
            </div>
        </section>
    </div>

    @if ($sessions->isNotEmpty())
        <div class="course-mobile-cta">
            <div><strong>{{ $course->price_label }}</strong><span>per participant</span></div>
            <a href="#sessions" class="btn--lime">Choose Your Session <span aria-hidden="true">→</span></a>
        </div>
    @endif
</div>
