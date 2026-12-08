<?php

use AIArmada\Checkout\Models\CheckoutSession;
use AIArmada\Checkout\Persistence\CheckoutSessionStore;
use AIArmada\Chip\Testing\WebhookFactory;
use AIArmada\Events\Features\Catalog\Models\Event;
use AIArmada\Events\Features\Registrations\Models\EventRegistration;
use AIArmada\Orders\Events\OrderFulfillmentRequired;
use AIArmada\Orders\Models\Order;
use App\Livewire\Checkout;
use App\Livewire\CourseCatalog;
use App\Mail\TeamEnquiryReceived;
use App\Models\TeamEnquiry;
use App\Models\TrainingEvent;
use App\Models\TrainingEventMedia;
use App\Models\User;
use App\Support\AsahArtwork;
use Illuminate\Database\Eloquent\MassAssignmentException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Livewire\Livewire;

it('shows the possibility-led learning journey and real programmes on the home page', function (): void {
    $event = $this->createCourse();
    $this->createSession($event);

    $this->get('/')
        ->assertOk()
        ->assertSee('What could you do')
        ->assertSee('if you knew how?')
        ->assertSee('Yes. And there')
        ->assertSee('What could I learn?')
        ->assertSee('AI agents')
        ->assertSee('MCP')
        ->assertSee('Your first attempt')
        ->assertSee('Upcoming sessions')
        ->assertSee('People × AI × A brighter tomorrow')
        ->assertSee(route('courses.show', $event->slug));
});
it('uses the six-colour kinetic ASAH identity without replacing its substantive content', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSee('Nothing clicks.')
        ->assertSee('data-asah-forge')
        ->assertSee('Bring it together')
        ->assertSee('See the fragments')
        ->assertSee('data-asah-tilt')
        ->assertSee(route('play-lab'));

    $this->get(route('play-lab'))
        ->assertOk()
        ->assertSee('data-asah-tilt');

    $this->get(route('why-asah'))
        ->assertOk()
        ->assertSee('Asah means to sharpen.')
        ->assertSee('data-asah-tilt');
});

it('reuses actual branded artwork and working Play Lab routes for the discovery showcase', function (): void {
    foreach (['game-cube.webp', 'game-prism.webp', 'game-shadow.webp', 'game-fold.webp'] as $image) {
        $file = public_path('images/visuals/'.$image);
        expect(is_file($file))->toBeTrue();
        expect(filesize($file))->toBeGreaterThan(1000);
    }

    $this->get('/')
        ->assertOk()
        ->assertSee('images/artwork/project-illustration.jpg')
        ->assertSee('images/visuals/game-cube.webp')
        ->assertSee('images/visuals/game-fold.webp')
        ->assertSee(route('play-lab'))
        ->assertDontSee('PEOPLE × PRACTICE');

    $this->get(route('why-asah'))->assertOk()->assertSee('images/artwork/hero-possibility-mountain.jpg');
    $this->get(route('for-teams'))->assertOk()->assertSee('images/artwork/hero-teams.jpg');
    $this->get(route('past-trainings.index'))->assertOk();
});
it('ships referenced ASAH artwork and presents actual illustrations across the public experience', function (): void {
    foreach (['hero-possibilities.jpg', 'hero-mobile/hero-possibilities.jpg', 'project-finance.jpg', 'project-illustration.jpg', 'project-games.jpg', 'project-ai-integrations.jpg', 'mini-explorer.jpg'] as $image) {
        expect(is_file(public_path('images/artwork/'.$image)))->toBeTrue();
    }

    $this->get('/')
        ->assertOk()
        ->assertSee('images/artwork/project-finance.jpg')
        ->assertSee('images/artwork/project-productivity.jpg')
        ->assertSee('images/artwork/project-music.jpg')
        ->assertSee('images/artwork/project-3d.jpg')
        ->assertSee('images/artwork/project-games.jpg')
        ->assertSee('images/artwork/project-websites.jpg')
        ->assertSee('images/artwork/project-ai-integrations.jpg')
        ->assertSee('as-inspiration__rail')
        ->assertSee('images/artwork/mini-explorer.jpg');

    $this->get(route('for-teams'))->assertOk()->assertSee('images/artwork/hero-teams.jpg');
    $this->get(route('courses.index'))->assertOk()->assertSee('images/artwork/hero-community.jpg');
    $this->get(route('why-asah'))->assertOk()->assertSee('images/artwork/hero-possibility-mountain.jpg');

    $css = file_get_contents(resource_path('css/app.css'));
    expect($css)
        ->toContain("@import './asah/chroma.css';")
        ->toContain("@import './asah/inspiration.css';");

    $chroma = file_get_contents(resource_path('css/asah/chroma.css'));
    expect($chroma)->toContain('hero-mobile/hero-possibilities.jpg');
});

it('ships valid editorial JPEGs within the artwork performance budget', function (): void {
    $assets = array_merge(
        glob(public_path('images/artwork/*.jpg')) ?: [],
        glob(public_path('images/artwork/hero-mobile/*.jpg')) ?: [],
    );

    expect($assets)->not->toBeEmpty();

    foreach ($assets as $asset) {
        expect(filesize($asset))->toBeLessThanOrEqual(400 * 1024);
        $dimensions = getimagesize($asset);
        expect($dimensions)->not->toBeFalse();
        expect($dimensions[2])->toBe(IMAGETYPE_JPEG);
    }
});

it('selects editorial course covers by subject instead of pretending they are learner results', function (): void {
    expect(AsahArtwork::course('Finance', 'Practical reports'))
        ->toBe('images/artwork/project-finance.jpg')
        ->and(AsahArtwork::course('Music & sound', 'Create your soundtrack'))
        ->toBe('images/artwork/project-music.jpg')
        ->and(AsahArtwork::course('Agentic AI', 'Build your assistant'))
        ->toBe('images/artwork/project-ai-integrations.jpg')
        ->and(AsahArtwork::course('Visual Art', 'Brand Makeover'))
        ->toBe('images/artwork/project-branding.jpg')
        ->and(AsahArtwork::course('General', 'Introduction to AI'))
        ->toBe('images/artwork/scene-hands-on-creative.jpg');
});

it('provides a responsive discovery hero with readable mobile copy and working calls to action', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSee('as-d-hero__grid')
        ->assertSee('as-d-hero__copy')
        ->assertSee('as-d-stage')
        ->assertSee('as-d-hero__lead')
        ->assertSee('images/visuals/game-cube.webp')
        ->assertSee('Explore what')
        ->assertSee('Find my training')
        ->assertSee(route('courses.index'))
        ->assertSee(route('for-teams'));

    $css = file_get_contents(resource_path('css/asah/discovery.css'));

    expect($css)
        ->toContain('@media (max-width: 900px)')
        ->toContain('@media (max-width: 650px)')
        ->toContain('.as-d-hero__grid')
        ->toContain('.as-d-stage')
        ->toContain('.as-d-filters')
        ->toContain('prefers-reduced-motion');

    expect(file_get_contents(resource_path('css/app.css')))
        ->toContain("@import './asah/discovery.css';");
});
it('offers reflective prompts on the Why Asah page', function (): void {
    $this->get('/why-asah')
        ->assertOk()
        ->assertSee('Asah means to sharpen.')
        ->assertSee('Start with a real question')
        ->assertSee('What keeps repeating?')
        ->assertSee('What would feel lighter?')
        ->assertSee('What are you willing to try?');
});

it('renders interactive discovery experiences and graceful fallback assets', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSee('What could you do')
        ->assertSee('data-asah-universe')
        ->assertSee('data-asah-idea-studio')
        ->assertSee('data-asah-idea-choice="teach"', false)
        ->assertSee('data-asah-idea-choice="business"', false)
        ->assertSee('data-asah-idea-choice="build"', false)
        ->assertSee('data-asah-sound')
        ->assertSee('data-asah-agent-demo')
        ->assertSee('data-asah-agent-start')
        ->assertSee('An illustrated simulation.')
        ->assertSee('images/visuals/game-cube.webp')
        ->assertSee(route('courses.index'))
        ->assertSee(route('play-lab'));

    $this->get(route('courses.index'))
        ->assertOk()
        ->assertSee('data-asah-idea-studio');

    $this->get(route('for-teams'))
        ->assertOk()
        ->assertSee('as-team-imagine')
        ->assertSee('everyone can contribute more.')
        ->assertSee('Imagine what your team could do together.')
        ->assertSee('id="enquiry"', false);

    $this->get(route('why-asah'))
        ->assertOk()
        ->assertSee('The next version of what you can do')
        ->assertSee('You learn to create your own.')
        ->assertSee('Asah means to sharpen.');

    $this->get(route('past-trainings.index'))
        ->assertOk()
        ->assertSee('Real rooms. Real people. New possibilities.');

    $this->get(route('play-lab'))
        ->assertOk()
        ->assertSee('Curiosity is a skill.')
        ->assertSee(route('courses.index'));
});

it('keeps rich graphics optional and never makes interactive demos look like live AI calls', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSee('No AI service runs, and nothing is submitted.')
        ->assertSee('A tiny original melody made in your browser.');

    $css = file_get_contents(resource_path('css/asah/experience.css'));
    expect($css)
        ->toContain('@media (max-width: 900px)')
        ->toContain('@media (max-width: 600px)')
        ->toContain('prefers-reduced-motion')
        ->toContain('.as-universe-layer')
        ->toContain('.as-agent-console')
        ->toContain('.as-idea-studio__panel')
        ->toContain('.as-team-imagine');

    $app = file_get_contents(resource_path('js/app.js'));
    expect($app)
        ->toContain('initialiseIdeaStudios()')
        ->toContain('initialiseSoundSketch()')
        ->toContain('initialiseAgentDemos()')
        ->toContain('initialiseUniverse()')
        ->toContain('unmountAgentDemos()')
        ->toContain('unmountSoundSketch()');

    $universe = file_get_contents(resource_path('js/asah-universe.js'));
    expect($universe)
        ->toContain("from 'three'")
        ->toContain('WebGLRenderer')
        ->toContain('prefers-reduced-motion: reduce')
        ->toContain('renderer.dispose()')
        ->toContain('ResizeObserver');

    $agent = file_get_contents(resource_path('js/asah-agent-demo.js'));
    expect($agent)
        ->toContain('local UI state, no network calls.')
        ->not->toContain('fetch(');
});

