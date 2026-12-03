@extends('layouts.app')

@section('content')
    <section class="as-confirmation">
        <div class="as-container as-container--narrow">
            @if ($confirmed)
                <div class="as-confirmation__icon" data-reveal aria-hidden="true">✓</div>
                <p class="as-eyebrow as-mt-5" data-reveal>AI training / Registration confirmed</p>
                <h1 data-reveal>One step closer to what's next.</h1>
                <p class="as-lead as-mt-4" data-reveal>Your place in this AI session is confirmed. Keep your registration number for your records.</p>
            @else
                <p class="as-eyebrow as-mt-5" data-reveal>AI training / Registration status</p>
                <h1 data-reveal>{{ $pending ? 'Your registration is pending.' : 'Check your registration status.' }}</h1>
                <p class="as-lead as-mt-4" data-reveal>{{ $pending ? 'Confirmation is not complete yet. Refresh this page to check the current status.' : 'Review the current status below and contact us if you need assistance.' }}</p>
            @endif

            @foreach ($registrations as $record)
                <div class="as-confirmation-card" data-reveal>
                    <div class="as-confirmation-card__top">
                        <div>
                            <small>Registration</small>
                            <strong>{{ $record->registration_no }}</strong>
                        </div>
                        <span class="as-confirmation-status">{{ $record->status->label() }}</span>
                    </div>
                    <div class="as-confirmation-details">
                        <div class="as-confirmation-detail">
                            <small>AI training</small>
                            <h2>{{ $record->occurrence->event->title }}</h2>
                            <p>{{ \App\Support\OccurrenceBooking::modeLabel($record->occurrence) }} · {{ \App\Support\OccurrenceBooking::location($record->occurrence) }}</p>
                        </div>
                        <div class="as-confirmation-detail">
                            <small>Date and time</small>
                            <h2>{{ $record->occurrence->starts_at->format('d M Y') }}</h2>
                            <p>{{ $record->occurrence->starts_at->format('g:i A') }} – {{ $record->occurrence->ends_at?->format('g:i A') }}</p>
                        </div>
                        <div class="as-confirmation-detail">
                            <small>Participants</small>
                            <h2>{{ $record->participants->pluck('name')->join(', ') }}</h2>
                            <p>{{ $record->participants->count() }} {{ $record->participants->count() === 1 ? 'participant' : 'participants' }}</p>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="as-confirmation__actions" data-reveal>
                <a href="{{ route('home') }}" wire:navigate class="as-btn as-btn--secondary">Back to home</a>
                <a href="{{ route('courses.index') }}" wire:navigate class="as-btn as-btn--primary">Find another AI training <x-ui.icon name="arrow-right" :size="16" /></a>
            </div>
        </div>
    </section>
@endsection
