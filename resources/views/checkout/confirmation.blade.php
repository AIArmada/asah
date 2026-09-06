@extends('layouts.app')

@section('content')
    <section class="confirmation-page">
        <div class="container-shell max-w-3xl">
            <div class="text-center">
                <div class="confirmation-icon">✓</div>
                <p class="eyebrow mt-8 text-[#e1f16b]">AI training / Registration confirmed</p>
                <h1 class="display-title mt-4 text-5xl leading-[0.9] sm:text-7xl">One step closer<br>to <em>what’s next.</em></h1>
                <p class="mx-auto mt-6 max-w-xl text-sm leading-7 text-[#5d6e86]">Your place in this AI session is confirmed. Keep your registration number for your records.</p>
            </div>

            @foreach ($registrations as $record)
                <div class="confirmation-card">
                    <div class="confirmation-card__top">
                        <div><small>Registration</small><strong>{{ $record->registration_no }}</strong></div>
                        <span class="confirmation-status">{{ ucfirst($record->status::name()) }}</span>
                    </div>
                    <div class="confirmation-details">
                        <div class="confirmation-detail"><small>AI training</small><h2>{{ $record->occurrence->event->title }}</h2><p>{{ \App\Support\OccurrenceBooking::modeLabel($record->occurrence) }} · {{ \App\Support\OccurrenceBooking::location($record->occurrence) }}</p></div>
                        <div class="confirmation-detail"><small>Date & time</small><h2>{{ $record->occurrence->starts_at->format('d M Y') }}</h2><p>{{ $record->occurrence->starts_at->format('g:i A') }} – {{ $record->occurrence->ends_at?->format('g:i A') }}</p></div>
                        <div class="confirmation-detail"><small>Participants</small><h2>{{ $record->participants->pluck('name')->join(', ') }}</h2><p>{{ $record->participants->count() }} {{ $record->participants->count() === 1 ? 'participant' : 'participants' }}</p></div>
                    </div>
                </div>
            @endforeach

            <div class="confirmation-actions">
                <a href="{{ route('home') }}" wire:navigate class="rounded-full border border-[#14243e]/15 px-5 py-3 text-[10px] font-bold uppercase tracking-[0.12em] text-[#536780] transition hover:border-[#2c5be7] hover:text-[#2c5be7]">Back to home</a>
                <a href="{{ route('courses.index') }}" wire:navigate class="button-lime">Find another AI training <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>
@endsection
