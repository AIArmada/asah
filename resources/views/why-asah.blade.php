@extends('layouts.app')

@section('content')
    @php($whyHero = asset('images/generated/asah-why-hero-v1.webp'))

    <section class="hero hero--page reference-hero reference-hero--why">
        <div class="hero__art" aria-hidden="true"><img src="{{ $whyHero }}" alt=""></div>
        <div class="container-shell hero__inner">
            <div class="hero__content" data-reveal>
                <p class="hero__eyebrow">Why Asah exists</p>
                <h1 class="hero__title">Better becomes possible<br>when people keep <em>moving.</em></h1>
                <p class="hero__lead">AI changes quickly. Your work still has to happen today. ASAH creates practical learning spaces for people who want to understand more, make better work and turn possibility into progress.</p>
                <p class="hero__reassurance">No hype. No pressure to become someone else. Just the confidence to move forward with the tools, questions and judgement that fit your reality.</p>
                <div class="hero__actions">
                    <a href="{{ route('courses.index') }}" wire:navigate class="btn--lime">Find Where to Start <span aria-hidden="true">→</span></a>
                    <a href="#belief" class="btn--outline">What We Believe <span aria-hidden="true">↓</span></a>
                </div>
                <p class="hero__micro">People <span>·</span> Possibility <span>·</span> Progress</p>
            </div>
            <p class="hero__side-note">More<br>human<br><strong>possibilities.</strong></p>
        </div>
    </section>

    <section id="belief" class="belief-section reference-light-section">
        <div class="container-shell belief-layout">
            <div class="belief-copy" data-reveal>
                <p class="eyebrow eyebrow--orange">Our belief</p>
                <h2 class="section-heading mt-4">The advantage is not having access to AI.<br><em>Almost everyone has that.</em></h2>
                <p class="section-copy mt-6">The advantage is knowing how to use it with enough clarity to make a difference — in a real role, with real constraints, alongside real people.</p>
                <p class="section-copy mt-4">That is why we start with the human work: the question behind the task, the judgement behind the decision and the confidence to try something new.</p>
                <p class="belief-signature">Better tools matter.<br><em>Better capability matters more.</em></p>
            </div>

            <div class="principles" data-reveal data-reveal-delay="90">
                <article class="principle-card">
                    <span class="principle-card__icon" aria-hidden="true">⌁</span>
                    <p class="principle-card__number">01</p>
                    <h3>Understand enough to make better choices.</h3>
                    <p>Build the confidence to ask better questions, challenge weak answers and know where AI belongs.</p>
                </article>
                <article class="principle-card">
                    <span class="principle-card__icon" aria-hidden="true">✦</span>
                    <p class="principle-card__number">02</p>
                    <h3>Turn knowledge into something useful.</h3>
                    <p>Practice on the work in front of you, so learning becomes a habit instead of another tab to keep open.</p>
                </article>
                <article class="principle-card">
                    <span class="principle-card__icon" aria-hidden="true">▥</span>
                    <p class="principle-card__number">03</p>
                    <h3>Improve work people can actually see and feel.</h3>
                    <p>Move from curiosity to clearer thinking, stronger outputs, faster workflows and better decisions.</p>
                </article>
                <article class="principle-card">
                    <span class="principle-card__icon" aria-hidden="true">♡</span>
                    <p class="principle-card__number">04</p>
                    <h3>Keep moving as the tools change.</h3>
                    <p>AI will keep changing — and so should your capability, your questions and your sense of what is possible.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="blue-band reference-story-band">
        <div class="container-shell blue-band__inner" data-reveal>
            <div>
                <p class="eyebrow eyebrow--lime">A more human future</p>
                <h2>The world changes<br>when people <em>do.</em></h2>
                <p>New tools create new possibilities. But meaningful change happens when people learn, experiment and keep going. We are here for the doors, the curious and the consistent — because a brighter tomorrow is built by people.</p>
            </div>
            <div class="blue-band__aside">Curiosity<br>today.<br><strong>A brighter<br>tomorrow.</strong></div>
        </div>
    </section>

    <section id="spark" class="reflection-section reference-light-section">
        <div class="container-shell reflection-layout">
            <div class="reflection-copy" data-reveal>
                <p class="eyebrow">Start with a real question</p>
                <h2 class="section-heading mt-4">What would you like to make <em>better?</em></h2>
                <p class="section-copy mt-5">Big change often starts with an honest question. Take a moment to notice what keeps showing up in your work — there is no right or wrong answer.</p>
            </div>
            <div class="reflection-grid" data-reveal data-reveal-delay="90">
                <article class="reflection-card"><span class="reflection-card__icon" aria-hidden="true">↻</span><h3>What keeps repeating?</h3><p>What tasks, challenges or frustrations keep showing up in your work?</p></article>
                <article class="reflection-card"><span class="reflection-card__icon" aria-hidden="true">♡</span><h3>What would feel lighter?</h3><p>If AI could help, what would you love to spend less time on — and more time on?</p></article>
                <article class="reflection-card"><span class="reflection-card__icon" aria-hidden="true">◈</span><h3>What are you willing to try?</h3><p>What is one small step you could take toward a more capable you?</p></article>
            </div>
        </div>
    </section>

    <section id="formats" class="format-section">
        <div class="container-shell">
            <div class="section-header" data-reveal>
                <div>
                    <p class="eyebrow">Choose your learning format</p>
                    <h2 class="section-heading mt-4">Same intention. <em>Different ways to learn.</em></h2>
                </div>
                <p>Flexible learning experiences designed for real people and real work.<br><a href="#how-it-works" class="arrow-link mt-4">See how it works <span aria-hidden="true">→</span></a></p>
            </div>

            <div class="format-grid">
                <article class="format-card format-card--online" data-reveal>
                    <img src="{{ asset('images/generated/asah-individual-training-v3.webp') }}" alt="Professional learning AI skills online at a laptop" loading="lazy">
                    <div class="format-card__overlay"></div>
                    <div class="format-card__content">
                        <p class="format-card__eyebrow">Online training</p>
                        <h3>Learn from<br>your own space.</h3>
                        <ul><li>Live, expert-led sessions</li><li>Interactive and hands-on</li><li>Small groups, real support</li><li>Practical takeaways you can use</li></ul>
                        <a href="{{ route('courses.index') }}" wire:navigate class="btn--lime">Explore Online Training <span aria-hidden="true">→</span></a>
                    </div>
                </article>
                <article class="format-card format-card--in-person" data-reveal data-reveal-delay="90">
                    <img src="{{ asset('images/generated/asah-team-training-v3.webp') }}" alt="Diverse Malaysian team learning together in person" loading="lazy">
                    <div class="format-card__overlay"></div>
                    <div class="format-card__content">
                        <p class="format-card__eyebrow">In-person training</p>
                        <h3>Learn together<br>in the room.</h3>
                        <ul><li>Collaborative, high-energy sessions</li><li>Real-world practice</li><li>Learn from peers and experts</li><li>Build your network</li></ul>
                        <a href="{{ route('home') }}#contact" class="btn--lime">Explore In-Person Training <span aria-hidden="true">→</span></a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section id="how-it-works" class="method-section reference-light-section">
        <div class="container-shell">
            <div class="section-header" data-reveal>
                <div>
                    <p class="eyebrow">The ASAH method</p>
                    <h2 class="section-heading mt-4">Simple enough to use.<br><em>Strong enough to matter.</em></h2>
                </div>
                <p>Learning should move with you — from intention to action, one useful step at a time.</p>
            </div>

            <div class="method-list" data-reveal data-reveal-delay="90">
                <article class="method-step"><span class="method-step__icon" aria-hidden="true">◎</span><p class="method-step__number">01</p><h3>Start with intention</h3><p>Get clear on what you want to learn, solve or achieve.</p></article>
                <article class="method-step"><span class="method-step__icon" aria-hidden="true">✦</span><p class="method-step__number">02</p><h3>Make it matter</h3><p>Learn with real examples, relevant to your work and goals.</p></article>
                <article class="method-step"><span class="method-step__icon" aria-hidden="true">▥</span><p class="method-step__number">03</p><h3>Keep going</h3><p>Build skills through practice, support and community.</p></article>
                <article class="method-step"><span class="method-step__icon" aria-hidden="true">↗</span><p class="method-step__number">04</p><h3>Make it real</h3><p>Put your learning into action and create meaningful impact.</p></article>
            </div>
        </div>
    </section>

    <section class="cta-band">
        <div class="container-shell cta-band__inner" data-reveal>
            <div>
                <p class="eyebrow eyebrow--lime">Find your next step</p>
                <h2 class="cta-band__title">Find the AI training<br>that fits the <em>work in front of you.</em></h2>
                <p class="cta-band__copy">More skills. A more confident you. A brighter tomorrow.</p>
            </div>
            <div class="flex flex-wrap gap-3"><a href="{{ route('courses.index') }}" wire:navigate class="btn--lime">View All Training <span aria-hidden="true">→</span></a><a href="{{ route('home') }}#contact" class="btn--outline">Talk to Our Team <span aria-hidden="true">→</span></a></div>
        </div>
    </section>
@endsection