it('allows a visitor to browse the course catalog', function (): void {
    $this->createCourse(['category' => 'Prompting']);

    $this->get('/courses')
        ->assertOk()
        ->assertSee('Practical AI training')
        ->assertSee('Where do you want to go next?')
        ->assertSee('data-asah-idea-studio')
        ->assertSee('Find the skill that opens your next door.')
        ->assertSee('Prompting');
});

it('renders the discovery collage, the kinetic brand interaction and real Play Lab experiences', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSee('as-d-window--chart')
        ->assertSee('as-d-window--art')
        ->assertSee('as-d-window--game')
        ->assertSee('as-d-window--agent')
        ->assertSee('as-d-window--web')
        ->assertSee('as-forge-visual--cinematic')
        ->assertSee('as-forge-visual__image--fragments')
        ->assertSee('as-forge-visual__image--aligned')
        ->assertSee('as-playlab-feature__gallery')
        ->assertSee('as-playlab-feature__game--featured');

    foreach (['cube', 'prism', 'shadow', 'fold'] as $game) {
        $this->get('/')
            ->assertSee(route('play-lab.'.$game))
            ->assertSee('images/visuals/game-'.$game.'.webp');
    }

    expect(file_get_contents(resource_path('css/app.css')))
        ->toContain("@import './asah/home-refinement.css';")
        ->toContain("@import './asah/discovery.css';");
});
it('keeps optional GSAP effects and existing puzzle routes working with the redesigned page', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSee('data-asah-discovery')
        ->assertSee('data-asah-tilt')
        ->assertSee('data-asah-forge')
        ->assertSee('data-forge-facet')
        ->assertSee('data-asah-motion="play-gallery"', false)
        ->assertSee(route('play-lab.cube'))
        ->assertSee(route('play-lab.prism'))
        ->assertSee(route('play-lab.shadow'))
        ->assertSee(route('play-lab.fold'));

    $this->get(route('why-asah'))
        ->assertOk()
        ->assertSee('data-asah-motion="editorial-image"', false);

    foreach (['prism', 'shadow', 'fold'] as $game) {
        $this->get(route('play-lab.'.$game))
            ->assertOk()
            ->assertSee('id="success"', false)
            ->assertSee('id="hintBtn"', false)
            ->assertSee('id="nextBtn"', false);
    }

    $this->get(route('play-lab.cube'))->assertOk()->assertSee('id="overlay"', false)->assertSee('id="hintBtn"', false);

    $package = json_decode(file_get_contents(base_path('package.json')), true, 512, JSON_THROW_ON_ERROR);
    expect($package['dependencies']['gsap'])->toBe('^3.15.1');

    $source = file_get_contents(resource_path('js/asah-motion.js'));
    expect($source)->toContain('gsap.context(')->toContain('ScrollTrigger')->toContain('context.revert()');

    $discovery = file_get_contents(resource_path('js/asah-discovery.js'));
    expect($discovery)->toContain('aria-pressed')->toContain('project.hidden = !visible');

    expect(file_get_contents(resource_path('js/app.js')))->toContain('initialiseDiscovery()');
});
it('keeps visitor-facing copy aspirational and free from internal art direction', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSee('What could you do')
        ->assertSee('Nothing clicks.')
        ->assertSee('What could I learn?')
        ->assertDontSee('THE SHARPENED EDGE')
        ->assertDontSee('PRECISION × PLAY')
        ->assertDontSee('Why six facets')
        ->assertDontSee('not a product catalogue')
        ->assertDontSee('editorial model')
        ->assertDontSee("Rubik's Cube brand");

    $this->get(route('why-asah'))
        ->assertOk()
        ->assertSee('Asah means to sharpen.')
        ->assertDontSee('THE ASAH IDEA / 01');
});
it('serves Play Lab and all four games inside the regular ASAH website', function (): void {
    $this->get(route('play-lab'))
        ->assertOk()
        ->assertSee('Play makes')
        ->assertSee('as-playlab-app--hub')
        ->assertSee('as-header__brand')
        ->assertSee('as-footer')
        ->assertSee(route('play-lab.cube'))
        ->assertSee(route('play-lab.prism'))
        ->assertSee(route('play-lab.shadow'))
        ->assertSee(route('play-lab.fold'));

    foreach (['cube', 'prism', 'shadow', 'fold'] as $game) {
        $this->get(route('play-lab.'.$game))
            ->assertOk()
            ->assertSee('as-playlab-app--'.$game)
            ->assertSee('as-header__brand')
            ->assertSee('as-footer')
            ->assertSee('assets/play-lab/')
            ->assertSee(route('play-lab'))
            ->assertSee(route('courses.index'))
            ->assertSee(route('play-lab.cube'));
    }

    foreach (['cube.js', 'common.js', 'prism.js', 'shadow.js', 'fold.js', 'puzzle-math.js', 'integration.js', 'cube-scoped.css', 'lab-scoped.css'] as $asset) {
        expect(is_file(public_path('assets/play-lab/'.$asset)))->toBeTrue();
    }
});

it('keeps the Play Lab progress panel laid out as responsive puzzle cards', function (): void {
    $this->get(route('play-lab'))
        ->assertOk()
        ->assertSee('lab-progress-panel')
        ->assertSee('lab-progress-chips')
        ->assertSee('data-progress-game="cube"', false)
        ->assertSee('data-progress-game="prism"', false)
        ->assertSee('data-progress-game="shadow"', false)
        ->assertSee('data-progress-game="fold"', false);

    $css = file_get_contents(resource_path('css/asah/play-lab-pages.css'));

    expect($css)
        ->toContain('.as-playlab-app--hub .lab-progress-panel')
        ->toContain('.as-playlab-app--hub .lab-progress-chips')
        ->toContain('grid-template-columns: repeat(4, minmax(0, 1fr))')
        ->toContain('grid-template-columns: repeat(2, minmax(0, 1fr))');
});

it('redirects historical Play Lab URLs to native Laravel routes', function (): void {
    $this->get('/sharpen')->assertRedirect('/play-lab');
    $this->get('/play-lab/index.html')->assertRedirect('/play-lab');

    foreach (['cube', 'prism', 'shadow', 'fold'] as $game) {
        $this->get('/play-lab/'.$game.'/index.html')
            ->assertRedirect('/play-lab/'.$game);
    }

    $this->get('/')
        ->assertOk()
        ->assertSee('Some skills are better')
        ->assertSee('Explore all four games')
        ->assertSee(route('play-lab.cube'))
        ->assertSee(route('play-lab.prism'))
        ->assertSee(route('play-lab.shadow'))
        ->assertSee(route('play-lab.fold'));
});

it('shows a truthful empty state when no courses are published', function (): void {
    $this->get('/courses')
        ->assertOk()
        ->assertSee('Your next skill is worth exploring.')
        ->assertSee('Ask for guidance');
});

it('safely encodes category values containing apostrophes in livewire actions', function (): void {
    $category = "Leaders' AI";
    $course = $this->createCourse(['category' => $category]);

    Livewire::test(CourseCatalog::class)
        ->assertSee('Leaders\\u0027 AI', false)
        ->set('category', $category)
        ->assertViewHas('courses', fn ($courses): bool => $courses->sole()->event->getKey() === $course->getKey());
});

it('filters the course catalogue by level', function (): void {
    $beginner = $this->createCourse(['level' => 'beginner', 'category' => 'AI Foundations']);
    $beginner->update(['title' => 'Beginner Course']);

    $intermediate = $this->createCourse([
        'level' => 'intermediate',
        'category' => 'Leadership',
    ]);
    $intermediate->update(['title' => 'Intermediate Course']);

    Livewire::test(CourseCatalog::class)
        ->set('level', 'Intermediate')
        ->assertSee('Intermediate Course')
        ->assertDontSee('Beginner Course');
});

it('preserves catalogue facet counts and ordering independently of combined filters', function (): void {
    $first = $this->createCourse(['category' => 'Leadership', 'level' => 'beginner']);
    $first->update(['title' => 'A programme']);
    $second = $this->createCourse(['category' => 'Leadership', 'level' => 'advanced']);
    $second->update(['title' => 'B programme']);
    $third = $this->createCourse(['category' => 'AI Foundations', 'level' => 'beginner']);
    $third->update(['title' => 'C programme']);
    $this->createCourse(['category' => null, 'level' => null]);
    $this->createCourse(['category' => 'Private', 'level' => 'intermediate'], 'draft');

    Livewire::test(CourseCatalog::class)
        ->set('category', 'Leadership')
        ->set('level', 'Beginner')
        ->assertViewHas('totalCourses', 4)
        ->assertViewHas('categoryCounts', fn ($counts): bool => $counts == ['Leadership' => 2, 'AI Foundations' => 1, 'Other' => 1])
        ->assertViewHas('categories', fn ($categories): bool => $categories->all() === ['AI Foundations', 'Leadership'])
        ->assertViewHas('levels', fn ($levels): bool => $levels->all() === ['Advanced', 'Beginner'])
        ->assertViewHas('courses', fn ($courses): bool => $courses->sole()->event->getKey() === $first->getKey())
        ->call('clearFilters')
        ->assertViewHas('courses', fn ($courses): bool => $courses->count() === 4);
});

