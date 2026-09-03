<div class="bg-sand">
    <section class="border-b border-ink/8 bg-white">
        <div class="container-shell py-14 sm:py-20">
            <p class="eyebrow">Explore Asah</p>
            <div class="mt-3 flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div>
                    <h1 class="max-w-2xl text-4xl font-bold tracking-[-0.05em] sm:text-5xl">Kursus yang buat anda bergerak ke depan.</h1>
                    <p class="mt-4 max-w-xl leading-7 text-ink/60">Pilih topik, semak sesi yang available dan daftar terus dalam beberapa minit.</p>
                </div>
                <div class="rounded-2xl bg-mint px-5 py-4 text-sm font-semibold text-ink">
                    <span class="text-coral">{{ $courses->total() }}</span> kursus untuk diterokai
                </div>
            </div>
        </div>
    </section>

    <section class="container-shell py-10 sm:py-14">
        <div class="grid gap-3 rounded-[1.5rem] border border-ink/8 bg-white p-3 shadow-sm md:grid-cols-[1.4fr_0.8fr_0.8fr]">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="Cari kursus atau topik..." />
            <select wire:model.live="category" class="h-10 rounded-lg border border-zinc-200 bg-white px-3 text-sm text-ink focus:border-coral focus:outline-none focus:ring-4 focus:ring-coral/15">
                <option value="">Semua kategori</option>
                @foreach ($categories as $categoryOption)
                    <option value="{{ $categoryOption }}">{{ $categoryOption }}</option>
                @endforeach
            </select>
            <select wire:model.live="mode" class="h-10 rounded-lg border border-zinc-200 bg-white px-3 text-sm text-ink focus:border-coral focus:outline-none focus:ring-4 focus:ring-coral/15">
                <option value="">Online & bersemuka</option>
                <option value="online">Online sahaja</option>
                <option value="offline">Bersemuka sahaja</option>
            </select>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($courses as $course)
                <article class="group overflow-hidden rounded-[1.75rem] border border-ink/8 bg-white transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-ink/8">
                    <a href="{{ route('courses.show', $course) }}" wire:navigate class="block">
                        <div class="relative aspect-[1.4] overflow-hidden">
                            <img src="{{ $course->hero_image_url }}" alt="{{ $course->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-ink/70 to-transparent"></div>
                            <span class="absolute left-5 top-5 rounded-full bg-white/90 px-3 py-1.5 text-[11px] font-bold text-ink">{{ $course->category }}</span>
                            <div class="absolute bottom-5 left-5 right-5 flex items-end justify-between gap-4 text-white">
                                <span class="text-xs font-semibold">{{ $course->level === 'beginner' ? 'Beginner friendly' : 'Intermediate' }}</span>
                                <span class="text-xs font-semibold">{{ $course->sessions->count() }} sesi akan datang</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h2 class="text-xl font-bold leading-tight tracking-tight">{{ $course->title }}</h2>
                            <p class="mt-3 min-h-14 text-sm leading-6 text-ink/60">{{ $course->short_description }}</p>
                            <div class="mt-6 flex items-end justify-between gap-4 border-t border-ink/10 pt-5">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-ink/40">Next session</p>
                                    <p class="mt-1 text-sm font-bold">{{ $course->sessions->first()?->starts_at?->format('d M Y') ?? 'Akan datang' }}</p>
                                </div>
                                <p class="text-right"><span class="block text-[11px] text-ink/40">dari / pax</span><strong class="text-lg text-coral">RM {{ number_format((float) $course->price_per_pax, 0) }}</strong></p>
                            </div>
                        </div>
                    </a>
                </article>
            @empty
                <div class="col-span-full rounded-3xl border border-dashed border-ink/15 bg-white p-12 text-center">
                    <p class="text-lg font-bold">Belum jumpa kursus itu.</p>
                    <p class="mt-2 text-sm text-ink/55">Cuba kata kunci atau filter yang lain.</p>
                </div>
            @endforelse
        </div>

        @if ($courses->hasPages())
            <div class="mt-10">{{ $courses->links() }}</div>
        @endif
    </section>
</div>
