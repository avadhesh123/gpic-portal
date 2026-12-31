<?php

use App\Http\Controllers\SchoolLandingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| School Landing Page Routes
|--------------------------------------------------------------------------
| Add this to your web.php:  require __DIR__.'/school-landing.php';
|
*/

// Public routes (no auth needed)
Route::get('/s/{code}', [SchoolLandingController::class, 'show'])->name('school.landing');
Route::post('/s/{code}/enquiry', [SchoolLandingController::class, 'enquiry'])->name('school.enquiry');

// Admin settings (auth required)
Route::middleware(['auth', 'school.scope', 'role:super_admin,admin'])->group(function () {
    Route::get('/school/landing-settings', [SchoolLandingController::class, 'settings'])->name('school.landing.settings');
    Route::post('/school/landing-settings', [SchoolLandingController::class, 'saveSettings'])->name('school.landing.save');
});
