@php
    $featuredStory = $featuredPastTrainings->first();
    $featuredStoryMedia = $featuredStory?->publishedImages->first();
    $featuredStoryImage = $featuredStoryMedia?->media_type === 'image'
        ? route('past-trainings.media', [$featuredStory, $featuredStoryMedia])
        : null;

    $possibilities = [
        ['number' => '01', 'category' => 'work', 'kind' => 'finance', 'label' => 'Finance & insights', 'title' => 'See the story hiding in your numbers.', 'copy' => 'Explore the patterns in your reports and turn complicated information into clearer decisions.', 'skill' => 'Data analysis, visualisation and checking AI-generated insights.', 'image' => 'images/asah-v2/project-finance.jpg'],
        ['number' => '02', 'category' => 'create', 'kind' => 'creative', 'label' => 'Art, design & film', 'title' => 'Give your imagination somewhere to go.', 'copy' => 'Turn a spark of an idea into visual concepts, campaigns, images and stories for the screen.', 'skill' => 'Creative direction, image generation, editing and storytelling.', 'image' => 'images/asah-v2/project-illustration.jpg'],
        ['number' => '03', 'category' => 'work', 'kind' => 'productivity', 'label' => 'Everyday productivity', 'title' => 'Make room for work that matters.', 'copy' => 'Organise information, get your first drafts moving and spend less time on repetitive tasks.', 'skill' => 'Research, writing, meeting summaries and repeatable workflows.', 'image' => 'images/asah-v2/project-productivity.jpg'],
        ['number' => '04', 'category' => 'create', 'kind' => 'music', 'label' => 'Music & sound', 'title' => 'What if your idea had a soundtrack?', 'copy' => 'Experiment with original songs, jingles, voice and ideas that deserve to be heard.', 'skill' => 'Lyrics, audio concepts, music direction and creative iteration.', 'image' => 'images/asah-v2/project-music.jpg'],
        ['number' => '05', 'category' => 'create build', 'kind' => 'games', 'label' => 'Games & interactive', 'title' => 'Make something people can play.', 'copy' => 'Create a quiz, a little game or an interactive learning experience. Try our own games first.', 'skill' => 'Game mechanics, creative coding and iterative testing.', 'link' => route('play-lab'), 'image' => 'images/asah-v2/project-games.jpg'],
        ['number' => '06', 'category' => 'create build', 'kind' => 'three-d', 'label' => '3D & visualisation', 'title' => 'See ideas from another angle.', 'copy' => 'Explore spatial experiences, 3D forms and new ways to visualise a concept.', 'skill' => '3D basics, visual prototyping and interactive scenes.', 'link' => route('play-lab.fold'), 'image' => 'images/asah-v2/project-3d.jpg'],
        ['number' => '07', 'category' => 'build', 'kind' => 'website', 'label' => 'Websites & apps', 'title' => 'Build the thing you have been imagining.', 'copy' => 'Go from “what if?” to a webpage, a useful tool or a working app prototype.', 'skill' => 'AI-assisted coding, prototypes, debugging and publishing.', 'image' => 'images/asah-v2/project-websites.jpg'],
        ['number' => '08', 'category' => 'work build', 'kind' => 'agent', 'label' => 'Agents & automation', 'title' => 'Go beyond asking. Make things happen.', 'copy' => 'Bring information, tools and steps together into workflows that you can supervise.', 'skill' => 'Agents, APIs, MCP, reusable skills and human approval steps.', 'image' => 'images/asah-v2/project-ai-integrations.jpg'],
    ];
@endphp

