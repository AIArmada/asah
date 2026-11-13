{{-- A small, explorable idea studio. Examples are illustrative; all destinations are existing routes. --}}
<section class="as-idea-studio" id="idea-studio" aria-labelledby="idea-studio-title" data-asah-idea-studio
    data-asah-img-game="{{ asset('images/visuals/game-cube.webp') }}"
    data-asah-img-brand="{{ asset('images/generated/asah-brand-makeover-hero-v4.webp') }}"
    data-asah-img-data="{{ asset('images/generated/asah-data-decisions-hero-v4.webp') }}"
    data-asah-img-create="{{ asset('images/generated/asah-ai-awakening-hero-v4.webp') }}"
    data-asah-img-build="{{ asset('images/visuals/game-fold.webp') }}"
    data-asah-url-play="{{ route('play-lab') }}"
    data-asah-url-fold="{{ route('play-lab.fold') }}"
    data-asah-url-training="{{ route('courses.index') }}">
    <div class="as-container">
        <div class="as-idea-studio__head" data-reveal>
            <div>
                <p class="as-d-eyebrow">Start with a spark</p>
                <h2 id="idea-studio-title">One little thought. <em>A whole new possibility.</em></h2>
            </div>
            <p>There isn't one way to begin. Pick something close to your world and see what it could grow into.</p>
        </div>
        <div class="as-idea-studio__panel" data-reveal>
            <div class="as-idea-studio__choices">
                <p class="as-idea-studio__prompt">I wonder what AI could help me do if...</p>
                <div class="as-idea-studio__tabs" role="group" aria-label="Choose an idea to explore">
                    <button type="button" data-asah-idea-choice="teach" class="is-current" aria-pressed="true">I teach <span aria-hidden="true">↗</span></button>
                    <button type="button" data-asah-idea-choice="business" aria-pressed="false">I run a business <span aria-hidden="true">↗</span></button>
                    <button type="button" data-asah-idea-choice="numbers" aria-pressed="false">I work with numbers <span aria-hidden="true">↗</span></button>
                    <button type="button" data-asah-idea-choice="create" aria-pressed="false">I love creating <span aria-hidden="true">↗</span></button>
                    <button type="button" data-asah-idea-choice="build" aria-pressed="false">I build software <span aria-hidden="true">↗</span></button>
                </div>
                <p class="as-idea-studio__hint">No wrong answers. Just different doors to open.</p>
            </div>
            <div class="as-idea-studio__result" data-asah-idea-result data-asah-mode="teach">
                <div class="as-idea-studio__result-art">
                    <span class="as-idea-studio__art-label" data-asah-idea-label>YOUR CLASSROOM / REIMAGINED</span>
                    <img data-asah-idea-image src="{{ asset('images/visuals/game-cube.webp') }}" alt="Interactive 3D puzzle representing a playful learning project" loading="lazy" width="1000" height="750">
                    <span class="as-idea-studio__art-sticker" aria-hidden="true">✳ IMAGINE THAT!</span>
                </div>
                <div class="as-idea-studio__result-copy" aria-live="polite" aria-atomic="true">
                    <small>What if...</small>
                    <h3 data-asah-idea-title>Tomorrow's lesson became a game?</h3>
                    <p data-asah-idea-description>Turn a topic into something learners can play, explore and remember. You bring the knowledge; AI helps you try a new way to share it.</p>
                    <div class="as-idea-studio__result-actions">
                        <a data-asah-idea-link href="{{ route('play-lab') }}"><span data-asah-idea-action-label>Try an interactive example</span> <span aria-hidden="true">↗</span></a>
                        <a href="{{ route('courses.index') }}" wire:navigate>Find my training <span aria-hidden="true">→</span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>