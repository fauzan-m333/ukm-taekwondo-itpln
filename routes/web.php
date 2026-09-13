<?php

use App\Http\Controllers\AthleteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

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