it('loads only the next eligible occurrence and selected ticket per catalogue card', function (): void {
    $course = $this->createCourse();
    $first = $this->createSession($course);
    $second = $this->createSession($course, ['starts_at' => now()->addDays(10), 'ends_at' => now()->addDays(10)->addHours(3)]);

    foreach ([$first, $second] as $occurrence) {
        $occurrence->ticketTypes()->update(['sort_order' => 10]);

        foreach ([
            ['sort_order' => 20, 'visibility' => 'public', 'status' => 'active'],
            ['sort_order' => 0, 'visibility' => 'hidden', 'status' => 'active'],
            ['sort_order' => 0, 'visibility' => 'public', 'status' => 'cancelled'],
        ] as $attributes) {
            \AIArmada\Ticketing\Features\TicketTypes\Models\TicketType::factory()
                ->forHost($occurrence)
                ->create(['price' => 100, ...$attributes]);
        }
    }

    Livewire::test(CourseCatalog::class)
        ->assertViewHas('courses', function ($courses) use ($first): bool {
            $event = $courses->sole()->event;
            $sessions = $event->occurrences;

            return ! array_key_exists('description', $event->getAttributes())
                && $sessions->modelKeys() === [$first->getKey()]
                && $sessions->every(fn ($session): bool => ! array_key_exists('metadata', $session->getAttributes())
                    && $session->ticketTypes->count() === 1
                    && \App\Support\OccurrenceBooking::priceCents($session) === 59000);
        })
        ->assertSee('RM 590');
});

it('loads only the display attributes and first eligible ticket for each homepage session', function (): void {
    $course = $this->createCourse();
    $first = $this->createSession($course);
    $second = $this->createSession($course, ['starts_at' => now()->addDays(10), 'ends_at' => now()->addDays(10)->addHours(3)]);

    foreach ([$first, $second] as $occurrence) {
        $occurrence->ticketTypes()->update(['sort_order' => 10]);

        foreach ([
            ['sort_order' => 20, 'visibility' => 'public', 'status' => 'active'],
            ['sort_order' => 0, 'visibility' => 'hidden', 'status' => 'active'],
            ['sort_order' => 0, 'visibility' => 'public', 'status' => 'cancelled'],
        ] as $attributes) {
            \AIArmada\Ticketing\Features\TicketTypes\Models\TicketType::factory()
                ->forHost($occurrence)
                ->create(['price' => 100, ...$attributes]);
        }
    }

    $this->get(route('home'))
        ->assertOk()
        ->assertViewHas('upcomingSessions', function ($sessions) use ($first, $second): bool {
            return $sessions->modelKeys() === [$first->getKey(), $second->getKey()]
                && $sessions->every(fn ($session): bool => ! array_key_exists('description', $session->event->getAttributes())
                    && ! array_key_exists('metadata', $session->event->getAttributes())
                    && ! array_key_exists('ends_at', $session->getAttributes())
                    && array_key_exists('status', $session->getAttributes())
                    && array_key_exists('blocking_participant_count', $session->getAttributes())
                    && $session->ticketTypes->count() === 1
                    && \App\Support\OccurrenceBooking::priceCents($session) === 59000);
        })
        ->assertSee('RM 590');
});

it('selects tickets within their sales window consistently on every storefront entry point', function (): void {
    $course = $this->createCourse();
    $session = $this->createSession($course);
    $session->ticketTypes()->update(['sort_order' => 10]);

    foreach ([
        ['sales_starts_at' => now()->addHour()],
        ['sales_ends_at' => now()->subHour()],
    ] as $window) {
        \AIArmada\Ticketing\Features\TicketTypes\Models\TicketType::factory()
            ->forHost($session)
            ->create(['price' => 100, 'sort_order' => 0, ...$window]);
    }

    expect(\App\Support\OccurrenceBooking::priceCents($session->fresh()))->toBe(59000)
        ->and(\App\Support\OccurrenceBooking::priceCents($session->fresh()->load('ticketTypes')))->toBe(59000);

    $this->get(route('home'))->assertOk()->assertSee('RM 590');
    $this->get(route('courses.show', $course->slug))->assertOk()->assertSee('RM 590');
    Livewire::test(CourseCatalog::class)->assertSee('RM 590');
    Livewire::test(Checkout::class, ['occurrence' => $session->getKey()])->assertSee('RM 590.00');

    $session->ticketTypes()->where('sort_order', 10)->update(['sales_ends_at' => now()->subMinute()]);

    $this->get(route('checkout', $session->getKey()))->assertNotFound();
    $this->get(route('home'))->assertOk()->assertViewHas('upcomingSessions', fn ($sessions): bool => $sessions->isEmpty());
    Livewire::test(CourseCatalog::class)
        ->assertViewHas('courses', fn ($courses): bool => $courses->sole()->event->occurrences->isEmpty());
});

it('fills the homepage session limit with explicitly priced tickets and skips unpriced tickets consistently', function (): void {
    $course = $this->createCourse(['price_cents' => 0]);
    $course->update(['pricing_mode' => 'free']);

    foreach (range(1, 4) as $days) {
        $occurrence = $this->createSession($course, [
            'pricing_mode' => 'free',
            'price_cents' => 0,
            'starts_at' => now()->addDays($days),
            'ends_at' => now()->addDays($days)->addHours(3),
        ]);
        $occurrence->ticketTypes()->update(['price' => null]);

        expect(\App\Support\OccurrenceBooking::ticketType($occurrence->fresh()))->toBeNull();
    }

    $sessions = collect(range(5, 8))->map(function (int $days) use ($course) {
        $occurrence = $this->createSession($course, [
            'pricing_mode' => 'free',
            'price_cents' => 0,
            'starts_at' => now()->addDays($days),
            'ends_at' => now()->addDays($days)->addHours(3),
        ]);
        $occurrence->ticketTypes()->update(['sort_order' => 10]);

        \AIArmada\Ticketing\Features\TicketTypes\Models\TicketType::factory()
            ->forHost($occurrence)
            ->create(['price' => null, 'sort_order' => 0, 'visibility' => 'public', 'status' => 'active']);

        return $occurrence;
    });

    $this->get(route('home'))
        ->assertOk()
        ->assertViewHas('upcomingSessions', fn ($result): bool => $result->modelKeys() === $sessions->map(fn ($session) => $session->getKey())->all());

    $selected = $sessions->first();

    Livewire::test(CourseCatalog::class)
        ->assertViewHas('courses', fn ($courses): bool => $courses->sole()->event->occurrences->modelKeys() === [$selected->getKey()]);

    expect(\App\Support\OccurrenceBooking::priceCents($selected->fresh()))->toBe(0)
        ->and(\App\Support\OccurrenceBooking::priceCents($selected->fresh()->load('ticketTypes')))->toBe(0);

    Livewire::test(Checkout::class, ['occurrence' => $selected->getKey()])
        ->assertSee('RM 0.00');
});

it('renders the team training page with a working enquiry form', function (): void {
    $this->get('/for-teams')
        ->assertOk()
        ->assertSee('Build an AI-capable team')
        ->assertSee('Send enquiry')
        ->assertSee('What work would you like the team to get better at?');
});

it('stores and emails a team training enquiry', function (): void {
    Mail::fake();

    $response = $this->post('/for-teams', [
        'name' => 'Aina Rahman',
        'email' => 'aina@example.com',
        'organisation' => 'Contoh Sdn Bhd',
        'team_size' => '16-40',
        'work_challenge' => 'Our reports take too long and the quality is inconsistent across the team.',
        'preferred_format' => 'in_person',
        'timing' => 'First quarter next year',
        'consent' => '1',
    ]);

    $response
        ->assertRedirectContains('/for-teams?submitted=1')
        ->assertSessionHas('enquiry_submitted');

    $enquiry = TeamEnquiry::query()->firstOrFail();

    expect($enquiry->name)->toBe('Aina Rahman')
        ->and($enquiry->email)->toBe('aina@example.com')
        ->and($enquiry->team_size)->toBe('16-40')
        ->and($enquiry->consented_at)->not->toBeNull()
        ->and($enquiry->status)->toBe('new');

    Mail::assertSent(TeamEnquiryReceived::class);
});

it('validates enquiry confirmation parameters without trusting malformed query values', function (): void {
    $enquiry = TeamEnquiry::factory()->create();
    $token = hash_hmac('sha256', (string) $enquiry->getKey(), (string) config('app.key'));

    $this->get(route('for-teams', ['submitted' => 1, 'enquiry' => $enquiry->getKey(), 'token' => $token]))
        ->assertOk()
        ->assertSee('Your enquiry has been recorded.');

    foreach ([
        ['submitted' => 1, 'enquiry' => [$enquiry->getKey()], 'token' => $token],
        ['submitted' => 1, 'enquiry' => $enquiry->getKey(), 'token' => [$token]],
        ['submitted' => [1], 'enquiry' => $enquiry->getKey(), 'token' => $token],
        ['submitted' => 1, 'enquiry' => $enquiry->getKey(), 'token' => 'invalid'],
        ['submitted' => 1, 'enquiry' => 'not-an-id', 'token' => hash_hmac('sha256', 'not-an-id', (string) config('app.key'))],
    ] as $query) {
        $this->get(route('for-teams', $query))
            ->assertOk()
            ->assertDontSee('Your enquiry has been recorded.')
            ->assertSee('Send enquiry');
    }
});

it('validates a team training enquiry before storing it', function (): void {
    $this->from('/for-teams')
        ->post('/for-teams', [
            'name' => '',
            'email' => 'not-an-email',
            'work_challenge' => 'Too short',
        ])
        ->assertRedirect('/for-teams')
        ->assertSessionHasErrors(['name', 'email', 'work_challenge', 'consent']);

    expect(TeamEnquiry::query()->count())->toBe(0);
});

