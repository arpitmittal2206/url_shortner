<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShortUrlController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// ------------------------------------
// URL Shortener Routes
// ------------------------------------

// Show the form
Route::get('/shorten', function () {
    return view('shorten');
})->middleware('auth')->name('shorten.form');

// Create short URL
Route::post('/shorten', [ShortUrlController::class, 'store'])->name('shorten');

// Redirect short code
Route::get('/{code}', [ShortUrlController::class, 'redirect'])->name('redirect');
