<footer class="site-footer">
    <div class="container-shell site-footer__grid">
        <div>
            <div class="mb-5 flex items-center gap-3">
                <span class="site-brand__mark"><x-asah-mark class="size-6" /></span>
                <span class="site-brand__name">asah</span>
            </div>
            <p class="site-footer__copy">An AI learning space for people who refuse to stop at the old way — and believe the future can be built with intention.</p>
        </div>
        <div>
            <p class="site-footer__label">Explore</p>
            <div class="site-footer__links">
                <a href="{{ route('courses.index') }}" wire:navigate>AI training</a>
                <a href="{{ route('why-asah') }}" wire:navigate>Why Asah</a>
                <a href="{{ route('past-trainings.index') }}" wire:navigate>Past AI stories</a>
            </div>
        </div>
        <div id="contact">
            <p class="site-footer__label">For organizations</p>
            <p class="site-footer__copy">Need a custom AI training experience for your team? Let’s build the right format for your workplace.</p>
            <a href="mailto:{{ config('services.asah.contact_email') }}" class="mt-4 inline-block text-sm font-bold text-[#e1f16b] hover:text-white">{{ config('services.asah.contact_email') }} ↗</a>
        </div>
    </div>
    <div class="container-shell site-footer__bottom">© {{ now()->year }} Asah. Keep making better possible.</div>
</footer>
