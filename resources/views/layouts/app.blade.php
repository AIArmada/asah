<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ?? config('app.name', 'Asah') }}</title>
        <meta name="description" content="{{ $metaDescription ?? 'Asah helps people and organisations learn what matters, use AI well and make better work possible.' }}">
        <meta name="theme-color" content="#071a38">
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;0,8..60,700;1,8..60,400;1,8..60,600&family=Young+Serif&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="site-body min-h-screen antialiased">
        <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:bg-white focus:px-4 focus:py-3 focus:text-sm focus:font-bold">Skip to main content</a>
        <div class="site-progress" data-scroll-progress aria-hidden="true"><span></span></div>

        @include('partials.site-header')

        <main id="main-content">
            {{ $slot ?? '' }}
            @yield('content')
        </main>

        @include('partials.site-footer')

        @livewireScripts
        @fluxScripts
    </body>
</html>
