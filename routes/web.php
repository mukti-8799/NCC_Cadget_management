<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CadetController;
use App\Http\Controllers\UserPortalController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Root entry point: redirect based on authentication & role
Route::get('/', function () {
    if (! Auth::check()) {
        return redirect()->route('login');
    }

    return Auth::user()->isAdmin()
        ? redirect()->route('cadets.index')
        : redirect()->route('user.portal');
})->name('home');

// Authentication Routes (No public registration — Admin creates all user logins)
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.submit');
});

Route::post('logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Admin Side Routes (Full access to all cadet records)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('cadets/export', [CadetController::class, 'export'])->name('cadets.export');

    Route::get('cadets/{cadet}/certificate', [CadetController::class, 'certificate'])
        ->middleware('passed.out')
        ->name('cadets.certificate');

    Route::resource('cadets', CadetController::class);
});

// User / Cadet Side Routes (Own profile, ID card, eligible certificate & password change)
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('my-profile', [UserPortalController::class, 'dashboard'])->name('user.portal');
    Route::get('my-certificate', [UserPortalController::class, 'certificate'])->name('user.certificate');
    Route::put('my-password', [UserPortalController::class, 'updatePassword'])->name('user.password.update');
});
