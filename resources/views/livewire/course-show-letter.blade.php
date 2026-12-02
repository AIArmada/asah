@php
    $heroImage = $course->imageUrl() ?? asset('images/generated/asah-course-data-decisions-v1.webp');
    $contactEmail = config('services.asah.contact_email');
    $duration = $course->durationLabel();
    $modules = $course->modules();
    $outcomes = $course->outcomes();
    $nextSession = $sessions->first(\App\Support\OccurrenceBooking::displayBookable(...)) ?? $sessions->first();
    $nextSessionPlaces = $nextSession ? \App\Support\OccurrenceBooking::displayAvailableSlots($nextSession) : 0;
    $challengeItems = [
        ['It is everywhere', 'Your information sits in different systems, spreadsheets and inboxes, and a clear picture is hard to find.'],
        ['Answers take too long', 'You know there is something useful in the data, but getting to it takes time and technical skill.'],
        ['There is no time', 'Reports and analysis compete with the work that has to happen today.'],
        ['Opportunities are missed', 'Problems and possibilities stay hidden until they are already urgent.'],
    ];
    $approachSteps = [
        ['Your data', 'Start with the information you already have.'],
        ['Better questions', 'Turn a real business question into something AI can help with.'],
        ['Clearer decisions', 'Compare what the evidence supports and where judgement still matters.'],
        ['Useful action', 'Decide what to do next and what is worth repeating.'],
    ];
    $includedItems = [
        $duration ? $duration.' hands-on workshop' : 'Hands-on workshop',
        'A practical framework you can use again',
        'Work with a sample or your own non-sensitive data',
        'Time for real questions and guided practice',
        'A clearer next step for your work or team',
    ];
    $faqItems = [
        ['Who is this workshop for?', 'Working professionals, business owners, team leads and anyone who wants a more practical way to work with everyday business information.'],
        ['Do I need technical skills or coding experience?', 'No. Familiarity with everyday spreadsheets, reports or business information is enough to make the workshop useful.'],
        ['What should I bring?', 'Bring a laptop and charger. Do not bring confidential, personal or regulated information unless the Asah team has approved it in advance.'],
        ['Will I be able to use my own data?', 'You can bring an appropriate, non-sensitive business question or sample file and use the framework to work from information to action.'],
        ['How many people will be in the workshop?', 'Group size depends on the session. The current schedule shows the available places for each date.'],
        ['What happens after the workshop?', 'You leave with a practical framework, a clearer next step and guidance for continuing the workflow with your team.'],
    ];
    $structuredData = [
        '@'.'context' => 'https://schema.org',
        '@type' => 'Course',
        'name' => $course->title(),
        'description' => $course->shortDescription(),
        'url' => route('courses.letter', $course->slug()),
        'image' => $heroImage,
        'provider' => [
            '@type' => 'Organization',
            'name' => 'Asah',
            'url' => route('home'),
        ],
        'offers' => $sessions->map(fn ($session): array => [
            '@type' => 'Offer',
            'price' => number_format((\App\Support\OccurrenceBooking::priceCents($session) ?? 0) / 100, 2, '.', ''),
            'priceCurrency' => 'MYR',
            'availability' => \App\Support\OccurrenceBooking::displayBookable($session)
                ? 'https://schema.org/InStock'
                : 'https://schema.org/SoldOut',
            'url' => \App\Support\OccurrenceBooking::displayBookable($session) ? route('checkout', $session->getKey()) : route('courses.letter', $course->slug()),
        ])->values()->all(),
    ];
@endphp

@push('head')
    <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endpush

