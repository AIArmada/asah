<div class="bg-sand">
    <section class="container-shell py-10 sm:py-16">
        <a href="{{ route('courses.index') }}" wire:navigate class="text-sm font-semibold text-ink/50 transition hover:text-coral">← Semua kursus</a>
        <div class="mt-8 grid gap-10 lg:grid-cols-[0.85fr_1.15fr] lg:items-start">
            <div class="overflow-hidden rounded-[2rem] bg-ink shadow-2xl shadow-ink/10">
                <img src="{{ $course->hero_image_url }}" alt="{{ $course->title }}" class="aspect-[0.95] h-full w-full object-cover">
            </div>
            <div class="pt-2">
                <span class="inline-flex rounded-full bg-mint px-3 py-1.5 text-xs font-bold text-ink">{{ $course->category }}</span>
                <h1 class="mt-5 max-w-2xl text-4xl font-bold leading-[1.04] tracking-[-0.055em] sm:text-5xl">{{ $course->title }}</h1>
                <p class="mt-5 max-w-2xl text-lg leading-8 text-ink/65">{{ $course->short_description }}</p>
                <div class="mt-7 flex flex-wrap gap-3 text-sm font-semibold text-ink/60">
                    <span class="rounded-full border border-ink/10 bg-white px-4 py-2">⏱ {{ number_format((float) $course->duration_hours, 1) }} jam</span>
                    <span class="rounded-full border border-ink/10 bg-white px-4 py-2">✦ {{ $course->level === 'beginner' ? 'Beginner friendly' : 'Intermediate' }}</span>
                    <span class="rounded-full border border-ink/10 bg-white px-4 py-2">RM {{ number_format((float) $course->price_per_pax, 0) }} / pax</span>
                </div>
                <div class="mt-10">
                    <p class="eyebrow">Apa yang anda akan buat</p>
                    <div class="mt-4 whitespace-pre-line leading-7 text-ink/65">{{ $course->description }}</div>
                </div>
            </div>
        </div>
    </section>

    <section class="border-t border-ink/8 bg-white py-14 sm:py-20">
        <div class="container-shell grid gap-10 lg:grid-cols-[0.72fr_1.28fr]">
            <div>
                <p class="eyebrow">Pilih sesi anda</p>
                <h2 class="mt-3 text-3xl font-bold tracking-[-0.04em]">Tarikh yang sesuai?</h2>
                <p class="mt-4 max-w-sm leading-7 text-ink/60">Semua harga dikira per pax. Pilih format dan tarikh yang paling ngam dengan anda.</p>
            </div>
            <div class="space-y-4">
                @forelse ($course->sessions as $session)
                    <button type="button" wire:click="selectSession({{ $session->id }})" class="group w-full rounded-3xl border p-5 text-left transition sm:p-6 {{ $selectedSessionId === $session->id ? 'border-coral bg-coral/5 ring-4 ring-coral/10' : 'border-ink/10 bg-sand hover:border-coral/50' }}">
                        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-start gap-4">
                                <div class="grid size-14 shrink-0 place-items-center rounded-2xl {{ $selectedSessionId === $session->id ? 'bg-coral text-white' : 'bg-white text-coral' }}">
                                    <span class="text-center text-xs font-bold leading-tight">{{ $session->starts_at->format('d') }}<br><span class="text-[10px] uppercase">{{ $session->starts_at->format('M') }}</span></span>
                                </div>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="font-bold">{{ $session->starts_at->format('l, d M Y') }}</h3>
                                        <span class="rounded-full bg-mint px-2.5 py-1 text-[10px] font-bold text-ink">{{ $session->mode->label() }}</span>
                                    </div>
                                    <p class="mt-2 text-sm text-ink/55">{{ $session->starts_at->format('g:i A') }} – {{ $session->ends_at->format('g:i A') }} · {{ $session->location }}</p>
                                </div>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-t border-ink/8 pt-4 sm:block sm:border-0 sm:pt-0 sm:text-right">
                                <p class="text-xs font-semibold text-ink/45">{{ $session->remaining_slots }} slot lagi</p>
                                @if ($selectedSessionId === $session->id)
                                    <p class="mt-1 text-sm font-bold text-coral">Dipilih ✓</p>
                                @else
                                    <p class="mt-1 text-sm font-bold text-ink group-hover:text-coral">Pilih sesi →</p>
                                @endif
                            </div>
                        </div>
                    </button>
                @empty
                    <div class="rounded-3xl border border-dashed border-ink/15 bg-sand p-8 text-center text-ink/60">Tiada sesi yang dibuka buat masa ini. Tinggalkan email anda untuk update akan datang.</div>
                @endforelse

                @if ($course->sessions->isNotEmpty())
                    <div class="flex flex-col items-start justify-between gap-4 rounded-3xl bg-ink p-5 text-white sm:flex-row sm:items-center sm:p-6">
                        <div><p class="font-bold">Dah bersedia?</p><p class="mt-1 text-sm text-white/55">Tempat anda hanya disahkan selepas checkout.</p></div>
                        <flux:button wire:click="continueToCheckout" variant="primary" icon-trailing="arrow-right" class="bg-coral! text-white! hover:bg-coral-dark!">Terus daftar</flux:button>
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>
