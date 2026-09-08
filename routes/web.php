<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AthleteController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;



// ========================================
// PUBLIC
// ========================================

Route::view('/', 'home')
    ->name('home');

Route::view('/tentang', 'tentang')
    ->name('tentang');

Route::view('/kontak', 'kontak')
    ->name('kontak');


// ========================================
// AUTHENTICATION
// ========================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


// ========================================
// ATLET - PUBLIC
// ========================================

Route::get('/atlet', [AthleteController::class, 'index'])
    ->name('atlet');


// ========================================
// ATLET - ADMIN ONLY
// ========================================

Route::middleware('admin')->group(function () {

    Route::get('/atlet/create', [AthleteController::class, 'create'])
        ->name('atlet.create');

    Route::post('/atlet', [AthleteController::class, 'store'])
        ->name('atlet.store');

    Route::get('/atlet/{athlete}/edit', [AthleteController::class, 'edit'])
        ->name('atlet.edit');

    Route::put('/atlet/{athlete}', [AthleteController::class, 'update'])
        ->name('atlet.update');

    Route::delete('/atlet/{athlete}', [AthleteController::class, 'destroy'])
        ->name('atlet.destroy');

});


// ========================================
// KEGIATAN - PUBLIC
// ========================================

Route::get('/kegiatan', [ActivityController::class, 'index'])
    ->name('kegiatan');


// ========================================
// KEGIATAN - ADMIN ONLY
// ========================================

Route::middleware('admin')->group(function () {

    Route::get('/kegiatan/create', [ActivityController::class, 'create'])
        ->name('kegiatan.create');

    Route::post('/kegiatan', [ActivityController::class, 'store'])
        ->name('kegiatan.store');

    Route::get('/kegiatan/{activity}/edit', [ActivityController::class, 'edit'])
        ->name('kegiatan.edit');

    Route::put('/kegiatan/{activity}', [ActivityController::class, 'update'])
        ->name('kegiatan.update');

    Route::delete('/kegiatan/{activity}', [ActivityController::class, 'destroy'])
        ->name('kegiatan.destroy');

});


// ========================================
// JADWAL - PUBLIC
// ========================================

Route::get('/jadwal', [ScheduleController::class, 'index'])
    ->name('jadwal');


// ========================================
// JADWAL - ADMIN ONLY
// ========================================

Route::middleware('admin')->group(function () {

    Route::get('/jadwal/create', [ScheduleController::class, 'create'])
        ->name('jadwal.create');

    Route::post('/jadwal', [ScheduleController::class, 'store'])
        ->name('jadwal.store');

    Route::get('/jadwal/{jadwal}/edit', [ScheduleController::class, 'edit'])
        ->name('jadwal.edit');

    Route::put('/jadwal/{jadwal}', [ScheduleController::class, 'update'])
        ->name('jadwal.update');

    Route::delete('/jadwal/{jadwal}', [ScheduleController::class, 'destroy'])
        ->name('jadwal.destroy');

});


// ========================================
// ADMIN DASHBOARD
// ========================================

Route::get('/admin', [DashboardController::class, 'index'])
    ->middleware('admin')
    ->name('admin.dashboard');
