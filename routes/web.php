<?php

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\TeamEnquiryController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\TrainingEventController;
use App\Livewire\Checkout;
use App\Livewire\CourseCatalog;
use App\Livewire\CourseShow;
use Illuminate\Support\Facades\Route;

Route::get('/', [TrainingController::class, 'home'])->name('home');
Route::view('/privacy', 'privacy', [
    'title' => 'Privacy | Asah',
    'metaDescription' => 'How ASAH handles team training enquiry information, including what we collect, why we collect it and how to request deletion.',
])->name('privacy');
// Play Lab is part of the Laravel site: the main ASAH layout supplies navigation and footer.
Route::view('/play-lab', 'play-lab.index', [
    'title' => 'Play Lab | ASAH',
    'metaDescription' => 'Four interactive puzzles: twist a cube, bend light, discover shadows and fold a new dimension.',
])->name('play-lab');
Route::view('/play-lab/cube', 'play-lab.cube', [
    'title' => 'Cube Shift | ASAH Play Lab',
    'metaDescription' => 'Twist, solve and improve your time with ASAH Cube Shift.',
])->name('play-lab.cube');
Route::view('/play-lab/prism', 'play-lab.prism', [
    'title' => 'Prism | ASAH Play Lab',
    'metaDescription' => 'Reflect a beam of light through a series of playable puzzles.',
])->name('play-lab.prism');
Route::view('/play-lab/shadow', 'play-lab.shadow', [
    'title' => 'Shadow | ASAH Play Lab',
    'metaDescription' => 'Rotate a mysterious shape until its shadow reveals the answer.',
])->name('play-lab.shadow');
Route::view('/play-lab/fold', 'play-lab.fold', [
    'title' => 'Fold | ASAH Play Lab',
    'metaDescription' => 'Fold a two-dimensional net into a three-dimensional object.',
])->name('play-lab.fold');
// Existing links/bookmarks remain valid; one canonical URL per experience.
Route::redirect('/sharpen', '/play-lab', 301)->name('sharpen');
Route::redirect('/play-lab/index.html', '/play-lab', 301);
Route::redirect('/play-lab/cube/index.html', '/play-lab/cube', 301);
Route::redirect('/play-lab/prism/index.html', '/play-lab/prism', 301);
Route::redirect('/play-lab/shadow/index.html', '/play-lab/shadow', 301);
Route::redirect('/play-lab/fold/index.html', '/play-lab/fold', 301);
Route::get('/why-asah', [TrainingController::class, 'why'])->name('why-asah');
Route::get('/for-teams', [TeamEnquiryController::class, 'index'])->name('for-teams');
Route::post('/for-teams', [TeamEnquiryController::class, 'store'])
    ->middleware('throttle:team-enquiry')
    ->name('for-teams.store');
Route::get('/courses', CourseCatalog::class)->name('courses.index');
Route::get('/courses/{slug}', CourseShow::class)->name('courses.show');
Route::get('/courses/{slug}/letter', CourseShow::class)->name('courses.letter');
Route::get('/checkout/{occurrence}', Checkout::class)
    ->middleware('throttle:checkout')
    ->whereUuid('occurrence')
    ->name('checkout');
Route::get('/confirmation/{order}', [CheckoutController::class, 'confirmation'])
    ->middleware(['signed', 'throttle:confirmation'])
    ->whereUuid('order')
    ->name('checkout.confirmation');
Route::get('/confirmation-session/{order}', [CheckoutController::class, 'confirmationFromSession'])
    ->middleware('throttle:confirmation')
    ->whereUuid('order')
    ->name('checkout.confirmation.session');
Route::get('/past-trainings', [TrainingEventController::class, 'index'])->name('past-trainings.index');
Route::get('/past-trainings/{event:slug}', [TrainingEventController::class, 'show'])->name('past-trainings.show');
Route::get('/past-trainings/{event:slug}/media/{media}', [TrainingEventController::class, 'media'])
    ->middleware('throttle:media')
    ->whereUuid('media')
    ->name('past-trainings.media');
