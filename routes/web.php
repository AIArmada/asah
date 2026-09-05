<?php

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\TrainingEventController;
use App\Livewire\Checkout;
use App\Livewire\CourseCatalog;
use App\Livewire\CourseShow;
use Illuminate\Support\Facades\Route;

Route::get('/', [TrainingController::class, 'home'])->name('home');
Route::get('/why-asah', fn () => view('why-asah', ['title' => 'Why Asah | AI Training | Asah']))->name('why-asah');
Route::get('/kursus', CourseCatalog::class)->name('courses.index');
Route::get('/kursus/{course:slug}', CourseShow::class)->name('courses.show');
Route::get('/checkout/{session}', Checkout::class)->name('checkout');
Route::get('/pengesahan/{enrollment:reference}', [CheckoutController::class, 'confirmation'])
    ->name('checkout.confirmation');
Route::get('/past-trainings', [TrainingEventController::class, 'index'])->name('past-trainings.index');
Route::get('/past-trainings/{event:slug}', [TrainingEventController::class, 'show'])->name('past-trainings.show');
Route::get('/past-trainings/{event:slug}/media/{media}', [TrainingEventController::class, 'media'])->name('past-trainings.media');
