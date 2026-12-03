@props(['course'])

@php
    $image = $course->imageUrl();
    $cardImage = $course->cardImageUrl();
    $session = $course->sessions()->first();
    $categoryLabel = $course->category();
    $levelLabel = $course->levelLabel();
@endphp

<a href="{{ route('courses.show', $course->slug()) }}" wire:navigate class="as-card as-card--link">
    <div class="as-card__media">
        @if ($image)
            <img
                src="{{ $cardImage }}"
                srcset="{{ $cardImage }} 900w, {{ $image }} 1448w"
                sizes="(max-width: 620px) 100vw, (max-width: 1080px) 50vw, 33vw"
                alt=""
                loading="lazy"
            >
        @else
            <img
                src="{{ asset(\App\Support\AsahArtwork::course($course->category(), $course->title())) }}"
                alt=""
                loading="lazy"
                decoding="async"
            >
            <span class="as-card__art-note">Illustrative visual</span>
        @endif
        @if ($categoryLabel)
            <span class="as-card__tag">{{ $categoryLabel }}</span>
        @endif
    </div>
    <div class="as-card__body">
        <h3 class="as-card__title">{{ $course->title() }}</h3>
        <p class="as-card__copy">{{ \Illuminate\Support\Str::limit($course->shortDescription(), 148) }}</p>
        <div class="as-card__meta">
            <span><x-ui.icon name="clock" :size="15" /> {{ $course->durationLabel() ?: 'Practical programme' }}@if ($levelLabel) · {{ $levelLabel }}@endif</span>
            <span><x-ui.icon name="calendar" :size="15" /> {{ $session?->starts_at?->format('d M Y') ?? 'Next session to be announced' }}</span>
        </div>
        <div class="as-card__foot">
            <strong>{{ $course->priceLabel() }}</strong>
            <span class="as-card__cta">View programme <x-ui.icon name="arrow-right" :size="16" /></span>
        </div>
    </div>
</a>