it('explains how team enquiry data is handled', function (): void {
    $this->get('/privacy')
        ->assertOk()
        ->assertSee('How we handle your information.')
        ->assertSee('We do not sell personal information');
});

it('shows team enquiries in the admin panel', function (): void {
    TeamEnquiry::factory()->create(['name' => 'Aina Rahman']);

    $this->actingAs(User::factory()->admin()->create())
        ->get('/admin/team-enquiries')
        ->assertOk()
        ->assertSee('Aina Rahman');
});

it('restricts the admin panel to administrator accounts', function (): void {
    $this->get('/admin')
        ->assertRedirect('/admin/login');

    $this->actingAs(User::factory()->create())
        ->get('/admin')
        ->assertForbidden();

    $this->actingAs(User::factory()->admin()->create())
        ->get('/admin')
        ->assertOk();
});

it('does not allow the administrator role to be mass assigned', function (): void {
    $user = User::factory()->create();

    expect(fn (): User => $user->fill(['is_admin' => true]))
        ->toThrow(MassAssignmentException::class);
});

it('renders a course detail page with its upcoming sessions', function (): void {
    $event = Event::factory()->create([
        'title' => 'AI untuk team',
        'slug' => 'ai-untuk-team',
        'summary' => 'Team course.',
        'description' => 'Desc.',
        'type' => 'course',
        'status' => 'published',
        'visibility' => 'public',
        'pricing_mode' => 'paid',
        'registration_mode' => 'required',
        'metadata' => ['price_cents' => 59000],
    ]);
    $session = $this->createSession($event);

    $this->get('/courses/ai-untuk-team')
        ->assertOk()
        ->assertSee('AI untuk team')
        ->assertSee('Online')
        ->assertSee(route('checkout', $session->getKey()))
        ->assertDontSee('Confirm Your Place');
});

it('loads only display fields and the selected ticket for every public course session', function (): void {
    $course = $this->createCourse();
    $first = $this->createSession($course);
    $second = $this->createSession($course, ['starts_at' => now()->addDays(10), 'ends_at' => now()->addDays(10)->addHours(3)]);
    $past = $this->createSession($course, ['starts_at' => now()->subDays(2), 'ends_at' => now()->subDays(2)->addHours(3)]);
    $withoutTicket = $this->createSession($course, ['starts_at' => now()->addDays(12), 'ends_at' => now()->addDays(12)->addHours(3)]);
    $withoutTicket->ticketTypes()->update(['visibility' => 'hidden']);
    $expiredTicket = $this->createSession($course, ['starts_at' => now()->addDays(13), 'ends_at' => now()->addDays(13)->addHours(3)]);
    $expiredTicket->ticketTypes()->update(['sales_ends_at' => now()->subHour()]);

    foreach ([$first, $second] as $occurrence) {
        $occurrence->ticketTypes()->update(['sort_order' => 10]);

        foreach ([
            ['sort_order' => 20, 'visibility' => 'public', 'status' => 'active'],
            ['sort_order' => 0, 'visibility' => 'hidden', 'status' => 'active'],
            ['sort_order' => 0, 'visibility' => 'public', 'status' => 'cancelled'],
        ] as $attributes) {
            \AIArmada\Ticketing\Features\TicketTypes\Models\TicketType::factory()
                ->forHost($occurrence)
                ->create(['price' => 100, ...$attributes]);
        }
    }

    Livewire::test(\App\Livewire\CourseShow::class, ['slug' => $course->slug])
        ->assertViewHas('course', fn ($presenter): bool => ! array_key_exists('type', $presenter->event->getAttributes())
            && $presenter->description() === $course->description
            && $presenter->event->occurrences->modelKeys() === [$first->getKey(), $second->getKey()])
        ->assertViewHas('sessions', function ($sessions) use ($first, $second): bool {
            return $sessions->modelKeys() === [$first->getKey(), $second->getKey()]
                && $sessions->every(fn ($session): bool => ! array_key_exists('ends_at', $session->getAttributes())
                    && array_key_exists('status', $session->getAttributes())
                    && array_key_exists('blocking_participant_count', $session->getAttributes())
                    && $session->ticketTypes->count() === 1
                    && \App\Support\OccurrenceBooking::priceCents($session) === 59000);
        })
        ->assertSee('RM 590')
        ->assertDontSee(route('checkout', $past->getKey()))
        ->assertDontSee(route('checkout', $withoutTicket->getKey()))
        ->assertDontSee(route('checkout', $expiredTicket->getKey()));
});

it('encodes structured data safely without losing its original content', function (): void {
    $title = 'Example </script><script>window.asahInjected = true</script>';
    $course = $this->createCourse();
    $course->update(['title' => $title, 'slug' => 'ai-data-masterclass']);
    $this->createSession($course);

    $story = TrainingEvent::factory()->create(['title' => $title, 'is_published' => true]);

    foreach ([
        route('courses.show', $course->slug),
        route('courses.letter', $course->slug),
        route('past-trainings.show', $story),
    ] as $url) {
        $response = $this->get($url)->assertOk()->assertDontSee($title, false);
        preg_match_all('~<script type="application/ld\\+json">\\s*(.*?)\\s*</script>~s', $response->getContent(), $matches);

        $records = collect($matches[1])->map(fn (string $json): array => json_decode($json, true, flags: JSON_THROW_ON_ERROR));

        expect($records->contains(fn (array $record): bool => ($record['headline'] ?? $record['name'] ?? null) === $title))->toBeTrue();
    }
});

it('presents the Data to Decisions with AI curriculum', function (): void {
    $event = Event::factory()->create([
        'title' => 'Data to Decisions with AI',
        'slug' => 'ai-data-masterclass',
        'summary' => 'Masterclass.',
        'description' => 'Desc.',
        'type' => 'course',
        'status' => 'published',
        'visibility' => 'public',
        'pricing_mode' => 'paid',
        'registration_mode' => 'required',
        'metadata' => [
            'duration_hours' => 8,
            'price_cents' => 99700,
            'modules' => [
                ['title' => 'Building Trusted, AI-Ready Data', 'description' => 'Clean and verify data.'],
                ['title' => 'Connect, Automate, Verify & Act', 'description' => 'Turn insight into accountable action.'],
            ],
            'outcomes' => ['Move from messy data to evidence and decisions'],
        ],
    ]);
    $this->createSession($event);

    $this->get(route('courses.show', 'ai-data-masterclass'))
        ->assertOk()
        ->assertSee('Data to Decisions with AI')
        ->assertSee('1 day')
        ->assertSee('RM 997')
        ->assertSee('Building Trusted, AI-Ready Data')
        ->assertSee('Move from messy data to evidence and decisions');
});

it('presents the masterclass letter as a single-column sales page', function (): void {
    $event = Event::factory()->create([
        'title' => 'Data to Decisions with AI',
        'slug' => 'ai-data-masterclass',
        'summary' => 'Masterclass.',
        'description' => 'Desc.',
        'type' => 'course',
        'status' => 'published',
        'visibility' => 'public',
        'pricing_mode' => 'paid',
        'registration_mode' => 'required',
        'metadata' => [
            'duration_hours' => 8,
            'price_cents' => 99700,
            'modules' => [
                ['title' => 'Building Trusted, AI-Ready Data', 'description' => 'Clean and verify data.'],
            ],
            'outcomes' => ['Move from messy data to evidence and decisions'],
        ],
    ]);
    $this->createSession($event);

    \Illuminate\Support\Facades\DB::enableQueryLog();
    \Illuminate\Support\Facades\DB::flushQueryLog();

    $this->get(route('courses.letter', 'ai-data-masterclass'))
        ->assertOk()
        ->assertSee('You already have the data.')
        ->assertSee('You have plenty of data.')
        ->assertSee('practical module. One useful day.')
        ->assertSee('Good questions.')
        ->assertSee('RM 997')
        ->assertSee('Save My Seat');

    $queries = \Illuminate\Support\Facades\DB::getQueryLog();
    \Illuminate\Support\Facades\DB::disableQueryLog();

    expect(collect($queries)->filter(fn (array $query): bool => str_contains($query['query'], 'from "'.$event->getTable().'"') && str_contains($query['query'], 'order by "title"')))->toBeEmpty();
});

it('only serves the letter page for the data masterclass', function (): void {
    Event::factory()->create([
        'title' => 'AI Awakening',
        'slug' => 'ai-awakening',
        'type' => 'course',
        'status' => 'published',
        'visibility' => 'public',
        'pricing_mode' => 'paid',
        'registration_mode' => 'required',
    ]);

    $this->get(route('courses.letter', 'ai-awakening'))->assertNotFound();
});

it('presents AI Awakening as a practical seven-key course', function (): void {
    Event::factory()->create([
        'title' => 'AI Awakening',
        'slug' => 'ai-awakening',
        'summary' => 'Think clearer, create faster and lead further with AI.',
        'description' => 'Desc.',
        'type' => 'course',
        'status' => 'published',
        'visibility' => 'public',
        'pricing_mode' => 'paid',
        'registration_mode' => 'required',
        'metadata' => [
            'duration_hours' => 4,
            'price_cents' => 9700,
            'modules' => [
                ['title' => 'Model', 'description' => 'Choose the right AI model for the job.'],
                ['title' => 'Leverage', 'description' => 'Multiply your impact.'],
            ],
            'gallery' => [
                ['path' => '/images/courses/ai-awakening/navigation-map.webp', 'alt' => 'Navigation map', 'caption' => 'Seven keys.'],
            ],
        ],
    ]);

    $this->get(route('courses.show', 'ai-awakening'))
        ->assertOk()
        ->assertSee('AI Awakening')
        ->assertSee('Think clearer, create faster and lead further with AI.')
        ->assertSee('Model')
        ->assertSee('Choose the right AI model for the job.')
        ->assertSee('Leverage')
        ->assertSee('Register your interest');
});

