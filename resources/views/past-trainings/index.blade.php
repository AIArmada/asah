@extends('layouts.app')

@section('content')
    <section class="page-hero">
        <div class="container-shell page-hero__grid" data-reveal>
            <div>
                <p class="eyebrow text-[#e1f16b]">AI in action</p>
                <h1 class="mt-5">Proof that AI is already <em>moving.</em></h1>
                <p>Past AI trainings, real rooms, real people — and momentum created when curiosity is given space to move.</p>
            </div>
            <div class="page-hero__count">
                <strong>{{ $events->total() }}</strong> AI stories<br>from the field
            </div>
        </div>
    </section>

    <section class="past-training-page">
        <div class="container-shell">
            <div class="past-training-intro" data-reveal>
                <p class="eyebrow text-[#d76542]">Past AI trainings</p>
                <h2 class="section-heading mt-4">Not just attendance.<br><em>Something moved.</em></h2>
                <p class="section-intro">Every story here is a snapshot of the journey — who was in the room, what we built together and how one day can open a new possibility.</p>
            </div>

            <div class="past-training-grid">
                @forelse ($events as $event)
                    @php($eventMedia = $event->featuredMedia)
                    <a href="{{ route('past-trainings.show', $event) }}" class="past-training-card" data-reveal data-reveal-delay="{{ $loop->index * 80 }}">
                        <div class="past-training-card__visual">
                            @if ($eventMedia?->media_type === 'image')
                                <img src="{{ route('past-trainings.media', [$event, $eventMedia]) }}" alt="{{ $eventMedia->alt_text ?: $event->title }}">
                            @else
                                <div class="past-training-card__placeholder"><span>Asah<br>in action</span></div>
                            @endif
                            <span class="past-training-card__index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <div class="past-training-card__overlay">
                                <p>{{ $event->organization ?: 'Asah' }}</p>
                                <h2>{{ $event->title }}</h2>
                            </div>
                        </div>
                        <div class="past-training-card__body">
                            <div class="past-training-card__meta"><span>{{ $event->date_label }}</span><span>{{ $event->format ?: 'Training' }}</span></div>
                            <p>{{ $event->summary }}</p>
                            <span class="past-training-card__link">Read the story <span aria-hidden="true">↗</span></span>
                        </div>
                    </a>
                @empty
                    <div class="past-training-empty">
                        <p class="eyebrow text-[#d76542]">The archive is growing</p>
                        <h2 class="display-title mt-4 text-4xl leading-none">The first AI story is being prepared.</h2>
                        <p class="mt-4 max-w-[430px] text-sm leading-7 text-[#777a70]">We are gathering stories, photos and outcomes from trainings already delivered.</p>
                    </div>
                @endforelse
            </div>

            @if ($events->hasPages())
                <div class="mt-10">
                    {{ $events->links() }}
                </div>
            @endif
        </div>
    </section>

    <section class="past-training-cta">
        <div class="container-shell grid gap-8 lg:grid-cols-[1fr_auto] lg:items-end" data-reveal>
            <div>
                <p class="eyebrow text-[#e1f16b]">Your team could be next</p>
                <h2 class="display-title mt-4 max-w-[700px] text-5xl leading-[0.92] text-white sm:text-7xl">Bring AI into a space that <em>matters.</em></h2>
            </div>
            <a href="{{ route('home') }}#contact" class="button-lime">Start a conversation <span aria-hidden="true">↗</span></a>
        </div>
    </section>
@endsection
