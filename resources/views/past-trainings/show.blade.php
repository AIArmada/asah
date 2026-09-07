@extends('layouts.app')

@section('content')
    @php($heroMedia = $event->featuredMedia)
    @php($outcomes = is_array($event->outcomes) ? $event->outcomes : [])
    @php($storyBackdrop = match (true) {
        $event->organization === 'MATRADE' => asset('images/generated/asah-matrade-hero-v1.webp'),
        $event->slug === 'ai-awakening' => asset('images/generated/asah-ai-awakening-hero-v3.webp'),
        $event->slug === 'ai-brand-makeover-101' => asset('images/generated/asah-brand-makeover-hero-v3.webp'),
        default => asset('images/generated/asah-live-session-v3.webp'),
    })
    @php($fallbackHero = match ($event->slug) {
        'ai-awakening' => asset('images/generated/asah-ai-awakening-hero-v3.webp'),
        'ai-brand-makeover-101' => asset('images/generated/asah-brand-makeover-hero-v3.webp'),
        default => asset('images/generated/asah-live-session-v3.webp'),
    })
    @php($storyTitle = $event->organization === 'MATRADE' ? ['From understanding AI to seeing', 'where it fits in the work.'] : ['From real questions to', 'a more possible next move.'])

    <section class="story-detail-hero story-detail-hero--immersive">
        <div class="story-detail-hero__backdrop" aria-hidden="true"><img src="{{ $storyBackdrop }}" alt=""><span></span></div>
        <div class="container-shell story-detail-hero__inner">
            <a href="{{ route('past-trainings.index') }}" class="detail-hero__back">← All real AI stories</a>
            <div class="story-detail-hero__content" data-reveal>
                <div class="story-detail-hero__copy">
                    <p class="eyebrow eyebrow--lime">Case study · {{ $event->organization ?: 'Asah in action' }}</p>
                    <h1>{{ $event->title }}</h1>
                    <h2>{{ $storyTitle[0] }}<br><em>{{ $storyTitle[1] }}</em></h2>
                    @if ($event->summary)<p class="story-detail-hero__summary">{{ $event->summary }}</p>@endif
                    <div class="detail-hero__actions"><a href="#the-story" class="btn--lime">Read the Story <span aria-hidden="true">↓</span></a><a href="{{ route('courses.index') }}" wire:navigate class="btn--outline">Bring AI to Your Organisation <span aria-hidden="true">→</span></a></div>
                    <div class="detail-hero__features"><span><strong>{{ $event->format ?: 'In-person' }}</strong>Learning format</span><span><strong>{{ $event->date_label ?: 'Real session' }}</strong>When it happened</span><span><strong>Practical</strong>Workplace focus</span></div>
                </div>
                <div class="story-detail-hero__visual">
                    @if ($heroMedia?->media_type === 'image')<img src="{{ route('past-trainings.media', [$event, $heroMedia]) }}" alt="{{ $heroMedia->alt_text ?: $event->title }}">@else<img src="{{ $fallbackHero }}" alt="{{ $event->title }}">@endif
                    <span class="story-detail-hero__visual-caption">People<br>Skills<br><strong>Real impact.</strong></span>
                </div>
            </div>
        </div>
    </section>

    <section id="the-story" class="story-story reference-light-section">
        <div class="container-shell story-story__layout" data-reveal>
            <div class="story-story__headline"><p class="eyebrow eyebrow--orange">The story</p><h2 class="section-heading mt-4">A room full of<br><em>possibility.</em></h2><p class="story-story__pullquote">“AI is not about replacing people. But about empowering them to go further.”</p><small>— Asah Training Team</small></div>
            <div class="story-story__copy">
                @if ($event->audience)<p class="story-story__label">Who was in the room</p><p class="story-story__audience">{{ $event->audience }}</p>@endif
                @if ($event->story)<div class="story-copy">{!! nl2br(e($event->story)) !!}</div>@endif
                <div class="story-story__highlight"><strong>People.</strong><span>Skills.</span><em>Real impact.</em></div>
            </div>
        </div>
    </section>

    @if ($outcomes)
        <section class="story-outcomes-section">
            <div class="container-shell story-outcomes-layout" data-reveal><div><p class="eyebrow eyebrow--orange">Key outcomes</p><h2 class="section-heading mt-4">What moved<br><em>forward.</em></h2><p class="section-copy mt-5">The strongest sessions leave people with more than notes. They leave with a shared language, useful experiments and a clearer sense of what comes next.</p></div><ul class="story-outcomes-list">@foreach ($outcomes as $outcome)<li><span aria-hidden="true">✓</span><p>{{ $outcome }}</p></li>@endforeach</ul></div>
        </section>
    @endif

    <section class="story-impact">
        <div class="container-shell story-impact__inner" data-reveal><div><p class="eyebrow eyebrow--lime">Impact at a glance</p><h2>Real people.<br><em>Real progress.</em></h2></div><div class="story-impact__facts"><div class="story-impact__fact"><strong>People</strong><span>{{ $event->audience ? 'Different roles in one room' : 'Learning together' }}</span></div><div class="story-impact__fact"><strong>Practical</strong><span>{{ $event->format ?: 'Hands-on learning' }}</span></div><div class="story-impact__fact"><strong>{{ count($outcomes) ?: 'One' }}</strong><span>{{ count($outcomes) === 1 ? 'clear outcome carried forward' : 'outcomes carried forward' }}</span></div><div class="story-impact__fact"><strong>Next</strong><span>A more capable way of working</span></div></div></div>
    </section>

    @if ($event->testimonial_quote && $event->testimonial_consent_at)
        <section class="story-testimonial"><div class="container-shell" data-reveal><p class="eyebrow eyebrow--orange">What participants said</p><blockquote>“{{ $event->testimonial_quote }}”</blockquote>@if ($event->testimonial_name)<p class="story-testimonial__byline">{{ $event->testimonial_name }}@if ($event->testimonial_role), {{ $event->testimonial_role }}@endif @if ($event->testimonial_organization), {{ $event->testimonial_organization }}@endif</p>@endif</div></section>
    @else
        <section class="story-activities reference-light-section"><div class="container-shell story-activities__layout" data-reveal><div><p class="eyebrow eyebrow--orange">The moments that stay</p><h2 class="section-heading mt-4">Learning becomes real<br>when people <em>try it together.</em></h2></div><div class="story-activities__grid"><article><span>01</span><h3>Real questions</h3><p>People brought the work they wanted to make better.</p></article><article><span>02</span><h3>Shared practice</h3><p>Teams explored practical tools, examples and possibilities.</p></article><article><span>03</span><h3>One next move</h3><p>Everyone left with a clearer way to continue.</p></article></div></div></section>
    @endif

    @if ($event->media->isNotEmpty())
        <section class="story-gallery reference-light-section"><div class="container-shell" data-reveal><div class="story-gallery__header"><div><p class="eyebrow eyebrow--orange">The moments that stay</p><h2 class="section-heading mt-4">People. Learning.<br><em>Real impact.</em></h2></div><p>A glimpse into the energy, ideas and connections that made this session special.</p></div><div class="story-gallery-grid">@foreach ($event->media as $media)@if ($media->media_type === 'image')<figure class="story-gallery-item {{ $loop->first ? 'story-gallery-item--lead' : '' }}"><img src="{{ route('past-trainings.media', [$event, $media]) }}" alt="{{ $media->alt_text ?: $event->title }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">@if ($media->caption)<figcaption>{{ $media->caption }}</figcaption>@endif</figure>@elseif ($media->safe_external_url)<a href="{{ $media->safe_external_url }}" target="_blank" rel="noopener noreferrer" class="story-video-card"><span class="story-video-card__play">▶</span><span><small>Watch the room</small><strong>{{ $media->caption ?: 'Event video' }}</strong></span></a>@endif @endforeach</div></div></section>
    @endif

    <section class="cta-band"><div class="container-shell cta-band__inner" data-reveal><div><p class="eyebrow eyebrow--lime">Your story could be next</p><h2 class="cta-band__title">Let’s create your AI <em>story.</em></h2><p class="cta-band__copy">Bring AI to your team — and turn curiosity into real progress.</p></div><div class="flex flex-wrap gap-3"><a href="{{ route('home') }}#contact" class="btn--lime">Start a Conversation <span aria-hidden="true">→</span></a><a href="{{ route('past-trainings.index') }}" class="btn--outline">View All Stories <span aria-hidden="true">→</span></a></div></div></section>
@endsection
