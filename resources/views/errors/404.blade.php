@extends('layouts.app')

@section('content')
    <section class="as-error-page">
        <div class="as-container as-error-page__inner">
            <div class="as-error-page__icon"><x-ui.icon name="think" :size="38" /></div>
            <p class="as-error-page__code">404 / NOT FOUND</p>
            <h1>This page is not here.</h1>
            <p>The link may be old, or the page may have moved. You can still find training, read real stories or ask us where to go next.</p>
            <div class="as-error-page__actions">
                <a href="{{ route('home') }}" class="as-btn as-btn--primary">Back to home</a>
                <a href="{{ route('courses.index') }}" class="as-btn as-btn--secondary">Explore AI training</a>
            </div>
        </div>
    </section>
@endsection
