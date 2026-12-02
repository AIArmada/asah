<div>
    <section class="as-page-hero" aria-labelledby="catalog-title">
        <div class="as-container as-page-hero__inner">
            <div class="as-page-hero__copy" data-reveal>
                <p class="as-eyebrow">AI training</p>
                <h1 id="catalog-title">Practical AI training, built around work worth improving.</h1>
                <p class="as-lead as-page-hero__lead">Choose a programme that helps you think clearer, work with more confidence or move a team forward. Every session is hands-on, grounded in real examples and designed to produce a useful next step.</p>
                <div class="as-page-hero__actions">
                    <a href="#programmes" class="as-btn as-btn--primary as-btn--lg">Explore programmes <span aria-hidden="true">↓</span></a>
                    <a href="{{ route('for-teams') }}" wire:navigate class="as-btn as-btn--secondary as-btn--lg">Training for a team</a>
                </div>
            </div>
            <div class="as-page-hero__art as-catalog-hero-art" data-reveal data-reveal-delay="80" data-asah-motion="editorial-image">
                <img src="{{ asset('images/generated/asah-courses-hero-v2.webp') }}" alt="A practical AI training table with laptops, notes and printed diagrams" fetchpriority="high">
                <div class="as-catalog-hero-art__facets" aria-hidden="true">
                    <x-facets.six :labelled="false" />
                </div>
            </div>
        </div>
    </section>

    <section class="as-section" aria-labelledby="intent-title">
        <div class="as-container">
            <div class="as-section-head" data-reveal>
                <div>
                    <p class="as-eyebrow">Start with the work</p>
                    <h2 id="intent-title">What do you want AI to help you do?</h2>
                </div>
                <p class="as-section-head__intro">Choose what you'd like to improve to narrow the programmes below, or browse everything.</p>
            </div>

            <div class="as-intents" data-reveal>
                <button type="button" class="as-intent" wire:click="$set('category', 'AI + Data')">
                    <div class="as-intent__top"><span class="as-intent__num">01</span><x-ui.icon name="research" :size="20" /></div>
                    <h3>Find clarity in information</h3>
                    <p>Make sense of complex material and work out what matters.</p>
                    <span>Explore AI + Data <x-ui.icon name="arrow-right" :size="16" /></span>
                </button>
                <button type="button" class="as-intent" wire:click="$set('category', 'AI Foundations')">
                    <div class="as-intent__top"><span class="as-intent__num">02</span><x-ui.icon name="think" :size="20" /></div>
                    <h3>Build a confident foundation</h3>
                    <p>Understand what AI can do, where it fits and how to start well.</p>
                    <span>Explore AI Foundations <x-ui.icon name="arrow-right" :size="16" /></span>
                </button>
                <button type="button" class="as-intent" wire:click="$set('category', 'AI for Branding')">
                    <div class="as-intent__top"><span class="as-intent__num">03</span><x-ui.icon name="create" :size="20" /></div>
                    <h3>Create with more clarity</h3>
                    <p>Turn ideas, expertise and brand questions into stronger work.</p>
                    <span>Explore AI for Branding <x-ui.icon name="arrow-right" :size="16" /></span>
                </button>
                <button type="button" class="as-intent" wire:click="$set('category', 'Productivity')">
                    <div class="as-intent__top"><span class="as-intent__num">04</span><x-ui.icon name="clock" :size="20" /></div>
                    <h3>Work faster on everyday tasks</h3>
                    <p>Ask better questions and get more useful first drafts.</p>
                    <span>Explore Productivity <x-ui.icon name="arrow-right" :size="16" /></span>
                </button>
                <button type="button" class="as-intent" wire:click="$set('category', 'Automation')">
                    <div class="as-intent__top"><span class="as-intent__num">05</span><x-ui.icon name="workflow" :size="20" /></div>
                    <h3>Make repeatable work lighter</h3>
                    <p>Turn a repeated process into something clearer and easier to run.</p>
                    <span>Explore Automation <x-ui.icon name="arrow-right" :size="16" /></span>
                </button>
                <button type="button" class="as-intent" wire:click="$set('category', 'Leadership')">
                    <div class="as-intent__top"><span class="as-intent__num">06</span><x-ui.icon name="users" :size="20" /></div>
                    <h3>Lead a team through change</h3>
                    <p>Create a shared language and a practical way forward.</p>
                    <span>Explore Leadership <x-ui.icon name="arrow-right" :size="16" /></span>
                </button>
            </div>
        </div>
    </section>

    <section class="as-section as-section--surface" aria-labelledby="choose-title">
        <div class="as-container">
            <div class="as-section-head" data-reveal>
                <div>
                    <p class="as-eyebrow">How to choose</p>
                    <h2 id="choose-title">You do not need to know the answer before you begin.</h2>
                </div>
                <p class="as-section-head__intro">Start with the work you want to improve. The programme, format and level can follow from there.</p>
            </div>

            <div class="as-grid as-grid--3">
                <article class="as-reflection__card" data-reveal>
                    <span>01</span>
                    <h3>Choose by goal</h3>
                    <p>Find clarity, create better work, analyse information, make decisions or improve a workflow.</p>
                </article>
                <article class="as-reflection__card" data-reveal data-reveal-delay="60">
                    <span>02</span>
                    <h3>Choose by role</h3>
                    <p>Individual contributor, team lead, business owner or public-sector team. The context changes what is useful.</p>
                </article>
                <article class="as-reflection__card" data-reveal data-reveal-delay="120">
                    <span>03</span>
                    <h3>Choose by confidence</h3>
                    <p>Start with foundations if the tools still feel unclear. Choose a focused programme if you already use AI at work.</p>
                </article>
            </div>

            <p class="as-mt-6" data-reveal>Still unsure? <a href="mailto:{{ config('services.asah.contact_email') }}?subject=Help%20me%20choose%20AI%20training" class="as-text-link">Ask for guidance <x-ui.icon name="arrow-right" :size="16" /></a></p>
        </div>
    </section>

    <section id="programmes" class="as-section" aria-labelledby="programmes-title">
        <div class="as-container">
            <div class="as-catalog-toolbar" data-reveal>
                <div>
                    <p class="as-eyebrow">Programmes</p>
                    <h2 id="programmes-title">Find the programme that fits your next move.</h2>
                </div>
                <div>
                    @if ($courses->isNotEmpty())
                        <p class="as-filter-summary">
                            <span>
                                <strong>{{ $courses->count() }}</strong>
                                {{ $courses->count() === 1 ? 'programme' : 'programmes' }}
                                @if ($category !== '')
                                    in {{ $category }}
                                @endif
                                @if ($level !== '')
                                    at {{ $level }} level
                                @endif
                            </span>
                            @if ($category !== '' || $level !== '')
                                <button type="button" class="as-btn as-btn--text as-btn--sm" wire:click="clearFilters">Clear filters</button>
                            @endif
                        </p>
                    @endif
                </div>
            </div>

            @if ($allCourses->isNotEmpty())
                <div class="as-filter-bar" data-reveal>
                    <span class="as-filter-bar__label">Filter</span>
                    <button type="button" class="as-chip {{ $category === '' ? 'is-active' : '' }}" wire:click="$set('category', '')">
                        All <span class="as-chip__count">{{ $allCourses->count() }}</span>
                    </button>
                    @foreach ($categories as $categoryOption)
                        <button type="button" class="as-chip {{ $category === $categoryOption ? 'is-active' : '' }}" wire:click="$set('category', '{{ $categoryOption }}')">
                            {{ $categoryOption }} <span class="as-chip__count">{{ $categoryCounts[$categoryOption] ?? 0 }}</span>
                        </button>
                    @endforeach

                    @if ($levels->count() > 1)
                        <label for="level-filter" class="sr-only">Filter by level</label>
                        <select id="level-filter" class="as-select" style="width: auto; min-width: 170px; margin-left: auto;" wire:model.live="level">
                            <option value="">All levels</option>
                            @foreach ($levels as $levelOption)
                                <option value="{{ $levelOption }}">{{ $levelOption }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>

                <p class="as-help" wire:loading wire:target="category,level,clearFilters" aria-live="polite">Updating programmes…</p>
                <div class="as-form__error-summary as-mt-4" wire:offline>
                    You appear to be offline. Please check your connection and try again.
                </div>
            @endif

            @if ($courses->isNotEmpty())
                <div class="as-grid as-grid--3">
                    @foreach ($courses as $course)
                        <div wire:key="course-{{ $course->slug() }}" data-reveal data-reveal-delay="{{ $loop->index * 40 }}">
                            <x-training.course-card :course="$course" />
                        </div>
                    @endforeach
                </div>
            @elseif ($allCourses->isEmpty())
                <div class="as-empty as-empty--course-art" data-reveal>
                    <h3>Your next skill is worth exploring.</h3>
                    <p>We are preparing our next set of practical AI programmes. Tell us what kind of work you would like to improve and we will help you find a sensible starting point.</p>
                    <div class="as-empty__actions">
                        <a href="mailto:{{ config('services.asah.contact_email') }}?subject=Help%20me%20choose%20AI%20training" class="as-btn as-btn--primary">Ask for guidance</a>
                        <a href="{{ route('for-teams') }}" wire:navigate class="as-btn as-btn--secondary">Talk to the team</a>
                    </div>
                </div>
            @else
                <div class="as-empty" data-reveal>
                    <h3>No programmes match those filters.</h3>
                    <p>Try a different category or level, or clear the filters to see every published programme.</p>
                    <div class="as-empty__actions">
                        <button type="button" class="as-btn as-btn--primary" wire:click="clearFilters">Clear filters</button>
                    </div>
                </div>
            @endif

            @if ($allCourses->count() > 6)
                <p class="as-mt-6" data-reveal>Looking for something specific? <a href="mailto:{{ config('services.asah.contact_email') }}?subject=Course%20recommendation" class="as-text-link">Ask for a recommendation <x-ui.icon name="arrow-right" :size="16" /></a></p>
            @endif
        </div>
    </section>

    <section class="as-section as-section--surface">
        <div class="as-container">
            <div class="as-team-panel" data-reveal>
                <div>
                    <p class="as-eyebrow as-eyebrow--light">For organisations</p>
                    <h2>When a team learns together, the learning has somewhere to go.</h2>
                    <p class="as-mt-4">Bring ASAH into your organisation for a session shaped around your roles, your work and the questions your people are actually asking.</p>
                    <div class="as-mt-5">
                        <a href="{{ route('for-teams') }}" wire:navigate class="as-btn as-btn--light">Discuss team training <x-ui.icon name="arrow-right" :size="16" /></a>
                    </div>
                </div>
                <ul class="as-team-panel__list">
                    <li>A shared language for using AI responsibly</li>
                    <li>Practice on the work your team already does</li>
                    <li>Room for different roles and levels of confidence</li>
                    <li>A clearer next step after the session</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="as-section" aria-labelledby="catalog-faq-title">
        <div class="as-container as-faq-layout">
            <div data-reveal>
                <p class="as-eyebrow">Practical questions</p>
                <h2 id="catalog-faq-title">What to expect from an ASAH programme.</h2>
                <p class="as-prose as-mt-5">If you are deciding between programmes, tell us what you want to improve. We will point you to the most sensible starting point.</p>
                <a href="mailto:{{ config('services.asah.contact_email') }}" class="as-text-link as-mt-5">Talk to our team <x-ui.icon name="arrow-right" :size="16" /></a>
            </div>
            <div class="as-faq" data-reveal data-reveal-delay="70">
                <details open>
                    <summary>Do I need coding experience?</summary>
                    <p>No. The programmes are designed for people working with everyday tools. Any specific prerequisite is stated on the individual programme page.</p>
                </details>
                <details>
                    <summary>How do I know which programme is right for me?</summary>
                    <p>Start with the work you want to improve. If you are still unsure, send us a short note about your role and the task you have in mind, and we will recommend a route.</p>
                </details>
                <details>
                    <summary>Are the sessions online or in person?</summary>
                    <p>Both formats are used. Each scheduled session shows its actual mode and location, so you can choose what fits your situation.</p>
                </details>
                <details>
                    <summary>What if there is no session that suits me?</summary>
                    <p>You can ask about future sessions or discuss a private team session. We will not advertise a date or a waitlist that does not exist.</p>
                </details>
            </div>
        </div>
    </section>
</div>
