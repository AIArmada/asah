<?php

use App\EnrollmentStatus;
use App\Livewire\Checkout;
use App\Models\CourseSession;
use App\Models\Enrollment;
use App\Models\GalleryItem;
use App\Models\TrainingCourse;
use Livewire\Livewire;

it('shows published courses and the training gallery on the home page', function (): void {
    $course = TrainingCourse::factory()->create([
        'title' => 'AI untuk kerja harian',
        'is_featured' => true,
    ]);

    CourseSession::factory()->for($course, 'trainingCourse')->create();
    GalleryItem::factory()->create(['title' => 'Workshop Kuala Lumpur']);

    $this->get('/')
        ->assertOk()
        ->assertSee('AI untuk kerja harian')
        ->assertSee('Workshop Kuala Lumpur');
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
