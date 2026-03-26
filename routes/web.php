<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SocialAccountController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\ProfileController;

// Redirect root ke dashboard atau login
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Auth Routes (dari Breeze)
require __DIR__.'/auth.php';

// Protected Routes — semua butuh login
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Posts
    Route::resource('posts', PostController::class);

    // Social Accounts
    Route::resource('social-accounts', SocialAccountController::class);

    // Analytics
    Route::get('/analytics', [AnalyticsController::class, 'index'])
        ->name('analytics.index');

    // Calendar
    Route::get('/calendar', [CalendarController::class, 'index'])
        ->name('calendar.index');

    // Team — hanya owner & admin
    Route::middleware(['role:owner,admin'])->group(function () {
        Route::resource('team', TeamController::class);
    });
});