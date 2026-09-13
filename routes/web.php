<?php

use App\Http\Controllers\AthleteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MembershipRegistrationController;

// ========================================
// PUBLIC
// ========================================

Route::view('/', 'home')
    ->name('home');

Route::view('/tentang', 'tentang')
    ->name('tentang');

Route::view('/kontak', 'kontak')
    ->name('kontak');

Route::get('/atlet', [AthleteController::class, 'index'])
    ->name('atlet');

Route::get('/jadwal', [ScheduleController::class, 'index'])
    ->name('jadwal');

Route::get('/pendaftaran', [MembershipRegistrationController::class, 'create'])
    ->name('membership.create');

Route::post('/pendaftaran', [MembershipRegistrationController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('membership.store');

// ========================================
// AUTHENTICATION
// ========================================

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');