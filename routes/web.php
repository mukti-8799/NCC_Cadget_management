<?php

use App\Http\Controllers\CadetController;
use Illuminate\Support\Facades\Route;

// Redirect root to Cadets Directory
Route::get('/', [CadetController::class, 'index'])->name('home');

// Export route
Route::get('cadets/export', [CadetController::class, 'export'])->name('cadets.export');

// Complete Resource CRUD routes for Cadets
Route::resource('cadets', CadetController::class);
