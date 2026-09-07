@extends('layouts.app')

@section('content')
    @php($storiesHero = asset('images/generated/asah-stories-hero-v1.webp'))
    @php($eventItems = collect($events->items()))
    @php($consentedQuotes = $eventItems->filter(fn ($event): bool => filled($event->testimonial_quote) && filled($event->testimonial_consent_at))->values())

    <section class="hero hero--page reference-hero reference-hero--stories">
        <div class="hero__art" aria-hidden="true"><img src="{{ $storiesHero }}" alt=""></div>
        <div class="container-shell hero__inner">
            <div class="hero__content" data-reveal>
                <p class="hero__eyebrow">Past AI stories</p>
                <h1 class="hero__title">Proof that AI learning<br>can move beyond the <em>classroom.</em></h1>
                <p class="hero__lead">Real rooms. Real people. Real progress. These are the stories of teams who gave curiosity a place to move — and found a more capable way forward.</p>
                <p class="hero__reassurance">From public-sector agencies to growing teams, every story starts with a real challenge and ends with a clearer next move.</p>
                <div class="hero__actions"><a href="#stories" class="btn--lime">Explore All Stories <span aria-hidden="true">↓</span></a><a href="{{ route('courses.index') }}" wire:navigate class="btn--outline">Find Your Training <span aria-hidden="true">→</span></a></div>
                <p class="hero__micro">Real people <span>·</span> Real skills <span>·</span> A brighter tomorrow</p>
            </div>
            <p class="hero__side-note">Real<br>people<br>real<br>progress<br><strong>More human possibilities.</strong></p>
        </div>
    </section>

    <section id="stories" class="past-training-page reference-light-section">
        <div class="container-shell">
            <div class="past-training-intro" data-reveal><div><p class="eyebrow eyebrow--orange">Stories that create a brighter tomorrow</p><h2 class="section-heading mt-4">Different organisations. Different challenges.<br><em>One thing in common: they chose to move.</em></h2></div><p>Every training is a new beginning — new skills, new ideas and new confidence to shape what is next.</p></div>

            <div class="story-feature-grid">
                @forelse ($eventItems->take(3) as $event)
                    @php($eventMedia = $event->featuredMedia)
                    @php($eventFallbackImage = match ($event->slug) {
                        'ai-awakening' => asset('images/generated/asah-ai-awakening-hero-v3.webp'),
                        'ai-brand-makeover-101' => asset('images/generated/asah-brand-makeover-hero-v3.webp'),
                        default => asset('images/generated/asah-live-session-v3.webp'),
                    })
                    <a href="{{ route('past-trainings.show', $event) }}" class="story-feature-card" data-reveal data-reveal-delay="{{ $loop->index * 70 }}">
                        <div class="story-feature-card__visual">
                            @if ($eventMedia?->media_type === 'image')<img src="{{ route('past-trainings.media', [$event, $eventMedia]) }}" alt="{{ $eventMedia->alt_text ?: $event->title }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">@else<img src="{{ $eventFallbackImage }}" alt="{{ $event->title }}" loading="lazy">@endif
                            <span class="story-feature-card__number">{{ str_pad((string) ($loop->iteration), 2, '0', STR_PAD_LEFT) }}</span><span class="story-feature-card__type">{{ $event->organization ?: 'Asah in action' }}</span>
                        </div>
                        <div class="story-feature-card__body"><p class="eyebrow">{{ $event->format ?: 'Real AI story' }}</p><h3>{{ $event->title }}</h3><p>{{ $event->summary ?: 'A practical learning journey that turned curiosity into a more capable next move.' }}</p><div class="story-feature-card__meta"><span>{{ $event->date_label }}</span><span>{{ $event->venue ?: 'Malaysia' }}</span></div><span class="story-feature-card__link">Read the story <span aria-hidden="true">→</span></span></div>
                    </a>
                @empty
                    <div class="empty-state"><strong>The archive is growing.</strong><br>We are gathering stories, photos and outcomes from trainings already delivered.</div>
                @endforelse
            </div>

            @if ($eventItems->count() > 3)
                <div class="story-editorial-heading" data-reveal><div><p class="eyebrow">More stories, more possibilities</p><h2 class="section-heading mt-4">A growing movement<br><em>across industries.</em></h2></div><p>From public sector to private organisations, these are more teams who chose to move forward with AI.</p></div>
                <div class="story-editorial-grid">@foreach ($eventItems->skip(3) as $event)@php($eventFallbackImage = match ($event->slug) {
                    'ai-awakening' => asset('images/generated/asah-ai-awakening-hero-v3.webp'),
                    'ai-brand-makeover-101' => asset('images/generated/asah-brand-makeover-hero-v3.webp'),
                    default => asset('images/generated/asah-live-session-v3.webp'),
                })<a href="{{ route('past-trainings.show', $event) }}" class="story-editorial-card" data-reveal data-reveal-delay="{{ $loop->index * 60 }}"><div class="story-editorial-card__visual">@if ($event->featuredMedia?->media_type === 'image')<img src="{{ route('past-trainings.media', [$event, $event->featuredMedia]) }}" alt="{{ $event->featuredMedia->alt_text ?: $event->title }}" loading="lazy">@else<img src="{{ $eventFallbackImage }}" alt="{{ $event->title }}" loading="lazy">@endif</div><div class="story-editorial-card__body"><p class="eyebrow">{{ $event->organization ?: 'Asah' }}</p><h3>{{ $event->title }}</h3><div class="story-editorial-card__meta"><span>{{ $event->date_label }}</span><span>{{ $event->format ?: 'Training' }}</span></div><span class="story-feature-card__link">Read the story <span aria-hidden="true">→</span></span></div></a>@endforeach</div>
            @endif

            @if ($consentedQuotes->isNotEmpty())
                <section class="story-proof-section" data-reveal><div class="story-proof-heading"><p class="eyebrow eyebrow--orange">Real feedback. A stronger tomorrow.</p><h2 class="section-heading mt-4">What participants <em>say.</em></h2></div><div class="story-proof-grid">@foreach ($consentedQuotes->take(3) as $event)<blockquote><span aria-hidden="true">“</span><p>{{ $event->testimonial_quote }}</p><footer>{{ $event->testimonial_name ?: 'Participant' }}@if ($event->testimonial_role), {{ $event->testimonial_role }}@endif</footer></blockquote>@endforeach</div></section>
            @else
                <section class="story-activity-section" data-reveal><div><p class="eyebrow eyebrow--orange">The work behind the stories</p><h2 class="section-heading mt-4">What moved in<br><em>these rooms?</em></h2><p class="section-copy mt-5">No two organisations begin in the same place. But the most useful sessions make space for the same things: honest questions, practical experiments and a shared next step.</p></div><div class="story-activity-grid"><article><span>01</span><h3>Questions became clearer.</h3><p>People named the work they wanted AI to improve.</p></article><article><span>02</span><h3>Ideas became practical.</h3><p>Teams tried tools against real tasks and constraints.</p></article><article><span>03</span><h3>Curiosity became action.</h3><p>Participants left with something useful to carry forward.</p></article></div></section>
            @endif

            @if ($events->hasPages())<div class="pagination">{{ $events->links() }}</div>@endif
        </div>
    </section>

    <section class="cta-band"><div class="container-shell cta-band__inner" data-reveal><div><p class="eyebrow eyebrow--lime">Your story could be next</p><h2 class="cta-band__title">Let’s create your AI <em>story.</em></h2><p class="cta-band__copy">Bring AI to your team — and turn curiosity into real progress.</p></div><div class="flex flex-wrap gap-3"><a href="{{ route('home') }}#contact" class="btn--lime">Start a Conversation <span aria-hidden="true">→</span></a><a href="{{ route('courses.index') }}" wire:navigate class="btn--outline">View All Training <span aria-hidden="true">→</span></a></div></div></section>
@endsection
