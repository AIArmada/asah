<?php

use App\EnrollmentStatus;
use App\Livewire\Checkout;
use App\Models\CourseSession;
use App\Models\Enrollment;
use App\Models\TrainingEvent;
use App\Models\TrainingEventMedia;
use App\Models\TrainingCourse;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

it('shows the essential AI training journey on the home page', function (): void {
    $course = TrainingCourse::factory()->create([
        'title' => 'AI untuk kerja harian',
        'is_featured' => true,
    ]);

    CourseSession::factory()->for($course, 'trainingCourse')->create();

    $this->get('/')
        ->assertOk()
        ->assertSee('AI untuk kerja harian')
        ->assertSee('Upcoming AI sessions')
        ->assertSee('Why Asah')
        ->assertSee('What will you')
        ->assertSee('Three ways forward')
        ->assertSee('Learn for your own work')
        ->assertSee('If AI gave you back one hour this week')
        ->assertSee(route('courses.show', $course));
});

it('offers reflective prompts on the Why Asah page', function (): void {
    $this->get('/why-asah')
        ->assertOk()
        ->assertSee('Start with a question.')
        ->assertSee('What keeps repeating?')
        ->assertSee('What would feel lighter?')
        ->assertSee('What are you willing to try?');
});

it('allows a visitor to browse the course catalog', function (): void {
    TrainingCourse::factory()->create([
        'title' => 'Prompting untuk semua',
        'is_published' => true,
    ]);

    $this->get('/kursus')
        ->assertOk()
        ->assertSee('Prompting untuk semua');
});

it('renders a course detail page with its upcoming sessions', function (): void {
    $course = TrainingCourse::factory()->create([
        'slug' => 'ai-untuk-team',
        'title' => 'AI untuk team',
    ]);

    CourseSession::factory()->for($course, 'trainingCourse')->create([
        'mode' => 'online',
    ]);

    $this->get('/kursus/ai-untuk-team')
        ->assertOk()
        ->assertSee('AI untuk team')
        ->assertSee('Online');
});

it('presents the AI + Data Masterclass curriculum', function (): void {
    $course = TrainingCourse::factory()->create([
        'slug' => 'ai-data-masterclass',
        'title' => 'AI + Data Masterclass',
        'duration_hours' => 8,
        'price_per_pax' => null,
        'modules' => [
            ['title' => 'Building Trusted, AI-Ready Data', 'description' => 'Clean and verify data.'],
            ['title' => 'Connect, Automate, Verify & Act', 'description' => 'Turn insight into accountable action.'],
        ],
        'outcomes' => ['Move from messy data to evidence and decisions'],
    ]);

    $this->get(route('courses.show', $course))
        ->assertOk()
        ->assertSee('AI + Data Masterclass')
        ->assertSee('1 day')
        ->assertSee('Price to be announced')
        ->assertSee('Building Trusted, AI-Ready Data')
        ->assertSee('Move from messy data to evidence and decisions');
});

it('presents AI Awakening as a practical seven-key course', function (): void {
    $course = TrainingCourse::factory()->create([
        'slug' => 'ai-awakening',
        'title' => 'AI Awakening',
        'short_description' => 'Think clearer, create faster and lead further with AI.',
        'duration_hours' => 4,
        'price_per_pax' => 97,
        'modules' => [
            ['title' => 'Model', 'description' => 'Choose the right AI model for the job.'],
            ['title' => 'Leverage', 'description' => 'Multiply your impact.'],
        ],
        'gallery' => [
            ['path' => '/images/courses/ai-awakening/navigation-map.webp', 'alt' => 'Navigation map', 'caption' => 'Seven keys.'],
        ],
    ]);

    $this->get(route('courses.show', $course))
        ->assertOk()
        ->assertSee('AI Awakening')
        ->assertSee('Think clearer, create faster')
        ->assertSee('Seven keys to a clearer way forward.')
        ->assertSee('The AI Navigation Map™')
        ->assertSee('Register your interest');
});

it('presents AI Brand Makeover 101 with its local visual playbook', function (): void {
    $course = TrainingCourse::factory()->create([
        'slug' => 'ai-brand-makeover-101',
        'title' => 'AI Brand Makeover 101',
        'duration_hours' => 8,
        'price_per_pax' => 997,
        'modules' => [
            ['title' => 'AI Brand Scan', 'description' => 'Find the gaps.'],
            ['title' => 'Brand-to-Growth', 'description' => 'Connect the brand to a goal.'],
        ],
        'gallery' => [
            ['path' => '/images/courses/ai-brand-makeover/1.webp', 'alt' => 'Brand makeover visual 1', 'caption' => 'Bring your brand in.'],
            ['path' => '/images/courses/ai-brand-makeover/37.webp', 'alt' => 'Brand makeover visual 37', 'caption' => 'Begin the makeover.'],
        ],
    ]);

    $this->get(route('courses.show', $course))
        ->assertOk()
        ->assertSee('AI Brand Makeover 101')
        ->assertSee('Make the brand clearer from the inside out.')
        ->assertSee('The visual playbook')
        ->assertSee('Bring your brand in.')
        ->assertSee('Brand-to-Growth');
});

it('creates a paid enrollment after checkout', function (): void {
    $course = TrainingCourse::factory()->create(['price_per_pax' => 590]);
    $session = CourseSession::factory()->for($course, 'trainingCourse')->create(['capacity' => 10]);

    Livewire::test(Checkout::class, ['session' => $session])
        ->set('name', 'Aina Rahman')
        ->set('email', 'aina@example.com')
        ->set('phone', '+60123456789')
        ->set('pax', 2)
        ->call('submit')
        ->assertRedirect();

    $enrollment = Enrollment::query()->firstOrFail();

    expect($enrollment->status)->toBe(EnrollmentStatus::Paid)
        ->and($enrollment->pax)->toBe(2)
        ->and((float) $enrollment->total_amount)->toBe(1180.0);
});

it('rejects a checkout that exceeds the remaining capacity', function (): void {
    $course = TrainingCourse::factory()->create();
    $session = CourseSession::factory()->for($course, 'trainingCourse')->create(['capacity' => 3]);

    Enrollment::factory()->for($session, 'courseSession')->create(['pax' => 2]);

    Livewire::test(Checkout::class, ['session' => $session])
        ->set('name', 'Aina Rahman')
        ->set('email', 'aina@example.com')
        ->set('phone', '+60123456789')
        ->set('pax', 2)
        ->call('submit')
        ->assertHasErrors(['pax']);

    expect(Enrollment::query()->count())->toBe(1);
});

it('renders a confirmation page from the enrollment reference', function (): void {
    $course = TrainingCourse::factory()->create(['title' => 'AI untuk organisasi']);
    $session = CourseSession::factory()->for($course, 'trainingCourse')->create();
    $enrollment = Enrollment::factory()->for($session, 'courseSession')->create([
        'reference' => 'ASAH-CONFIRM',
        'name' => 'Aina Rahman',
    ]);

    $this->get('/pengesahan/ASAH-CONFIRM')
        ->assertOk()
        ->assertSee('ASAH-CONFIRM')
        ->assertSee('AI untuk organisasi')
        ->assertSee('Aina Rahman');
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
    ]);

    $media = TrainingEventMedia::factory()->for($event, 'trainingEvent')->create([
        'storage_path' => 'events/test-training.jpg',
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
        ->assertOk();
});
