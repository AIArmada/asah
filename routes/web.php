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
Route::view('/sharpen', 'sharpen', [
    'title' => 'The Sharpening Challenge | Asah',
    'metaDescription' => 'A short, timed thinking challenge built on the ASAH method. Put the six capabilities in order for a real work scenario, earn speed and precision points, and watch the edge sharpen.',
])->name('sharpen');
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
    ->name('checkout.confirmation');
Route::get('/confirmation-session/{order}', [CheckoutController::class, 'confirmationFromSession'])
    ->middleware('throttle:confirmation')
    ->name('checkout.confirmation.session');
Route::get('/past-trainings', [TrainingEventController::class, 'index'])->name('past-trainings.index');
Route::get('/past-trainings/{event:slug}', [TrainingEventController::class, 'show'])->name('past-trainings.show');
Route::get('/past-trainings/{event:slug}/media/{media}', [TrainingEventController::class, 'media'])
    ->middleware('throttle:media')
    ->name('past-trainings.media');
