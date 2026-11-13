@extends('layouts.app')

@section('content')
    @php
        $eventItems = collect($events->items());
        $featuredStory = $eventItems->first();
        $featuredMedia = $featuredStory?->featuredMedia;
        $hasRealFeaturedPhoto = $featuredMedia?->media_type === 'image';
        $featuredImage = $hasRealFeaturedPhoto
            ? route('past-trainings.media', [$featuredStory, $featuredMedia])
            : ($featuredStory && config('asah.story_covers.'.$featuredStory->slug)
                ? asset(config('asah.story_covers.'.$featuredStory->slug))
                : asset('images/asah-v2/scene-team-learning.jpg'));

        $heroMedia = $featuredStory?->media
            ?->where('media_type', 'image')
            ->values()
            ->get(1) ?? $featuredMedia;
        $hasRealHeroPhoto = $heroMedia?->media_type === 'image';
        $heroImage = $hasRealHeroPhoto
            ? route('past-trainings.media', [$featuredStory, $heroMedia])
            : $featuredImage;
        $remainingStories = $eventItems->skip(1);
        $consentedQuotes = $eventItems->filter(fn ($event) => filled($event->testimonial_quote) && filled($event->testimonial_consent_at))->values();
    @endphp

    <section class="as-page-hero as-page-hero--stories" aria-labelledby="stories-title">
        <div class="as-container as-page-hero__inner">
            <div class="as-page-hero__copy" data-reveal>
                <p class="as-eyebrow">Real AI stories</p>
                <h1 id="stories-title">Real rooms. Real people. New possibilities.</h1>
                <p class="as-lead as-page-hero__lead">Every new skill starts with someone willing to give it a try. Explore documented ASAH sessions, the questions that came into the room and the work people practised together.</p>
                <div class="as-page-hero__actions">
                    <a href="#stories" class="as-btn as-btn--primary as-btn--lg">Explore the stories <span aria-hidden="true">↓</span></a>
                    <a href="{{ route('for-teams') }}" wire:navigate class="as-btn as-btn--secondary as-btn--lg">Bring ASAH to your team</a>
                </div>
            </div>
            <div class="as-page-hero__art as-stories-hero-art" data-reveal data-reveal-delay="80" data-asah-motion="editorial-image">
                @if ($heroImage)
                    <img src="{{ $heroImage }}" alt="{{ $hasRealHeroPhoto ? ($heroMedia->alt_text ?: $featuredStory->title) : 'Editorial illustration of a trainer speaking to learners' }}" fetchpriority="high">
                    @if ($hasRealHeroPhoto)
                        <span class="as-stories-hero-art__stamp"><x-ui.icon name="shield-check" :size="15" /> Real session</span>
                    @else
                        <span class="as-stories-hero-art__stamp">Editorial illustration</span>
                    @endif
                @else
                    <x-facets.six />
                @endif
            </div>
        </div>
    </section>

    <section id="stories" class="as-section">
        <div class="as-container">
            @if ($featuredStory)
                @php($featuredMedia = $featuredStory->featuredMedia)
                <div class="as-stories-feature" data-reveal>
                    <div class="as-stories-feature__media">
                        @if ($featuredMedia?->media_type === 'image')
                            <img src="{{ route('past-trainings.media', [$featuredStory, $featuredMedia]) }}" alt="{{ $featuredMedia->alt_text ?: $featuredStory->title }}" loading="lazy">
                        @elseif (config('asah.story_covers.'.$featuredStory->slug))
                            <img src="{{ asset(config('asah.story_covers.'.$featuredStory->slug)) }}" alt="" loading="lazy">
                        @else
                            <img src="{{ asset('images/asah-v2/scene-team-learning.jpg') }}" alt="" loading="lazy">
                            <span class="as-card__art-note">Editorial illustration</span>
                        @endif
                    </div>
                    <div class="as-stories-feature__body">
                        <p class="as-eyebrow">Featured story</p>
                        <h2>{{ $featuredStory->title }}</h2>
                        <div class="as-feature-story__meta">
                            @if ($featuredStory->organization)<span>{{ $featuredStory->organization }}</span>@endif
                            @if ($featuredStory->date_label)<span>{{ $featuredStory->date_label }}</span>@endif
                            @if ($featuredStory->format)<span>{{ $featuredStory->format }}</span>@endif
                        </div>
                        @if ($featuredStory->summary)
                            <p>{{ $featuredStory->summary }}</p>
                        @endif
                        <div class="as-mt-3">
                            <a href="{{ route('past-trainings.show', $featuredStory) }}" wire:navigate class="as-btn as-btn--primary">Read the story <x-ui.icon name="arrow-right" :size="16" /></a>
                        </div>
                    </div>
                </div>
            @endif

            @if ($remainingStories->isNotEmpty())
                <div class="as-section-head as-mt-8" data-reveal>
                    <div>
                        <p class="as-eyebrow">More from the archive</p>
                        <h2>Different contexts. The same commitment to real practice.</h2>
                    </div>
                    <p class="as-section-head__intro">Explore the questions, exercises and lessons behind each session.</p>
                </div>

                <div class="as-story-grid">
                    @foreach ($remainingStories as $event)
                        @php($media = $event->featuredMedia)
                        @php($cover = $media?->media_type === 'image'
                            ? route('past-trainings.media', [$event, $media])
                            : (config('asah.story_covers.'.$event->slug) ? asset(config('asah.story_covers.'.$event->slug)) : null))
                        <a href="{{ route('past-trainings.show', $event) }}" wire:navigate class="as-card as-card--link" data-reveal data-reveal-delay="{{ $loop->index * 50 }}">
                            <div class="as-card__media">
                                @if ($cover)
                                    <img src="{{ $cover }}" alt="" loading="lazy">
                                @else
                                    <img src="{{ asset('images/asah-v2/scene-workshop-discussion.jpg') }}" alt="" loading="lazy">
                                    <span class="as-card__art-note">Illustrative visual</span>
                                @endif
                                @if ($event->organization)
                                    <span class="as-card__tag">{{ $event->organization }}</span>
                                @endif
                            </div>
                            <div class="as-card__body">
                                <h3 class="as-card__title">{{ $event->title }}</h3>
                                @if ($event->summary)
                                    <p class="as-card__copy">{{ \Illuminate\Support\Str::limit($event->summary, 160) }}</p>
                                @endif
                                <div class="as-card__meta">
                                    <span>{{ $event->date_label ?: 'Recent session' }}</span>
                                    <span>{{ $event->format ?: 'Practical training' }}</span>
                                </div>
                                <span class="as-card__cta">Read the story <x-ui.icon name="arrow-right" :size="16" /></span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif

            @if ($eventItems->isEmpty())
                <div class="as-empty as-empty--story-art" data-reveal>
                    <h3>The stories are being gathered.</h3>
                    <p>We are documenting real sessions and the lessons people carried back into their work. In the meantime, see how the ASAH method works.</p>
                    <div class="as-empty__actions">
                        <a href="{{ route('why-asah') }}" wire:navigate class="as-btn as-btn--primary">Discover our approach</a>
                    </div>
                </div>
            @endif

            @if ($consentedQuotes->isNotEmpty())
                <div class="as-mt-8" data-reveal>
                    <p class="as-eyebrow">In their words</p>
                    <h2>What participants chose to share.</h2>
                    <div class="as-story-quotes as-mt-5">
                        @foreach ($consentedQuotes->take(3) as $event)
                            <blockquote>
                                <p>“{{ $event->testimonial_quote }}”</p>
                                <footer>
                                    {{ $event->testimonial_name ?: 'Participant' }}@if ($event->testimonial_role), {{ $event->testimonial_role }}@endif
                                    @if ($event->organization) · {{ $event->organization }}@endif
                                </footer>
                            </blockquote>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($events->hasPages())
                <div class="as-pagination">
                    {{ $events->links() }}
                </div>
            @endif
        </div>
    </section>

    @include('partials.vision-ribbon', [
        'ribbonEyebrow' => 'Your story starts with one step',
        'ribbonLead' => 'A workshop can end.',
        'ribbonAccent' => 'Curiosity keeps going.',
        'ribbonCopy' => 'See where your next question could lead you. Explore practical AI learning or bring a session to your team.',
        'ribbonHref' => route('courses.index'),
        'ribbonAction' => 'Find your training',
    ])

    <section class="as-closing">
        <div class="as-container as-closing__inner">
            <div data-reveal>
                <p class="as-eyebrow as-eyebrow--light">Your story could be next</p>
                <h2>Let's create a useful learning story together.</h2>
                <p class="as-closing__copy as-mt-5">Bring a real challenge, a team and a willingness to practise. We will build the session around the work that matters.</p>
                <div class="as-closing__actions">
                    <a href="{{ route('for-teams') }}" wire:navigate class="as-btn as-btn--light as-btn--lg">Start a conversation <x-ui.icon name="arrow-right" :size="16" /></a>
                    <a href="{{ route('courses.index') }}" wire:navigate class="as-btn as-btn--outline-light as-btn--lg">View all training</a>
                </div>
            </div>
            <x-brand.logo variant="reverse" alt="Asah" class="as-closing__mark" />
        </div>
    </section>
@endsection
