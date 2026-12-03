@extends('layouts.app')

@push('head')
    <link rel="preload" as="image" href="{{ asset('images/artwork/hero-possibilities.jpg') }}" media="(min-width: 651px)" fetchpriority="high">
    <link rel="preload" as="image" href="{{ asset('images/artwork/hero-mobile/hero-possibilities.jpg') }}" media="(max-width: 650px)" fetchpriority="high">
@endpush

@section('content')
    @include('partials.home-discovery')
@endsection
