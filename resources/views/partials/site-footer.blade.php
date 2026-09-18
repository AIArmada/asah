<footer class="site-footer" id="contact">
    <div class="container-shell site-footer__grid">
        <div class="site-footer__brand">
            <a href="{{ route('home') }}" wire:navigate class="brand-lockup brand-lockup--footer" aria-label="Asah home">
                <span class="brand-lockup__word">Asah<span class="brand-lockup__dot">.</span></span>
                <span class="brand-lockup__tagline">
                    @if (request()->routeIs('courses.letter') && request()->route('slug') === 'ai-data-masterclass')
                        Turning Data into<br>A Brighter Tomorrow
                    @else
                        People × AI × A brighter tomorrow
                    @endif
                </span>
            </a>
            <p class="site-footer__copy">Practical AI learning for people and organisations who want to make better work possible.</p>
        </div>
        <div>
            <p class="site-footer__label">Explore</p>
            <div class="site-footer__links">
                @if (request()->routeIs('courses.letter') && request()->route('slug') === 'ai-data-masterclass')
                    <a href="{{ route('home') }}" wire:navigate>Home</a>
                    <a href="#sessions">Workshop</a>
                    <a href="#faq">FAQs</a>
                    <a href="#contact">Contact</a>
                @else
                    <a href="{{ route('courses.index') }}" wire:navigate>AI Training</a>
                    <a href="{{ route('why-asah') }}" wire:navigate>Why Asah</a>
                    <a href="{{ route('past-trainings.index') }}" wire:navigate>Real AI Stories</a>
                    <a href="{{ route('home') }}#contact">For Organizations</a>
                @endif
            </div>
        </div>
        <div class="site-footer__contact">
            <p class="site-footer__label">Stay in touch</p>
            <p class="site-footer__copy">Get the latest on new sessions, AI tips and stories.</p>
            <a href="mailto:{{ config('services.asah.contact_email') }}" class="site-footer__email">{{ config('services.asah.contact_email') }} <span aria-hidden="true">→</span></a>
            <div class="site-footer__socials" aria-label="Social links">
                <a href="#contact" aria-label="LinkedIn">in</a>
                <a href="#contact" aria-label="Instagram">ig</a>
                <a href="#contact" aria-label="YouTube">▶</a>
            </div>
        </div>
    </div>
    <div class="container-shell site-footer__bottom">
        <span>© {{ now()->year }} Asah. All rights reserved.</span>
        <span>A more human, more possible tomorrow.</span>
    </div>
</footer>
