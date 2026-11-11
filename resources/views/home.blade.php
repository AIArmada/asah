@extends('layouts.app')

@section('content')
    @php
        $featuredStory = $featuredPastTrainings->first();
        $featuredStoryMedia = $featuredStory?->featuredMedia;
        $featuredStoryImage = $featuredStoryMedia?->media_type === 'image'
            ? route('past-trainings.media', [$featuredStory, $featuredStoryMedia])
            : null;
        $roomMedia = $featuredStory?->media
            ?->where('media_type', 'image')
            ->reject(fn ($media): bool => $media->is($featuredStoryMedia))
            ->first();
        $roomImage = $roomMedia
            ? route('past-trainings.media', [$featuredStory, $roomMedia])
            : ($featuredStoryImage ?: asset('images/generated/asah-live-session-v4.webp'));
        $workshopImage = asset('images/generated/asah-hero-workshop-v6.webp');
    @endphp

    <section class="as-hero" aria-labelledby="home-title">
        <div class="as-container as-hero__inner">
            <div class="as-hero__copy" data-reveal>
                <p class="as-eyebrow">Practical AI training for real work</p>
                <h1 id="home-title">Work better with AI.<span class="as-hero__subline">Sharpen what you can do.</span></h1>
                <p class="as-lead as-hero__lead">AI changes the way we work. But knowing which tool to open is only the beginning. ASAH helps people build the judgement, confidence and practical skills to use AI on the work in front of them, through guided practice, useful examples and room to ask real questions.</p>
                <div class="as-hero__actions">
                    <a href="{{ route('courses.index') }}" wire:navigate class="as-btn as-btn--primary as-btn--lg">Explore AI training <x-ui.icon name="arrow-right" :size="16" /></a>
                    <a href="{{ route('for-teams') }}" wire:navigate class="as-btn as-btn--secondary as-btn--lg">Bring ASAH to my team</a>
                </div>
                <p class="as-hero__micro">Real work. <span>·</span> Practical skills. <span>·</span> Human judgement.</p>
                @if ($featuredStory)
                    <a href="{{ route('past-trainings.show', $featuredStory) }}" wire:navigate class="as-hero__proof">
                        <x-ui.icon name="shield-check" :size="17" />
                        <span>Delivered in person for {{ $featuredStory->organization ?: 'a real team' }}</span>
                        <x-ui.icon name="arrow-up-right" :size="14" />
                    </a>
                @endif
            </div>

            <div class="as-hero__art" data-reveal data-reveal-delay="80">
                <span class="as-hero__slash" aria-hidden="true"></span>
                <figure class="as-hero__photo">
                    <img src="{{ $workshopImage }}" alt="Illustrative photograph of participants working with a facilitator during a practical AI training session" fetchpriority="high">
                </figure>
                <x-brand.logo variant="mark" alt="" class="as-hero__mark" aria-hidden="true" />
                <span class="as-hero__badge"><small>People × AI</small>A brighter tomorrow.</span>
            </div>
        </div>
    </section>

    <section class="as-section" aria-labelledby="reality-title">
        <div class="as-container as-reality">
            <div data-reveal>
                <p class="as-eyebrow">The work reality</p>
                <h2 id="reality-title">The work is changing. The need to think clearly isn't.</h2>
                <div class="as-prose as-mt-5">
                    <p>Most people are not short of AI tools. They are short of time, clarity and a sensible way to tell which tools are useful for the work they actually do.</p>
                    <p>That gap shows up in ordinary ways: a report that takes too long, a decision made on incomplete information, a team experimenting in different directions without a shared standard.</p>
                    <p>Useful training starts there. Not with a tour of features, but with the work, the questions and the judgement needed to use AI well.</p>
                </div>
                <a href="{{ route('courses.index') }}" wire:navigate class="as-text-link as-mt-6">Find training around your work <x-ui.icon name="arrow-right" :size="16" /></a>
            </div>

            <div class="as-challenge-grid" data-reveal data-reveal-delay="80">
                <article class="as-challenge">
                    <span class="as-challenge__num">01</span>
                    <h3>Too much information, not enough clarity.</h3>
                    <p>Search is faster, but knowing what to trust and what it means still takes judgement.</p>
                </article>
                <article class="as-challenge">
                    <span class="as-challenge__num">02</span>
                    <h3>Writing, analysis and everyday work taking too long.</h3>
                    <p>AI can help, but only when people know how to direct it and check the result.</p>
                </article>
                <article class="as-challenge">
                    <span class="as-challenge__num">03</span>
                    <h3>New tools appearing faster than teams can adopt them.</h3>
                    <p>Adoption without a shared way of working creates noise rather than capability.</p>
                </article>
                <article class="as-challenge">
                    <span class="as-challenge__num">04</span>
                    <h3>Good ideas not becoming repeatable workflows.</h3>
                    <p>A clever prompt is not a habit. The useful part is what people can keep doing.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="as-section as-section--surface" aria-labelledby="facets-title">
        <div class="as-container as-capability">
            <div class="as-capability__art" data-reveal>
                <span class="as-slash" aria-hidden="true"></span>
                <x-facets.six />
                <p class="as-capability__caption">A model for learning, not a product catalogue. The six colours represent different capabilities working together.</p>
            </div>

            <div data-reveal data-reveal-delay="80">
                <p class="as-eyebrow">Why six facets</p>
                <h2 id="facets-title">Six colours. Many possibilities. One skill at a time.</h2>
                <div class="as-prose as-mt-5">
                    <p>The A in our logo is built from the six colours of a Rubik's Cube. It is a useful metaphor for capability: separate abilities, perspectives and problems that look tangled until you learn how to work with them.</p>
                    <p>Progress does not come from collecting every tool. It comes from recognising patterns, practising deliberate moves and getting better at the work in front of you. That is what <em>asah</em> means: to sharpen.</p>
                    <p>The six lenses below are an editorial model of that learning. They are not six separate courses, and we are not affiliated with the Rubik's Cube brand.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="as-section" aria-labelledby="outcomes-title">
        <div class="as-container">
            <div class="as-section-head" data-reveal>
                <div>
                    <p class="as-eyebrow">What changes</p>
                    <h2 id="outcomes-title">After useful training, work looks different.</h2>
                </div>
                <p class="as-section-head__intro">Not because someone memorised a prompt library, but because they can frame a problem, test an approach and make a better decision with what comes back.</p>
            </div>

            <div class="as-outcome-list">
                <article class="as-outcome" data-reveal>
                    <span class="as-outcome__num">01</span>
                    <h3>Clearer thinking</h3>
                    <p>People learn to frame the task, ask better questions and separate a useful answer from a confident-sounding one. The work starts with intention rather than a tool.</p>
                </article>
                <article class="as-outcome" data-reveal data-reveal-delay="60">
                    <span class="as-outcome__num">02</span>
                    <h3>More useful output</h3>
                    <p>Practice happens against real work, not a perfect demo. Participants test approaches, revise them and leave with something they can actually use.</p>
                </article>
                <article class="as-outcome" data-reveal data-reveal-delay="120">
                    <span class="as-outcome__num">03</span>
                    <h3>Confidence to keep improving</h3>
                    <p>Tools will change. The durable skill is being able to evaluate a result, revise a decision and adapt without waiting for someone else to explain every new release.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="as-section as-section--surface" aria-labelledby="method-title">
        <div class="as-container">
            <div class="as-section-head" data-reveal>
                <div>
                    <p class="as-eyebrow">The ASAH method</p>
                    <h2 id="method-title">Simple enough to use. Strong enough to matter.</h2>
                </div>
                <p class="as-section-head__intro">Four steps that move learning from good intentions to a useful next action. The same method applies to an individual, a team or a room full of people with different questions.</p>
            </div>

            <div class="as-method" data-reveal data-reveal-delay="80">
                <article class="as-method__step">
                    <span class="as-method__bar" aria-hidden="true"></span>
                    <span class="as-method__num">01</span>
                    <h3>Start with intention</h3>
                    <p>Get clear on the work you want to improve, the question you want to answer or the decision you want to make.</p>
                    <span class="as-method__example">One task. One decision. One useful question.</span>
                </article>
                <article class="as-method__step">
                    <span class="as-method__bar" aria-hidden="true"></span>
                    <span class="as-method__num">02</span>
                    <h3>Make it matter</h3>
                    <p>Learn with examples that resemble your actual context, constraints and level of experience.</p>
                    <span class="as-method__example">Your work, not a generic demo.</span>
                </article>
                <article class="as-method__step">
                    <span class="as-method__bar" aria-hidden="true"></span>
                    <span class="as-method__num">03</span>
                    <h3>Keep going</h3>
                    <p>Build the habit through practice, feedback and the confidence to revise what does not work yet.</p>
                    <span class="as-method__example">Try, notice, refine, repeat.</span>
                </article>
                <article class="as-method__step">
                    <span class="as-method__bar" aria-hidden="true"></span>
                    <span class="as-method__num">04</span>
                    <h3>Put it to work</h3>
                    <p>Apply the learning to something real, then decide what is worth keeping and what should change.</p>
                    <span class="as-method__example">A clearer next step you can act on.</span>
                </article>
            </div>

            <p class="as-mt-6"><a href="{{ route('why-asah') }}" wire:navigate class="as-text-link">Learn why ASAH exists <x-ui.icon name="arrow-right" :size="16" /></a></p>
        </div>
    </section>

    <section class="as-section as-section--tight" aria-labelledby="game-teaser-title">
        <div class="as-container">
            <div class="as-game-teaser" data-reveal>
                <div>
                    <p class="as-eyebrow">ASAH Play Lab</p>
                    <h2 id="game-teaser-title">Four little obsessions. One sharper mind.</h2>
                    <p>Twist a cube, bend a beam of light, discover a hidden silhouette, or fold flat shapes into something real. No lessons disguised as games—just satisfying puzzles worth solving.</p>
                    <div class="as-game-teaser__actions">
                        <a href="{{ route('play-lab') }}" class="as-btn as-btn--light">Explore ASAH Play Lab <x-ui.icon name="play" :size="16" /></a>
                    </div>
                    <div class="as-game-teaser__meta">
                        <span><x-ui.icon name="layers" :size="15" /> 4 playable experiences</span>
                        <span><x-ui.icon name="target" :size="15" /> Real puzzle mechanics</span>
                        <span><x-ui.icon name="clock" :size="15" /> Play at your pace</span>
                    </div>
                </div>
                <div class="as-game-teaser__visual" aria-hidden="true">
                    <div class="as-game-teaser__facets"><x-facets.six :labelled="false" /></div>
                    <div class="as-game-teaser__score"><span>Experiences</span><strong>04</strong></div>
                </div>
            </div>
        </div>
    </section>

    <section class="as-section" aria-labelledby="paths-title">
        <div class="as-container">
            <div class="as-section-head" data-reveal>
                <div>
                    <p class="as-eyebrow">Choose your path</p>
                    <h2 id="paths-title">Start where you are. Move toward what you need.</h2>
                </div>
                <p class="as-section-head__intro">Individuals and teams arrive with different questions. Both deserve a practical route forward, not a generic pitch.</p>
            </div>

            <div class="as-paths">
                <article class="as-path as-path--light" data-reveal>
                    <img class="as-path__bg" src="{{ asset('images/generated/asah-path-individual-v5.webp') }}" alt="" loading="lazy">
                    <span class="as-path__wash" aria-hidden="true"></span>
                    <span class="as-path__label">For individuals</span>
                    <h3>A clearer next step starts with the work you already do.</h3>
                    <p>Explore practical programmes, build confidence with everyday tools and leave with a way of working you can keep using.</p>
                    <div class="as-path__action">
                        <a href="{{ route('courses.index') }}" wire:navigate class="as-btn as-btn--primary">Explore AI training <x-ui.icon name="arrow-right" :size="16" /></a>
                    </div>
                </article>

                <article class="as-path as-path--navy" data-reveal data-reveal-delay="80">
                    <img class="as-path__bg" src="{{ asset('images/generated/asah-path-team-v5.webp') }}" alt="" loading="lazy">
                    <span class="as-path__wash" aria-hidden="true"></span>
                    <span class="as-path__label">For teams</span>
                    <h3>When people learn together, better work becomes a shared habit.</h3>
                    <p>Bring a team into a learning space shaped around your roles, your challenges and the way work actually moves through your organisation.</p>
                    <div class="as-path__action">
                        <a href="{{ route('for-teams') }}" wire:navigate class="as-btn as-btn--light">Discuss team training <x-ui.icon name="arrow-right" :size="16" /></a>
                    </div>
                </article>
            </div>

            <div class="as-story-bridge" data-reveal>
                <p><strong>Prefer to see what learning looks like in practice?</strong> Read honest accounts from real sessions.</p>
                <a href="{{ route('past-trainings.index') }}" wire:navigate class="as-text-link">Read real AI stories <x-ui.icon name="arrow-right" :size="16" /></a>
            </div>
        </div>
    </section>

    <section class="as-section as-section--surface" aria-labelledby="programmes-title">
        <div class="as-container">
            <div class="as-section-head" data-reveal>
                <div>
                    <p class="as-eyebrow">AI training</p>
                    <h2 id="programmes-title">Real programmes, built around work worth improving.</h2>
                </div>
                <p class="as-section-head__intro">Every programme below is a real, published offering. Dates, prices and availability come from the current schedule.</p>
            </div>

            @if ($featuredCourses->isNotEmpty())
                <div class="as-programmes-grid">
                    @foreach ($featuredCourses as $course)
                        <div data-reveal data-reveal-delay="{{ $loop->index * 60 }}">
                            <x-training.course-card :course="$course" />
                        </div>
                    @endforeach
                </div>
                <p class="as-mt-6"><a href="{{ route('courses.index') }}" wire:navigate class="as-text-link">See all AI training <x-ui.icon name="arrow-right" :size="16" /></a></p>
            @else
                <div class="as-empty" data-reveal>
                    <h3>Your next skill is worth exploring.</h3>
                    <p>We are preparing our next set of practical AI programmes. Tell us what kind of work you would like to improve and we will help you find a sensible starting point.</p>
                    <div class="as-empty__actions">
                        <a href="mailto:{{ config('services.asah.contact_email') }}?subject=Help%20me%20choose%20AI%20training" class="as-btn as-btn--primary">Ask for guidance</a>
                        <a href="{{ route('for-teams') }}" wire:navigate class="as-btn as-btn--secondary">Talk to the team</a>
                    </div>
                </div>
            @endif

            <div id="sessions" class="as-mt-8" data-reveal>
                <div class="as-section-head">
                    <div>
                        <p class="as-eyebrow">Upcoming sessions</p>
                        <h2>Your next move could already be on the calendar.</h2>
                    </div>
                    <p class="as-section-head__intro">Choose a session that fits your goal. Seats are limited so the learning stays practical and interactive.</p>
                </div>

                @if ($upcomingSessions->isNotEmpty())
                    <div class="as-sessions">
                        @foreach ($upcomingSessions as $session)
                            @php($sessionCourse = new \App\Support\EventPresenter($session->event))
                            <a href="{{ route('checkout', $session->getKey()) }}" wire:navigate class="as-session">
                                <span class="as-session__date"><strong>{{ $session->starts_at->format('d') }}</strong><span>{{ $session->starts_at->format('M') }}</span></span>
                                <span>
                                    <span class="as-session__title">{{ $sessionCourse->title() }}</span>
                                    <span class="as-session__meta"><x-ui.icon name="map-pin" :size="14" /> {{ \App\Support\OccurrenceBooking::modeLabel($session) }} · {{ \App\Support\OccurrenceBooking::location($session) }}</span>
                                </span>
                                <span class="as-session__price">
                                    <strong>{{ $sessionCourse->priceLabel() }}</strong>
                                    <span>{{ \App\Support\OccurrenceBooking::remainingSlots($session) }} places left</span>
                                </span>
                                <span class="as-session__action">Reserve <x-ui.icon name="arrow-right" :size="16" /></span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="as-empty">
                        <h3>No public sessions are open right now.</h3>
                        <p>You can still explore what ASAH teaches, or ask about a session for your team.</p>
                        <div class="as-empty__actions">
                            <a href="{{ route('courses.index') }}" wire:navigate class="as-btn as-btn--primary">Explore training</a>
                            <a href="{{ route('for-teams') }}" wire:navigate class="as-btn as-btn--secondary">Enquire for my team</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section class="as-section" aria-labelledby="story-title">
        <div class="as-container">
            @if ($featuredStory)
                <div class="as-feature-story" data-reveal>
                    <div class="as-feature-story__media">
                        @if ($featuredStoryImage)
                            <img src="{{ $featuredStoryImage }}" alt="Participants learning together at {{ $featuredStory->organization ?: 'an ASAH session' }}" loading="lazy">
                        @else
                            <img src="{{ asset('images/generated/asah-live-session-v4.webp') }}" alt="A practical AI learning session in progress" loading="lazy">
                        @endif
                        <span class="as-feature-story__stamp">Real story</span>
                    </div>
                    <div class="as-feature-story__body">
                        <p class="as-eyebrow">Real AI story</p>
                        <h2 id="story-title">{{ $featuredStory->title }}</h2>
                        <div class="as-feature-story__meta">
                            @if ($featuredStory->organization)<span>{{ $featuredStory->organization }}</span>@endif
                            @if ($featuredStory->date_label)<span>{{ $featuredStory->date_label }}</span>@endif
                            @if ($featuredStory->format)<span>{{ $featuredStory->format }}</span>@endif
                        </div>
                        @if ($featuredStory->summary)
                            <p>{{ $featuredStory->summary }}</p>
                        @endif
                        <p>The useful part of a story is not a polished testimonial. It is the challenge people brought into the room, the practice they did and what they carried back to work.</p>
                        <div class="as-mt-2">
                            <a href="{{ route('past-trainings.show', $featuredStory) }}" wire:navigate class="as-btn as-btn--primary">Read the story <x-ui.icon name="arrow-right" :size="16" /></a>
                        </div>
                    </div>
                </div>
            @else
                <div class="as-section-head" data-reveal>
                    <div>
                        <p class="as-eyebrow">Why real practice matters</p>
                        <h2 id="story-title">Progress is easier to trust when you can see the work behind it.</h2>
                    </div>
                    <div class="as-prose">
                        <p>We are documenting real sessions and the lessons people carried back into their work. Until those stories are ready, the method is the best place to see how ASAH thinks about learning.</p>
                        <a href="{{ route('why-asah') }}" wire:navigate class="as-text-link as-mt-4">Discover our approach <x-ui.icon name="arrow-right" :size="16" /></a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <section class="as-section as-section--surface" aria-labelledby="room-title">
        <div class="as-container">
            <div class="as-section-head" data-reveal>
                <div>
                    <p class="as-eyebrow">What learning looks like</p>
                    <h2 id="room-title">In the room, online, and back at work.</h2>
                </div>
                <p class="as-section-head__intro">A good session is active. People ask questions, try tools against real tasks and leave with something they can use.</p>
            </div>

            <div class="as-room">
                <article class="as-room__panel" data-reveal>
                    <div class="as-room__media">
                        <img src="{{ asset('images/generated/asah-online-learning-v2.webp') }}" alt="Illustrative photograph of a professional taking part in a live online AI training session" loading="lazy">
                    </div>
                    <h3>Online participation</h3>
                    <p>Live, facilitated sessions with room for questions and guided practice. Participants work on their own examples while the facilitator keeps the group moving together.</p>
                </article>
                <article class="as-room__panel" data-reveal data-reveal-delay="70">
                    <div class="as-room__media">
                        <img src="{{ $roomImage }}" alt="Participants working together during an in-person AI training session" loading="lazy">
                    </div>
                    <h3>In-person practice</h3>
                    <p>Hands-on exercises, shared discussion and the energy of learning beside colleagues. The focus stays on real work rather than a polished product demonstration.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="as-section" aria-labelledby="faq-title">
        <div class="as-container as-faq-layout">
            <div data-reveal>
                <p class="as-eyebrow">Before you begin</p>
                <h2 id="faq-title">Questions people ask first.</h2>
                <p class="as-prose as-mt-5">If your question is not here, tell us what you are trying to do and we will give you a straight answer.</p>
                <a href="mailto:{{ config('services.asah.contact_email') }}" class="as-text-link as-mt-5">Ask a question <x-ui.icon name="arrow-right" :size="16" /></a>
            </div>

            <div class="as-faq" data-reveal data-reveal-delay="70">
                <details open>
                    <summary>Do I need a technical background to begin?</summary>
                    <p>No. ASAH programmes are designed for people doing practical work, not for developers only. Some sessions go further than others, and the programme page will tell you what prior knowledge, if any, is expected.</p>
                </details>
                <details>
                    <summary>Can my organisation request a tailored session?</summary>
                    <p>Yes. We shape team sessions around the roles, work challenges and context of the group. Use the team training page to start that conversation.</p>
                </details>
                <details>
                    <summary>What happens during an ASAH workshop?</summary>
                    <p>Expect a mix of clear explanation, real examples and hands-on practice. You will use tools on tasks that resemble your work and have time to ask questions about what does not make sense yet.</p>
                </details>
                <details>
                    <summary>Are sessions online or in person?</summary>
                    <p>Both formats appear in the schedule. Each session listing shows its actual location or online arrangement, so you can choose what works for you.</p>
                </details>
                <details>
                    <summary>What if no public course is currently available?</summary>
                    <p>You can still ask for guidance, join the conversation about a future session or discuss training for your team. We will not invent a course or date to fill the space.</p>
                </details>
            </div>
        </div>
    </section>

    <section class="as-closing" aria-labelledby="closing-title">
        <div class="as-container as-closing__inner">
            <div data-reveal>
                <p class="as-eyebrow as-eyebrow--light">A brighter tomorrow</p>
                <h2 id="closing-title">A brighter tomorrow isn't something we wait for.</h2>
                <p class="as-closing__copy as-mt-5">It begins with the questions we ask, the skills we practise and the next useful thing we do.</p>
                <div class="as-closing__actions">
                    <a href="{{ route('courses.index') }}" wire:navigate class="as-btn as-btn--light as-btn--lg">Find my next step <x-ui.icon name="arrow-right" :size="16" /></a>
                    <a href="{{ route('for-teams') }}" wire:navigate class="as-btn as-btn--outline-light as-btn--lg">Discuss team training</a>
                </div>
            </div>
            <x-brand.logo variant="reverse" alt="Asah" class="as-closing__mark" data-reveal data-reveal-delay="80" />
        </div>
    </section>
@endsection
