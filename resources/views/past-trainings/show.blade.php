@extends('layouts.app')

@section('content')
    @php($heroMedia = $event->featuredMedia)

    <section class="past-training-detail-hero">
        <div class="container-shell" data-reveal>
            <a href="{{ route('past-trainings.index') }}" class="detail-hero__back">← All past AI trainings</a>
            <div class="past-training-detail-hero__grid">
                <div>
                    <p class="eyebrow text-[#e1f16b]">{{ $event->organization ?: 'Asah in action' }}</p>
                    <h1>{{ $event->title }}</h1>
                    @if ($event->summary)
                        <p class="past-training-detail-hero__summary">{{ $event->summary }}</p>
                    @endif
                    <div class="detail-hero__chips">
                        @if ($event->date_label)<span>{{ $event->date_label }}</span>@endif
                        @if ($event->format)<span>{{ $event->format }}</span>@endif
                        @if ($event->venue)<span>{{ $event->venue }}</span>@endif
                    </div>
                </div>
                <div class="past-training-detail-hero__stamp">AI<br>in the<br>room.</div>
            </div>
            @if ($heroMedia?->media_type === 'image')
                <div class="past-training-detail-hero__image">
                    <img src="{{ route('past-trainings.media', [$event, $heroMedia]) }}" alt="{{ $heroMedia->alt_text ?: $event->title }}" data-parallax="0.08">
                </div>
            @endif
        </div>
    </section>

    <section class="past-training-story">
        <div class="container-shell past-training-story__grid" data-reveal>
            <div>
                <p class="eyebrow text-[#d76542]">The AI story</p>
                <h2 class="section-heading mt-4">A room full of<br><em>possibility.</em></h2>
            </div>
            <div class="past-training-story__copy">
                @if ($event->audience)
                    <p class="past-training-story__label">Who was in the room</p>
                    <p class="past-training-story__audience">{{ $event->audience }}</p>
                @endif
                @if ($event->story)
                    <div class="mt-8 whitespace-pre-line text-sm leading-7 text-[#777a70]">{{ $event->story }}</div>
                @endif
                @if ($event->outcomes)
                    <div class="past-training-outcomes">
                        <p class="past-training-story__label">What moved forward</p>
                        <ul>
                            @foreach ($event->outcomes as $outcome)
                                <li><span>↗</span>{{ $outcome }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </section>

    @if ($event->testimonial_quote && $event->testimonial_consent_at)
        <section class="past-training-testimonial">
            <div class="container-shell" data-reveal>
                <p class="eyebrow text-[#151714]/55">In their words</p>
                <blockquote>“{{ $event->testimonial_quote }}”</blockquote>
                @if ($event->testimonial_name)
                    <p class="past-training-testimonial__byline">{{ $event->testimonial_name }}@if ($event->testimonial_role), {{ $event->testimonial_role }}@endif @if ($event->testimonial_organization), {{ $event->testimonial_organization }}@endif</p>
                @endif
            </div>
        </section>
    @endif

    @if ($event->media->isNotEmpty())
        <section class="past-training-media">
            <div class="container-shell" data-reveal>
                <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                    <div><p class="eyebrow text-[#d76542]">Inside the AI room</p><h2 class="section-heading mt-4">The moments<br><em>that stay.</em></h2></div>
                    <p class="section-intro">A visual record of the people, questions and momentum behind this AI training.</p>
                </div>
                <div class="past-training-media-grid">
                    @foreach ($event->media as $media)
                        @if ($media->media_type === 'image')
                            <figure class="past-training-media-item {{ $loop->first ? 'past-training-media-item--lead' : '' }}">
                                <img src="{{ route('past-trainings.media', [$event, $media]) }}" alt="{{ $media->alt_text ?: $event->title }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                                @if ($media->caption)<figcaption>{{ $media->caption }}</figcaption>@endif
                            </figure>
                        @elseif ($media->safe_external_url)
                            <a href="{{ $media->safe_external_url }}" target="_blank" rel="noopener noreferrer" class="past-training-video-card">
                                <span class="past-training-video-card__play">▶</span>
                                <span><small>Watch the room</small><strong>{{ $media->caption ?: 'Event video' }}</strong></span>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="cta-band">
        <div class="container-shell flex flex-col items-start justify-between gap-8 sm:flex-row sm:items-end" data-reveal>
            <div><p class="eyebrow text-[#e1f16b]">Make your next move</p><h2 class="mt-4">Bring Asah AI into your workplace.</h2></div>
            <a href="{{ route('home') }}#contact" class="button-lime">For organizations <span aria-hidden="true">↗</span></a>
        </div>
    </section>
@endsection
