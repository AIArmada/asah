<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Asah | Practical AI training for real work' }}</title>
        <meta name="description" content="{{ $metaDescription ?? 'Asah helps people and organisations build the judgement, confidence and practical skills to use AI on the work in front of them.' }}">
        <link rel="canonical" href="{{ url()->current() }}">

        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Asah">
        <meta property="og:title" content="{{ $title ?? 'Asah | Practical AI training for real work' }}">
        <meta property="og:description" content="{{ $metaDescription ?? 'Practical AI training for people and organisations doing real work.' }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="{{ $ogImage ?? asset('images/generated/asah-og-default-v1.png') }}">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="Asah, practical AI training for real work.">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:image" content="{{ $ogImage ?? asset('images/generated/asah-og-default-v1.png') }}">

        <meta name="theme-color" content="#0B1D45">

        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="icon" href="{{ asset('favicon-32.png') }}" sizes="32x32" type="image/png">
        <link rel="icon" href="{{ asset('favicon-48.png') }}" sizes="48x48" type="image/png">
        <link rel="icon" href="{{ asset('icon-192.png') }}" sizes="192x192" type="image/png">
        <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

        <link rel="preload" href="{{ \Illuminate\Support\Facades\Vite::asset('resources/fonts/sora-var.woff2') }}" as="font" type="font/woff2" crossorigin>
        <link rel="preload" href="{{ \Illuminate\Support\Facades\Vite::asset('resources/fonts/inter-var.woff2') }}" as="font" type="font/woff2" crossorigin>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            :root {
                --as-texture-light: url('{{ asset('images/generated/asah-bg-light-facets-v1.webp') }}');
                --as-texture-navy: url('{{ asset('images/generated/asah-bg-navy-light-v1.webp') }}');
            }
        </style>
        @livewireStyles
        @stack('head')
    </head>
    <body class="as-body">
        @include('partials.icon-sprite')
        <a href="#main-content" class="as-skip-link">Skip to main content</a>

        @include('partials.site-header')

        <main id="main-content" tabindex="-1">
            {{ $slot ?? '' }}
            @yield('content')
        </main>

        @include('partials.site-footer')

        <script type="application/ld+json">
            {!! json_encode([
                '@'.'context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => 'Asah',
                'url' => route('home'),
                'logo' => asset('images/brand/asah-logo-stacked.svg'),
                'email' => config('services.asah.contact_email'),
                'description' => 'Practical AI training for people and organisations doing real work.',
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
        </script>

        @livewireScripts
        @stack('scripts')
    </body>
</html>
