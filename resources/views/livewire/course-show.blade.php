@php
    $image = $course->imageUrl();
    $nextSession = $sessions->first();
    $modes = $sessions->map(fn ($session): string => \App\Support\OccurrenceBooking::modeLabel($session))->unique();
    $outcomes = $course->outcomes();
    $modules = $course->modules();
    $structuredData = $sessions->isNotEmpty() ? [
        '@'.'context' => 'https://schema.org',
        '@type' => 'Course',
        'name' => $course->title(),
        'description' => $course->shortDescription(),
        'url' => route('courses.show', $course->slug()),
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
            'url' => \App\Support\OccurrenceBooking::displayBookable($session) ? route('checkout', $session->getKey()) : route('courses.show', $course->slug()),
        ])->values()->all(),
    ] : null;
@endphp

@push('head')
    @if ($structuredData)
        <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    @endif
@endpush

<div class="course-page as-creative-course-page">
    <section class="as-course-hero">
        <div class="as-container">
            <nav class="as-breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" wire:navigate>Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('courses.index') }}" wire:navigate>AI Training</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">{{ $course->title() }}</span>
            </nav>

            <div class="as-course-hero__inner">
                <div class="as-course-hero__copy" data-reveal>
                    <p class="as-eyebrow">{{ $course->category() ?: 'AI training' }}</p>
                    <p class="as-course-hero__prelude">The next thing you learn could change the next thing you make.</p>
                    <h1>{{ $course->title() }}</h1>
                    @if ($course->shortDescription())
                        <p class="as-course-hero__summary">{{ $course->shortDescription() }}</p>
                    @endif

                    <div class="as-course-hero__facts">
                        @if ($course->durationLabel())
                            <div class="as-course-hero__fact"><small><x-ui.icon name="clock" :size="13" /> Duration</small><strong>{{ $course->durationLabel() }}</strong></div>
                        @endif
                        @if ($course->levelLabel())
                            <div class="as-course-hero__fact"><small><x-ui.icon name="layers" :size="13" /> Level</small><strong>{{ $course->levelLabel() }}</strong></div>
                        @endif
                        <div class="as-course-hero__fact"><small><x-ui.icon name="calendar" :size="13" /> Next session</small><strong>{{ $nextSession?->starts_at?->format('d M Y') ?? 'To be announced' }}</strong></div>
                        @if ($modes->isNotEmpty())
                            <div class="as-course-hero__fact"><small><x-ui.icon name="monitor" :size="13" /> Format</small><strong>{{ $modes->implode(' / ') }}</strong></div>
                        @endif
                    </div>

                    <div class="as-page-hero__actions">
                        @if ($sessions->isNotEmpty())
                            <a href="#sessions" class="as-btn as-btn--primary as-btn--lg">Choose your session <span aria-hidden="true">↓</span></a>
                        @else
                            <a href="mailto:{{ config('services.asah.contact_email') }}?subject={{ rawurlencode($course->title().' interest') }}" class="as-btn as-btn--primary as-btn--lg">Register your interest <x-ui.icon name="arrow-right" :size="16" /></a>
                        @endif
                        <a href="{{ route('for-teams') }}" wire:navigate class="as-btn as-btn--secondary as-btn--lg">Ask about team training</a>
                    </div>
                </div>

                <div class="as-course-hero__media {{ $image ? '' : 'as-course-hero__media--illustration' }}" data-reveal data-reveal-delay="80">
                    @if ($image)
                        <img src="{{ $image }}" alt="" fetchpriority="high">
                    @else
                        <img src="{{ asset(\App\Support\AsahArtwork::course($course->category(), $course->title())) }}" alt="" fetchpriority="high">
                        <span class="as-course-hero__art-note">Illustrative learning concept</span>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="as-section">
        <div class="as-container as-course-layout">
            <div>
                @if ($course->description())
                    <div data-reveal>
                        <p class="as-eyebrow">The work this addresses</p>
                        <h2>Practical learning for the work in front of you.</h2>
                        <div class="as-prose as-mt-5">
                            <p>{{ $course->description() }}</p>
                        </div>
                    </div>
                @endif

                <div class="as-mt-8" data-reveal>
                    <p class="as-eyebrow">What you'll leave with</p>
                    <h2>Useful capability, not just notes.</h2>
                    @if ($outcomes !== [])
                        <ul class="as-check-list as-mt-5">
                            @foreach ($outcomes as $outcome)
                                <li><span class="as-check" aria-hidden="true">✓</span><span>{{ is_array($outcome) ? ($outcome['outcome'] ?? '') : $outcome }}</span></li>
                            @endforeach
                        </ul>
                    @else
                        <p class="as-course-note as-mt-5">The current programme outline is being finalised. Ask us for the latest outcomes and what the session will cover.</p>
                    @endif
                </div>

                <div id="curriculum" class="as-mt-8" data-reveal>
                    <p class="as-eyebrow">What the programme covers</p>
                    <h2>A practical route through the work.</h2>
                    @if ($modules !== [])
                        <div class="as-modules as-mt-5">
                            @foreach ($modules as $module)
                                <article class="as-module">
                                    <span class="as-module__num">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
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
                        <p class="as-course-note as-mt-5">The programme outline is being prepared. We will share the full module list when it is confirmed.</p>
                    @endif
                </div>

                <div id="sessions" class="as-mt-8" data-reveal>
                    <p class="as-eyebrow">Upcoming sessions</p>
                    <h2>Choose a session that fits.</h2>
                    <p class="as-prose as-mt-4">Prices are per participant. Each listing shows the actual date, mode and location from the current schedule.</p>

                    @if ($sessions->isNotEmpty())
                        <div class="as-sessions as-mt-5">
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
                                        <span class="as-session__meta"><x-ui.icon name="map-pin" :size="14" /> {{ \App\Support\OccurrenceBooking::modeLabel($session) }} · {{ \App\Support\OccurrenceBooking::location($session) }}</span>
                                    </span>
                                    <span class="as-session__price">
                                        <strong>{{ \App\Support\OccurrenceBooking::priceLabel($session) }}</strong>
                                        <span>{{ \App\Support\OccurrenceBooking::displayAvailableSlots($session) }} places left</span>
                                    </span>
                                    <span class="as-session__action">@if ($bookable)Reserve <x-ui.icon name="arrow-right" :size="16" />@else Unavailable @endif</span>
                                @if ($bookable)
                                    </a>
                                @else
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <div class="as-empty as-mt-5">
                            <h3>The next public session is being prepared.</h3>
                            <p>You can register your interest or ask about bringing this programme to your team.</p>
                            <div class="as-empty__actions">
                                <a href="mailto:{{ config('services.asah.contact_email') }}?subject={{ rawurlencode($course->title().' interest') }}" class="as-btn as-btn--primary">Register your interest</a>
                                <a href="{{ route('for-teams') }}" wire:navigate class="as-btn as-btn--secondary">Ask about team training</a>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="as-mt-8" data-reveal>
                    <p class="as-eyebrow">Questions</p>
                    <h2>Before you register.</h2>
                    <div class="as-faq as-mt-5">
                        <details open>
                            <summary>Do I need a technical background?</summary>
                            <p>
                                @if ($course->levelLabel())
                                    This programme is listed as {{ strtolower($course->levelLabel()) }} level.
                                @endif
                                If any specific knowledge is expected, it will be described in the programme details above. If you are unsure, ask us before booking.
                            </p>
                        </details>
                        <details>
                            <summary>Is the session online or in person?</summary>
                            <p>
                                @if ($sessions->isEmpty())
                                    The next session format has not been published yet. Ask us about the options.
                                @elseif ($modes->count() === 1)
                                    Sessions on the current schedule are {{ strtolower($modes->first()) }}. The exact location or joining details appear on each session listing.
                                @else
                                    The current schedule includes {{ strtolower($modes->implode(' and ')) }} sessions. Each listing shows the actual format, location or joining details.
                                @endif
                            </p>
                        </details>
                        <details>
                            <summary>What if the published dates do not work for me?</summary>
                            <p>Ask about future sessions or a team session. We will only offer a date or a waitlist that is real.</p>
                        </details>
                        <details>
                            <summary>Can my organisation run this privately?</summary>
                            <p>Yes. Team sessions can be shaped around your roles and work. Start with the team training page or email <a href="mailto:{{ config('services.asah.contact_email') }}">{{ config('services.asah.contact_email') }}</a>.</p>
                        </details>
                    </div>
                </div>
            </div>

            <aside class="as-course-aside" data-reveal data-reveal-delay="60">
                <div class="as-course-aside__card">
                    <p class="as-course-aside__price">{{ $course->priceLabel() }} <small>per participant</small></p>
                    <div class="as-course-aside__meta">
                        @if ($course->durationLabel())<div><span><x-ui.icon name="clock" :size="14" /> Duration</span><strong>{{ $course->durationLabel() }}</strong></div>@endif
                        @if ($course->levelLabel())<div><span><x-ui.icon name="layers" :size="14" /> Level</span><strong>{{ $course->levelLabel() }}</strong></div>@endif
                        <div><span><x-ui.icon name="calendar" :size="14" /> Next session</span><strong>{{ $nextSession?->starts_at?->format('d M Y') ?? 'To be announced' }}</strong></div>
                    </div>
                    @if ($nextSession)
                        <a href="#sessions" class="as-btn as-btn--primary as-btn--block">Choose your session <x-ui.icon name="arrow-right" :size="16" /></a>
                    @else
                        <a href="mailto:{{ config('services.asah.contact_email') }}?subject={{ rawurlencode($course->title().' interest') }}" class="as-btn as-btn--primary as-btn--block">Register your interest <x-ui.icon name="arrow-right" :size="16" /></a>
                    @endif
                    <p class="as-summary__secure as-mt-4">Secure registration. If you have a question before booking, email <a href="mailto:{{ config('services.asah.contact_email') }}">{{ config('services.asah.contact_email') }}</a>.</p>
                </div>

                <div class="as-course-aside__card">
                    <h3>Bringing a team?</h3>
                    <p class="as-prose as-mt-3" style="font-size: 0.92rem;">We can shape this programme around your organisation's roles, context and work challenges.</p>
                    <a href="{{ route('for-teams') }}" wire:navigate class="as-text-link as-mt-4">Discuss team training <x-ui.icon name="arrow-right" :size="16" /></a>
                </div>
            </aside>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="as-section as-section--surface">
            <div class="as-container">
                <div class="as-section-head" data-reveal>
                    <div>
                        <p class="as-eyebrow">More training</p>
                        <h2>Other programmes worth exploring.</h2>
                    </div>
                    <p class="as-section-head__intro">Different questions lead to different starting points. Browse the rest of the current programme list.</p>
                </div>
                <div class="as-related">
                    @foreach ($related as $relatedCourse)
                        <div data-reveal data-reveal-delay="{{ $loop->index * 50 }}">
                            <x-training.course-card :course="$relatedCourse" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('partials.vision-ribbon', [
        'ribbonEyebrow' => 'Keep the curiosity going',
        'ribbonLead' => 'Every new skill opens',
        'ribbonAccent' => 'another possibility.',
        'ribbonCopy' => 'Choose a session when it fits, and keep experimenting with ideas along the way.',
        'ribbonHref' => route('play-lab'),
        'ribbonAction' => 'Explore the Play Lab',
    ])

    <section class="as-closing">
        <div class="as-container as-closing__inner">
            <div data-reveal>
                <p class="as-eyebrow as-eyebrow--light">Next step</p>
                <h2>Bring the learning back to real work.</h2>
                <p class="as-closing__copy as-mt-5">Choose a session, ask a question or talk to us about a team programme. We will help you find the most sensible way forward.</p>
                <div class="as-closing__actions">
                    <a href="{{ route('courses.index') }}" wire:navigate class="as-btn as-btn--light">See all AI training <x-ui.icon name="arrow-right" :size="16" /></a>
                    <a href="{{ route('for-teams') }}" wire:navigate class="as-btn as-btn--outline-light">Discuss team training</a>
                </div>
            </div>
            <x-brand.logo variant="reverse" alt="Asah" class="as-closing__mark" />
        </div>
    </section>
</div>
