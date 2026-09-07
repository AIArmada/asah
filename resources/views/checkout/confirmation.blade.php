@extends('layouts.app')

@section('content')
    <section class="confirmation-page">
        <div class="container-shell">
            <div class="confirmation-icon" data-reveal>✓</div>
            <p class="eyebrow mt-7" data-reveal>AI training / Registration confirmed</p>
            <h1 data-reveal>One step closer<br>to <em>what’s next.</em></h1>
            <p class="confirmation-page__copy" data-reveal>Your place in this AI session is confirmed. Keep your registration number for your records.</p>

            @foreach ($registrations as $record)
                <div class="confirmation-card" data-reveal>
                    <div class="confirmation-card__top"><div><small>Registration</small><strong>{{ $record->registration_no }}</strong></div><span class="confirmation-status">{{ ucfirst($record->status::name()) }}</span></div>
                    <div class="confirmation-details"><div class="confirmation-detail"><small>AI training</small><h2>{{ $record->occurrence->event->title }}</h2><p>{{ \App\Support\OccurrenceBooking::modeLabel($record->occurrence) }} · {{ \App\Support\OccurrenceBooking::location($record->occurrence) }}</p></div><div class="confirmation-detail"><small>Date & time</small><h2>{{ $record->occurrence->starts_at->format('d M Y') }}</h2><p>{{ $record->occurrence->starts_at->format('g:i A') }} – {{ $record->occurrence->ends_at?->format('g:i A') }}</p></div><div class="confirmation-detail"><small>Participants</small><h2>{{ $record->participants->pluck('name')->join(', ') }}</h2><p>{{ $record->participants->count() }} {{ $record->participants->count() === 1 ? 'participant' : 'participants' }}</p></div></div>
                </div>
            @endforeach

            <div class="confirmation-actions"><a href="{{ route('home') }}" wire:navigate class="btn--outline" style="color: var(--asah-ink); border-color: var(--asah-line)">Back to home</a><a href="{{ route('courses.index') }}" wire:navigate class="btn--lime">Find another AI training <span aria-hidden="true">→</span></a></div>
        </div>
    </section>
@endsection
