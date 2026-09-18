<?php

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\TrainingEventController;
use App\Livewire\Checkout;
use App\Livewire\CourseCatalog;
use App\Livewire\CourseShow;
use Illuminate\Support\Facades\Route;

Route::get('/', [TrainingController::class, 'home'])->name('home');
Route::view('/why-asah', 'why-asah', ['title' => 'Why Asah | AI Training | Asah'])->name('why-asah');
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
