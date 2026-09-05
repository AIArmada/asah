<header class="site-header">
    <div class="container-shell site-header__inner">
        <a href="{{ route('home') }}" wire:navigate class="site-brand" aria-label="Asah home">
            <span class="site-brand__mark"><x-asah-mark class="size-6" /></span>
            <span>
                <span class="site-brand__name">asah</span>
                <span class="site-brand__meta">AI · learn · make · impact</span>
            </span>
        </a>

        <nav class="site-nav" aria-label="Main navigation">
            <a href="{{ route('courses.index') }}" wire:navigate>AI training</a>
            <a href="{{ route('why-asah') }}" wire:navigate>Why Asah</a>
            <a href="{{ route('past-trainings.index') }}" wire:navigate>Past AI stories</a>
            <a href="{{ route('home') }}#contact">For organizations</a>
        </nav>

        <div class="flex items-center gap-4">
            <a href="{{ route('courses.index') }}" wire:navigate class="site-header__cta">View AI sessions <span aria-hidden="true">↗</span></a>
            <details class="site-menu relative">
                <summary class="focus-ring" aria-label="Open menu"><span class="text-lg leading-none">☰</span></summary>
                <div class="site-menu__panel">
                    <a href="{{ route('courses.index') }}" wire:navigate>AI training</a>
                    <a href="{{ route('why-asah') }}" wire:navigate>Why Asah</a>
                    <a href="{{ route('past-trainings.index') }}" wire:navigate>Past AI stories</a>
                    <a href="{{ route('home') }}#contact">For organizations</a>
                </div>
            </details>
        </div>
    </div>
</header>
