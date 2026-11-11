{{-- This gallery uses exactly the same generated game artwork as the native Laravel Play Lab. --}}
<section class="as-playlab-feature as-playlab-feature--gallery as-section" aria-labelledby="as-playlab-title">
    <div class="as-container">
        <div class="as-playlab-feature__intro" data-reveal>
            <div>
                <p class="as-playlab-feature__eyebrow"><span class="as-playlab-feature__spark" aria-hidden="true"></span> ASAH PLAY LAB / OPEN TO EVERYONE</p>
                <h2 id="as-playlab-title">Some skills are better<br><em>played than explained.</em></h2>
            </div>
            <div class="as-playlab-feature__summary">
                <p>Four little worlds you can touch, twist and explore. No lessons or lectures. Just that irresistible feeling when a puzzle finally makes sense.</p>
                <p>Come for curiosity. Stay for one more try.</p>
                <a class="as-playlab-feature__all" href="{{ route('play-lab') }}">Explore all four games <span aria-hidden="true">↗</span></a>
            </div>
        </div>
        <div class="as-playlab-feature__gallery" data-reveal data-reveal-delay="70">
                <a class="as-playlab-feature__game as-playlab-feature__game--blue as-playlab-feature__game--featured"
                   href="{{ route('play-lab.cube') }}" aria-label="Play Cube Shift">
                    <img class="as-playlab-feature__game-art"
                         src="{{ asset('images/visuals/game-cube.webp') }}" alt="" width="1000" height="750"
                         loading="lazy" decoding="async">
                    <span class="as-playlab-feature__game-overlay">
                        <span class="as-playlab-feature__index">01 / SPACE</span>
                        <strong class="as-playlab-feature__game-name">Cube Shift</strong>
                        <span class="as-playlab-feature__detail">Twist. Discover. Beat your time.</span>
                        <span class="as-playlab-feature__arrow" aria-hidden="true">↗</span>
                    </span>
                </a>
                <a class="as-playlab-feature__game as-playlab-feature__game--yellow"
                   href="{{ route('play-lab.prism') }}" aria-label="Play Prism">
                    <img class="as-playlab-feature__game-art"
                         src="{{ asset('images/visuals/game-prism.webp') }}" alt="" width="1000" height="750"
                         loading="lazy" decoding="async">
                    <span class="as-playlab-feature__game-overlay">
                        <span class="as-playlab-feature__index">02 / LIGHT</span>
                        <strong class="as-playlab-feature__game-name">Prism</strong>
                        <span class="as-playlab-feature__detail">Bend a beam through impossible angles.</span>
                        <span class="as-playlab-feature__arrow" aria-hidden="true">↗</span>
                    </span>
                </a>
                <a class="as-playlab-feature__game as-playlab-feature__game--red"
                   href="{{ route('play-lab.shadow') }}" aria-label="Play Shadow">
                    <img class="as-playlab-feature__game-art"
                         src="{{ asset('images/visuals/game-shadow.webp') }}" alt="" width="1000" height="750"
                         loading="lazy" decoding="async">
                    <span class="as-playlab-feature__game-overlay">
                        <span class="as-playlab-feature__index">03 / PERSPECTIVE</span>
                        <strong class="as-playlab-feature__game-name">Shadow</strong>
                        <span class="as-playlab-feature__detail">See the unexpected in an ordinary shadow.</span>
                        <span class="as-playlab-feature__arrow" aria-hidden="true">↗</span>
                    </span>
                </a>
                <a class="as-playlab-feature__game as-playlab-feature__game--green"
                   href="{{ route('play-lab.fold') }}" aria-label="Play Fold">
                    <img class="as-playlab-feature__game-art"
                         src="{{ asset('images/visuals/game-fold.webp') }}" alt="" width="1000" height="750"
                         loading="lazy" decoding="async">
                    <span class="as-playlab-feature__game-overlay">
                        <span class="as-playlab-feature__index">04 / FORM</span>
                        <strong class="as-playlab-feature__game-name">Fold</strong>
                        <span class="as-playlab-feature__detail">Bring a flat shape into a new dimension.</span>
                        <span class="as-playlab-feature__arrow" aria-hidden="true">↗</span>
                    </span>
                </a>
        </div>
        <p class="as-playlab-feature__foot">
            <span data-asah-lab-progress>Pick a puzzle. Your progress stays on this device.</span>
            <span>Four real puzzles · No account needed · Just play</span>
        </p>
    </div>
</section>
@push('head')
<script defer src="{{ asset('assets/play-lab/integration.js') }}"></script>
@endpush
