<header class="relative z-20 border-b border-ink/8 bg-sand/90 backdrop-blur">
    <div class="container-shell flex h-20 items-center justify-between gap-6">
        <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-3" aria-label="Asah home">
            <span class="grid size-10 place-items-center rounded-2xl bg-ink text-sm font-bold tracking-[0.12em] text-white">A.</span>
            <span>
                <span class="block text-lg font-bold leading-none tracking-tight">asah</span>
                <span class="mt-1 block text-[10px] font-semibold uppercase tracking-[0.18em] text-ink/50">AI learning studio</span>
            </span>
        </a>

        <nav class="hidden items-center gap-8 text-sm font-semibold text-ink/65 md:flex" aria-label="Main navigation">
            <a href="{{ route('courses.index') }}" wire:navigate class="transition hover:text-coral">Kursus</a>
            <a href="{{ route('home') }}#gallery" class="transition hover:text-coral">Kisah peserta</a>
            <a href="{{ route('home') }}#contact" class="transition hover:text-coral">Untuk organisasi</a>
        </nav>

        <div class="flex items-center gap-3">
            <a href="{{ route('courses.index') }}" wire:navigate class="hidden rounded-full bg-coral px-5 py-3 text-sm font-bold text-white shadow-lg shadow-coral/20 transition hover:-translate-y-0.5 hover:bg-coral-dark sm:inline-flex">
                Lihat kursus
            </a>
            <details class="relative md:hidden">
                <summary class="grid size-11 cursor-pointer list-none place-items-center rounded-full border border-ink/10 bg-white text-ink focus-ring" aria-label="Buka menu">
                    <span class="text-xl leading-none">☰</span>
                </summary>
                <div class="absolute right-0 top-14 w-52 rounded-2xl border border-ink/10 bg-white p-2 shadow-xl">
                    <a href="{{ route('courses.index') }}" wire:navigate class="block rounded-xl px-4 py-3 text-sm font-semibold hover:bg-mint">Kursus</a>
                    <a href="{{ route('home') }}#gallery" class="block rounded-xl px-4 py-3 text-sm font-semibold hover:bg-mint">Kisah peserta</a>
                    <a href="{{ route('home') }}#contact" class="block rounded-xl px-4 py-3 text-sm font-semibold hover:bg-mint">Untuk organisasi</a>
                </div>
            </details>
        </div>
    </div>
</header>