it('presents AI Brand Makeover 101 with its local visual playbook', function (): void {
    Event::factory()->create([
        'title' => 'AI Brand Makeover 101',
        'slug' => 'ai-brand-makeover-101',
        'summary' => 'Brand course.',
        'description' => 'Desc.',
        'type' => 'course',
        'status' => 'published',
        'visibility' => 'public',
        'pricing_mode' => 'paid',
        'registration_mode' => 'required',
        'metadata' => [
            'duration_hours' => 8,
            'price_cents' => 99700,
            'modules' => [
                ['title' => 'AI Brand Scan', 'description' => 'Find the gaps.'],
                ['title' => 'Brand-to-Growth', 'description' => 'Connect the brand to a goal.'],
            ],
            'gallery' => [
                ['path' => '/images/courses/ai-brand-makeover/1.webp', 'alt' => 'Brand makeover visual 1', 'caption' => 'Bring your brand in.'],
                ['path' => '/images/courses/ai-brand-makeover/37.webp', 'alt' => 'Brand makeover visual 37', 'caption' => 'Begin the makeover.'],
            ],
        ],
    ]);

    $this->get(route('courses.show', 'ai-brand-makeover-101'))
        ->assertOk()
        ->assertSee('AI Brand Makeover 101')
        ->assertSee('Brand course.')
        ->assertSee('AI Brand Scan')
        ->assertSee('Find the gaps.')
        ->assertSee('Brand-to-Growth');
});

it('loads only the selected checkout ticket and queries display capacity once', function (): void {
    $event = $this->createCourse();
    $session = $this->createSession($event, ['capacity' => 5]);
    $session->ticketTypes()->update(['sort_order' => 10]);

    \AIArmada\Ticketing\Features\TicketTypes\Models\TicketType::factory()
        ->forHost($session)
        ->create(['price' => 100, 'sort_order' => 20, 'visibility' => 'public', 'status' => 'active']);

    $this->createRegistration($event, $session, ['status' => 'confirmed', 'total_participants' => 2]);

    \Illuminate\Support\Facades\DB::flushQueryLog();
    \Illuminate\Support\Facades\DB::enableQueryLog();

    try {
        Livewire::test(Checkout::class, ['occurrence' => $session->getKey()])
            ->assertViewHas('session', fn ($loaded): bool => $loaded->ticketTypes->count() === 1
                && ! array_key_exists('description', $loaded->event->getAttributes())
                && \App\Support\OccurrenceBooking::priceCents($loaded) === 59000)
            ->assertSee('3 places still available.');

        $capacityQueries = collect(\Illuminate\Support\Facades\DB::getQueryLog())
            ->filter(fn (array $query): bool => str_contains(strtolower($query['query']), 'sum(')
                && str_contains($query['query'], 'total_participants'));

        expect($capacityQueries)->toHaveCount(1);
    } finally {
        \Illuminate\Support\Facades\DB::disableQueryLog();
        \Illuminate\Support\Facades\DB::flushQueryLog();
    }
});

it('rejects a checkout that exceeds the remaining capacity', function (): void {
    $event = $this->createCourse();
    $session = $this->createSession($event, ['capacity' => 3]);

    $registration = $this->createRegistration($event, $session, [
        'status' => 'confirmed',
        'total_participants' => 2,
    ]);

    Livewire::test(Checkout::class, ['occurrence' => $session->getKey()])
        ->set('name', 'Aina Rahman')
        ->set('email', 'aina@example.com')
        ->set('phone', '+60123456789')
        ->set('pax', 2)
        ->call('submit')
        ->assertHasErrors(['pax']);

    expect(EventRegistration::query()->count())->toBe(1);
});

it('bounds checkout participant allocation by the ticket and commerce cart limits', function (): void {
    config(['ticketing.cart.max_participants' => 4]);
    $session = $this->createSession($this->createCourse(), ['capacity' => 10]);
    $session->ticketTypes()->update(['max_quantity' => 3]);

    Livewire::test(Checkout::class, ['occurrence' => $session->getKey()])
        ->assertSee('Maximum 3 participants per booking.')
        ->set('name', 'Aina Rahman')
        ->set('email', 'aina@example.com')
        ->set('phone', '+60123456789')
        ->set('pax', 4)
        ->call('submit')
        ->assertHasErrors(['pax' => 'max']);

    $session->ticketTypes()->update(['max_quantity' => 8]);

    Livewire::test(Checkout::class, ['occurrence' => $session->getKey()])
        ->assertSee('Maximum 4 participants per booking.')
        ->set('name', 'Aina Rahman')
        ->set('email', 'aina@example.com')
        ->set('phone', '+60123456789')
        ->set('pax', 5)
        ->call('submit')
        ->assertHasErrors(['pax' => 'max']);

    expect(Order::query()->count())->toBe(0)
        ->and(CheckoutSession::query()->count())->toBe(0);
});

it('does not offer unavailable sessions as bookable in storefront links or structured data', function (): void {
    $course = $this->createCourse();
    $course->update(['slug' => 'ai-data-masterclass']);
    $session = $this->createSession($course, ['capacity' => 5]);
    $session->ticketTypes()->update(['min_quantity' => 3]);
    $this->createRegistration($course, $session, ['status' => 'confirmed', 'total_participants' => 3]);

    $url = route('checkout', $session->getKey());

    $this->get(route('home'))->assertOk()
        ->assertSee('Unavailable')
        ->assertDontSee('href="'.$url.'"', false);

    $this->get(route('courses.show', $course->slug))->assertOk()
        ->assertSee('https://schema.org/SoldOut', false)
        ->assertSee('Unavailable')
        ->assertDontSee('href="'.$url.'"', false);

    $this->get(route('courses.letter', $course->slug))->assertOk()
        ->assertSee('https://schema.org/SoldOut', false)
        ->assertSee('Ask about the next session')
        ->assertDontSee('href="'.$url.'"', false);

    $this->get($url)->assertNotFound();
});

it('respects ticket inventory independently of event capacity on storefront and checkout', function (): void {
    $course = $this->createCourse();
    $course->update(['slug' => 'ai-data-masterclass']);
    $session = $this->createSession($course, ['capacity' => 5]);
    $ticket = $session->ticketTypes()->firstOrFail();
    $inventory = app(\AIArmada\Inventory\Features\Stock\Services\InventoryService::class);
    $inventory->shipFromDefault($ticket, 3, reason: 'test-sold');
    $url = route('checkout', $session->getKey());

    Livewire::test(Checkout::class, ['occurrence' => $session->getKey()])
        ->assertSee('2 places still available.')
        ->assertViewHas('session', fn ($loaded): bool => (int) $loaded->ticketTypes->first()->available_inventory_quantity === 2)
        ->set('name', 'Aina Rahman')
        ->set('email', 'aina@example.com')
        ->set('phone', '+60123456789')
        ->set('pax', 3)
        ->call('submit')
        ->assertHasErrors(['pax' => 'max']);

    $inventory->shipFromDefault($ticket, 2, reason: 'test-sold');

    $this->get(route('home'))->assertOk()->assertSee('0 places left')->assertDontSee('href="'.$url.'"', false);
    $this->get(route('courses.show', $course->slug))->assertOk()->assertSee('https://schema.org/SoldOut', false)->assertDontSee('href="'.$url.'"', false);
    $this->get(route('courses.letter', $course->slug))->assertOk()->assertSee('https://schema.org/SoldOut', false)->assertDontSee('href="'.$url.'"', false);
    $this->get($url)->assertNotFound();

    expect(Order::query()->count())->toBe(0);
});

it('honours the minimum ticket quantity and explains free registration', function (): void {
    $session = $this->createSession($this->createCourse(['price_cents' => 0]), [
        'capacity' => 5,
        'pricing_mode' => 'free',
        'price_cents' => 0,
    ]);
    $session->ticketTypes()->update(['min_quantity' => 3]);

    Livewire::test(Checkout::class, ['occurrence' => $session->getKey()])
        ->assertSet('pax', 3)
        ->assertSee('Minimum 3 participants per booking.')
        ->assertSee('This session is free; no payment is required.')
        ->assertDontSee('Pay and confirm your place')
        ->set('name', 'Aina Rahman')
        ->set('email', 'aina@example.com')
        ->set('phone', '+60123456789')
        ->set('pax', 2)
        ->call('submit')
        ->assertHasErrors(['pax' => 'min']);

    expect(CheckoutSession::query()->count())->toBe(0)
        ->and(Order::query()->count())->toBe(0);

    $this->createRegistration($session->event, $session, ['status' => 'confirmed', 'total_participants' => 3]);

    $this->get(route('checkout', $session->getKey()))->assertNotFound();
});

it('validates checkout participant details before starting payment', function (): void {
    RateLimiter::clear('checkout-submit|127.0.0.1');

    $event = $this->createCourse();
    $session = $this->createSession($event);

    Livewire::test(Checkout::class, ['occurrence' => $session->getKey()])
        ->set('name', 'Aina Rahman')
        ->set('email', 'not-an-email')
        ->set('phone', '+60123456789')
        ->set('pax', 0)
        ->call('submit')
        ->assertHasErrors(['pax', 'email']);
});

it('rejects a concurrent checkout submission for the same session', function (): void {
    $event = $this->createCourse();
    $session = $this->createSession($event);
    $lock = Cache::lock('checkout-submit:'.hash('sha256', '127.0.0.1|'.$session->getKey()), 60);

    expect($lock->get())->toBeTrue();

    try {
        Livewire::test(Checkout::class, ['occurrence' => $session->getKey()])
            ->set('name', 'Aina Rahman')
            ->set('email', 'aina@example.com')
            ->set('phone', '+60123456789')
            ->call('submit')
            ->assertHasErrors(['payment']);
    } finally {
        $lock->release();
    }
});

