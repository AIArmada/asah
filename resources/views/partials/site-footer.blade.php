<footer class="border-t border-ink/8 bg-ink text-white">
    <div class="container-shell grid gap-10 py-14 sm:grid-cols-[1.4fr_1fr_1fr]">
        <div>
            <div class="mb-4 flex items-center gap-3">
                <span class="grid size-9 place-items-center rounded-xl bg-coral text-xs font-bold tracking-[0.12em]">A.</span>
                <span class="text-xl font-bold">asah</span>
            </div>
            <p class="max-w-xs text-sm leading-7 text-white/60">Belajar AI dengan cara yang praktikal, manusiawi dan terus boleh dipakai dalam kerja sebenar.</p>
        </div>
        <div>
            <p class="mb-4 text-xs font-bold uppercase tracking-[0.18em] text-white/40">Explore</p>
            <div class="space-y-3 text-sm text-white/70">
                <a href="{{ route('courses.index') }}" wire:navigate class="block transition hover:text-white">Semua kursus</a>
                <a href="{{ route('home') }}#gallery" class="block transition hover:text-white">Galeri training</a>
            </div>
        </div>
        <div id="contact">
            <p class="mb-4 text-xs font-bold uppercase tracking-[0.18em] text-white/40">Untuk organisasi</p>
            <p class="text-sm leading-7 text-white/70">Perlukan sesi khas untuk team? Hubungi kami untuk reka training yang sesuai.</p>
            <a href="mailto:hello@asah.test" class="mt-3 inline-block text-sm font-bold text-sun hover:underline">hello@asah.test</a>
        </div>
    </div>
    <div class="container-shell border-t border-white/10 py-5 text-xs text-white/40">
        © {{ now()->year }} Asah. Dibina untuk kerja yang lebih bermakna.
    </div>
</footer>
