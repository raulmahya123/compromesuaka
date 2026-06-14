<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store');

Route::get('/login', [AuthController::class, 'show'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    Route::put('/settings', [DashboardController::class, 'updateSettings'])->name('settings.update');
    Route::post('/menu', [DashboardController::class, 'storeMenu'])->name('menu.store');
    Route::delete('/menu/{menuItem}', [DashboardController::class, 'destroyMenu'])->name('menu.destroy');
    Route::post('/events', [DashboardController::class, 'storeEvent'])->name('events.store');
    Route::delete('/events/{event}', [DashboardController::class, 'destroyEvent'])->name('events.destroy');
    Route::post('/gallery', [DashboardController::class, 'storeGallery'])->name('gallery.store');
    Route::delete('/gallery/{galleryImage}', [DashboardController::class, 'destroyGallery'])->name('gallery.destroy');
    Route::post('/testimonials', [DashboardController::class, 'storeTestimonial'])->name('testimonials.store');
    Route::delete('/testimonials/{testimonial}', [DashboardController::class, 'destroyTestimonial'])->name('testimonials.destroy');
});