it('completes a checkout into an order and registrations', function (): void {
    $event = $this->createCourse(['price_cents' => 0]);
    $session = $this->createSession($event, [
        'capacity' => 10,
        'pricing_mode' => 'free',
        'price_cents' => 0,
    ]);

    $response = Livewire::test(Checkout::class, ['occurrence' => $session->getKey()])
        ->set('name', 'Aina Rahman')
        ->set('email', 'aina@example.com')
        ->set('phone', '+60123456789')
        ->set('pax', 2)
        ->set('notes', 'Please provide step-free access.')
        ->call('submit');

    $response
        ->assertHasNoErrors()
        ->assertRedirectContains('/confirmation/');

    $order = Order::query()->latest('created_at')->first();

    expect($order)->not->toBeNull()
        ->and(EventRegistration::query()
            ->where('external_order_id', $order?->getKey())
            ->where('external_order_type', Order::class)
            ->count())->toBe(2);

    $participants = EventRegistration::query()
        ->where('external_order_id', $order->getKey())
        ->with('participants')
        ->get()
        ->flatMap(fn (EventRegistration $registration) => $registration->participants)
        ->keyBy('name');

    expect($participants->get('Aina Rahman')->notes)->toBe('Please provide step-free access.')
        ->and($participants->get('Attendee 2')->notes)->toBeNull();
});

it('sends a paid checkout to the CHIP hosted payment page', function (): void {
    expect(config('chip.environment'))->toBe('sandbox')
        ->and(config('chip.collect.api_key'))->toBe('test-api-key')
        ->and(config('chip.collect.brand_id'))->toBe('00000000-0000-4000-8000-000000000001');

    Http::preventStrayRequests();

    $purchaseId = (string) Str::uuid();
    $redirectUrl = 'https://gate.chip-in.asia/p/'.$purchaseId.'/invoice/';

    Http::fake([
        'https://gate.chip-in.asia/api/v1/purchases/' => Http::response(
            WebhookFactory::make()
                ->created()
                ->with([
                    'id' => $purchaseId,
                    'checkout_url' => $redirectUrl,
                ])
                ->toArray(),
            201,
        ),
    ]);

    $event = $this->createCourse();
    $session = $this->createSession($event);

    Livewire::test(Checkout::class, ['occurrence' => $session->getKey()])
        ->set('name', 'Aina Rahman')
        ->set('email', 'aina@example.com')
        ->set('phone', '+60123456789')
        ->set('pax', 1)
        ->call('submit')
        ->assertHasNoErrors()
        ->assertRedirect($redirectUrl);

    expect(session('checkout_confirmation_session_id'))->toBeString()
        ->and(Order::query()->count())->toBe(0)
        ->and(EventRegistration::query()->count())->toBe(0);
});

it('shows a safe error when CHIP rejects a checkout', function (): void {
    Http::preventStrayRequests();

    Http::fake([
        'https://gate.chip-in.asia/api/v1/purchases/' => Http::response([
            'message' => 'CHIP test failure',
        ], 422),
    ]);

    $event = $this->createCourse();
    $session = $this->createSession($event);

    Livewire::test(Checkout::class, ['occurrence' => $session->getKey()])
        ->set('name', 'Aina Rahman')
        ->set('email', 'aina@example.com')
        ->set('phone', '+60123456789')
        ->set('pax', 1)
        ->call('submit')
        ->assertHasErrors(['payment']);

    expect(Order::query()->count())->toBe(0)
        ->and(EventRegistration::query()->count())->toBe(0);
});

it('fulfills a hosted checkout once when CHIP sends a paid webhook', function (): void {
    Http::preventStrayRequests();

    config([
        'chip.webhooks.verify_signature' => false,
    ]);

    $purchaseId = (string) Str::uuid();
    $redirectUrl = 'https://gate.chip-in.asia/p/'.$purchaseId.'/invoice/';

    Http::fake([
        'https://gate.chip-in.asia/api/v1/purchases/' => Http::response(
            WebhookFactory::make()
                ->created()
                ->with([
                    'id' => $purchaseId,
                    'checkout_url' => $redirectUrl,
                ])
                ->toArray(),
            201,
        ),
    ]);

    $event = $this->createCourse();
    $session = $this->createSession($event);

    Livewire::test(Checkout::class, ['occurrence' => $session->getKey()])
        ->set('name', 'Aina Rahman')
        ->set('email', 'aina@example.com')
        ->set('phone', '+60123456789')
        ->set('pax', 1)
        ->call('submit')
        ->assertRedirect($redirectUrl);

    $checkoutSessionId = session('checkout_confirmation_session_id');
    $payload = WebhookFactory::make()
        ->paid()
        ->amount(59000)
        ->with([
            'id' => $purchaseId,
            'reference' => $checkoutSessionId,
            'updated_on' => 1725600000,
        ])
        ->toArray();

    $this->postJson('/chip/webhooks', $payload)
        ->assertOk()
        ->assertJson(['status' => 'accepted']);

    $checkoutSession = CheckoutSession::query()->findOrFail($checkoutSessionId);

    expect($checkoutSession->status->name())->toBe('completed')
        ->and(Order::query()->count())->toBe(1)
        ->and(EventRegistration::query()->count())->toBe(1);

    $this->postJson('/chip/webhooks', $payload)
        ->assertOk()
        ->assertJson(['status' => 'accepted']);

    expect(Order::query()->count())->toBe(1)
        ->and(EventRegistration::query()->count())->toBe(1);
});

it('marks a hosted checkout failed when CHIP sends a payment failure webhook', function (): void {
    Http::preventStrayRequests();

    config([
        'chip.webhooks.verify_signature' => false,
    ]);

    $purchaseId = (string) Str::uuid();
    $redirectUrl = 'https://gate.chip-in.asia/p/'.$purchaseId.'/invoice/';

    Http::fake([
        'https://gate.chip-in.asia/api/v1/purchases/' => Http::response(
            WebhookFactory::make()
                ->created()
                ->with([
                    'id' => $purchaseId,
                    'checkout_url' => $redirectUrl,
                ])
                ->toArray(),
            201,
        ),
    ]);

    $event = $this->createCourse();
    $session = $this->createSession($event);

    Livewire::test(Checkout::class, ['occurrence' => $session->getKey()])
        ->set('name', 'Aina Rahman')
        ->set('email', 'aina@example.com')
        ->set('phone', '+60123456789')
        ->set('pax', 1)
        ->call('submit')
        ->assertRedirect($redirectUrl);

    $checkoutSessionId = session('checkout_confirmation_session_id');
    $payload = WebhookFactory::make()
        ->failed()
        ->with([
            'id' => $purchaseId,
            'reference' => $checkoutSessionId,
            'updated_on' => 1725600001,
        ])
        ->toArray();

    $this->postJson('/chip/webhooks', $payload)
        ->assertOk()
        ->assertJson(['status' => 'accepted']);

    $checkoutSession = CheckoutSession::query()->findOrFail($checkoutSessionId);

    expect($checkoutSession->status->name())->toBe('payment_failed')
        ->and(Order::query()->count())->toBe(0)
        ->and(EventRegistration::query()->count())->toBe(0);
});

it('confirms registrations when a paid order completes', function (): void {
    $event = $this->createCourse();
    $session = $this->createSession($event, ['capacity' => 10]);

    $order = Order::create([
        'order_number' => 'ORD-TEST-001',
        'currency' => 'MYR',
        'grand_total' => 118000,
    ]);

    $registration = $this->createRegistration($event, $session, [
        'status' => 'pending',
        'total_participants' => 2,
        'external_order_id' => $order->getKey(),
        'external_order_type' => Order::class,
    ]);

    OrderFulfillmentRequired::dispatch($order, 'txn-test', 'chip');

    expect($registration->fresh()->status::name())->toBe('confirmed');
});

it('renders a confirmation page for a paid order', function (): void {
    $event = Event::factory()->create([
        'title' => 'AI untuk organisasi',
        'slug' => 'ai-untuk-organisasi-'.Str::random(6),
        'summary' => 'Org course.',
        'description' => 'Desc.',
        'type' => 'course',
        'status' => 'published',
        'visibility' => 'public',
        'pricing_mode' => 'paid',
        'registration_mode' => 'required',
        'metadata' => ['price_cents' => 59000],
    ]);
    $session = $this->createSession($event);

    $order = Order::create(['order_number' => 'ORD-TEST-002', 'currency' => 'MYR']);

    $registration = $this->createRegistration($event, $session, [
        'status' => 'confirmed',
        'external_order_id' => $order->getKey(),
        'external_order_type' => Order::class,
    ]);
    $registration->participants()->create(['name' => 'Aina Rahman', 'is_primary' => true]);

    $this->get('/confirmation/'.$order->getKey())
        ->assertForbidden();

    $this->get(URL::temporarySignedRoute(
        'checkout.confirmation',
        now()->subMinute(),
        ['order' => $order->getKey()],
    ))
        ->assertForbidden();

    $this->get(URL::temporarySignedRoute(
        'checkout.confirmation',
        now()->addMinutes(10),
        ['order' => (string) Str::uuid()],
    ))
        ->assertNotFound();

    $this->get(URL::temporarySignedRoute(
        'checkout.confirmation',
        now()->addMinutes(10),
        ['order' => $order->getKey()],
    ))
        ->assertOk()
        ->assertSee($registration->fresh()->registration_no)
        ->assertSee('AI untuk organisasi')
        ->assertSee('Aina Rahman')
        ->assertViewHas('registrations', function ($registrations) use ($registration): bool {
            $record = $registrations->sole();

            return $record->getKey() === $registration->getKey()
                && ! array_key_exists('metadata', $record->getAttributes())
                && ! array_key_exists('capacity', $record->occurrence->getAttributes())
                && ! array_key_exists('description', $record->occurrence->event->getAttributes())
                && ! array_key_exists('notes', $record->participants->sole()->getAttributes());
        });
});

