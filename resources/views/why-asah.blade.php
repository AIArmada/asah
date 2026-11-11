@extends('layouts.app')

@section('content')
    <section class="as-page-hero" aria-labelledby="why-title">
        <div class="as-container as-manifesto">
            <div data-reveal>
                <p class="as-eyebrow">Why ASAH exists</p>
                <h1 id="why-title">The advantage is not access to AI. It is knowing what to do with it.</h1>
                <p class="as-lead as-mt-5">Almost everyone can open the same tools. The difference is the quality of the question, the judgement behind the decision and the confidence to keep improving.</p>
                <p class="as-prose as-mt-5">ASAH is a practical AI learning brand for people and organisations doing real work. We create space to understand, experiment and apply, without pretending that a new tool is the same thing as new capability.</p>
                <div class="as-page-hero__actions">
                    <a href="{{ route('courses.index') }}" wire:navigate class="as-btn as-btn--primary as-btn--lg">Find where to start <x-ui.icon name="arrow-right" :size="16" /></a>
                    <a href="#beliefs" class="as-btn as-btn--secondary as-btn--lg">What we believe <span aria-hidden="true">↓</span></a>
                </div>
            </div>

            <div class="as-manifesto__panel as-manifesto__panel--photo" style="background-image: url('{{ asset('images/generated/asah-why-portrait-v3.webp') }}');" data-reveal data-reveal-delay="80">
                <span class="as-manifesto__photo-wash" aria-hidden="true"></span>
                <div class="as-manifesto__content">
                    <p class="as-eyebrow as-eyebrow--light">Our belief</p>
                    <h2>Better tools matter. Better capability matters more.</h2>
                    <span class="as-manifesto__slash" aria-hidden="true"></span>
                    <p>AI changes quickly. Your work still has to happen today. The useful advantage is the ability to ask a better question, test an answer and decide what deserves your trust.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="as-why-artwork" aria-label="From fragments to a sharper perspective">
        <div class="as-container">
            <figure class="as-why-artwork__figure" data-reveal>
                <img src="{{ asset('images/visuals/hero-transformation.webp') }}" alt="Six-colour geometric pieces converging into a sharply defined illuminated form" width="1440" height="810" loading="lazy" decoding="async">
                <figcaption><small>THE ASAH IDEA / 01</small><strong>Different pieces.<br>One clearer direction.</strong></figcaption>
            </figure>
        </div>
    </section>

    <section class="as-section" aria-labelledby="name-title">
        <div class="as-container as-name-section">
            <div class="as-name-section__mark" data-reveal data-asah-tilt>
                <x-brand.logo variant="mark" alt="The ASAH mark: a faceted A built from six colours with a diagonal sharpening slash" />
            </div>
            <div data-reveal data-reveal-delay="70">
                <p class="as-eyebrow">Why the name ASAH</p>
                <h2 id="name-title">Asah means to sharpen.</h2>
                <div class="as-prose as-mt-5">
                    <p>Good judgement is practised. Skills improve through use. Confidence grows when we learn to ask better questions, try real things and refine what does not work yet.</p>
                    <p>The A in our logo is built from the six colours of a Rubik's Cube. Its differently angled facets represent separate abilities, perspectives and problems that look tangled at first. The diagonal light is the sharpening action: the moment practice produces clarity.</p>
                    <p>The six colours are a model for learning, not a claim that every problem has six neat parts. We are not affiliated with, endorsed by or licensed by the Rubik's Cube brand.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="as-section as-section--surface" aria-labelledby="advantage-title">
        <div class="as-container as-manifesto">
            <div data-reveal>
                <p class="as-eyebrow">The human advantage</p>
                <h2 id="advantage-title">Capability is a chain of small, human decisions.</h2>
                <div class="as-prose as-mt-5">
                    <p>A tool can generate an answer in seconds. It cannot decide whether the question was worth asking, whether the evidence is sound or whether the result fits the constraints of real work.</p>
                    <p>That is why ASAH starts with the human work. We help people recognise the problem behind the task, choose a useful experiment and keep judgement in the lead when the answer comes back.</p>
                    <p>The result is not blind trust or blanket suspicion. It is a more capable relationship with the tools, one grounded in context and practice.</p>
                </div>
            </div>

            <div data-reveal data-reveal-delay="70">
                <div class="as-chain" aria-label="The human advantage chain">
                    <span class="as-chain__step">Work problem</span>
                    <span class="as-chain__step">Better question</span>
                    <span class="as-chain__step">Careful experiment</span>
                    <span class="as-chain__step">Human judgement</span>
                    <span class="as-chain__step">Useful result</span>
                </div>
                <div class="as-capability__art as-mt-6">
                    <span class="as-slash" aria-hidden="true"></span>
                    <x-facets.six />
                </div>
            </div>
        </div>
    </section>

    <section id="beliefs" class="as-section" aria-labelledby="beliefs-title">
        <div class="as-container">
            <div class="as-section-head" data-reveal>
                <div>
                    <p class="as-eyebrow">Four beliefs</p>
                    <h2 id="beliefs-title">What we hold on to as the tools change.</h2>
                </div>
                <p class="as-section-head__intro">These beliefs shape what we teach, how we design a session and what we refuse to promise.</p>
            </div>

            <div class="as-beliefs">
                <article class="as-belief" data-reveal>
                    <span class="as-belief__num">01</span>
                    <h3>Understand enough to make better choices.</h3>
                    <p>Build the confidence to ask better questions, challenge weak answers and know where AI belongs. A useful example is knowing when a confident summary is missing the context that matters.</p>
                </article>
                <article class="as-belief" data-reveal data-reveal-delay="50">
                    <span class="as-belief__num">02</span>
                    <h3>Turn knowledge into something useful.</h3>
                    <p>Practice on the work in front of you, so learning becomes a habit instead of another tab to keep open. A useful example is rebuilding one recurring report rather than collecting twenty prompts.</p>
                </article>
                <article class="as-belief" data-reveal data-reveal-delay="100">
                    <span class="as-belief__num">03</span>
                    <h3>Improve work people can actually see and feel.</h3>
                    <p>Move from curiosity to clearer thinking, stronger outputs, faster workflows and better decisions. A useful example is a team agreeing on what a good AI-assisted draft must contain before it leaves the room.</p>
                </article>
                <article class="as-belief" data-reveal data-reveal-delay="150">
                    <span class="as-belief__num">04</span>
                    <h3>Keep moving as the tools change.</h3>
                    <p>AI will keep changing, and so should your capability, your questions and your sense of what is possible. A useful example is revisiting one workflow each month instead of chasing every new release.</p>
                </article>
            </div>
        </div>
    </section>

    @if ($storyPhoto)
        <section class="as-section--tight" aria-label="From a recent ASAH session">
            <div class="as-container">
                <figure class="as-story-band" data-reveal>
                    <img src="{{ $storyPhoto }}" alt="Participants at a recent ASAH session with {{ $storyTitle }}" loading="lazy">
                    <figcaption>
                        <span>From a recent in-person session with {{ $storyTitle }}.</span>
                        <a href="{{ route('past-trainings.show', $story) }}" wire:navigate>Read the story <x-ui.icon name="arrow-right" :size="15" /></a>
                    </figcaption>
                </figure>
            </div>
        </section>
    @endif

    <section class="as-section as-section--surface" aria-labelledby="method-title">
        <div class="as-container">
            <div class="as-section-head" data-reveal>
                <div>
                    <p class="as-eyebrow">The ASAH method</p>
                    <h2 id="method-title">From intention to application, one useful step at a time.</h2>
                </div>
                <p class="as-section-head__intro">The method is simple enough to remember after the session and strong enough to use on a different problem next month.</p>
            </div>

            <div class="as-method" data-reveal>
                <article class="as-method__step">
                    <span class="as-method__bar" aria-hidden="true"></span>
                    <span class="as-method__num">01</span>
                    <h3>Start with intention</h3>
                    <p>Name the work you want to improve, the decision you want to make or the question you want to answer.</p>
                    <span class="as-method__example">A real task, not a vague ambition.</span>
                </article>
                <article class="as-method__step">
                    <span class="as-method__bar" aria-hidden="true"></span>
                    <span class="as-method__num">02</span>
                    <h3>Make it matter</h3>
                    <p>Use examples that resemble your context, your constraints and the level of risk involved.</p>
                    <span class="as-method__example">Relevance makes the learning stick.</span>
                </article>
                <article class="as-method__step">
                    <span class="as-method__bar" aria-hidden="true"></span>
                    <span class="as-method__num">03</span>
                    <h3>Keep going</h3>
                    <p>Build the habit through repetition, feedback and the confidence to revise what is not working yet.</p>
                    <span class="as-method__example">Practice beats a perfect first attempt.</span>
                </article>
                <article class="as-method__step">
                    <span class="as-method__bar" aria-hidden="true"></span>
                    <span class="as-method__num">04</span>
                    <h3>Put it to work</h3>
                    <p>Apply the learning to something real, then decide what is worth keeping and what should change.</p>
                    <span class="as-method__example">A clearer next action, not just notes.</span>
                </article>
            </div>
        </div>
    </section>

    <section class="as-section--tight" aria-labelledby="why-play-lab">
        <div class="as-container">
            <div class="as-lab-invite" data-reveal>
                <div class="as-lab-invite__mark" aria-hidden="true"><img src="{{ asset('images/brand/asah-logo-stacked.svg') }}" alt="" loading="lazy" width="110" height="110"></div>
                <div>
                    <p class="as-eyebrow">ASAH Play Lab</p>
                    <h2 id="why-play-lab">You don't have to call it learning to get better at it.</h2>
                    <p>Twist a cube. Bend a beam of light. Find the shape hiding in a shadow. Fold a new dimension into view. Four puzzles you can enjoy for their own sake—and come back to when you want another challenge.</p>
                </div>
                <a href="{{ route('play-lab') }}" class="as-btn as-btn--primary">Discover the games <x-ui.icon name="arrow-right" :size="16" /></a>
            </div>
        </div>
    </section>

    <section class="as-section" aria-labelledby="formats-title">
        <div class="as-container">
            <div class="as-section-head" data-reveal>
                <div>
                    <p class="as-eyebrow">Online and in person</p>
                    <h2 id="formats-title">Same intention. Different ways to learn.</h2>
                </div>
                <p class="as-section-head__intro">The format should serve the learning. Both options keep the work practical and leave room for real questions.</p>
            </div>

            <div class="as-formats">
                <article class="as-format" data-reveal>
                    <div class="as-format__media">
                        <img src="{{ asset('images/generated/asah-online-learning-v2.webp') }}" alt="Illustrative photograph of a professional taking part in a live online AI training session" loading="lazy">
                    </div>
                    <div class="as-format__body">
                        <p class="as-eyebrow">Online training</p>
                        <h3>Learn from your own space.</h3>
                        <p>Live, facilitator-led sessions with guided practice and time for questions. Participants work on their own examples while the group keeps a shared pace.</p>
                        <p>Best when travel is difficult, when a team is spread across locations or when the learning needs to fit around a working day.</p>
                    </div>
                </article>

                <article class="as-format" data-reveal data-reveal-delay="70">
                    <div class="as-format__media">
                        <img src="{{ asset('images/generated/asah-inperson-learning-v2.webp') }}" alt="Illustrative photograph of a facilitator helping participants during an in-person AI training session" loading="lazy">
                    </div>
                    <div class="as-format__body">
                        <p class="as-eyebrow">In-person training</p>
                        <h3>Learn together in the room.</h3>
                        <p>Hands-on exercises, shared discussion and the energy of learning beside colleagues. The focus stays on real work rather than a polished demonstration.</p>
                        <p>Best when a team needs a shared language, a reset or a focused day away from the usual interruptions.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="as-section as-section--surface" id="reflection" aria-labelledby="reflection-title">
        <div class="as-container">
            <div class="as-section-head" data-reveal>
                <div>
                    <p class="as-eyebrow">Start with a real question</p>
                    <h2 id="reflection-title">What would you like to make better?</h2>
                </div>
                <p class="as-section-head__intro">Big change often starts with an honest question. Take a moment to notice what keeps showing up in your work. There is no right or wrong answer.</p>
            </div>

            <div class="as-reflection">
                <article class="as-reflection__card" data-reveal>
                    <span class="as-reflection__top"><x-ui.icon name="route" :size="17" /> 01</span>
                    <h3>What keeps repeating?</h3>
                    <p>What tasks, challenges or frustrations keep showing up in your work?</p>
                </article>
                <article class="as-reflection__card" data-reveal data-reveal-delay="60">
                    <span class="as-reflection__top"><x-ui.icon name="lightbulb" :size="17" /> 02</span>
                    <h3>What would feel lighter?</h3>
                    <p>If AI could help, what would you love to spend less time on and more time on?</p>
                </article>
                <article class="as-reflection__card" data-reveal data-reveal-delay="120">
                    <span class="as-reflection__top"><x-ui.icon name="sparkles" :size="17" /> 03</span>
                    <h3>What are you willing to try?</h3>
                    <p>What is one small step you could take toward a more capable you?</p>
                </article>
            </div>

            <div class="as-mt-7" data-reveal>
                <a href="{{ route('for-teams') }}#enquiry" wire:navigate class="as-btn as-btn--primary as-btn--lg">Talk to us about your next step <x-ui.icon name="arrow-right" :size="16" /></a>
            </div>
        </div>
    </section>

    <section class="as-closing">
        <div class="as-container as-closing__inner">
            <div data-reveal>
                <p class="as-eyebrow as-eyebrow--light">People × AI</p>
                <h2>A brighter tomorrow is built by people who keep learning.</h2>
                <p class="as-closing__copy as-mt-5">New tools create new possibilities. Meaningful change happens when people learn, experiment and keep going. We are here for the curious and the consistent.</p>
                <div class="as-closing__actions">
                    <a href="{{ route('courses.index') }}" wire:navigate class="as-btn as-btn--light as-btn--lg">Find your next step <x-ui.icon name="arrow-right" :size="16" /></a>
                    <a href="{{ route('for-teams') }}" wire:navigate class="as-btn as-btn--outline-light as-btn--lg">Discuss team training</a>
                </div>
            </div>
            <x-brand.logo variant="reverse" alt="Asah" class="as-closing__mark" />
        </div>
    </section>
@endsection
