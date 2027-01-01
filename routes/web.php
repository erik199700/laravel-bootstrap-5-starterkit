<?php

use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Profile\ProfileController;
use App\Http\Controllers\Profile\SecurityController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
});

Route::middleware(['auth', 'auth.session', 'verified'])->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.index');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Account Security Settings (requires password confirmation for sensitive actions)
    Route::get('/profile/security', [SecurityController::class, 'show'])->name('profile.security');
    Route::middleware('password.confirm')->group(function () {
        Route::put('/profile/security/password', [SecurityController::class, 'updatePassword'])->name('profile.security.password');
        Route::put('/profile/security/sessions', [SecurityController::class, 'logoutOtherSessions'])->name('profile.security.sessions');
    });
});
