@extends('layouts.app')

@section('content')
    <section class="overflow-hidden bg-sand">
        <div class="container-shell relative grid gap-12 py-16 lg:grid-cols-[1.04fr_0.96fr] lg:items-center lg:py-24">
            <div class="absolute -left-24 top-12 size-64 rounded-full bg-sun/20 blur-3xl"></div>
            <div class="relative">
                <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-coral/20 bg-white px-4 py-2 text-xs font-bold text-coral shadow-sm">
                    <span class="size-2 rounded-full bg-coral"></span>
                    AI training yang terus boleh dipakai
                </div>
                <h1 class="max-w-2xl text-5xl font-bold leading-[1.03] tracking-[-0.06em] text-ink sm:text-6xl lg:text-7xl">
                    Bina cara kerja yang <span class="text-coral">lebih pintar.</span>
                </h1>
                <p class="mt-7 max-w-xl text-lg leading-8 text-ink/65">
                    Kursus AI yang praktikal untuk individu dan team — belajar online atau bersemuka, ikut rentak dan keperluan anda.
                </p>
                <div class="mt-9 flex flex-wrap items-center gap-4">
                    <a href="{{ route('courses.index') }}" wire:navigate class="inline-flex items-center gap-3 rounded-full bg-coral px-6 py-4 text-sm font-bold text-white shadow-xl shadow-coral/25 transition hover:-translate-y-0.5 hover:bg-coral-dark">
                        Cari kursus anda
                        <span aria-hidden="true">→</span>
                    </a>
                    <a href="#how-it-works" class="inline-flex items-center gap-2 rounded-full px-4 py-4 text-sm font-bold text-ink/65 transition hover:text-coral">
                        Macam mana ia berfungsi <span aria-hidden="true">↓</span>
                    </a>
                </div>
                <div class="mt-12 flex flex-wrap items-center gap-x-8 gap-y-4 border-t border-ink/10 pt-7 text-sm">
                    <div><strong class="block text-2xl tracking-tight">120+</strong><span class="text-ink/50">peserta dibimbing</span></div>
                    <div><strong class="block text-2xl tracking-tight">4.9/5</strong><span class="text-ink/50">purata rating</span></div>
                    <div><strong class="block text-2xl tracking-tight">Online + offline</strong><span class="text-ink/50">ikut pilihan anda</span></div>
                </div>
            </div>
            <div class="relative mx-auto w-full max-w-xl">
                <div class="absolute -right-5 -top-5 z-10 rounded-2xl bg-ink px-5 py-4 text-white shadow-xl sm:-right-8 sm:-top-7">
                    @if ($heroSession = $upcomingSessions->first())
                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-white/50">Next up</p>
                        <p class="mt-1 text-sm font-bold">{{ $heroSession->trainingCourse->title }}</p>
                        <p class="mt-1 text-xs text-sun">{{ $heroSession->starts_at->format('d M') }} · {{ $heroSession->mode->label() }}</p>
                    @endif
                </div>
                <div class="relative overflow-hidden rounded-[2.5rem] bg-ink p-3 shadow-2xl shadow-ink/20">
                    <div class="relative aspect-[0.88] overflow-hidden rounded-[2rem]">
                        <img src="https://images.unsplash.com/photo-1556761175-4b46a572b786?auto=format&fit=crop&w=1200&q=85" alt="Peserta sedang berbincang dalam sesi training" class="h-full w-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-ink/80 via-ink/5 to-transparent"></div>
                        <div class="absolute bottom-7 left-7 right-7 text-white">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-sun">Learn by doing</p>
                            <p class="mt-2 max-w-xs text-2xl font-bold leading-tight">Bawa soalan sebenar. Balik dengan progress sebenar.</p>
                        </div>
                    </div>
                </div>
                <div class="absolute -bottom-5 -left-5 flex items-center gap-3 rounded-2xl border border-ink/10 bg-white px-4 py-3 shadow-xl sm:-left-8">
                    <span class="grid size-9 place-items-center rounded-xl bg-mint text-lg">✦</span>
                    <div><p class="text-xs font-bold text-ink">Small groups</p><p class="text-[11px] text-ink/50">Lebih fokus, lebih mudah bertanya</p></div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white py-20 sm:py-24">
        <div class="container-shell">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div>
                    <p class="eyebrow">Pilih cara anda berkembang</p>
                    <h2 class="mt-3 max-w-xl text-3xl font-bold tracking-[-0.04em] sm:text-4xl">Kursus yang straight to the point.</h2>
                </div>
                <a href="{{ route('courses.index') }}" wire:navigate class="text-sm font-bold text-coral hover:underline">Lihat semua kursus <span aria-hidden="true">↗</span></a>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($featuredCourses as $course)
                    @php($nextSession = $course->sessions->first())
                    <article class="group overflow-hidden rounded-[1.75rem] border border-ink/8 bg-sand transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-ink/8">
                        <a href="{{ route('courses.show', $course) }}" wire:navigate class="block">
                            <div class="relative aspect-[1.35] overflow-hidden">
                                <img src="{{ $course->hero_image_url }}" alt="{{ $course->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-ink/65 to-transparent"></div>
                                <span class="absolute left-5 top-5 rounded-full bg-white/90 px-3 py-1.5 text-[11px] font-bold text-ink">{{ $course->category }}</span>
                                <span class="absolute bottom-5 left-5 text-xs font-semibold text-white">{{ $course->level === 'beginner' ? 'Beginner friendly' : 'Intermediate' }}</span>
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-bold leading-tight tracking-tight">{{ $course->title }}</h3>
                                <p class="mt-3 min-h-14 text-sm leading-6 text-ink/60">{{ $course->short_description }}</p>
                                <div class="mt-6 flex items-end justify-between gap-4 border-t border-ink/10 pt-5">
                                    <div>
                                        <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-ink/40">Bermula</p>
                                        <p class="mt-1 text-sm font-bold">{{ $nextSession?->starts_at?->format('d M Y') ?? 'Tarikh akan datang' }}</p>
                                    </div>
                                    <p class="text-right"><span class="block text-[11px] text-ink/40">dari / pax</span><strong class="text-lg text-coral">RM {{ number_format((float) $course->price_per_pax, 0) }}</strong></p>
                                </div>
                            </div>
                        </a>
                    </article>
                @empty
                    <div class="col-span-full rounded-3xl border border-dashed border-ink/15 bg-sand p-10 text-center text-ink/60">Kursus baharu sedang disiapkan. Datang semula tidak lama lagi.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="how-it-works" class="bg-mint py-20 sm:py-24">
        <div class="container-shell">
            <div class="grid gap-12 lg:grid-cols-[0.78fr_1.22fr] lg:items-end">
                <div>
                    <p class="eyebrow">Senang sahaja</p>
                    <h2 class="mt-3 text-3xl font-bold tracking-[-0.04em] sm:text-4xl">Dari curious ke confident.</h2>
                    <p class="mt-5 max-w-md leading-7 text-ink/60">Anda tak perlukan background teknikal. Pilih topik yang relevan, hadir dengan soalan, dan kita buat sama-sama.</p>
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-3xl bg-white p-6"><span class="text-4xl font-bold text-coral">01</span><h3 class="mt-10 font-bold">Pilih sesi</h3><p class="mt-2 text-sm leading-6 text-ink/55">Semak tarikh, format dan lokasi yang paling sesuai.</p></div>
                    <div class="rounded-3xl bg-white p-6"><span class="text-4xl font-bold text-coral">02</span><h3 class="mt-10 font-bold">Daftar online</h3><p class="mt-2 text-sm leading-6 text-ink/55">Isi detail peserta dan buat bayaran dengan mudah.</p></div>
                    <div class="rounded-3xl bg-white p-6"><span class="text-4xl font-bold text-coral">03</span><h3 class="mt-10 font-bold">Mula belajar</h3><p class="mt-2 text-sm leading-6 text-ink/55">Dapatkan confirmation dan hadir dengan tenang.</p></div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-sand py-20 sm:py-24">
        <div class="container-shell">
            <div class="flex items-end justify-between gap-6">
                <div><p class="eyebrow">Yang akan datang</p><h2 class="mt-3 text-3xl font-bold tracking-[-0.04em] sm:text-4xl">Cari slot yang ngam.</h2></div>
                <a href="{{ route('courses.index') }}" wire:navigate class="hidden text-sm font-bold text-coral hover:underline sm:block">Browse semua <span aria-hidden="true">↗</span></a>
            </div>
            <div class="mt-10 divide-y divide-ink/10 rounded-[1.75rem] border border-ink/8 bg-white">
                @forelse ($upcomingSessions as $session)
                    <a href="{{ route('courses.show', $session->trainingCourse) }}" wire:navigate class="group grid gap-4 px-6 py-6 transition hover:bg-mint/50 sm:grid-cols-[120px_1fr_auto] sm:items-center sm:px-8">
                        <div><p class="text-2xl font-bold tracking-tight text-coral">{{ $session->starts_at->format('d') }}</p><p class="text-xs font-bold uppercase tracking-[0.12em] text-ink/45">{{ $session->starts_at->format('M Y') }}</p></div>
                        <div><h3 class="font-bold group-hover:text-coral">{{ $session->trainingCourse->title }}</h3><p class="mt-1 text-sm text-ink/55">{{ $session->mode->label() }} · {{ $session->location }}</p></div>
                        <div class="flex items-center justify-between gap-5 sm:block sm:text-right"><p class="text-xs text-ink/45">{{ $session->remaining_slots }} slot lagi</p><p class="mt-1 font-bold text-ink">RM {{ number_format((float) $session->trainingCourse->price_per_pax, 0) }} <span class="text-coral">→</span></p></div>
                    </a>
                @empty
                    <p class="p-8 text-center text-ink/60">Tiada sesi dibuka buat masa ini.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section id="gallery" class="bg-white py-20 sm:py-24">
        <div class="container-shell">
            <div class="max-w-2xl"><p class="eyebrow">Di dalam bilik training</p><h2 class="mt-3 text-3xl font-bold tracking-[-0.04em] sm:text-4xl">Belajar lebih best bila dibuat bersama.</h2><p class="mt-5 leading-7 text-ink/60">Sedikit throwback daripada sesi-sesi kami bersama team dan individu yang sedang membina cara kerja baharu.</p></div>
            <div class="mt-10 grid auto-rows-[180px] gap-4 sm:grid-cols-3">
                @foreach ($galleryItems as $index => $item)
                    <figure class="group relative overflow-hidden rounded-3xl {{ $index === 0 ? 'sm:col-span-2 sm:row-span-2' : '' }}">
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-ink/80 via-transparent to-transparent"></div>
                        <figcaption class="absolute bottom-5 left-5 right-5 text-white"><p class="font-bold">{{ $item->title }}</p><p class="mt-1 text-xs text-white/70">{{ $item->caption }}</p></figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-coral py-16 sm:py-20">
        <div class="container-shell flex flex-col items-start justify-between gap-8 sm:flex-row sm:items-center">
            <div><p class="text-xs font-bold uppercase tracking-[0.18em] text-white/65">Ready bila anda ready</p><h2 class="mt-3 max-w-xl text-3xl font-bold tracking-[-0.04em] text-white sm:text-4xl">Satu sesi kecil boleh ubah cara anda bekerja.</h2></div>
            <a href="{{ route('courses.index') }}" wire:navigate class="inline-flex shrink-0 items-center gap-3 rounded-full bg-white px-6 py-4 text-sm font-bold text-coral shadow-xl transition hover:-translate-y-0.5">Lihat jadual training <span aria-hidden="true">↗</span></a>
        </div>
    </section>
@endsection
