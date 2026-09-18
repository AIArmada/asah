<header class="site-header" data-site-header>
    @php($isMasterclassPage = request()->routeIs('courses.show') && request()->route('slug') === 'ai-data-masterclass')
    @php($isLetterPage = request()->routeIs('courses.letter') && request()->route('slug') === 'ai-data-masterclass')
    <div class="container-shell site-header__inner">
        <a href="{{ route('home') }}" wire:navigate class="brand-lockup" aria-label="Asah home">
            <span class="brand-lockup__word">Asah<span class="brand-lockup__dot">.</span></span>
            <span class="brand-lockup__tagline">People × AI × A brighter tomorrow</span>
        </a>

        <nav class="site-nav" aria-label="Main navigation">
            @if ($isLetterPage)
                <a href="{{ route('home') }}">Home</a>
                <a href="#sessions">Workshop</a>
                <a href="#agenda">What You’ll Learn</a>
                <a href="#testimonials">Reviews</a>
                <a href="#faq">FAQs</a>
            @else
                <a href="{{ route('courses.index') }}" wire:navigate class="{{ request()->routeIs('courses.*') ? 'is-active' : '' }}" @if (request()->routeIs('courses.*')) aria-current="page" @endif>AI Training</a>
                <a href="{{ route('why-asah') }}" wire:navigate class="{{ request()->routeIs('why-asah') ? 'is-active' : '' }}" @if (request()->routeIs('why-asah')) aria-current="page" @endif>Why Asah</a>
                <a href="{{ route('past-trainings.index') }}" wire:navigate class="{{ request()->routeIs('past-trainings.*') ? 'is-active' : '' }}" @if (request()->routeIs('past-trainings.*')) aria-current="page" @endif>Real AI Stories</a>
                <a href="{{ route('home') }}#contact">For Organizations</a>
            @endif
        </nav>

        <div class="site-header__actions">
            <a href="{{ $isLetterPage || $isMasterclassPage ? '#sessions' : route('courses.index') }}" @if (! $isLetterPage && ! $isMasterclassPage) wire:navigate @endif class="site-header__cta">{{ $isLetterPage ? 'Save My Seat' : ($isMasterclassPage ? 'Choose Your Session' : 'View All Sessions') }} <span aria-hidden="true">→</span></a>
            <details class="site-menu">
                <summary class="focus-ring" aria-label="Open menu">
                    <span class="site-menu__icon" aria-hidden="true"><i></i><i></i><i></i></span>
                </summary>
                <div class="site-menu__panel">
                    <a href="{{ route('courses.index') }}" wire:navigate>AI Training</a>
                    <a href="{{ route('why-asah') }}" wire:navigate>Why Asah</a>
                    <a href="{{ route('past-trainings.index') }}" wire:navigate>Real AI Stories</a>
                    <a href="{{ route('home') }}#contact">For Organizations</a>
                </div>
            </details>
        </div>
    </div>
</header>
