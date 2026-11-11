{{-- ASAH Play Lab is a playful counterpoint to the training site, not another training course. --}}
<section class="as-playlab-feature as-section" aria-labelledby="as-playlab-title">
    <div class="as-container">
        <div class="as-playlab-feature__intro" data-reveal>
            <div>
                <p class="as-playlab-feature__eyebrow"><span class="as-playlab-feature__spark" aria-hidden="true"></span> ASAH PLAY LAB / OPEN TO EVERYONE</p>
                <h2 id="as-playlab-title">Some skills are better<br><em>played than explained.</em></h2>
            </div>
            <div class="as-playlab-feature__summary">
                <p>There is something irresistible about a puzzle you almost understand. You try. You turn it. Something clicks. Suddenly you want to try again, only faster.</p>
                <p>Four small worlds, each with its own rules. No lessons to sit through. Just the pleasure of figuring things out.</p>
                <a class="as-playlab-feature__all" href="{{ route('play-lab') }}">Enter the Play Lab <span aria-hidden="true">↗</span></a>
            </div>
        </div>
        <div class="as-playlab-feature__body">
            <div class="as-playlab-feature__mark" data-reveal aria-hidden="true">
                <div class="as-playlab-feature__mark-inner"><img src="{{ asset('images/brand/asah-logo-reverse.svg') }}" alt="" loading="lazy" width="340" height="195"></div>
                <div class="as-playlab-feature__six"><i></i><i></i><i></i><i></i><i></i><i></i></div>
                <span class="as-playlab-feature__mark-note">SIX COLOURS. NO SINGLE WAY TO THINK.</span>
            </div>
            <div class="as-playlab-feature__grid" data-reveal data-reveal-delay="70">
                <a href="{{ url('/play-lab/cube/') }}" class="as-playlab-feature__game as-playlab-feature__game--blue"><span class="as-playlab-feature__index">01 / SPACE</span><span class="as-playlab-feature__game-name">Cube Shift</span><span class="as-playlab-feature__detail">Twist the impossible until it makes sense.</span><span class="as-playlab-feature__arrow" aria-hidden="true">↗</span></a>
                <a href="{{ url('/play-lab/prism/') }}" class="as-playlab-feature__game as-playlab-feature__game--yellow"><span class="as-playlab-feature__index">02 / LIGHT</span><span class="as-playlab-feature__game-name">Prism</span><span class="as-playlab-feature__detail">Bend a beam. Discover the hidden route.</span><span class="as-playlab-feature__arrow" aria-hidden="true">↗</span></a>
                <a href="{{ url('/play-lab/shadow/') }}" class="as-playlab-feature__game as-playlab-feature__game--red"><span class="as-playlab-feature__index">03 / PERSPECTIVE</span><span class="as-playlab-feature__game-name">Shadow</span><span class="as-playlab-feature__detail">Turn an unfamiliar object into an aha moment.</span><span class="as-playlab-feature__arrow" aria-hidden="true">↗</span></a>
                <a href="{{ url('/play-lab/fold/') }}" class="as-playlab-feature__game as-playlab-feature__game--green"><span class="as-playlab-feature__index">04 / FORM</span><span class="as-playlab-feature__game-name">Fold</span><span class="as-playlab-feature__detail">Find the third dimension hiding in a flat shape.</span><span class="as-playlab-feature__arrow" aria-hidden="true">↗</span></a>
            </div>
        </div>
        <p class="as-playlab-feature__foot"><span data-asah-lab-progress>Pick a puzzle. Your progress stays on this device.</span><span>No account · No pressure · Just play</span></p>
    </div>
</section>
@push('head')
<script defer src="{{ asset('play-lab/assets/integration.js') }}"></script>
@endpush