<div class="course-letter">
    <section class="as-letter-hero">
        <div class="as-container as-letter-hero__inner">
            <div data-reveal>
                <p class="as-eyebrow">Practical AI workshop for real work</p>
                <h1>You already have the data. Now learn what it can tell you.</h1>
                <p class="as-lead as-letter-hero__lead">{{ $course->shortDescription() }}</p>
                <div class="as-letter-hero__actions">
                    <a href="#sessions" class="as-btn as-btn--light as-btn--lg">Save My Seat <x-ui.icon name="arrow-right" :size="16" /></a>
                    <a href="#approach" class="as-btn as-btn--outline-light as-btn--lg">See how it works</a>
                </div>
            </div>
            <div class="as-letter-hero__media" data-reveal data-reveal-delay="80">
                <img src="{{ $heroImage }}" alt="A practical AI and data workshop in progress" fetchpriority="high">
            </div>
        </div>
    </section>

    <section class="as-letter-section" id="challenge">
        <div class="as-container">
            <div class="as-section-head" data-reveal>
                <div>
                    <p class="as-eyebrow">The challenge</p>
                    <h2>You have plenty of data. But what do you actually do with it?</h2>
                </div>
                <p class="as-section-head__intro">Most businesses collect valuable information. The harder part is turning it into a clearer decision without adding another technical project.</p>
            </div>
            <div class="as-challenge-grid">
                @foreach ($challengeItems as $item)
                    <article class="as-challenge" data-reveal data-reveal-delay="{{ $loop->index * 50 }}">
                        <span class="as-challenge__num">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3>{{ $item[0] }}</h3>
                        <p>{{ $item[1] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="as-letter-section as-section--surface" id="approach">
        <div class="as-container">
            <div class="as-section-head" data-reveal>
                <div>
                    <p class="as-eyebrow">A better way</p>
                    <h2>Answer real business questions with the information you already have.</h2>
                </div>
                <p class="as-section-head__intro">Learn a practical way to move from data to a decision, using AI as a thinking partner rather than a black box.</p>
            </div>
            <div class="as-approach">
                @foreach ($approachSteps as $step)
                    <article class="as-approach__step" data-reveal data-reveal-delay="{{ $loop->index * 50 }}">
                        <span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3>{{ $step[0] }}</h3>
                        <p>{{ $step[1] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="as-letter-section">
        <div class="as-container">
            <div class="as-section-head" data-reveal>
                <div>
                    <p class="as-eyebrow">By the end of the workshop</p>
                    <h2>What you will be able to do.</h2>
                </div>
                <p class="as-section-head__intro">These outcomes come from the published programme. We do not promise results we cannot support.</p>
            </div>
            @if ($outcomes !== [])
                <ul class="as-check-list" data-reveal>
                    @foreach ($outcomes as $outcome)
                        <li><span class="as-check" aria-hidden="true">✓</span><span>{{ is_array($outcome) ? ($outcome['outcome'] ?? '') : $outcome }}</span></li>
                    @endforeach
                </ul>
            @else
                <p class="as-course-note">The current outcome list is being finalised. Ask us for the latest programme outline.</p>
            @endif
        </div>
    </section>

    <section class="as-letter-section as-section--surface" id="agenda">
        <div class="as-container">
            <div class="as-section-head" data-reveal>
                <div>
                    <p class="as-eyebrow">What you will learn</p>
                    <h2>{{ $modules !== [] ? count($modules).' practical '.(count($modules) === 1 ? 'module' : 'modules').'. One useful day.' : 'A practical day of guided work.' }}</h2>
                </div>
                <p class="as-section-head__intro">Real examples, simple explanations and time to try the work yourself.</p>
            </div>
            @if ($modules !== [])
                <div class="as-letter-modules" data-reveal>
                    @foreach ($modules as $module)
                        <article class="as-letter-module">
                            <span class="as-letter-module__num">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <div>
                                <h3>{{ $module['title'] ?? 'Module' }}</h3>
                                @if (! empty($module['description']))
                                    <p>{{ $module['description'] }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="as-course-note">The agenda is being prepared. Ask us for the current module list.</p>
            @endif
        </div>
    </section>

    <section class="as-letter-section" id="sessions">
        <div class="as-container">
            <div class="as-section-head" data-reveal>
                <div>
                    <p class="as-eyebrow">The offer</p>
                    <h2>One day. A clearer way to work with data.</h2>
                </div>
                <p class="as-section-head__intro">The price and dates below come from the current live schedule.</p>
            </div>

            <div class="as-grid as-grid--2">
                <div data-reveal>
                    <ul class="as-check-list">
                        @foreach ($includedItems as $item)
                            <li><span class="as-check" aria-hidden="true">✓</span><span>{{ $item }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="as-course-aside__card" data-reveal data-reveal-delay="60">
                    <p class="as-summary__label">{{ $course->title() }}</p>
                    <p class="as-course-aside__price as-mt-2">{{ $course->priceLabel() }} <small>per participant</small></p>
                    @if ($nextSession)
                        <p class="as-prose as-mt-3" style="font-size: 0.92rem;">Next session: {{ $nextSession->starts_at->format('l, d M Y') }} · {{ \App\Support\OccurrenceBooking::modeLabel($nextSession) }} · {{ \App\Support\OccurrenceBooking::location($nextSession) }}</p>
                    @endif
                    <div class="as-mt-5">
                        @if ($nextSession && \App\Support\OccurrenceBooking::displayBookable($nextSession))
                            <a href="{{ route('checkout', $nextSession->getKey()) }}" wire:navigate class="as-btn as-btn--primary as-btn--block">Save My Seat <x-ui.icon name="arrow-right" :size="16" /></a>
                            <p class="as-help as-mt-3">{{ number_format((int) $nextSessionPlaces) }} places available on this session.</p>
                        @else
                            <a href="mailto:{{ $contactEmail }}" class="as-btn as-btn--primary as-btn--block">Ask about the next session <x-ui.icon name="arrow-right" :size="16" /></a>
                        @endif
                    </div>
                </div>
            </div>

            @if ($sessions->count() > 1)
                <div class="as-mt-7" data-reveal>
                    <p class="as-eyebrow">All published dates</p>
                    <div class="as-sessions">
                        @foreach ($sessions as $session)
                            @php($bookable = \App\Support\OccurrenceBooking::displayBookable($session))
                            @if ($bookable)
                                <a href="{{ route('checkout', $session->getKey()) }}" wire:navigate class="as-session">
                            @else
                                <div class="as-session">
                            @endif
                                <span class="as-session__date"><strong>{{ $session->starts_at->format('d') }}</strong><span>{{ $session->starts_at->format('M') }}</span></span>
                                <span>
                                    <span class="as-session__title">{{ $session->starts_at->format('l, d M Y') }}</span>
                                    <span class="as-session__meta">{{ \App\Support\OccurrenceBooking::modeLabel($session) }} · {{ \App\Support\OccurrenceBooking::location($session) }}</span>
                                </span>
                                <span class="as-session__price"><strong>{{ \App\Support\OccurrenceBooking::priceLabel($session) }}</strong><span>{{ \App\Support\OccurrenceBooking::displayAvailableSlots($session) }} places left</span></span>
                                <span class="as-session__action">@if ($bookable)Reserve <x-ui.icon name="arrow-right" :size="16" />@else Unavailable @endif</span>
                            @if ($bookable)
                                </a>
                            @else
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <section class="as-letter-section as-section--surface" id="faq">
        <div class="as-container as-faq-layout">
            <div data-reveal>
                <p class="as-eyebrow">Frequently asked questions</p>
                <h2>Good questions. Clear answers.</h2>
                <p class="as-prose as-mt-5">Still unsure? Get in touch and we will give you a straight answer.</p>
                <a href="mailto:{{ $contactEmail }}" class="as-text-link as-mt-5">Contact us <x-ui.icon name="arrow-right" :size="16" /></a>
            </div>
            <div class="as-faq" data-reveal data-reveal-delay="60">
                @foreach ($faqItems as $faq)
                    <details @if ($loop->first) open @endif>
                        <summary>{{ $faq[0] }}</summary>
                        <p>{{ $faq[1] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <section class="as-closing">
        <div class="as-container as-closing__inner">
            <div data-reveal>
                <p class="as-eyebrow as-eyebrow--light">Your next chapter</p>
                <h2>Your data already has the answers. Let's find them together.</h2>
                <p class="as-closing__copy as-mt-5">Bring a real question, a willingness to explore and a better way to turn information into action.</p>
                <div class="as-closing__actions">
                    <a href="#sessions" class="as-btn as-btn--light as-btn--lg">Save My Seat <x-ui.icon name="arrow-right" :size="16" /></a>
                    <a href="{{ route('courses.index') }}" wire:navigate class="as-btn as-btn--outline-light as-btn--lg">See all training</a>
                </div>
            </div>
            <x-brand.logo variant="reverse" alt="Asah" class="as-closing__mark" />
        </div>
    </section>
</div>
