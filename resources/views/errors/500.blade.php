@extends('layouts.app')

@section('content')
    <section class="as-error-page">
        <div class="as-container as-error-page__inner">
            <div class="as-error-page__icon"><x-ui.icon name="route" :size="38" /></div>
            <p class="as-error-page__code">500 / SOMETHING WENT WRONG</p>
            <h1>We could not load this page.</h1>
            <p>Please try again in a moment. If the problem continues, email <a href="mailto:{{ config('services.asah.contact_email') }}">{{ config('services.asah.contact_email') }}</a> and tell us what you were trying to do.</p>
            <div class="as-error-page__actions">
                <a href="{{ route('home') }}" class="as-btn as-btn--primary">Back to home</a>
                <a href="{{ route('courses.index') }}" class="as-btn as-btn--secondary">Explore AI training</a>
            </div>
        </div>
    </section>
@endsection
