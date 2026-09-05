@extends('layouts.app')

@section('content')
    <section class="confirmation-page">
        <div class="container-shell max-w-3xl">
            <div class="text-center">
                <div class="confirmation-icon">✓</div>
                <p class="eyebrow mt-8 text-[#e1f16b]">AI training / Registration confirmed</p>
                <h1 class="display-title mt-4 text-5xl leading-[0.9] sm:text-7xl">One step closer<br>to <em>what’s next.</em></h1>
                <p class="mx-auto mt-6 max-w-xl text-sm leading-7 text-[#5d6e86]">Your place in this AI session is confirmed. Keep this reference number for your records.</p>
            </div>

            <div class="confirmation-card">
                <div class="confirmation-card__top">
                    <div><small>Reference</small><strong>{{ $enrollment->reference }}</strong></div>
                    <span class="confirmation-status">{{ $enrollment->status->label() }}</span>
                </div>
                <div class="confirmation-details">
                    <div class="confirmation-detail"><small>AI training</small><h2>{{ $enrollment->courseSession->trainingCourse->title }}</h2><p>{{ $enrollment->courseSession->mode->label() }} · {{ $enrollment->courseSession->location }}</p></div>
                    <div class="confirmation-detail"><small>Date & time</small><h2>{{ $enrollment->courseSession->starts_at->format('d M Y') }}</h2><p>{{ $enrollment->courseSession->starts_at->format('g:i A') }} – {{ $enrollment->courseSession->ends_at->format('g:i A') }}</p></div>
                    <div class="confirmation-detail"><small>Participant</small><h2>{{ $enrollment->name }}</h2><p>{{ $enrollment->email }} · {{ $enrollment->pax }} {{ $enrollment->pax === 1 ? 'participant' : 'participants' }}</p></div>
                    <div class="confirmation-detail"><small>Total paid</small><h2 class="confirmation-detail__amount">RM {{ number_format((float) $enrollment->total_amount, 2) }}</h2><p>Payment ref: {{ $enrollment->payment_reference }}</p></div>
                </div>
            </div>

            <div class="confirmation-actions">
                <a href="{{ route('home') }}" wire:navigate class="rounded-full border border-[#14243e]/15 px-5 py-3 text-[10px] font-bold uppercase tracking-[0.12em] text-[#536780] transition hover:border-[#2c5be7] hover:text-[#2c5be7]">Back to home</a>
                <a href="{{ route('courses.index') }}" wire:navigate class="button-lime">Find another AI training <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>
@endsection
