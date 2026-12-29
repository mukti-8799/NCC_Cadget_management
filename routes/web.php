<?php

use App\Http\Controllers\CadetController;
use Illuminate\Support\Facades\Route;

// Redirect root to Cadets Directory
Route::get('/', [CadetController::class, 'index'])->name('home');

// Export route
Route::get('cadets/export', [CadetController::class, 'export'])->name('cadets.export');

// Certificate generation route (only for Passed Out cadets via middleware)
Route::get('cadets/{cadet}/certificate', [CadetController::class, 'certificate'])
    ->middleware('passed.out')
    ->name('cadets.certificate');

// Complete Resource CRUD routes for Cadets
Route::resource('cadets', CadetController::class);
