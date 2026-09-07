<div>
    @php($catalogHero = asset('images/generated/asah-catalog-hero-v1.webp'))
    @php($generatedCourseImages = [
        'ai-data-masterclass' => asset('images/generated/asah-ai-data-hero-v3.webp'),
        'ai-awakening' => asset('images/generated/asah-ai-awakening-hero-v3.webp'),
        'ai-brand-makeover-101' => asset('images/generated/asah-brand-makeover-hero-v3.webp'),
        'ai-untuk-profesional' => asset('images/generated/asah-ai-professionals-card-v1.webp'),
        'ai-untuk-pemimpin-team' => asset('images/generated/asah-team-leaders-card-v1.webp'),
        'automasi-operasi-dengan-ai' => asset('images/generated/asah-operations-automation-card-v1.webp'),
        'prompting-yang-menjadi' => asset('images/generated/asah-prompting-that-works-card-v1.webp'),
    ])
    @php($courseHooks = [
        'ai-data-masterclass' => 'Turn raw data into better decisions.',
        'ai-awakening' => 'Understand AI before the gap gets wider.',
        'ai-brand-makeover-101' => 'Make your brand clearer with AI.',
        'ai-for-professionals' => 'Do better everyday work with AI.',
        'ai-for-team-leaders' => 'Give your team a shared way forward.',
        'ai-operations-automation' => 'Make repeatable work lighter.',
        'prompting-that-works' => 'Ask better questions. Get better outcomes.',
    ])
    @php($courseDescriptions = [
        'ai-data-masterclass' => 'Learn to clean, understand, analyse, visualise and turn everyday data into useful decisions — even if you are not a data person.',
        'ai-awakening' => 'A practical foundation for people who want to understand what AI can really do, where it fits into their work and how to start using it confidently.',
        'ai-brand-makeover-101' => 'Use AI to examine your positioning, message, visual direction and customer perception — then rebuild your brand around what makes it worth choosing.',
        'ai-for-professionals' => 'Practical AI skills for everyday work. Write better, analyse faster and get more done with less effort.',
        'ai-for-team-leaders' => 'Learn how to guide your team, drive adoption and create a practical AI culture that moves work forward.',
        'ai-operations-automation' => 'Streamline processes, reduce manual work and build smarter workflows with AI — no coding required.',
        'prompting-that-works' => 'Learn the art and science of prompting. Get more accurate, useful and creative results from AI tools.',
    ])

    <section class="hero hero--page reference-hero reference-hero--catalog">
        <div class="hero__art" aria-hidden="true"><img src="{{ $catalogHero }}" alt=""></div>
        <div class="container-shell hero__inner">
            <div class="hero__content" data-reveal>
                <p class="hero__eyebrow">AI training for real work</p>
                <h1 class="hero__title">AI training built around<br>the work you actually need <em>to do.</em></h1>
                <p class="hero__lead">Start with your goal — not a list of tools. Find a practical programme that helps you think clearer, work faster, create better or move your team forward.</p>
                <p class="hero__reassurance">Every course is hands-on, human and designed to create a useful next step you can take back to work.</p>
                <div class="hero__actions"><a href="#courses" class="btn--lime">Find My Training <span aria-hidden="true">↓</span></a><a href="{{ route('home') }}#sessions" class="btn--outline">See Upcoming Sessions <span aria-hidden="true">→</span></a></div>
                <p class="hero__micro">7 learning routes <span>·</span> Real examples <span>·</span> No coding required</p>
            </div>
            <p class="hero__side-note">Skills<br>people<br>progress<br><strong>A brighter tomorrow.</strong></p>
        </div>
    </section>

    <section id="courses" class="catalog-body reference-light-section">
        <div class="container-shell">
            <div class="catalog-intro" data-reveal>
                <div><p class="eyebrow eyebrow--orange">Find your next step</p><h2 class="section-heading mt-4">What do you want AI to help you <em>do?</em></h2></div>
                <p>Tell us what you want to make better. We will help you find the right place to begin — whether you are learning for yourself or for a whole team.</p>
            </div>

            <div class="catalog-toolbar" data-reveal>
                <label class="search-field" aria-label="Search courses">
                    <span class="search-field__icon" aria-hidden="true">⌕</span>
                    <input wire:model.live.debounce.300ms="search" type="search" placeholder="Describe what you want to do better…">
                </label>
                <label class="catalog-select"><span>Goal</span><select id="course-category" wire:model.live="category"><option value="">All goals</option>@foreach ($categories as $categoryOption)<option value="{{ $categoryOption }}">{{ $categoryOption }}</option>@endforeach</select></label>
                <label class="catalog-select"><span>Format</span><select id="course-mode" wire:model.live="mode"><option value="">All formats</option><option value="online">Online</option><option value="offline">In person</option></select></label>
                <button type="button" class="catalog-toolbar__button" wire:click="$set('search', '')">Find My Training <span aria-hidden="true">→</span></button>
            </div>
            <div class="catalog-goals" data-reveal><span>Popular goals:</span><button type="button" wire:click="$set('search', 'work faster')">Work faster</button><button type="button" wire:click="$set('search', 'understand AI')">Understand AI</button><button type="button" wire:click="$set('search', 'data')">Work with data</button><button type="button" wire:click="$set('search', 'team')">Lead a team</button><button type="button" wire:click="$set('category', 'Automation')">Automate work</button><button type="button" wire:click="$set('category', 'AI Strategy')">Create & market</button><button type="button" wire:click="$set('search', 'prompt')">Ask AI better</button></div>

            <div class="catalog-grid-intro" data-reveal><div><p class="eyebrow">{{ $courses->total() }} learning routes</p><h2 class="section-heading mt-4">Practical skills.<br><em>Real progress.</em></h2></div><p>Choose the challenge that sounds most like your work right now.<br>Each programme is built to move from insight to action.</p></div>

            <div class="catalog-grid">
                @forelse ($courses as $course)
                    @php($courseImage = $generatedCourseImages[$course->slug] ?? asset('images/generated/asah-individual-training-v3.webp'))
                    @php($courseHook = $courseHooks[$course->slug] ?? $course->title)
                    @php($courseDescription = $courseDescriptions[$course->slug] ?? $course->short_description)
                    <article class="catalog-card" data-reveal data-reveal-delay="{{ $loop->index * 45 }}">
                        <a href="{{ route('courses.show', $course->slug) }}" wire:navigate>
                            <div class="catalog-card__visual"><img src="{{ $courseImage }}" alt="{{ $course->title }}" loading="lazy"><span class="catalog-card__tag">{{ $course->category ?: 'AI Training' }}</span><span class="catalog-card__bookmark" aria-hidden="true">♡</span></div>
                            <div class="catalog-card__body">
                                <p class="catalog-card__eyebrow">{{ $course->title }}</p>
                                <h2 class="catalog-card__title">{{ $courseHook }} <span aria-hidden="true">→</span></h2>
                                <p class="catalog-card__description">{{ $courseDescription }}</p>
                                <div class="catalog-card__meta"><span>{{ $course->sessions->count() }} upcoming {{ $course->sessions->count() === 1 ? 'session' : 'sessions' }}</span><span>{{ $course->sessions->first()?->starts_at?->format('d M Y') ?? 'Coming soon' }}</span></div>
                                <div class="catalog-card__bottom"><strong>{{ $course->price_label }}</strong><span class="catalog-card__button">Explore programme <span aria-hidden="true">→</span></span></div>
                            </div>
                        </a>
                    </article>
                @empty
                    <div class="empty-state"><strong>No AI training found.</strong><br>Try another goal or search phrase.</div>
                @endforelse

                <aside class="recommendation-card" data-reveal data-reveal-delay="120"><p class="eyebrow eyebrow--orange">Not sure where to begin?</p><h2>Find the route that fits you.</h2><p>Tell us your goals and we will recommend the best learning path for your work, your team and your next move.</p><a href="mailto:{{ config('services.asah.contact_email') }}?subject=Course recommendation" class="btn--lime">Get a recommendation <span aria-hidden="true">→</span></a></aside>
            </div>

            @if ($courses->hasPages())
                <div class="pagination">{{ $courses->links() }}</div>
            @endif
        </div>
    </section>

    <section class="cta-band"><div class="container-shell cta-band__inner" data-reveal><div><p class="eyebrow eyebrow--lime">A brighter tomorrow starts here</p><h2 class="cta-band__title">Ready to build new <em>possibilities?</em></h2><p class="cta-band__copy">Join thousands who are learning AI with intention — for real work, real impact.</p></div><div class="flex flex-wrap gap-3"><a href="{{ route('home') }}#sessions" class="btn--lime">View All Sessions <span aria-hidden="true">→</span></a><a href="{{ route('home') }}#contact" class="btn--outline">Talk to Our Team <span aria-hidden="true">→</span></a></div></div></section>
</div>
