@extends('layouts.app')

@section('content')
    @php($heroEvent = $featuredPastTrainings->first())
    @php($heroMedia = $heroEvent?->featuredMedia)
    @php($homeHero = asset('images/generated/asah-home-hero-v4.webp'))
    @php($courseImages = [
        'ai-data-masterclass' => asset('images/generated/asah-ai-data-hero-v3.webp'),
        'ai-awakening' => asset('images/generated/asah-ai-awakening-hero-v3.webp'),
        'ai-brand-makeover-101' => asset('images/generated/asah-brand-makeover-hero-v3.webp'),
    ])
    @php($courseCopy = [
        'ai-data-masterclass' => [
            'hook' => 'Stop staring at data. Start getting answers from it.',
            'description' => 'Learn to clean, understand, analyse, visualise and turn everyday data into useful decisions with AI — even if you are not a data person.',
            'cta' => 'Explore AI + Data',
        ],
        'ai-awakening' => [
            'hook' => 'Understand AI before the gap gets wider.',
            'description' => 'A practical foundation for people who want to understand what AI can really do, where it fits into their work and how to start using it confidently.',
            'cta' => 'Start With AI',
        ],
        'ai-brand-makeover-101' => [
            'hook' => 'Your brand does not need more content. It needs more clarity.',
            'description' => 'Use AI to examine your positioning, message, visual direction and customer perception — then rebuild your brand around what makes it worth choosing.',
            'cta' => 'Rework My Brand',
        ],
    ])

    <section class="hero hero--home reference-hero">
        <div class="hero__art" aria-hidden="true"><img src="{{ $homeHero }}" alt=""></div>
        <div class="container-shell hero__inner">
            <div class="hero__content" data-reveal>
                <p class="hero__eyebrow">Practical AI training for real work</p>
                <h1 class="hero__title">Work better with AI.<br><em>Not someday. Starting now.</em></h1>
                <p class="hero__lead">Learn how to use AI to think clearer, work faster, create better and make smarter decisions — through practical training built around the work you actually do.</p>
                <p class="hero__reassurance">No technical background required. No endless theory. Just useful skills, real examples and hands-on practice you can apply immediately.</p>
                <div class="hero__actions">
                    <a href="{{ route('courses.index') }}" wire:navigate class="btn--lime">Find My AI Training <span aria-hidden="true">→</span></a>
                    <a href="#sessions" class="btn--outline">See Upcoming Sessions <span aria-hidden="true">↓</span></a>
                </div>
                <p class="hero__micro">Practical <span>·</span> Hands-on <span>·</span> Built for real work</p>
            </div>
            <p class="hero__side-note">People<br>Ideas<br>Skills<br><strong>A brighter tomorrow.</strong></p>
        </div>
    </section>

    <section class="home-path-section reference-light-section">
        <div class="container-shell">
            <div class="home-path-intro" data-reveal>
                <div>
                    <p class="eyebrow eyebrow--orange">Start where you are</p>
                    <h2 class="home-path-title">Start with where you are.<br><em>Move toward what you need.</em></h2>
                </div>
                <p>Different goals need different kinds of AI learning.</p>
            </div>

            @php($storyUrl = $heroEvent ? route('past-trainings.show', $heroEvent) : route('past-trainings.index'))
            <div class="home-route-grid">
                <a href="{{ route('courses.index') }}" wire:navigate class="home-route-card" data-reveal data-reveal-delay="0">
                    <div class="home-route-card__image"><img src="{{ asset('images/generated/asah-individual-training-v3.webp') }}" alt="Malaysian professional building AI skills at a laptop" loading="lazy"></div>
                    <div class="home-route-card__body">
                        <div class="home-route-card__top"><span>01</span><span>For individuals</span></div>
                        <h3>Learn for your own work.</h3>
                        <h4>Get better at the work already on your desk.</h4>
                        <p>Learn practical ways to research, write, analyse, plan, create and solve problems faster with AI.</p>
                        <span class="home-route-card__link">Build My AI Skills <span aria-hidden="true">→</span></span>
                    </div>
                </a>
                <a href="{{ route('home') }}#contact" class="home-route-card" data-reveal data-reveal-delay="70">
                    <div class="home-route-card__image"><img src="{{ asset('images/generated/asah-team-training-v3.webp') }}" alt="Malaysian professional team collaborating around a table" loading="lazy"></div>
                    <div class="home-route-card__body">
                        <div class="home-route-card__top"><span>02</span><span>For organisations</span></div>
                        <h3>Move a team forward.</h3>
                        <h4>Turn scattered AI use into a smarter way of working.</h4>
                        <p>Give your team a shared understanding, practical workflows and the confidence to use AI responsibly.</p>
                        <span class="home-route-card__link">Train My Team <span aria-hidden="true">→</span></span>
                    </div>
                </a>
                <a href="{{ $storyUrl }}" wire:navigate class="home-route-card" data-reveal data-reveal-delay="140">
                    <div class="home-route-card__image"><img src="{{ asset('images/generated/asah-live-session-v3.webp') }}" alt="Professionals learning together in a live AI session" loading="lazy"></div>
                    <div class="home-route-card__body">
                        <div class="home-route-card__top"><span>03</span><span>Real AI stories</span></div>
                        <h3>See AI in the room.</h3>
                        <h4>Sometimes the fastest way to learn is to be in the room.</h4>
                        <p>Join a hands-on session, ask real questions, try the tools yourself and leave knowing what to do next.</p>
                        <span class="home-route-card__link">Find a Session <span aria-hidden="true">→</span></span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <section class="feature-section home-feature-section">
        <div class="container-shell">
            <div class="section-header" data-reveal>
                <div>
                    <p class="eyebrow">Choose your next move</p>
                    <h2 class="section-heading mt-4">Choose the problem you want<br>AI to help you <em>solve.</em></h2>
                </div>
                <p>Every ASAH programme starts with a different work challenge.<br><a href="{{ route('courses.index') }}" wire:navigate class="arrow-link mt-4">Explore all training <span aria-hidden="true">→</span></a></p>
            </div>

            <div class="home-feature-grid">
                @forelse ($featuredCourses as $course)
                    @php($nextSession = $course->sessions->first())
                    @php($copy = $courseCopy[$course->slug] ?? ['hook' => $course->short_description, 'description' => $course->short_description, 'cta' => 'Explore the programme'])
                    @php($courseImage = $courseImages[$course->slug] ?? asset('images/generated/asah-catalog-hero-v1.webp'))
                    <article class="home-feature-card" data-reveal data-reveal-delay="{{ $loop->index * 70 }}">
                        <a href="{{ route('courses.show', $course->slug) }}" wire:navigate>
                            <div class="home-feature-card__image">
                                <img src="{{ $courseImage }}" alt="{{ $course->title }}" loading="lazy">
                                <span class="home-feature-card__tag">{{ $course->category ?: 'AI Training' }}</span>
                                <span class="home-feature-card__arrow" aria-hidden="true">↗</span>
                            </div>
                            <div class="home-feature-card__body">
                                <h3>{{ $copy['hook'] }}</h3>
                                <p>{{ $copy['description'] }}</p>
                                <div class="home-feature-card__meta">
                                    <span>{{ $nextSession?->starts_at?->format('d M Y') ?? 'Coming soon' }}</span>
                                    <strong>{{ $course->price_label }}</strong>
                                </div>
                                <span class="home-feature-card__cta">{{ $copy['cta'] }} <span aria-hidden="true">→</span></span>
                            </div>
                        </a>
                    </article>
                @empty
                    <div class="empty-state">New programmes are being prepared. Check back soon.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="sessions" class="home-schedule-section">
        <div class="container-shell home-schedule-grid">
            <div data-reveal>
                <p class="eyebrow eyebrow--orange">Upcoming sessions</p>
                <h2 class="section-heading mt-4">Your next move could already be <em>on the calendar.</em></h2>
                <p class="section-copy mt-5">Choose a session that fits your goal. Seats are intentionally limited so the learning stays practical and interactive.</p>
            </div>
            <div class="home-session-list" data-reveal data-reveal-delay="80">
                @forelse ($upcomingSessions as $session)
                    @php($sessionCourse = new \App\Support\EventPresenter($session->event))
                    <a href="{{ route('courses.show', $session->event->slug) }}" wire:navigate class="home-session-row">
                        <div class="home-session-date"><strong>{{ $session->starts_at->format('d') }}</strong><span>{{ $session->starts_at->format('M Y') }}</span></div>
                        <div class="home-session-main"><h3>{{ $sessionCourse->title() }}</h3><p>{{ \App\Support\OccurrenceBooking::modeLabel($session) }} · {{ \App\Support\OccurrenceBooking::location($session) }}</p></div>
                        <div class="home-session-price"><strong>RM {{ number_format((\App\Support\OccurrenceBooking::priceCents($session) ?? 0) / 100, 0) }}</strong><span>{{ \App\Support\OccurrenceBooking::remainingSlots($session) }} spots</span></div>
                        <span class="home-session-action">Reserve <span aria-hidden="true">→</span></span>
                    </a>
                @empty
                    <div class="empty-state">No public sessions are open right now.</div>
                @endforelse
            </div>
        </div>
    </section>

    @if ($heroEvent)
        <section class="home-proof-section">
            <div class="container-shell home-proof-grid">
                <div class="home-proof-media" data-reveal>
                    @if ($heroMedia?->media_type === 'image')
                        <img src="{{ route('past-trainings.media', [$heroEvent, $heroMedia]) }}" alt="{{ $heroMedia->alt_text ?: $heroEvent->title }}" loading="lazy">
                    @else
                        <img src="{{ asset('images/generated/asah-matrade-hero-v1.webp') }}" alt="Malaysian professionals learning together in a MATRADE AI training session" loading="lazy">
                    @endif
                    <span class="home-proof-media__stamp">AI in<br>real work</span>
                </div>
                <div class="home-proof-copy" data-reveal data-reveal-delay="90">
                    <p class="eyebrow eyebrow--orange">AI in real work</p>
                    <h2 class="section-heading mt-4">This is what AI training looks like when it reaches <em>real work.</em></h2>
                    <span class="home-proof-copy__label">{{ $heroEvent->organization ?: 'MATRADE' }}</span>
                    <h3>{{ $heroEvent->title }}</h3>
                    <p>Directors, deputy directors and team members from MATRADE Malaysia and international offices came together to explore where AI fits into the work they already do.</p>
                    <p>The session moved beyond “what is AI?” into practical applications across research, communication, content, productivity and everyday decision-making.</p>
                    <ul class="home-proof-list"><li>Practical examples</li><li>Hands-on exploration</li><li>Real workplace questions</li><li>Immediate use cases</li></ul>
                    <a href="{{ route('past-trainings.show', $heroEvent) }}" class="arrow-link mt-7">See what happened <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </section>
    @endif

    <section class="cta-band">
        <div class="container-shell cta-band__inner" data-reveal>
            <div>
                <p class="eyebrow eyebrow--lime">A brighter tomorrow starts here</p>
                <h2 class="cta-band__title">Do not just keep up with AI.<br>Get better <em>because of it.</em></h2>
                <p class="cta-band__copy">Start with one skill, one problem or one team. We’ll help you find the right next move.</p>
            </div>
            <div class="flex flex-wrap gap-3"><a href="{{ route('courses.index') }}" wire:navigate class="btn--lime">Find My Training <span aria-hidden="true">→</span></a><a href="#contact" class="btn--outline">Train My Team <span aria-hidden="true">→</span></a></div>
        </div>
    </section>
@endsection
