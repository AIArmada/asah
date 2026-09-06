<div>
    <section class="page-hero">
        <div class="container-shell page-hero__grid" data-reveal>
            <div>
                <p class="eyebrow text-[#e1f16b]">AI training / 2026</p>
                <h1 class="mt-4">AI training for <em>real work.</em></h1>
                <p>Courses that help you understand AI, ask better questions, make work lighter and move teams forward. Choose a session, then register in a few steps.</p>
            </div>
            <div class="page-hero__count"><span class="block text-3xl tracking-[-0.08em] text-white">{{ $courses->total() }}</span><span class="mt-2 block">AI routes</span></div>
        </div>
    </section>

    <section class="catalog-body">
        <div class="container-shell">
            <div class="filter-bar" data-reveal>
                <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" label="Search" placeholder="Search AI topics, workflows or skills..." />
                <label for="course-category" class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#777a70]">Category
                    <select id="course-category" wire:model.live="category">
                        <option value="">All AI topics</option>
                        @foreach ($categories as $categoryOption)
                            <option value="{{ $categoryOption }}">{{ $categoryOption }}</option>
                        @endforeach
                    </select>
                </label>
                <label for="course-mode" class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#777a70]">Format
                    <select id="course-mode" wire:model.live="mode">
                        <option value="">All formats</option>
                        <option value="online">Online only</option>
                        <option value="offline">In person only</option>
                    </select>
                </label>
            </div>

            <div class="catalog-grid">
                @forelse ($courses as $course)
                    <article class="catalog-card" data-reveal data-reveal-delay="{{ $loop->index * 80 }}">
                        <a href="{{ route('courses.show', $course->slug) }}" wire:navigate class="block">
                            <div class="catalog-card__visual">
                                <img src="{{ $course->hero_image_url }}" alt="{{ $course->title }}">
                                <span>{{ $course->category }}</span>
                                <h2>{{ $course->title }}</h2>
                            </div>
                            <div class="catalog-card__body">
                                <p>{{ $course->short_description }}</p>
                                <div class="catalog-card__meta">
                                <div><small>{{ $course->sessions->count() }} upcoming {{ $course->sessions->count() === 1 ? 'session' : 'sessions' }}</small><strong>{{ $course->sessions->first()?->starts_at?->format('d M Y') ?? 'Coming soon' }}</strong></div>
                                    <strong class="catalog-card__price">{{ $course->price_label }}</strong>
                                </div>
                            </div>
                        </a>
                    </article>
                @empty
                    <div class="empty-state"><p class="font-bold text-[#151714]">No AI training found.</p><p class="mt-2">Try another search or filter.</p></div>
                @endforelse
            </div>

            @if ($courses->hasPages())
                <div class="mt-10">{{ $courses->links() }}</div>
            @endif
        </div>
    </section>
</div>
