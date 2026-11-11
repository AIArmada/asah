{{-- ASAH Effect: actual brand imagery tells the story; interaction reveals the aligned form. --}}
<section class="as-forge-section as-section" aria-labelledby="forge-title">
    <div class="as-container as-forge-layout">
        <div class="as-forge-copy" data-reveal>
            <h2 id="forge-title">Nothing clicks.<br>Until <span>everything does.</span></h2>
            <p>Ideas rarely arrive in perfect order. They begin as fragments. Explore, adjust your perspective, and watch what happens when those pieces find their place.</p>
            <div class="as-forge-actions">
                <button class="as-btn as-btn--primary as-forge-action" type="button" data-forge-align>✦ Bring it together</button>
                <button class="as-btn as-btn--secondary as-forge-action" type="button" data-forge-scatter>See the fragments</button>
            </div>
            <p class="as-forge-note" data-forge-status role="status" aria-live="polite">Watch scattered possibilities become one clear idea.</p>
            <a href="{{ route('play-lab') }}" class="as-text-link as-forge-link">Try this feeling for yourself in the Play Lab <span aria-hidden="true">↗</span></a>
        </div>
        <div class="as-forge-visual as-forge-visual--cinematic" data-asah-forge data-state="scattered" role="img"
             aria-label="An abstract composition of colourful facets gradually converging into ASAH's sharp geometric form">
            <img class="as-forge-visual__image as-forge-visual__image--fragments"
                 src="{{ asset('images/visuals/hero-transformation.webp') }}" alt=""
                 width="1440" height="810" loading="lazy" decoding="async">
            <img class="as-forge-visual__image as-forge-visual__image--aligned"
                 src="{{ asset('images/visuals/hero-precision.webp') }}" alt=""
                 width="1440" height="810" loading="lazy" decoding="async">
            <span class="as-forge-visual__facet as-forge-visual__facet--blue" data-forge-facet aria-hidden="true"></span>
            <span class="as-forge-visual__facet as-forge-visual__facet--red" data-forge-facet aria-hidden="true"></span>
            <span class="as-forge-visual__facet as-forge-visual__facet--orange" data-forge-facet aria-hidden="true"></span>
            <span class="as-forge-visual__facet as-forge-visual__facet--yellow" data-forge-facet aria-hidden="true"></span>
            <span class="as-forge-visual__facet as-forge-visual__facet--green" data-forge-facet aria-hidden="true"></span>
            <span class="as-forge-visual__facet as-forge-visual__facet--white" data-forge-facet aria-hidden="true"></span>
            <span class="as-forge-visual__gold-sweep" aria-hidden="true"></span>
        </div>
    </div>
</section>
