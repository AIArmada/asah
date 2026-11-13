<header class="as-header" data-site-header>
    <div class="as-container as-header__inner">
        <a href="{{ route('home') }}" @unless(request()->routeIs('play-lab*')) wire:navigate @endunless class="as-header__brand" aria-label="Asah home">
            <x-brand.logo variant="horizontal" />
        </a>

        <nav class="as-nav" aria-label="Main navigation">
            <a href="{{ route('home') }}#possibilities" class="as-nav__link {{ request()->routeIs('home') ? 'is-active' : '' }}" @if (request()->routeIs('home')) aria-current="page" @endif>Possibilities</a>
            <a href="{{ route('play-lab') }}" class="as-nav__link as-nav__link--play {{ request()->routeIs('play-lab') ? 'is-active' : '' }}" @if (request()->routeIs('play-lab')) aria-current="page" @endif>Play Lab</a>
            <a href="{{ route('courses.index') }}" @unless(request()->routeIs('play-lab*')) wire:navigate @endunless class="as-nav__link {{ request()->routeIs('courses.*') ? 'is-active' : '' }}" @if (request()->routeIs('courses.*')) aria-current="page" @endif>Learning Paths</a>
            <a href="{{ route('for-teams') }}" @unless(request()->routeIs('play-lab*')) wire:navigate @endunless class="as-nav__link {{ request()->routeIs('for-teams') ? 'is-active' : '' }}" @if (request()->routeIs('for-teams')) aria-current="page" @endif>For Teams</a>
            <a href="{{ route('why-asah') }}" @unless(request()->routeIs('play-lab*')) wire:navigate @endunless class="as-nav__link {{ request()->routeIs('why-asah') ? 'is-active' : '' }}" @if (request()->routeIs('why-asah')) aria-current="page" @endif>Our Story</a>
            <a href="{{ route('past-trainings.index') }}" @unless(request()->routeIs('play-lab*')) wire:navigate @endunless class="as-nav__link {{ request()->routeIs('past-trainings.*') ? 'is-active' : '' }}" @if (request()->routeIs('past-trainings.*')) aria-current="page" @endif>Stories</a>
        </nav>

        <div class="as-header__actions">
            <a href="{{ route('courses.index') }}" @unless(request()->routeIs('play-lab*')) wire:navigate @endunless class="as-btn as-btn--primary as-btn--sm">Find my training</a>

            <button type="button" class="as-menu-btn" aria-expanded="false" aria-controls="site-menu" data-menu-toggle>
                <span class="as-menu-btn__bars" aria-hidden="true"><span></span><span></span><span></span></span>
                <span class="sr-only">Open menu</span>
            </button>
        </div>
    </div>
</header>

<div class="as-drawer" id="site-menu" hidden data-menu-panel>
    <nav class="as-drawer__nav" aria-label="Mobile navigation">
        <a href="{{ route('home') }}#possibilities" class="as-drawer__link" data-menu-link>Possibilities <x-ui.icon name="arrow-right" :size="16" /></a>
        <a href="{{ route('play-lab') }}" class="as-drawer__link" data-menu-link>Play Lab <x-ui.icon name="arrow-right" :size="16" /></a>
        <a href="{{ route('courses.index') }}" @unless(request()->routeIs('play-lab*')) wire:navigate @endunless class="as-drawer__link {{ request()->routeIs('courses.*') ? 'is-active' : '' }}" data-menu-link>AI Training <x-ui.icon name="arrow-right" :size="16" /></a>
        <a href="{{ route('for-teams') }}" @unless(request()->routeIs('play-lab*')) wire:navigate @endunless class="as-drawer__link {{ request()->routeIs('for-teams') ? 'is-active' : '' }}" data-menu-link>For Teams <x-ui.icon name="arrow-right" :size="16" /></a>
        <a href="{{ route('why-asah') }}" @unless(request()->routeIs('play-lab*')) wire:navigate @endunless class="as-drawer__link {{ request()->routeIs('why-asah') ? 'is-active' : '' }}" data-menu-link>Why ASAH <x-ui.icon name="arrow-right" :size="16" /></a>
        <a href="{{ route('past-trainings.index') }}" @unless(request()->routeIs('play-lab*')) wire:navigate @endunless class="as-drawer__link {{ request()->routeIs('past-trainings.*') ? 'is-active' : '' }}" data-menu-link>Real AI Stories <x-ui.icon name="arrow-right" :size="16" /></a>
    </nav>

    <div class="as-drawer__actions">
        <a href="{{ route('courses.index') }}" @unless(request()->routeIs('play-lab*')) wire:navigate @endunless class="as-btn as-btn--primary as-btn--block" data-menu-link>Find my training <x-ui.icon name="arrow-right" :size="16" /></a>
        <a href="mailto:{{ config('services.asah.contact_email') }}" class="as-btn as-btn--secondary as-btn--block">Ask a question</a>
    </div>
</div>
