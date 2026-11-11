@props(['variant' => 'horizontal', 'alt' => 'Asah'])

@php
    $sources = [
        'horizontal' => 'asah-logo-horizontal.svg',
        'stacked' => 'asah-logo-stacked.svg',
        'reverse' => 'asah-logo-reverse.svg',
        'mark' => 'asah-mark.svg',
        'wordmark' => 'asah-wordmark.svg',
        'monochrome' => 'asah-logo-monochrome.svg',
    ];
@endphp

<img
    src="{{ asset('images/brand/'.($sources[$variant] ?? $sources['horizontal'])) }}"
    alt="{{ $alt }}"
    {{ $attributes }}
>