it('throttles repeated checkout page requests', function (): void {
    RateLimiter::clear('checkout|127.0.0.1');

    $session = $this->createSession($this->createCourse());

    foreach (range(1, 10) as $attempt) {
        $this->get(route('checkout', $session->getKey()))->assertOk();
    }

    $this->get(route('checkout', $session->getKey()))->assertTooManyRequests();
});

it('rejects a CHIP webhook with an invalid signature', function (): void {
    config([
        'chip.webhooks.verify_signature' => true,
        'chip.webhooks.collect.webhook_keys' => [],
    ]);

    $this->postJson('/chip/webhooks', WebhookFactory::make()->paid()->toArray(), [
        'X-Signature' => 'invalid-signature',
    ])->assertUnauthorized();
});

it('rejects malformed order and media identifiers before querying their tables', function (): void {
    $event = TrainingEvent::factory()->create(['is_published' => true]);

    $urls = [
        URL::temporarySignedRoute('checkout.confirmation', now()->addMinutes(10), ['order' => 'invalid-uuid']),
        route('checkout.confirmation.session', ['order' => 'invalid-uuid']),
        route('past-trainings.media', [$event, 'invalid-uuid']),
    ];

    $tables = [(new Order)->getTable(), (new CheckoutSession)->getTable(), (new TrainingEventMedia)->getTable(), $event->getTable()];

    \Illuminate\Support\Facades\DB::flushQueryLog();
    \Illuminate\Support\Facades\DB::enableQueryLog();

    try {
        foreach ($urls as $url) {
            $this->get($url)->assertNotFound();
        }

        $queries = collect(\Illuminate\Support\Facades\DB::getQueryLog())->pluck('query');

        foreach ($tables as $table) {
            expect($queries->contains(fn (string $query): bool => str_contains($query, '"'.$table.'"')))->toBeFalse();
        }
    } finally {
        \Illuminate\Support\Facades\DB::disableQueryLog();
        \Illuminate\Support\Facades\DB::flushQueryLog();
    }
});

it('requires a matching checkout session for the hosted confirmation callback', function (): void {
    $event = $this->createCourse();
    $occurrence = $this->createSession($event);
    $order = Order::create([
        'order_number' => 'ORD-TEST-003',
        'currency' => 'MYR',
    ]);

    $this->createRegistration($event, $occurrence, [
        'status' => 'confirmed',
        'external_order_id' => $order->getKey(),
        'external_order_type' => Order::class,
    ]);

    $checkoutSession = CheckoutSession::create([
        'cart_id' => 'cart-test',
    ]);
    CheckoutSessionStore::persist($checkoutSession, ['order_id' => $order->getKey()]);

    $this->get('/confirmation-session/'.$order->getKey())
        ->assertNotFound();

    $this->withSession(['checkout_confirmation_session_id' => (string) Str::uuid()])
        ->get('/confirmation-session/'.$order->getKey())
        ->assertNotFound();

    $this->withSession(['checkout_confirmation_session_id' => $checkoutSession->getKey()])
        ->get('/confirmation-session/'.$order->getKey())
        ->assertOk()
        ->assertSessionMissing('checkout_confirmation_session_id');
});

it('keeps a pending hosted confirmation available without claiming success', function (): void {
    $event = $this->createCourse();
    $occurrence = $this->createSession($event);
    $order = Order::create(['order_number' => 'ORD-TEST-PENDING', 'currency' => 'MYR']);
    $registration = $this->createRegistration($event, $occurrence, [
        'status' => 'pending',
        'external_order_id' => $order->getKey(),
        'external_order_type' => Order::class,
    ]);

    $checkoutSession = CheckoutSession::create(['cart_id' => 'cart-pending']);
    CheckoutSessionStore::persist($checkoutSession, ['order_id' => $order->getKey()]);

    $url = route('checkout.confirmation.session', $order->getKey());

    $response = $this->withSession(['checkout_confirmation_session_id' => $checkoutSession->getKey()])
        ->get($url)
        ->assertOk()
        ->assertSee('Your registration is pending.')
        ->assertDontSee('Your place in this AI session is confirmed.')
        ->assertSessionHas('checkout_confirmation_session_id', $checkoutSession->getKey())
        ->assertHeader('Referrer-Policy', 'no-referrer')
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow');

    expect($response->headers->get('Cache-Control'))->toContain('private', 'no-store');

    $registration->transitionStatus('confirmed');

    $this->get($url)
        ->assertOk()
        ->assertSee('Your place in this AI session is confirmed.')
        ->assertSessionMissing('checkout_confirmation_session_id');
});

it('preserves standard ticket configuration and stock when course price or occurrence capacity changes', function (): void {
    $event = $this->createCourse();
    $session = $this->createSession($event, ['capacity' => 10]);
    $standard = $session->ticketTypes()->where('code', $session->getKey())->firstOrFail();
    $standard->update([
        'min_quantity' => 2,
        'max_quantity' => 4,
        'sales_starts_at' => now()->subDay(),
        'sales_ends_at' => now()->addDay(),
        'sort_order' => 5,
        'metadata' => ['custom' => true],
    ]);
    $custom = \AIArmada\Ticketing\Features\TicketTypes\Models\TicketType::factory()
        ->forHost($session)
        ->create(['price' => 12300, 'status' => 'active']);
    $inventory = app(\AIArmada\Inventory\Features\Stock\Services\InventoryService::class);
    $inventory->shipFromDefault($standard, 3, reason: 'test-sold');

    $event->update(['metadata' => array_merge($event->metadata, ['price_cents' => 77700])]);

    $fresh = $standard->fresh();
    expect($fresh->price)->toBe(77700)
        ->and($fresh->min_quantity)->toBe(2)
        ->and($fresh->max_quantity)->toBe(4)
        ->and($fresh->sort_order)->toBe(5)
        ->and($fresh->metadata)->toBe(['custom' => true])
        ->and($fresh->sales_ends_at->getTimestamp())->toBe($standard->sales_ends_at->getTimestamp())
        ->and($inventory->getTotalOnHand($fresh))->toBe(7)
        ->and($custom->fresh()->price)->toBe(12300);

    $session->update(['capacity' => 12]);
    expect($inventory->getTotalOnHand($standard->fresh()))->toBe(9)
        ->and($standard->fresh()->max_quantity)->toBe(4);

    $event->update(['metadata' => array_diff_key($event->metadata, ['price_cents' => true])]);
    expect($standard->fresh()->status)->toBe('cancelled')
        ->and($standard->fresh()->price)->toBe(77700)
        ->and($custom->fresh()->status)->toBe('active');

    $session->update(['capacity' => 13]);
    expect($inventory->getTotalOnHand($standard->fresh()))->toBe(10);

    $session->update(['title' => 'Renamed session']);
    expect($standard->fresh()->status)->toBe('cancelled');

    $event->update(['metadata' => array_merge($event->metadata, ['price_cents' => 88800])]);
    expect($standard->fresh()->status)->toBe('active')
        ->and($standard->fresh()->price)->toBe(88800)
        ->and($inventory->getTotalOnHand($standard->fresh()))->toBe(10);
});

it('keeps existing tickets synchronized during a postponement without creating draft tickets', function (): void {
    $event = $this->createCourse();
    $session = $this->createSession($event, ['capacity' => 10]);
    $ticket = $session->ticketTypes()->where('code', $session->getKey())->firstOrFail();
    $draft = \AIArmada\Events\Features\Catalog\Models\EventOccurrence::factory()
        ->for($event)
        ->create(['status' => 'draft', 'capacity' => 8, 'pricing_mode' => 'paid']);
    $inventory = app(\AIArmada\Inventory\Features\Stock\Services\InventoryService::class);
    $inventory->shipFromDefault($ticket, 3, reason: 'test-sold');

    $draft->load('event');

    $session->update(['status' => 'postponed']);
    $session->update(['capacity' => 8]);
    $event->update(['metadata' => array_merge($event->metadata, ['price_cents' => 77700])]);

    expect($ticket->fresh()->price)->toBe(77700)
        ->and($ticket->fresh()->max_quantity)->toBe(8)
        ->and($inventory->getTotalOnHand($ticket))->toBe(5)
        ->and($draft->ticketTypes()->exists())->toBeFalse();

    $session->update(['status' => 'scheduled']);
    $draft->update(['status' => 'scheduled']);

    expect($ticket->fresh()->price)->toBe(77700)
        ->and($inventory->getTotalOnHand($ticket))->toBe(5)
        ->and($draft->ticketTypes()->firstOrFail()->price)->toBe(77700);
});

it('displays exact ticket prices including sen consistently across public booking pages', function (): void {
    $event = $this->createCourse(['price_cents' => 59050]);
    $session = $this->createSession($event);

    expect(\App\Support\OccurrenceBooking::priceLabel($session))->toBe('RM 590.50')
        ->and(\App\Support\OccurrenceBooking::formatPrice(59000))->toBe('RM 590')
        ->and(\App\Support\OccurrenceBooking::formatPrice(0))->toBe('RM 0')
        ->and(\App\Support\OccurrenceBooking::formatPrice(null))->toBe('Price to be announced');

    $this->get(route('home'))->assertOk()->assertSee('RM 590.50');
    $this->get(route('courses.show', $event->slug))->assertOk()->assertSee('RM 590.50');
    Livewire::test(CourseCatalog::class)->assertSee('RM 590.50');
    Livewire::test(Checkout::class, ['occurrence' => $session->getKey()])
        ->assertSee('RM 590.50')
        ->set('pax', 3)
        ->assertSee('RM 1,771.50');
});

