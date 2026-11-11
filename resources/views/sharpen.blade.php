@extends('layouts.app')

@section('content')
    <div class="as-game-page">
        <section class="as-game-hero" aria-labelledby="game-title">
            <div class="as-container as-game-hero__inner">
                <div data-reveal>
                    <p class="as-eyebrow as-eyebrow--light">The sharpening challenge</p>
                    <h1 id="game-title">Six moves. One sharper outcome.</h1>
                    <p class="as-lead as-mt-5">A short thinking drill built on the ASAH method. Read a real work situation, choose the capability that comes next and see how quickly you can bring the edge into focus.</p>
                    <div class="as-game-hero__actions">
                        <a href="#game" class="as-btn as-btn--light as-btn--lg" data-game-start-cta>Start the challenge <x-ui.icon name="play" :size="16" /></a>
                        <a href="#how-it-works" class="as-btn as-btn--outline-light as-btn--lg">How it works</a>
                    </div>
                    <div class="as-game-hero__meta">
                        <span><x-ui.icon name="layers" :size="16" /> 3 scenarios</span>
                        <span><x-ui.icon name="target" :size="16" /> 6 moves each</span>
                        <span><x-ui.icon name="clock" :size="16" /> About 4 minutes</span>
                    </div>
                </div>

                <div class="as-game-hero__art" data-reveal data-reveal-delay="80" aria-hidden="true">
                    <div class="as-game-hero__facets">
                        <x-facets.six :labelled="false" />
                    </div>
                    <div class="as-game-hero__hud">
                        <span>Sharpness</span>
                        <strong>06 / 06</strong>
                    </div>
                    <div class="as-game-hero__score">
                        <span>00:42</span>
                        <strong>2,140</strong>
                    </div>
                    <div class="as-game-hero__stamp"><x-ui.icon name="sparkles" :size="15" /> A clearer edge</div>
                </div>
            </div>
        </section>

        <section id="game" class="as-game-section" aria-labelledby="game-board-title">
            <div class="as-container">
                <h2 id="game-board-title" class="sr-only">The sharpening challenge game</h2>
                <div id="sharpen-game" data-sharpen-game>
                    <div class="as-game-board" data-game-board>
                        <div class="as-game-brief" data-game-brief>
                            <p class="as-eyebrow as-eyebrow--light">Ready when you are</p>
                            <h2>A real scenario. Six moves. One clear order.</h2>
                            <p class="as-game-copy">Each round gives you a work situation. Choose the capability that should come next. The sequence changes with the work, so read the situation rather than guessing a formula.</p>
                            <button type="button" class="as-btn as-btn--light as-btn--lg" data-game-start>Start the challenge <x-ui.icon name="play" :size="16" /></button>
                            <p class="as-game-help">No sign-up. Your best score stays in this browser.</p>
                            <p class="as-game-best" data-game-best>Personal best: not set yet</p>
                        </div>

                        <div class="as-game-visual" data-game-visual>
                            <div class="as-game-canvas" data-game-canvas aria-hidden="true">
                                <div class="as-game-canvas__fallback">
                                    <x-facets.six :labelled="false" />
                                </div>
                            </div>
                            <div class="as-game-sharpness">
                                <div class="as-game-sharpness__head">
                                    <span>Sharpness</span>
                                    <strong data-game-sharpness>0 / 6</strong>
                                </div>
                                <div class="as-game-meter" data-game-meter role="progressbar" aria-label="Sharpness" aria-valuemin="0" aria-valuemax="6" aria-valuenow="0"><span data-game-meter-fill></span></div>
                            </div>
                            <p class="as-game-visual__note">The edge brightens with each correct move. <span class="as-game-visual__drag">Drag to turn the edge.</span></p>
                        </div>

                        <div class="as-game-play" data-game-play>
                            <div class="as-game-steps">
                                <div class="as-game-step">
                                    <span>01</span>
                                    <div><strong>Read the situation</strong><p>Notice the decision, the constraints and what the work actually needs.</p></div>
                                </div>
                                <div class="as-game-step">
                                    <span>02</span>
                                    <div><strong>Choose the next move</strong><p>Pick the capability that should come next. A wrong move costs points.</p></div>
                                </div>
                                <div class="as-game-step">
                                    <span>03</span>
                                    <div><strong>Sharpen the edge</strong><p>Complete the sequence. Speed, precision and fewer hints earn a higher score.</p></div>
                                </div>
                            </div>
                            <div class="as-game-scoring">
                                <p class="as-eyebrow as-eyebrow--light">How scoring works</p>
                                <p>Every round starts at 1,000. Time, hints and wrong moves reduce it. Finishing in under 45 seconds adds 150. You can reveal the solution at any point, but that round scores zero.</p>
                            </div>
                        </div>
                    </div>

                    <div class="as-game-status" data-game-status aria-live="polite"></div>
                </div>

                <noscript>
                    <div class="as-empty as-mt-6">
                        <h3>The challenge needs JavaScript.</h3>
                        <p>You can still read the six-move method on the <a href="{{ route('why-asah') }}">Why ASAH page</a>, or explore the training.</p>
                    </div>
                </noscript>
            </div>
        </section>

        <section id="how-it-works" class="as-section" aria-labelledby="game-how-title">
            <div class="as-container">
                <div class="as-section-head" data-reveal>
                    <div>
                        <p class="as-eyebrow">How it works</p>
                        <h2 id="game-how-title">A small game about a serious skill.</h2>
                    </div>
                    <p class="as-section-head__intro">Knowing the six capabilities is not the same as knowing when to use them. The challenge asks you to make that call, under a little time pressure, then explains the sequence.</p>
                </div>

                <div class="as-grid as-grid--3">
                    <article class="as-reflection__card" data-reveal>
                        <span class="as-reflection__top"><x-ui.icon name="file-text" :size="17" /> 01</span>
                        <h3>Read the situation</h3>
                        <p>Each scenario is short but specific. The clue is in the work, not in a memorised order.</p>
                    </article>
                    <article class="as-reflection__card" data-reveal data-reveal-delay="60">
                        <span class="as-reflection__top"><x-ui.icon name="layers" :size="17" /> 02</span>
                        <h3>Choose the next move</h3>
                        <p>Think, research, create, analyse, decide or apply. The correct next capability changes with the task.</p>
                    </article>
                    <article class="as-reflection__card" data-reveal data-reveal-delay="120">
                        <span class="as-reflection__top"><x-ui.icon name="sparkles" :size="17" /> 03</span>
                        <h3>Learn from the order</h3>
                        <p>Every round ends with the reasoning behind the sequence, not just a score.</p>
                    </article>
                </div>

                <div class="as-game-moves as-mt-8" data-reveal>
                    <p class="as-eyebrow">The six moves</p>
                    <div class="as-game-moves__grid">
                        <span><x-ui.icon name="think" :size="18" /> Think</span>
                        <span><x-ui.icon name="research" :size="18" /> Research</span>
                        <span><x-ui.icon name="create" :size="18" /> Create</span>
                        <span><x-ui.icon name="analyse" :size="18" /> Analyse</span>
                        <span><x-ui.icon name="decide" :size="18" /> Decide</span>
                        <span><x-ui.icon name="apply" :size="18" /> Apply</span>
                    </div>
                </div>

                <div class="as-game-cta as-mt-8" data-reveal>
                    <div>
                        <p class="as-eyebrow">Want the real thing?</p>
                        <h3>Turn a sharper sequence into a real capability.</h3>
                        <p>Explore practical AI training, or talk to us about a session for your team.</p>
                    </div>
                    <div class="as-game-cta__actions">
                        <a href="{{ route('courses.index') }}" class="as-btn as-btn--primary">Explore AI training <x-ui.icon name="arrow-right" :size="16" /></a>
                        <a href="{{ route('for-teams') }}" class="as-btn as-btn--secondary">Discuss team training</a>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