<div class="as-discovery" data-asah-discovery>
    <section class="as-d-hero" aria-labelledby="home-title">
        <div class="as-container as-d-hero__grid">
            <div class="as-d-hero__copy" data-reveal>
                <p class="as-d-kicker"><span aria-hidden="true">✳</span> People × AI × A brighter tomorrow</p>
                <h1 id="home-title">What could you do <em>if you knew how?</em></h1>
                <p class="as-d-hero__lead">There's an idea you've been carrying around. Something you wish you could create. A problem you wish were easier to solve.</p>
                <p class="as-d-hero__lead as-d-hero__lead--second">What if you could finally give it a go?</p>
                <p class="as-d-hero__detail">ASAH helps you turn curiosity into capability with hands-on AI training for work, business and creative life.</p>
                <div class="as-d-actions">
                    <a href="#possibilities" class="as-d-button as-d-button--lime">Explore what's possible <span aria-hidden="true">↗</span></a>
                    <a href="{{ route('courses.index') }}" wire:navigate class="as-d-button as-d-button--outline">Find my training <span aria-hidden="true">→</span></a>
                </div>
                <p class="as-d-hero__footnote">Start curious. You don't need to be technical to begin.</p>
            </div>
            <div class="as-d-stage" data-asah-tilt data-reveal data-reveal-delay="100" role="group" aria-label="A collage of AI-created projects including business analysis, creative design, games and helpful assistants">
                <div class="as-d-stage__halo" aria-hidden="true"></div>
                <div class="as-universe-layer" data-asah-universe aria-hidden="true"></div>
                <img class="as-d-stage__prism" src="{{ asset('images/asah-v2/hero-possibility-mountain.jpg') }}" alt="" aria-hidden="true" width="1440" height="810">
                <div class="as-d-window as-d-window--chart">
                    <span class="as-d-window__label">INSIGHTS STUDIO</span>
                    <strong>Make sense of your numbers.</strong>
                    <div class="as-d-bars" aria-hidden="true"><i style="height:34%"></i><i style="height:58%"></i><i style="height:43%"></i><i style="height:76%"></i><i style="height:62%"></i><i style="height:91%"></i><i style="height:83%"></i></div>
                </div>
                <figure class="as-d-window as-d-window--art">
                    <img src="{{ asset('images/asah-v2/project-illustration.jpg') }}" alt="Colourful illustrative creative concept" width="700" height="525">
                    <figcaption>Imagination, meet possibility ✳</figcaption>
                </figure>
                <a href="{{ route('play-lab') }}" class="as-d-window as-d-window--game">
                    <img src="{{ asset('images/asah-v2/project-games.jpg') }}" alt="Illustration of a colourful floating video-game world" width="600" height="450">
                    <span>Discover something playable <span aria-hidden="true">↗</span></span>
                </a>
                <div class="as-d-window as-d-window--agent">
                    <span class="as-d-window__label">YOUR AI SIDEKICK</span>
                    <strong><span aria-hidden="true">✦</span> Ready to help</strong>
                    <span>✓ Find information</span><span>✓ Prepare a draft</span><span>✓ You review the result</span>
                </div>
                <div class="as-d-window as-d-window--web">
                    <div class="as-d-browser"><i></i><i></i><i></i><span>your-next-idea.test</span></div>
                    <img src="{{ asset('images/asah-v2/project-ecommerce.jpg') }}" alt="" width="600" height="270">
                    <strong>Imagine your first website.</strong>
                </div>
                <span class="as-d-stage__spark as-d-stage__spark--one" aria-hidden="true">✳</span>
                <span class="as-d-stage__spark as-d-stage__spark--two" aria-hidden="true">✦</span>
            </div>
        </div>
        <a href="#possibilities" class="as-d-scroll">Scroll to discover <span aria-hidden="true">↓</span></a>
    </section>

    @include('partials.idea-studio')

    <section id="possibilities" class="as-d-possibilities" aria-labelledby="possibilities-title">
        <div class="as-container">
            <div class="as-d-heading" data-reveal>
                <div><p class="as-d-eyebrow">A world of possibilities</p><h2 id="possibilities-title">That's possible? <em>Yes. And there's more.</em></h2></div>
                <p>One idea can become so many things. Explore what AI can help you do, and discover the skills behind each possibility.</p>
            </div>
            <div class="as-d-filters" role="group" aria-label="Filter project examples" data-asah-filters>
                <button type="button" data-asah-filter="all" class="is-active" aria-pressed="true">Everything <span>08</span></button>
                <button type="button" data-asah-filter="work" aria-pressed="false">Work smarter</button>
                <button type="button" data-asah-filter="create" aria-pressed="false">Create & imagine</button>
                <button type="button" data-asah-filter="build" aria-pressed="false">Build & automate</button>
            </div>
            <div class="as-d-projects" data-asah-projects>
                @foreach ($possibilities as $project)
                    <article class="as-d-project as-d-project--{{ $project['kind'] }}" data-asah-category="{{ $project['category'] }}" data-reveal>
                        @if (isset($project['image']))
                            @if (isset($project['link']))
                                <a class="as-d-project__visual as-d-project__visual--image" href="{{ $project['link'] }}" aria-label="Try an interactive ASAH experience"><img src="{{ asset($project['image']) }}" alt="Illustration of {{ strtolower($project['label']) }}" loading="lazy" decoding="async"><span class="as-d-project__visual-tag">TRY IT ↗</span></a>
                            @else
                                <div class="as-d-project__visual as-d-project__visual--image"><img src="{{ asset($project['image']) }}" alt="Example concept for {{ strtolower($project['label']) }}" loading="lazy" decoding="async"><span class="as-d-project__visual-tag">IMAGINE THIS ✳</span></div>
                            @endif
                        @else
                            <div class="as-d-project__visual as-d-project__visual--{{ $project['kind'] }}" aria-hidden="true">
                                @switch($project['kind'])
                                    @case('finance')
                                        <span class="as-d-art-kicker">YOUR DATA / REIMAGINED</span><div class="as-d-art-bars"><i style="height:38%"></i><i style="height:57%"></i><i style="height:42%"></i><i style="height:75%"></i><i style="height:64%"></i><i style="height:94%"></i><i style="height:82%"></i></div><strong>Find the pattern ↗</strong>
                                        @break
                                    @case('productivity')
                                        <span class="as-d-art-kicker">THE FLOW OF YOUR DAY</span><div class="as-d-task-card"><span>✓ Notes organised</span><span>✓ First draft prepared</span><span>✓ Next steps collected</span></div><strong>More room to think ✦</strong>
                                        @break
                                    @case('music')
                                        <span class="as-d-art-kicker">SOUND STUDIO</span><div class="as-d-wave">@foreach ([25,55,87,46,96,54,30,75,100,44,69,33,91,51,27,64,82,39] as $height)<i style="height:{{ $height }}%"></i>@endforeach</div><strong>♪ Hear a new possibility</strong>
                                        @break
                                    @case('website')
                                        <div class="as-d-browser"><i></i><i></i><i></i><span>your-next-project.test</span></div><div class="as-d-web-mock"><span>HELLO WORLD.</span><strong>It started with an idea.</strong><span>Explore ↗</span><b>✳</b></div>
                                        @break
                                    @case('agent')
                                        <span class="as-d-art-kicker">IDEA → ACTION</span><div class="as-d-agent-mock"><span>YOUR IDEA</span><b>→</b><strong>✦ AI AGENT</strong><b>→</b><span>READY TO REVIEW ✓</span></div><span class="as-d-agent-tasks">Research · Organise · Prepare</span>
                                        @break
                                @endswitch
                            </div>
                        @endif
                        <div class="as-d-project__body">
                            <span class="as-d-project__number">{{ $project['number'] }} / {{ $project['label'] }}</span>
                            <h3>{{ $project['title'] }}</h3>
                            <p>{{ $project['copy'] }}</p>
                            @if ($project['kind'] === 'music')
                                <div class="as-d-sound-sample"><button type="button" data-asah-sound><span aria-hidden="true">♪</span> Hear a sound sketch</button><span data-asah-sound-status role="status" aria-live="polite">A tiny original melody made in your browser.</span></div>
                            @endif
                            <details class="as-d-project__more">
                                <summary>What could I learn? <span aria-hidden="true">+</span></summary>
                                <p>{{ $project['skill'] }}</p>
                                <a href="{{ route('courses.index') }}" wire:navigate>Explore AI training ↗</a>
                            </details>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.inspiration-gallery')

    <section class="as-d-lane" aria-labelledby="lane-title">
        <div class="as-container as-d-lane__grid">
            <div data-reveal>
                <p class="as-d-eyebrow">Curiosity has no job title</p>
                <h2 id="lane-title">You don't have to <em>stay in your lane.</em></h2>
                <p>A teacher can create a game. A founder can make a film. An analyst can build an app. A designer can automate a workflow.</p>
                <p>Whatever you do today, there's more you might discover you love doing tomorrow.</p>
                <a href="{{ route('courses.index') }}" wire:navigate class="as-d-text-link">Follow your curiosity ↗</a>
            </div>
            <div class="as-d-lane__collage" data-reveal aria-label="More examples to spark your curiosity">
                <figure class="as-d-lane__tile as-d-lane__tile--one"><img src="{{ asset('images/asah-v2/project-games.jpg') }}" alt="Illustrated floating video-game world" loading="lazy"><figcaption>Play & experiment</figcaption></figure>
                <figure class="as-d-lane__tile as-d-lane__tile--two"><img src="{{ asset('images/asah-v2/project-illustration.jpg') }}" alt="Mixed-media portrait illustrating a creative concept" loading="lazy"><figcaption>Create & imagine</figcaption></figure>
                <figure class="as-d-lane__tile as-d-lane__tile--three"><img src="{{ asset('images/asah-v2/project-finance.jpg') }}" alt="Finance data analysis dashboard in natural light" loading="lazy"><figcaption>Discover & understand</figcaption></figure>
            </div>
        </div>
    </section>

    <section class="as-d-beyond" aria-labelledby="beyond-title">
        <div class="as-container">
            <div class="as-d-beyond__intro" data-reveal>
                <p class="as-d-eyebrow">A whole world beyond the chatbot</p>
                <h2 id="beyond-title">Go beyond asking AI. <em>Make things happen.</em></h2>
                <p>Once you know how to ask, discover what happens when you connect the pieces: information, tools, helpful assistants and working applications.</p>
            </div>
            <div class="as-d-beyond__steps">
                <article data-reveal><span>01 / IMAGINE</span><img class="as-d-beyond__illustration" src="{{ asset('images/asah-v2/scene-thoughtful-learner.jpg') }}" alt="" loading="lazy"><h3>Start with an idea.</h3><p>A question, a repetitive task or a problem worth solving.</p></article>
                <article data-reveal data-reveal-delay="60"><span>02 / CONNECT</span><img class="as-d-beyond__illustration" src="{{ asset('images/asah-v2/project-workflow-team.jpg') }}" alt="" loading="lazy"><h3>Bring the pieces together.</h3><p>Connect your tools, information and workflows with purpose.</p></article>
                <article data-reveal data-reveal-delay="120"><span>03 / CREATE</span><img class="as-d-beyond__illustration" src="{{ asset('images/asah-v2/project-websites.jpg') }}" alt="" loading="lazy"><h3>Build something useful.</h3><p>An AI agent, an app or a workflow you can rely on and improve.</p></article>
            </div>
            <div class="as-d-beyond__stack" data-reveal>
                <p><strong>Ready to go deeper?</strong> Explore the building blocks of modern AI.</p>
                <div aria-label="Advanced AI topics"><span>AI agents</span><span>Tools</span><span>MCP</span><span>Skills</span><span>Harnesses</span><span>CLI</span><span>APIs</span><span>Vibe coding</span><span>Automation</span></div>
                <a href="{{ route('courses.index') }}" wire:navigate class="as-d-text-link">Explore AI training ↗</a>
            </div>
        </div>
    </section>

    @include('partials.agent-playground')

    @include('partials.facet-field')

    <section class="as-d-method" aria-labelledby="method-title">
        <div class="as-container">
            <div class="as-d-heading" data-reveal><div><p class="as-d-eyebrow">Come as you are</p><h2 id="method-title">Your first attempt doesn't have to be perfect. <em>It just has to begin.</em></h2></div><p>You'll learn by trying, questioning, improving and trying again. That's how possibilities become skills you can actually use.</p></div>
            <div class="as-d-method__grid">
                <article data-reveal><span>01</span><img class="as-d-method__mascot" src="{{ asset('images/asah-v2/mini-explorer.jpg') }}" alt="" loading="lazy"><h3>Get curious.</h3><p>See what's possible and find something worth exploring.</p></article>
                <article data-reveal data-reveal-delay="60"><span>02</span><img class="as-d-method__mascot" src="{{ asset('images/asah-v2/mini-teacher.jpg') }}" alt="" loading="lazy"><h3>Try it yourself.</h3><p>Use real tools, guided practice and hands-on challenges.</p></article>
                <article data-reveal data-reveal-delay="120"><span>03</span><img class="as-d-method__mascot" src="{{ asset('images/asah-v2/mini-analyst.jpg') }}" alt="" loading="lazy"><h3>Make it better.</h3><p>Ask questions, review the output and refine your approach.</p></article>
                <article data-reveal data-reveal-delay="180"><span>04</span><img class="as-d-method__mascot" src="{{ asset('images/asah-v2/mini-builder.jpg') }}" alt="" loading="lazy"><h3>Make it yours.</h3><p>Put what you've learned to work in your own world.</p></article>
            </div>
        </div>
    </section>

    @include('partials.play-lab-feature')

    <section class="as-d-paths" aria-labelledby="paths-title">
        <div class="as-container">
            <div class="as-d-heading" data-reveal><div><p class="as-d-eyebrow">Find your next move</p><h2 id="paths-title">However you begin, <em>there's room to grow.</em></h2></div><p>Starting for yourself or bringing a whole team? Find the learning experience that fits.</p></div>
            <div class="as-d-paths__grid">
                <a href="{{ route('courses.index') }}" wire:navigate class="as-d-path as-d-path--individual" data-reveal><img src="{{ asset('images/asah-v2/hero-exploration.jpg') }}" alt="" loading="lazy"><span class="as-d-path__copy"><small>FOR YOU</small><strong>There's more you could do.</strong><span>Explore hands-on learning for your work, ideas and ambitions.</span><b>Explore AI training ↗</b></span></a>
                <a href="{{ route('for-teams') }}" wire:navigate class="as-d-path as-d-path--team" data-reveal data-reveal-delay="80"><img src="{{ asset('images/asah-v2/hero-teams.jpg') }}" alt="" loading="lazy"><span class="as-d-path__copy"><small>FOR YOUR TEAM</small><strong>Imagine what you could do together.</strong><span>Build practical capability across your organisation.</span><b>Discuss team training ↗</b></span></a>
            </div>
        </div>
    </section>

    <section class="as-section as-section--surface as-d-training" aria-labelledby="programmes-title">
        <div class="as-container">
            <div class="as-d-heading" data-reveal><div><p class="as-d-eyebrow">Make your next move</p><h2 id="programmes-title">Find a place to <em>start creating.</em></h2></div><p>Explore training and upcoming sessions. Choose what interests you, or bring ASAH to your team.</p></div>
            @if ($featuredCourses->isNotEmpty())
                <div class="as-programmes-grid">@foreach ($featuredCourses as $course)<div data-reveal data-reveal-delay="{{ $loop->index * 60 }}"><x-training.course-card :course="$course" /></div>@endforeach</div>
                <p class="as-mt-6"><a href="{{ route('courses.index') }}" wire:navigate class="as-d-text-link">Explore all training ↗</a></p>
            @else
                <div class="as-empty"><h3>Something wonderful starts with a first step.</h3><p>New public programmes are being prepared. Explore our approach or get in touch about what you'd love to learn.</p><div class="as-empty__actions"><a href="{{ route('courses.index') }}" wire:navigate class="as-btn as-btn--primary">Explore training</a><a href="{{ route('for-teams') }}" wire:navigate class="as-btn as-btn--secondary">Train my team</a></div></div>
            @endif
            <div id="sessions" class="as-mt-8">
                <div class="as-d-heading"><div><p class="as-d-eyebrow">Upcoming sessions</p><h2>Find your next session.</h2></div><p>Ready to begin? See what's coming up at ASAH.</p></div>
                @if ($upcomingSessions->isNotEmpty())
                    <div class="as-sessions">
                        @foreach ($upcomingSessions as $session)
                            @php($bookable = \App\Support\OccurrenceBooking::displayBookable($session))
                            @if ($bookable)
                                <a href="{{ route('checkout', $session->getKey()) }}" wire:navigate class="as-session">
                            @else
                                <div class="as-session">
                            @endif
                                <span class="as-session__date"><strong>{{ $session->starts_at->format('d') }}</strong><span>{{ $session->starts_at->format('M') }}</span></span>
                                <span><span class="as-session__title">{{ $session->event->title }}</span><span class="as-session__meta"><x-ui.icon name="map-pin" :size="14" /> {{ \App\Support\OccurrenceBooking::modeLabel($session) }} · {{ \App\Support\OccurrenceBooking::location($session) }}</span></span>
                                <span class="as-session__price"><strong>{{ \App\Support\OccurrenceBooking::priceLabel($session) }}</strong><span>{{ \App\Support\OccurrenceBooking::displayAvailableSlots($session) }} places left</span></span>
                                <span class="as-session__action">@if ($bookable)Reserve <x-ui.icon name="arrow-right" :size="16" />@else Unavailable @endif</span>
                            @if ($bookable)
                                </a>
                            @else
                                </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="as-empty"><h3>No public sessions are open right now.</h3><p>There's still plenty to explore. Browse training or tell us what you'd like to learn.</p><div class="as-empty__actions"><a href="{{ route('courses.index') }}" wire:navigate class="as-btn as-btn--primary">Browse training</a><a href="{{ route('for-teams') }}" wire:navigate class="as-btn as-btn--secondary">Enquire for my team</a></div></div>
                @endif
            </div>
        </div>
    </section>

    <section class="as-d-stories" aria-labelledby="stories-title">
        <div class="as-container as-d-stories__grid">
            <div data-reveal><p class="as-d-eyebrow">Real people. Real learning.</p><h2 id="stories-title">The best part is what happens <em>after the workshop.</em></h2><p>Curiosity is just the beginning. See what happens when people learn, experiment and take skills back into the world.</p><a href="{{ route('past-trainings.index') }}" wire:navigate class="as-d-text-link">Explore real AI stories ↗</a></div>
            @if ($featuredStory)
                <a href="{{ route('past-trainings.show', $featuredStory) }}" wire:navigate class="as-d-stories__feature" data-reveal>
                    <img src="{{ $featuredStoryImage ?: asset('images/asah-v2/scene-mentor.jpg') }}" alt="{{ $featuredStoryImage ? 'Training session photograph' : 'Editorial illustration of an instructor and learners' }}" loading="lazy">
                    <span><small>{{ $featuredStoryImage ? 'FROM A REAL ASAH SESSION' : 'DOCUMENTED SESSION · ILLUSTRATION' }}</small><strong>{{ $featuredStory->title }}</strong><span>Read the story ↗</span></span>
                </a>
            @else
                <a href="{{ route('why-asah') }}" wire:navigate class="as-d-stories__feature" data-reveal>
                    <img src="{{ asset('images/asah-v2/scene-team-learning.jpg') }}" alt="Illustrated trainer sharing ideas with learners" loading="lazy">
                    <span><small>DISCOVER OUR APPROACH</small><strong>Real practice begins with a real question.</strong><span>Why ASAH ↗</span></span>
                </a>
            @endif
        </div>
    </section>

    <section class="as-d-final" aria-labelledby="final-title">
        <div class="as-container as-d-final__inner" data-reveal>
            <p>People × AI × A brighter tomorrow</p>
            <h2 id="final-title">Imagine what you <em>could do next.</em></h2>
            <p>There's more to learn. More to create. More to discover about what you're capable of.</p>
            <div class="as-d-actions"><a href="{{ route('courses.index') }}" wire:navigate class="as-d-button as-d-button--lime">Explore AI training <span aria-hidden="true">↗</span></a><a href="{{ route('for-teams') }}" wire:navigate class="as-d-button as-d-button--outline">Train my team <span aria-hidden="true">→</span></a></div>
        </div>
    </section>
</div>
