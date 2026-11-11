<footer class="as-footer" id="contact">
    <div class="as-container">
        <div class="as-footer__grid">
            <div class="as-footer__brand">
                <a href="{{ route('home') }}" @unless(request()->routeIs('play-lab*')) wire:navigate @endunless aria-label="Asah home">
                    <x-brand.logo variant="reverse" width="190" />
                </a>
                <p class="as-footer__copy">Practical AI learning for people and organisations who want to make better work possible.</p>
            </div>

            <div>
                <p class="as-footer__label">Training</p>
                <div class="as-footer__links">
                    <a href="{{ route('courses.index') }}" @unless(request()->routeIs('play-lab*')) wire:navigate @endunless>AI Training</a>
                    <a href="{{ route('for-teams') }}" @unless(request()->routeIs('play-lab*')) wire:navigate @endunless>For Teams</a>
                    <a href="{{ route('home') }}#sessions">Upcoming sessions</a>
                </div>
            </div>

            <div>
                <p class="as-footer__label">ASAH</p>
                <div class="as-footer__links">
                    <a href="{{ route('why-asah') }}" @unless(request()->routeIs('play-lab*')) wire:navigate @endunless>Why ASAH</a>
                    <a href="{{ route('past-trainings.index') }}" @unless(request()->routeIs('play-lab*')) wire:navigate @endunless>Real AI Stories</a>
                    <a href="{{ route('play-lab') }}">Play Lab · Four puzzles</a>
                    <a href="{{ route('for-teams') }}#enquiry" @unless(request()->routeIs('play-lab*')) wire:navigate @endunless>Ask about training</a>
                </div>
            </div>

            <div>
                <p class="as-footer__label">Contact</p>
                <p class="as-footer__copy" style="margin-top: 0;">Tell us what you want to make better. We will help you find a sensible next step.</p>
                <a href="mailto:{{ config('services.asah.contact_email') }}" class="as-footer__email"><x-ui.icon name="mail" :size="15" /> {{ config('services.asah.contact_email') }}</a>
            </div>
        </div>

        <div class="as-footer__bottom">
            <span>© {{ now()->year }} Asah. All rights reserved. <a href="{{ route('privacy') }}">Privacy</a></span>
            <span>People × AI × A brighter tomorrow.</span>
        </div>
    </div>
</footer>
