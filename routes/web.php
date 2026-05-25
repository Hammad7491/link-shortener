<?php

use App\Http\Controllers\LinkController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\StatsController;
use Illuminate\Support\Facades\Route;

// Home page
Route::get('/', [LinkController::class, 'index'])->name('home');

// Create short link (rate limited — 10 per hour per IP)
Route::post('/', [LinkController::class, 'store'])
    ->middleware('throttle:10,60')
    ->name('links.store');

// Stats page (must be BEFORE redirect route)
Route::get('/stats/{shortCode}', [StatsController::class, 'show'])
    ->name('stats.show');

// Redirect route (must be LAST)
Route::get('/{shortCode}', [RedirectController::class, 'redirect'])
    ->name('redirect');