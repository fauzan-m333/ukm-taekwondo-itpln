<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MembershipRegistrationController;
use App\Http\Controllers\PublicSite\AchievementController;
use App\Http\Controllers\PublicSite\AnnouncementController;
use App\Http\Controllers\PublicSite\AthleteController;
use App\Http\Controllers\PublicSite\ContactController;
use App\Http\Controllers\PublicSite\EventController;
use App\Http\Controllers\PublicSite\GalleryController;
use App\Http\Controllers\PublicSite\HomeController;
use App\Http\Controllers\PublicSite\OrganizationController;
use App\Http\Controllers\PublicSite\ScheduleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Website
|--------------------------------------------------------------------------
*/

Route::get(
    '/',
    [HomeController::class, 'index']
)->name('home');

Route::get(
    '/tentang',
    [OrganizationController::class, 'index']
)->name('tentang');

Route::get(
    '/atlet',
    [AthleteController::class, 'index']
)->name('atlet');

Route::get(
    '/atlet/{slug}',
    [AthleteController::class, 'show']
)->name('atlet.show');

Route::get(
    '/jadwal',
    [ScheduleController::class, 'index']
)->name('jadwal');

Route::get(
    '/kegiatan',
    [EventController::class, 'index']
)->name('kegiatan');

Route::get(
    '/kegiatan/{event:slug}',
    [EventController::class, 'show']
)->name('kegiatan.show');

Route::get(
    '/berita',
    [AnnouncementController::class, 'index']
)->name('berita');

Route::get(
    '/berita/{slug}',
    [AnnouncementController::class, 'show']
)->name('berita.show');

Route::get(
    '/prestasi',
    [AchievementController::class, 'index']
)->name('prestasi');

Route::get(
    '/galeri',
    [GalleryController::class, 'index']
)->name('galeri');

Route::get(
    '/galeri/{galleryAlbum:slug}',
    [GalleryController::class, 'show']
)->name('galeri.show');

Route::get(
    '/kontak',
    [ContactController::class, 'create']
)->name('kontak');

Route::post(
    '/kontak',
    [ContactController::class, 'store']
)
    ->middleware('throttle:5,1')
    ->name('kontak.store');




/*
|--------------------------------------------------------------------------
| Membership Registration
|--------------------------------------------------------------------------
*/

Route::get(
    '/pendaftaran',
    [MembershipRegistrationController::class, 'create']
)->name('membership.create');

Route::post(
    '/pendaftaran',
    [MembershipRegistrationController::class, 'store']
)
    ->middleware('throttle:5,1')
    ->name('membership.store');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function (): void {

    Route::get(
        '/login',
        [AuthController::class, 'showLogin']
    )->name('login');

    Route::post(
        '/login',
        [AuthController::class, 'login']
    )
        ->middleware('throttle:5,1')
        ->name('login.process');

});

Route::post(
    '/logout',
    [AuthController::class, 'logout']
)
    ->middleware('auth')
    ->name('logout');
