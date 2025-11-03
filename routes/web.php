<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqAdminController;
use App\Http\Controllers\Admin\ProfileAdminController;
use App\Http\Controllers\Admin\ReasonAdminController;
use App\Http\Controllers\Admin\ServiceAdminController;
use App\Http\Controllers\Admin\SliderAdminController;
use App\Http\Controllers\Admin\HeroSliderController;
use App\Http\Controllers\Admin\TestimonialAdminController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::resource('services', ServiceController::class)->only(['index', 'show']);
Route::resource('contact', ContactController::class);

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('profile', [ProfileAdminController::class, 'index'])->name('profile.index');
    Route::get('profile/edit', [ProfileAdminController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileAdminController::class, 'update'])->name('profile.update');
    Route::delete('profile', [ProfileAdminController::class, 'destroy'])->name('profile.destroy');

    Route::resource('service', ServiceAdminController::class);
    Route::resource('sliders', SliderAdminController::class)->except(['create', 'edit', 'show']);
    Route::resource('reason', ReasonAdminController::class);
    Route::resource('hero-slider', HeroSliderController::class);
    Route::resource('testimonial', TestimonialAdminController::class);
    Route::resource('faq', FaqAdminController::class);
});

require __DIR__ . '/auth.php';
