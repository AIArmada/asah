@php
    $heroImage = asset('images/generated/asah-ai-data-hero-v3.webp');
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
@endphp

<script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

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
                <div><span>01</span><strong>Data</strong><small>What do we already have?</small></div>
                <i aria-hidden="true">→</i>
                <div><span>02</span><strong>Understand</strong><small>What is happening?</small></div>
                <i aria-hidden="true">→</i>
                <div><span>03</span><strong>Decide</strong><small>What matters now?</small></div>
                <i aria-hidden="true">→</i>
                <div><span>04</span><strong>Act</strong><small>What will we do?</small></div>
                <i aria-hidden="true">→</i>
                <div><span>05</span><strong>Impact</strong><small>What could improve?</small></div>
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
                            <div class="sales-impact-card__top"><span>{{ $card['label'] }}</span><small>{{ $card['number'] }}</small></div>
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
                    <img src="{{ asset('images/site/ai-data-masterclass-cinematic-hero.webp') }}" alt="Hands working through printed data reports at a desk" loading="lazy">
                    <span>Real questions.<br>Real decisions.</span>
                </div>
                <div class="sales-judgment-copy" data-reveal data-reveal-delay="80">
                    <p class="eyebrow eyebrow--lime">AI is the enabler</p>
                    <h2>AI can move faster.<br><em>You make the call.</em></h2>
                    <p>AI can process information quickly. Better business decisions still require context, judgment and responsibility.</p>
                    <p>Use it to investigate what changed, compare options, challenge assumptions and prepare a clearer next step — without handing over the decision blindly.</p>
                    <div class="sales-judgment-flow">
                        <span>AI helps you see patterns</span>
                        <span>You apply business context</span>
                        <span>You choose the action</span>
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
                            <div><span>Before</span><p>{{ $item[0] }}</p></div>
                            <div><span>After</span><p>{{ $item[1] }}</p></div>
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
                            <div class="sales-usecase-card__top"><span>{{ $useCase['number'] }}</span><p>{{ $useCase['label'] }}</p></div>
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
            <div class="sales-final-cta__grid container-shell" data-reveal>
                <div>
                    <p class="eyebrow eyebrow--lime">Your data is already there</p>
                    <h2>Turn the next decision into <em>better action.</em></h2>
                    <p>You do not need more information for the sake of having more information. You need a better way to understand what you already have, choose what matters and move work forward.</p>
                </div>
                <div class="sales-final-cta__actions">
                    <a href="#sessions" class="btn--lime">Choose Your Session <span aria-hidden="true">→</span></a>
                    <a href="mailto:{{ config('services.asah.contact_email') }}?subject={{ rawurlencode('Data to Decisions with AI team training') }}" class="btn--outline">Enquire About Team Training <span aria-hidden="true">→</span></a>
                    <span>{{ $course->price_label }} / participant · 1-day practical masterclass</span>
                </div>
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
