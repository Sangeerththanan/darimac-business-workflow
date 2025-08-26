<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\Auth\GoogleController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard route
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// Authentication Routes (Laravel Breeze will add these)
require __DIR__.'/auth.php';

// Google OAuth Routes
Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// Submission Routes
Route::middleware(['auth'])->group(function () {
    Route::resource('submissions', SubmissionController::class);
    Route::get('/submissions/{submission}/download-pdf', [SubmissionController::class, 'downloadPdf'])
        ->name('submissions.download-pdf');
});
