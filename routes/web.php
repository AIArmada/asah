<?php

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\TrainingController;
use App\Livewire\Checkout;
use App\Livewire\CourseCatalog;
use App\Livewire\CourseShow;
use Illuminate\Support\Facades\Route;

Route::get('/', [TrainingController::class, 'home'])->name('home');
Route::get('/kursus', CourseCatalog::class)->name('courses.index');
Route::get('/kursus/{course:slug}', CourseShow::class)->name('courses.show');
Route::get('/checkout/{session}', Checkout::class)->name('checkout');
Route::get('/pengesahan/{enrollment:reference}', [CheckoutController::class, 'confirmation'])
    ->name('checkout.confirmation');