it('syncs the public ticket price when an event price changes', function (): void {
    $event = $this->createCourse();
    $session = $this->createSession($event);
    $ticketType = $session->ticketTypes()->firstOrFail();

    $event->update([
        'metadata' => array_merge($event->metadata, ['price_cents' => 77700]),
    ]);

    expect($ticketType->fresh()->price)->toBe(77700);

    $event->update([
        'metadata' => array_diff_key($event->fresh()->metadata, ['price_cents' => true]),
    ]);

    expect($ticketType->fresh()->status)->toBe('cancelled');
});

it('keeps unpublished past training stories out of the public archive', function (): void {
    TrainingEvent::factory()->create([
        'title' => 'MATRADE AI Training',
        'is_published' => false,
    ]);

    $this->get('/past-trainings')
        ->assertOk()
        ->assertDontSee('MATRADE AI Training');
});

it('shows a published past training story with its local media', function (): void {
    Storage::fake('local');
    Storage::disk('local')->put('events/test-training.jpg', 'local-image');

    $event = TrainingEvent::factory()->create([
        'slug' => 'matrade-ai-training',
        'title' => 'MATRADE AI Training',
        'event_date' => null,
        'event_period' => 'October 2026',
        'is_published' => true,
        'testimonial_quote' => 'The team left with a clear next step.',
        'testimonial_consent_at' => now(),
    ]);

    $media = TrainingEventMedia::factory()
        ->image('events/test-training.jpg')
        ->for($event, 'trainingEvent')
        ->create([
            'is_featured' => true,
            'is_published' => true,
        ]);

    $this->get('/past-trainings/matrade-ai-training')
        ->assertOk()
        ->assertSee('MATRADE AI Training')
        ->assertSee('October 2026')
        ->assertSee('The team left with a clear next step.')
        ->assertSee(route('past-trainings.media', [$event, $media]));

    $this->get(route('past-trainings.media', [$event, $media]))
        ->assertOk()
        ->assertHeader('Content-Type', 'image/jpeg')
        ->assertHeader('X-Content-Type-Options', 'nosniff');
});

it('revalidates cached training media against its current publication status', function (): void {
    Storage::fake('local');
    Storage::disk('local')->put('events/revalidate.jpg', 'local-image');

    $event = TrainingEvent::factory()->create(['is_published' => true]);
    $media = TrainingEventMedia::factory()->image('events/revalidate.jpg')->for($event, 'trainingEvent')->create([
        'is_published' => true,
    ]);
    $url = route('past-trainings.media', [$event, $media]);

    $response = $this->get($url)->assertOk();
    $lastModified = $response->headers->get('Last-Modified');
    $cacheControl = $response->headers->get('Cache-Control');

    expect($lastModified)->not->toBeNull()
        ->and($cacheControl)->toContain('private', 'no-cache', 'must-revalidate')
        ->not->toContain('immutable');

    $headers = ['If-Modified-Since' => $lastModified];
    $this->get($url, $headers)->assertStatus(304);

    $media->update(['is_published' => false]);
    $this->get($url, $headers)->assertNotFound();

    $media->update(['is_published' => true]);
    $event->update(['is_published' => false]);
    $this->get($url, $headers)->assertNotFound();
});

it('scopes published media to its parent training event and safe media types', function (): void {
    Storage::fake('local');
    Storage::disk('local')->put('events/allowed.jpg', 'local-image');
    Storage::disk('local')->put('events/vector.svg', '<svg></svg>');

    $event = TrainingEvent::factory()->create([
        'is_published' => true,
    ]);
    $otherEvent = TrainingEvent::factory()->create([
        'is_published' => true,
    ]);

    $media = TrainingEventMedia::factory()
        ->image('events/allowed.jpg')
        ->for($event, 'trainingEvent')
        ->create([
            'is_published' => true,
        ]);
    $svg = TrainingEventMedia::factory()->for($event, 'trainingEvent')->create([
        'storage_path' => 'events/vector.svg',
        'mime_type' => 'image/svg+xml',
        'is_published' => true,
    ]);
    $external = TrainingEventMedia::factory()->for($event, 'trainingEvent')->create([
        'media_type' => 'video',
        'external_url' => 'https://evil.example/video',
        'storage_path' => null,
        'is_published' => true,
    ]);

    $this->get(route('past-trainings.media', [$otherEvent, $media]))
        ->assertNotFound();

    $this->get(route('past-trainings.media', [$event, $svg]))
        ->assertNotFound();

    $this->get(route('past-trainings.media', [$event, $external]))
        ->assertNotFound();
});

it('redirects only to an allow-listed external video host', function (): void {
    $event = TrainingEvent::factory()->create([
        'is_published' => true,
    ]);
    $media = TrainingEventMedia::factory()->for($event, 'trainingEvent')->create([
        'media_type' => 'video',
        'external_url' => 'https://www.youtube.com/watch?v=asah',
        'storage_path' => null,
        'is_published' => true,
    ]);

    $this->get(route('past-trainings.media', [$event, $media]))
        ->assertRedirect('https://www.youtube.com/watch?v=asah');
});

it('does not expose checkout for unpublished courses', function (): void {
    $event = $this->createCourse(status: 'draft');
    $occurrence = $this->createSession($event);

    $this->get(route('checkout', $occurrence->getKey()))->assertNotFound();
});

it('bounds public story previews while retaining published image order', function (): void {
    $event = TrainingEvent::factory()->create(['is_published' => true, 'is_featured' => true]);

    $first = TrainingEventMedia::factory()->image('events/first.jpg')->for($event, 'trainingEvent')->create([
        'is_published' => true,
        'is_featured' => true,
        'sort_order' => 1,
    ]);

    $second = TrainingEventMedia::factory()->image('events/second.jpg')->for($event, 'trainingEvent')->create([
        'is_published' => true,
        'is_featured' => false,
        'sort_order' => 2,
    ]);

    TrainingEventMedia::factory()->count(12)->image('events/other.jpg')->for($event, 'trainingEvent')->create([
        'is_published' => true,
        'is_featured' => false,
        'sort_order' => 3,
    ]);

    TrainingEventMedia::factory()->image('events/private.jpg')->for($event, 'trainingEvent')->create([
        'is_published' => false,
        'is_featured' => true,
        'sort_order' => 0,
    ]);

    TrainingEventMedia::factory()->video('https://www.youtube.com/watch?v=featured')->for($event, 'trainingEvent')->create([
        'is_published' => true,
        'is_featured' => true,
        'sort_order' => 0,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('src="'.route('past-trainings.media', [$event, $first]).'"', false)
        ->assertViewHas('featuredPastTrainings', function ($stories) use ($first, $second): bool {
            $story = $stories->first();

            return ! $story->relationLoaded('publishedMedia')
                && $story->publishedImages->modelKeys() === [$first->getKey(), $second->getKey()]
                && $story->publishedImages->every(fn ($media): bool => ! array_key_exists('storage_path', $media->getAttributes()));
        });

    $this->get(route('past-trainings.index'))
        ->assertOk()
        ->assertSee('src="'.route('past-trainings.media', [$event, $first]).'"', false)
        ->assertSee('src="'.route('past-trainings.media', [$event, $second]).'"', false)
        ->assertViewHas('events', function ($events) use ($first, $second): bool {
            $story = $events->getCollection()->first();

            return ! array_key_exists('story', $story->getAttributes())
                && ! array_key_exists('outcomes', $story->getAttributes())
                && ! $story->relationLoaded('publishedMedia')
                && $story->publishedImages->modelKeys() === [$first->getKey(), $second->getKey()];
        });

    $this->get(route('past-trainings.show', $event))
        ->assertOk()
        ->assertViewHas('event', fn ($story): bool => $story->publishedImages->count() === 9
            && $story->publishedImages->every(fn ($media): bool => ! array_key_exists('storage_path', $media->getAttributes())));
});

it('shows safe published story videos even without gallery images', function (): void {
    $event = TrainingEvent::factory()->create(['is_published' => true]);

    TrainingEventMedia::factory()->video('https://www.youtube.com/watch?v=asah')->for($event, 'trainingEvent')->create([
        'caption' => 'Published session recording',
        'is_published' => true,
    ]);
    TrainingEventMedia::factory()->video('https://www.youtube.com/watch?v=private')->for($event, 'trainingEvent')->create([
        'caption' => 'Private recording',
        'is_published' => false,
    ]);
    TrainingEventMedia::factory()->video('https://example.com/video')->for($event, 'trainingEvent')->create([
        'caption' => 'Untrusted recording',
        'is_published' => true,
    ]);

    $this->get(route('past-trainings.show', $event))
        ->assertOk()
        ->assertSee('Published session recording')
        ->assertSee('https://www.youtube.com/watch?v=asah')
        ->assertDontSee('Private recording')
        ->assertDontSee('Untrusted recording')
        ->assertViewHas('event', fn ($story): bool => $story->publishedImages->isEmpty()
            && $story->publishedMedia->every(fn ($media): bool => ! array_key_exists('storage_path', $media->getAttributes())));
});

it('keeps the environment template free of application and payment credentials', function (): void {
    $template = file_get_contents(base_path('.env.example'));

    foreach ([
        'APP_KEY',
        'ASAH_ADMIN_PASSWORD',
        'CHIP_COLLECT_API_KEY',
        'CHIP_COLLECT_BRAND_ID',
        'CHIP_COLLECT_PUBLIC_KEY',
        'CHIP_COLLECT_WEBHOOK_PUBLIC_KEYS',
    ] as $key) {
        expect(preg_match('/^'.preg_quote($key, '/').'=\\s*$/m', $template))->toBe(1);
    }

    expect($template)
        ->toContain('CHIP_LOG_REQUESTS=false', 'CHIP_LOG_RESPONSES=false', 'CHIP_WEBHOOK_VERIFY_SIGNATURE=true');
});
