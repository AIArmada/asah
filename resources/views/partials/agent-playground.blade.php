<section class="as-agent-playground" aria-labelledby="agent-playground-title" data-asah-agent-demo>
    <div class="as-container as-agent-playground__grid">
        <div data-reveal>
            <p class="as-d-eyebrow">A peek behind the magic</p>
            <h2 id="agent-playground-title">What if your idea had <em>a helping hand?</em></h2>
            <p>An AI agent can connect tools and take several steps toward a goal. It still needs context, good instructions and your judgement.</p>
            <p>Press play to see an example of how a simple workflow might be organised.</p>
            <div class="as-agent-playground__actions">
                <button type="button" data-asah-agent-start class="as-d-button as-d-button--lime"><span aria-hidden="true">▶</span> Run the example</button>
                <a href="{{ route('courses.index') }}" wire:navigate class="as-d-text-link">Learn how this works ↗</a>
            </div>
            <p class="as-agent-playground__disclaimer">An illustrated simulation. No AI service runs, and nothing is submitted.</p>
        </div>
        <div class="as-agent-console" data-reveal data-reveal-delay="70" aria-label="Illustrative AI agent workflow">
            <div class="as-agent-console__top"><span><i aria-hidden="true"></i><i aria-hidden="true"></i><i aria-hidden="true"></i></span><strong>WORKFLOW STUDIO</strong><span>✦ ASAH</span></div>
            <div class="as-agent-console__request"><small>YOUR GOAL</small><strong>Prepare a launch plan for a new local product.</strong></div>
            <ol class="as-agent-console__steps">
                <li data-asah-agent-step="1"><span class="as-agent-console__step-icon">01</span><div><strong>Gather the context</strong><p>What is the product, who is it for, and what do we know?</p></div><span class="as-agent-console__state" data-asah-agent-state>Ready</span></li>
                <li data-asah-agent-step="2"><span class="as-agent-console__step-icon">02</span><div><strong>Shape a first draft</strong><p>Outline the audience, message and possible next actions.</p></div><span class="as-agent-console__state" data-asah-agent-state>Ready</span></li>
                <li data-asah-agent-step="3"><span class="as-agent-console__step-icon">03</span><div><strong>Bring it back to you</strong><p>Review the plan, check the claims and decide what to change.</p></div><span class="as-agent-console__state" data-asah-agent-state>Ready</span></li>
            </ol>
            <div class="as-agent-console__bottom"><span data-asah-agent-status role="status" aria-live="polite">A useful workflow starts with a clear goal.</span><span class="as-agent-console__cursor" aria-hidden="true">_</span></div>
        </div>
    </div>
</section>