@extends('layouts.app')

@section('content')
    <section class="bg-sand py-16 sm:py-24">
        <div class="container-shell max-w-3xl">
            <div class="text-center">
                <div class="mx-auto grid size-20 place-items-center rounded-full bg-mint text-4xl text-coral">✓</div>
                <p class="eyebrow mt-8">Pendaftaran berjaya</p>
                <h1 class="mt-3 text-4xl font-bold tracking-[-0.05em] sm:text-5xl">Jumpa anda di training.</h1>
                <p class="mx-auto mt-5 max-w-xl leading-7 text-ink/60">Confirmation anda sudah direkodkan. Simpan nombor rujukan ini untuk semakan kemudian.</p>
            </div>

            <div class="soft-card mt-10 overflow-hidden">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-ink/8 bg-ink px-6 py-5 text-white sm:px-8">
                    <div><p class="text-[11px] font-bold uppercase tracking-[0.16em] text-white/45">Reference</p><p class="mt-1 font-bold tracking-wide">{{ $enrollment->reference }}</p></div>
                    <span class="rounded-full bg-mint px-3 py-1.5 text-xs font-bold text-ink">{{ $enrollment->status->label() }}</span>
                </div>
                <div class="grid gap-8 p-6 sm:grid-cols-2 sm:p-8">
                    <div><p class="text-xs font-bold uppercase tracking-[0.14em] text-ink/40">Kursus</p><h2 class="mt-2 text-xl font-bold">{{ $enrollment->courseSession->trainingCourse->title }}</h2><p class="mt-2 text-sm text-ink/55">{{ $enrollment->courseSession->mode->label() }} · {{ $enrollment->courseSession->location }}</p></div>
                    <div><p class="text-xs font-bold uppercase tracking-[0.14em] text-ink/40">Tarikh & masa</p><p class="mt-2 text-lg font-bold">{{ $enrollment->courseSession->starts_at->format('d M Y') }}</p><p class="mt-1 text-sm text-ink/55">{{ $enrollment->courseSession->starts_at->format('g:i A') }} – {{ $enrollment->courseSession->ends_at->format('g:i A') }}</p></div>
                    <div><p class="text-xs font-bold uppercase tracking-[0.14em] text-ink/40">Peserta</p><p class="mt-2 font-bold">{{ $enrollment->name }}</p><p class="mt-1 text-sm text-ink/55">{{ $enrollment->email }} · {{ $enrollment->pax }} pax</p></div>
                    <div><p class="text-xs font-bold uppercase tracking-[0.14em] text-ink/40">Jumlah bayaran</p><p class="mt-2 text-2xl font-bold text-coral">RM {{ number_format((float) $enrollment->total_amount, 2) }}</p><p class="mt-1 text-xs text-ink/45">Payment ref: {{ $enrollment->payment_reference }}</p></div>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('home') }}" wire:navigate class="rounded-full border border-ink/12 bg-white px-5 py-3 text-sm font-bold text-ink transition hover:border-coral hover:text-coral">Ke muka utama</a>
                <a href="{{ route('courses.index') }}" wire:navigate class="rounded-full bg-coral px-5 py-3 text-sm font-bold text-white transition hover:bg-coral-dark">Lihat kursus lain <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>
@endsection
