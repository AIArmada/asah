@extends('layouts.app')

@section('content')
    @php($heroSession = $upcomingSessions->first())
    @php($heroEvent = $featuredPastTrainings->first())
    @php($heroMedia = $heroEvent?->featuredMedia)

    <section class="cinema-hero cinema-hero--portal">
        <div class="hero-art" aria-hidden="true">
            <img src="{{ asset('images/site/asah-home-hero-v2.webp') }}" alt="" data-parallax="0.18">
            <span class="hero-art__label">01 / A NEW WAY FORWARD</span>
        </div>

        <div class="container-shell hero-grid">
            <div class="hero-content">
                <div class="hero-kicker" data-reveal data-reveal-delay="0">
                    <strong>AI learning / 01</strong>
                    <span>Learn · Make · Impact</span>
                </div>
                <h1 class="hero-title hero-title--portal" data-reveal data-reveal-delay="80">What will you<br><em>make possible?</em></h1>
                <p class="hero-copy hero-copy--portal" data-reveal data-reveal-delay="150">Learn to think with AI, create with intention and turn one real question into a better next move.</p>
                <div class="hero-actions" data-reveal data-reveal-delay="220">
                    <a href="{{ route('courses.index') }}" wire:navigate class="button-lime">Explore AI training <span aria-hidden="true">↗</span></a>
                    <a href="{{ route('why-asah') }}" wire:navigate class="button-ghost">Why Asah <span aria-hidden="true">↗</span></a>
                </div>
                <div class="hero-commitment" data-reveal data-reveal-delay="290">
                    <span>For the curious.</span>
                    <span>For the ambitious.</span>
                    <span>For people who keep moving.</span>
                </div>
            </div>
        </div>

        <div class="hero-scroll-cue" aria-hidden="true"><span>Scroll to explore</span><i></i></div>

        @if ($heroSession)
            <div class="container-shell hero-signal-wrap">
                <div class="hero-session hero-session--portal" data-reveal data-reveal-delay="320">
                    <p class="hero-session__label">Next AI session / {{ \App\Support\OccurrenceBooking::modeLabel($heroSession) }}</p>
                    <p class="hero-session__title">{{ $heroSession->event->title }}</p>
                    <p class="hero-session__date">{{ $heroSession->starts_at->format('d M Y') }} · {{ \App\Support\OccurrenceBooking::location($heroSession) }}</p>
                </div>
            </div>
        @endif
    </section>

    <section class="spark-band">
        <div class="container-shell spark-band__grid" data-reveal>
            <div>
                <p class="eyebrow text-[#e1f16b]">A question to carry</p>
                <h2 class="spark-band__title mt-4">If AI gave you back one hour this week, where would you spend it?</h2>
            </div>
            <div class="spark-band__aside">
                <p>Big change often begins by noticing one small friction. Bring that question into the room and start there.</p>
                <a href="{{ route('why-asah') }}#spark" wire:navigate class="spark-band__link">Explore the spark room <span aria-hidden="true">↗</span></a>
            </div>
        </div>
    </section>

    <section class="home-path-section">
        <div class="container-shell">
            <div class="home-path-intro" data-reveal>
                <div>
                    <p class="eyebrow text-[#e1f16b]">Choose your way in</p>
                    <h2 class="home-path-title mt-4">One question.<br><em>Three ways forward.</em></h2>
                </div>
                <p>Start with the kind of change you want to make. Asah keeps the next step visible, whether you are learning for yourself, moving a team forward or looking for proof that this works in the real world.</p>
            </div>
            @php($storyUrl = $heroEvent ? route('past-trainings.show', $heroEvent) : route('past-trainings.index'))
            <div class="home-route-grid">
                <a href="{{ route('courses.index') }}" wire:navigate class="home-route-card" data-reveal data-reveal-delay="0">
                    <div class="home-route-card__top"><span>01</span><span>For individuals</span></div>
                    <div>
                        <h3>Learn for your own work.</h3>
                        <p>Find a course that helps you think clearer, create faster or turn data into a decision you can stand behind.</p>
                    </div>
                    <span class="home-route-card__link">Browse AI training <span aria-hidden="true">↗</span></span>
                </a>
                <a href="#contact" class="home-route-card home-route-card--accent" data-reveal data-reveal-delay="80">
                    <div class="home-route-card__top"><span>02</span><span>For organizations</span></div>
                    <div>
                        <h3>Move a team forward.</h3>
                        <p>Bring a real workflow, a real question or a real ambition. We shape the room around what your people need next.</p>
                    </div>
                    <span class="home-route-card__link">Start a conversation <span aria-hidden="true">↗</span></span>
                </a>
                <a href="{{ $storyUrl }}" wire:navigate class="home-route-card" data-reveal data-reveal-delay="160">
                    <div class="home-route-card__top"><span>03</span><span>See the proof</span></div>
                    <div>
                        <h3>See AI in the room.</h3>
                        <p>Step into a real training story from MATRADE — people, questions and practical movement in one room.</p>
                    </div>
                    <span class="home-route-card__link">Read the MATRADE story <span aria-hidden="true">↗</span></span>
                </a>
            </div>
            <div class="home-outcome-strip" data-reveal data-reveal-delay="220">
                <span>Leave with</span>
                <strong>One useful next step.</strong>
                <strong>Better decisions.</strong>
                <strong>Lighter work.</strong>
                <strong>More made real.</strong>
            </div>
        </div>
    </section>

    <section class="paper-section">
        <div class="container-shell">
            <div class="flex flex-col justify-between gap-7 lg:flex-row lg:items-end" data-reveal>
                <div>
                    <p class="eyebrow text-[#d76542]">AI training / The programme</p>
                    <h2 class="section-heading mt-4 max-w-[650px]">Start with the work<br>in front of <em>you.</em></h2>
                </div>
                <p class="section-intro">Our AI courses are made for people with real work, real deadlines and real problems. Start broad, then go deeper only where the work asks you to.</p>
            </div>

            <div class="course-grid">
                @forelse ($featuredCourses as $course)
                    @php($nextSession = $course->sessions->first())
                    <article class="course-card {{ $loop->first ? 'course-card--lead' : '' }}" data-reveal data-reveal-delay="{{ $loop->index * 80 }}">
                        <a href="{{ route('courses.show', $course->slug) }}" wire:navigate class="block">
                            <div class="course-card__visual">
                                <img src="{{ $course->hero_image_url }}" alt="{{ $course->title }}">
                                <span class="course-card__tag">{{ $course->category }}</span>
                                <div class="course-card__overlay">
                                    <h3>{{ $course->title }}</h3>
                                    <span>{{ $course->level === 'beginner' ? 'Beginner friendly' : 'Intermediate' }}</span>
                                </div>
                            </div>
                            <div class="course-card__body">
                                <p class="course-card__description">{{ $course->short_description }}</p>
                                <div class="course-card__meta">
                                    <div><small>Next session</small><strong>{{ $nextSession?->starts_at?->format('d M Y') ?? 'Coming soon' }}</strong></div>
                                    <div class="course-card__price"><small>Investment</small><strong>{{ $course->price_label }}</strong></div>
                                </div>
                            </div>
                        </a>
                    </article>
                @empty
                    <div class="empty-state">New programmes are being prepared. Check back soon.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="schedule-section">
        <div class="container-shell">
            <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end" data-reveal>
                <div><p class="eyebrow text-[#d76542]">Upcoming AI sessions</p><h2 class="section-heading mt-4">Find a time that <em>fits.</em></h2></div>
                <a href="{{ route('courses.index') }}" wire:navigate class="text-[10px] font-bold uppercase tracking-[0.15em] text-[#d76542] hover:text-[#151714]">All AI sessions ↗</a>
            </div>
            <div class="schedule-list">
                @forelse ($upcomingSessions as $session)
                    <a href="{{ route('courses.show', $session->event->slug) }}" wire:navigate class="schedule-row group" data-reveal data-reveal-delay="{{ $loop->index * 70 }}">
                        <div class="schedule-date"><strong>{{ $session->starts_at->format('d') }}</strong><span>{{ $session->starts_at->format('M Y') }}</span></div>
                        <div><h3 class="schedule-title">{{ $session->event->title }}</h3><p class="schedule-location mt-2">{{ \App\Support\OccurrenceBooking::modeLabel($session) }} · {{ \App\Support\OccurrenceBooking::location($session) }}</p></div>
                        <div class="flex items-center justify-between gap-6 sm:block sm:text-right"><p class="schedule-slots">{{ \App\Support\OccurrenceBooking::remainingSlots($session) }} spots left</p><p class="mt-2 text-sm font-bold">RM {{ number_format((\App\Support\OccurrenceBooking::priceCents($session) ?? 0) / 100, 0) }} <span class="schedule-arrow">→</span></p></div>
                    </a>
                @empty
                    <p class="py-10 text-center text-sm text-[#777a70]">No AI sessions are open right now.</p>
                @endforelse
            </div>
        </div>
    </section>

    @if ($featuredPastTrainings->isNotEmpty())
        @php($featuredEvent = $featuredPastTrainings->first())
        <section class="past-training-home">
            @if ($heroMedia?->media_type === 'image')
                <div class="past-training-home__backdrop" aria-hidden="true">
                    <img src="{{ route('past-trainings.media', [$featuredEvent, $heroMedia]) }}" alt="" data-parallax="0.06">
                </div>
            @endif
            <div class="container-shell">
                <div class="flex flex-col justify-between gap-7 lg:flex-row lg:items-end" data-reveal>
                    <div><p class="eyebrow text-[#d76542]">AI in action</p><h2 class="section-heading mt-4 max-w-[620px]">What we build<br><em>together.</em></h2></div>
                    <a href="{{ route('past-trainings.index') }}" wire:navigate class="text-[10px] font-bold uppercase tracking-[0.15em] text-[#d76542] hover:text-[#151714]">See all AI stories ↗</a>
                </div>
                <div class="past-training-home-grid {{ $featuredPastTrainings->count() === 1 ? 'past-training-home-grid--feature' : '' }}" data-reveal>
                    @foreach ($featuredPastTrainings as $event)
                        @php($eventMedia = $event->featuredMedia)
                        <a href="{{ route('past-trainings.show', $event) }}" class="past-training-home-card">
                            <div class="past-training-home-card__visual">
                                @if ($eventMedia?->media_type === 'image')
                                    <img src="{{ route('past-trainings.media', [$event, $eventMedia]) }}" alt="{{ $eventMedia->alt_text ?: $event->title }}" loading="lazy">
                                @else
                                    <div class="past-training-card__placeholder"><span>Asah<br>in action</span></div>
                                @endif
                            </div>
                            <div class="past-training-home-card__body">
                                <p>{{ $event->organization }}</p>
                                <h3>{{ $event->title }}</h3>
                                @if ($event->summary)
                                    <p class="past-training-home-card__summary">{{ $event->summary }}</p>
                                @endif
                                <div class="past-training-home-card__meta">
                                    <span>{{ $event->date_label }}</span>
                                    @if ($event->media->isNotEmpty())
                                        <span>{{ $event->media->count() }} moments</span>
                                    @endif
                                </div>
                                <span class="past-training-home-card__link">See the AI story <span aria-hidden="true">↗</span></span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="lime-cta">
        <div class="container-shell flex flex-col items-start justify-between gap-8 sm:flex-row sm:items-end" data-reveal>
            <div><p class="eyebrow text-[#d76542]">Your next move</p><h2 class="mt-4">One question can<br><em>change how you work.</em></h2></div>
            <div class="home-cta-actions">
                <a href="{{ route('courses.index') }}" wire:navigate class="button-dark">Explore public sessions <span aria-hidden="true">↗</span></a>
                <a href="mailto:{{ config('services.asah.contact_email') }}" class="home-cta-link">Bring Asah to your team <span aria-hidden="true">↗</span></a>
            </div>
        </div>
    </section>
@endsection
