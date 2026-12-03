@extends('layouts.app')

@section('content')
    @php
        $heroMedia = $event->publishedImages->first();
        $isIllustration = $heroMedia === null;
        $coverImage = $heroMedia
            ? route('past-trainings.media', [$event, $heroMedia])
            : (config('asah.story_covers.'.$event->slug) ? asset(config('asah.story_covers.'.$event->slug)) : asset('images/artwork/scene-team-learning.jpg'));
        $outcomes = is_array($event->outcomes) ? $event->outcomes : [];
        $gallery = $event->publishedImages;
        $videos = $event->publishedMedia->filter(fn ($media): bool => $media->safe_external_url !== null);
        $articleSchema = [
            '@'.'context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $event->title,
            'description' => $event->summary,
            'datePublished' => $event->event_date?->toDateString() ?? $event->created_at?->toDateString(),
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'Asah',
                'url' => route('home'),
            ],
            'mainEntityOfPage' => route('past-trainings.show', $event),
        ];

        if ($coverImage) {
            $articleSchema['image'] = $coverImage;
        }
    @endphp

    @push('head')
        <script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    @endpush

    <section class="as-story-detail__hero">
        <div class="as-container">
            <nav class="as-breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" wire:navigate>Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('past-trainings.index') }}" wire:navigate>Real AI Stories</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">{{ $event->title }}</span>
            </nav>

            <div class="as-story-detail__grid">
                <div class="as-story-detail__copy" data-reveal>
                    <p class="as-eyebrow as-eyebrow--light">{{ $event->organization ?: 'Real AI story' }}</p>
                    <p class="as-story-detail__intro-tag">One real session. Many moments of discovery.</p>
                    <h1>{{ $event->title }}</h1>
                    @if ($event->summary)
                        <p class="as-lead as-mt-5">{{ $event->summary }}</p>
                    @endif
                    <div class="as-story-detail__meta">
                        @if ($event->date_label)<span>{{ $event->date_label }}</span>@endif
                        @if ($event->format)<span>{{ $event->format }}</span>@endif
                        @if ($event->venue)<span>{{ $event->venue }}</span>@endif
                    </div>
                    <div class="as-page-hero__actions">
                        <a href="#the-story" class="as-btn as-btn--light as-btn--lg">Read the story <span aria-hidden="true">↓</span></a>
                        <a href="{{ route('for-teams') }}" wire:navigate class="as-btn as-btn--outline-light as-btn--lg">Bring ASAH to your organisation</a>
                    </div>
                </div>

                <div class="as-story-detail__media" data-reveal data-reveal-delay="80">
                    @if ($coverImage)
                        <img src="{{ $coverImage }}" alt="{{ $heroMedia ? ($heroMedia->alt_text ?: $event->title) : 'Editorial illustration of a learning workshop' }}" fetchpriority="high">
                        @if ($isIllustration)
                            <span class="as-story-detail__caption">Editorial illustration</span>
                        @endif
                    @else
                        <div class="as-card__facet-fallback" style="height: 100%;">
                            <x-facets.six :labelled="false" />
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section id="the-story" class="as-section">
        <div class="as-container as-story-body">
            <aside class="as-story-body__aside" data-reveal>
                <span class="as-story-body__label">The context</span>
                <h2>What happened in the room.</h2>
                @if ($event->audience)
                    <div>
                        <span class="as-story-body__label">Who took part</span>
                        <p class="as-prose as-mt-2">{{ $event->audience }}</p>
                    </div>
                @endif
                @if ($event->venue)
                    <div>
                        <span class="as-story-body__label">Where</span>
                        <p class="as-prose as-mt-2">{{ $event->venue }}</p>
                    </div>
                @endif
                @if ($event->date_label)
                    <div>
                        <span class="as-story-body__label">When</span>
                        <p class="as-prose as-mt-2">{{ $event->date_label }}</p>
                    </div>
                @endif
            </aside>

            <div data-reveal data-reveal-delay="70">
                @if ($event->story)
                    <div class="as-story-copy">{!! nl2br(e($event->story)) !!}</div>
                @else
                    <p class="as-prose">The full story for this session is being prepared. In the meantime, the outcomes and images below show what the work involved.</p>
                @endif
            </div>
        </div>
    </section>

    @if ($outcomes !== [])
        <section class="as-section as-section--surface">
            <div class="as-container as-story-outcomes">
                <div data-reveal>
                    <p class="as-eyebrow">What people carried forward</p>
                    <h2>Observable learning, not invented impact.</h2>
                    <p class="as-prose as-mt-5">These are the outcomes recorded for this session. They describe what participants experienced or worked on, not a guaranteed business result.</p>
                </div>
                <ul class="as-story-outcomes__list" data-reveal data-reveal-delay="70">
                    @foreach ($outcomes as $outcome)
                        <li>{{ is_array($outcome) ? ($outcome['outcome'] ?? '') : $outcome }}</li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    @if ($event->testimonial_quote && $event->testimonial_consent_at)
        <section class="as-section">
            <div class="as-container as-container--reading" data-reveal>
                <p class="as-eyebrow">In their words</p>
                <blockquote class="as-quote">
                    "{{ $event->testimonial_quote }}"
                    <footer>
                        {{ $event->testimonial_name ?: 'Participant' }}@if ($event->testimonial_role), {{ $event->testimonial_role }}@endif
                        @if ($event->testimonial_organization) · {{ $event->testimonial_organization }}@endif
                    </footer>
                </blockquote>
            </div>
        </section>
    @endif

    @if ($gallery->isNotEmpty() || $videos->isNotEmpty())
        <section class="as-section as-section--surface">
            <div class="as-container">
                <div class="as-section-head" data-reveal>
                    <div>
                        <p class="as-eyebrow">From the room</p>
                        <h2>People, practice and the work in between.</h2>
                    </div>
                    <p class="as-section-head__intro">Photographs are published with permission. They show the session as it happened, not a staged representation of it.</p>
                </div>
                @if ($gallery->isNotEmpty())
                    <div class="as-story-gallery">
                        @foreach ($gallery as $media)
                            <figure data-reveal data-reveal-delay="{{ $loop->index * 30 }}">
                                <img src="{{ route('past-trainings.media', [$event, $media]) }}" alt="{{ $media->alt_text ?: $event->title }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                                @if ($media->caption)
                                    <figcaption>{{ $media->caption }}</figcaption>
                                @endif
                            </figure>
                        @endforeach
                    </div>
                @endif

                @if ($videos->isNotEmpty())
                    <div class="as-grid as-grid--3 as-mt-6">
                        @foreach ($videos as $video)
                            <a href="{{ $video->safe_external_url }}" target="_blank" rel="noopener noreferrer" class="as-video-card">
                                <span class="as-video-card__play" aria-hidden="true">▶</span>
                                <span>
                                    <small>Watch</small>
                                    <strong>{{ $video->caption ?: 'Session video' }}</strong>
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

    @include('partials.vision-ribbon', [
        'ribbonEyebrow' => 'The next discovery',
        'ribbonLead' => 'Imagine what a room full of curious people',
        'ribbonAccent' => 'could explore together.',
        'ribbonCopy' => 'Bring your team\'s questions, ambitions and real work. We will shape an experience around them.',
        'ribbonHref' => route('for-teams'),
        'ribbonAction' => 'Explore team training',
    ])

    <section class="as-closing">
        <div class="as-container as-closing__inner">
            <div data-reveal>
                <p class="as-eyebrow as-eyebrow--light">Your team could be next</p>
                <h2>Bring a real challenge into a room built for practice.</h2>
                <p class="as-closing__copy as-mt-5">Tell us what your people are trying to improve. We will shape a session around the work, not a generic slide deck.</p>
                <div class="as-closing__actions">
                    <a href="{{ route('for-teams') }}" wire:navigate class="as-btn as-btn--light as-btn--lg">Discuss team training <x-ui.icon name="arrow-right" :size="16" /></a>
                    <a href="{{ route('past-trainings.index') }}" wire:navigate class="as-btn as-btn--outline-light as-btn--lg">Back to all stories</a>
                </div>
            </div>
            <x-brand.logo variant="reverse" alt="Asah" class="as-closing__mark" />
        </div>
    </section>
@endsection
