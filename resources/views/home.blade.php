@extends('layouts.app')

@push('head')
    <link rel="preload" as="image" href="{{ asset('images/asah-v2/hero-possibilities.jpg') }}" fetchpriority="high">
@endpush

@section('content')
    @include('partials.home-discovery')
@endsection
