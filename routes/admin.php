<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MembershipRegistrationController;
use App\Http\Controllers\Admin\OrganizationMemberController;
use App\Http\Controllers\Admin\OrganizationPeriodController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\AthleteController;
use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\GalleryAlbumController;
use App\Http\Controllers\Admin\GalleryMediaController;
use App\Http\Controllers\Admin\ContactMessageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\MemberController;

Route::middleware([
    'auth',
    'admin.active',
    'admin',
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/',
            [DashboardController::class, 'index']
        )->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | Membership Registrations
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/pendaftaran',
            [MembershipRegistrationController::class, 'index']
        )->name('membership-registrations.index');

        Route::get(
            '/pendaftaran/{membershipRegistration}',
            [MembershipRegistrationController::class, 'show']
        )->name('membership-registrations.show');

        Route::patch(
            '/pendaftaran/{membershipRegistration}/review',
            [MembershipRegistrationController::class, 'review']
        )->name('membership-registrations.review');

        Route::get(
            '/pendaftaran/{membershipRegistration}/jadikan-anggota',
            [MemberController::class, 'createFromRegistration']
        )->name('members.create-from-registration');

        Route::delete(
            '/anggota/{member}',
            [MemberController::class, 'destroy']
        )->name('members.destroy');

        /*
        |--------------------------------------------------------------------------
        | Organization Periods
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/periode-kepengurusan',
            [OrganizationPeriodController::class, 'index']
        )->name('organization-periods.index');

        Route::get(
            '/periode-kepengurusan/create',
            [OrganizationPeriodController::class, 'create']
        )->name('organization-periods.create');

        Route::post(
            '/periode-kepengurusan',
            [OrganizationPeriodController::class, 'store']
        )->name('organization-periods.store');

        Route::get(
            '/periode-kepengurusan/{organizationPeriod}/edit',
            [OrganizationPeriodController::class, 'edit']
        )->name('organization-periods.edit');

        Route::put(
            '/periode-kepengurusan/{organizationPeriod}',
            [OrganizationPeriodController::class, 'update']
        )->name('organization-periods.update');

        Route::patch(
            '/periode-kepengurusan/{organizationPeriod}/activate',
            [OrganizationPeriodController::class, 'activate']
        )->name('organization-periods.activate');

        /*
        |--------------------------------------------------------------------------
        | Organization Members
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/pengurus',
            [OrganizationMemberController::class, 'index']
        )->name('organization-members.index');

        Route::get(
            '/pengurus/create',
            [OrganizationMemberController::class, 'create']
        )->name('organization-members.create');

        Route::post(
            '/pengurus',
            [OrganizationMemberController::class, 'store']
        )->name('organization-members.store');

        Route::get(
            '/pengurus/{organizationMember}/edit',
            [OrganizationMemberController::class, 'edit']
        )->name('organization-members.edit');

        Route::put(
            '/pengurus/{organizationMember}',
            [OrganizationMemberController::class, 'update']
        )->name('organization-members.update');

        Route::delete(
            '/pengurus/{organizationMember}',
            [OrganizationMemberController::class, 'destroy']
        )->name('organization-members.destroy');

        /*
        |--------------------------------------------------------------------------
        | Training Schedules
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/jadwal-latihan',
            [ScheduleController::class, 'index']
        )->name('schedules.index');

        Route::get(
            '/jadwal-latihan/create',
            [ScheduleController::class, 'create']
        )->name('schedules.create');

        Route::post(
            '/jadwal-latihan',
            [ScheduleController::class, 'store']
        )->name('schedules.store');

        Route::get(
            '/jadwal-latihan/{schedule}/edit',
            [ScheduleController::class, 'edit']
        )->name('schedules.edit');

        Route::put(
            '/jadwal-latihan/{schedule}',
            [ScheduleController::class, 'update']
        )->name('schedules.update');

        Route::delete(
            '/jadwal-latihan/{schedule}',
            [ScheduleController::class, 'destroy']
        )->name('schedules.destroy');

        /*
        |--------------------------------------------------------------------------
        | Events
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/kegiatan',
            [EventController::class, 'index']
        )->name('events.index');

        Route::get(
            '/kegiatan/create',
            [EventController::class, 'create']
        )->name('events.create');

        Route::post(
            '/kegiatan',
            [EventController::class, 'store']
        )->name('events.store');

        Route::get(
            '/kegiatan/{event}/edit',
            [EventController::class, 'edit']
        )->name('events.edit');

        Route::put(
            '/kegiatan/{event}',
            [EventController::class, 'update']
        )->name('events.update');

        Route::patch(
            '/kegiatan/{event}/cancel',
            [EventController::class, 'cancel']
        )->name('events.cancel');

        Route::patch(
            '/kegiatan/{event}/restore',
            [EventController::class, 'restore']
        )->name('events.restore');

        Route::delete(
            '/kegiatan/{event}',
            [EventController::class, 'destroy']
        )->name('events.destroy');
        /*
        |--------------------------------------------------------------------------
        | Announcements / Berita
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/berita',
            [AnnouncementController::class, 'index']
        )->name('announcements.index');

        Route::get(
            '/berita/create',
            [AnnouncementController::class, 'create']
        )->name('announcements.create');

        Route::post(
            '/berita',
            [AnnouncementController::class, 'store']
        )->name('announcements.store');

        Route::get(
            '/berita/{announcement}/edit',
            [AnnouncementController::class, 'edit']
        )->name('announcements.edit');

        Route::put(
            '/berita/{announcement}',
            [AnnouncementController::class, 'update']
        )->name('announcements.update');

        Route::delete(
            '/berita/{announcement}',
            [AnnouncementController::class, 'destroy']
        )->name('announcements.destroy');

        /*
        |--------------------------------------------------------------------------
        | Athletes
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/atlet',
            [AthleteController::class, 'index']
        )->name('athletes.index');

        Route::get(
            '/atlet/create',
            [AthleteController::class, 'create']
        )->name('athletes.create');

        Route::post(
            '/atlet',
            [AthleteController::class, 'store']
        )->name('athletes.store');

        Route::get(
            '/atlet/{athlete}/edit',
            [AthleteController::class, 'edit']
        )->name('athletes.edit');

        Route::put(
            '/atlet/{athlete}',
            [AthleteController::class, 'update']
        )->name('athletes.update');

        Route::delete(
            '/atlet/{athlete}',
            [AthleteController::class, 'destroy']
        )->name('athletes.destroy');

        /*
        |--------------------------------------------------------------------------
        | Achievements
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/prestasi',
            [AchievementController::class, 'index']
        )->name('achievements.index');

        Route::get(
            '/prestasi/create',
            [AchievementController::class, 'create']
        )->name('achievements.create');

        Route::post(
            '/prestasi',
            [AchievementController::class, 'store']
        )->name('achievements.store');

        Route::get(
            '/prestasi/{achievement}/edit',
            [AchievementController::class, 'edit']
        )->name('achievements.edit');

        Route::put(
            '/prestasi/{achievement}',
            [AchievementController::class, 'update']
        )->name('achievements.update');

        Route::delete(
            '/prestasi/{achievement}',
            [AchievementController::class, 'destroy']
        )->name('achievements.destroy');

        /*
        |--------------------------------------------------------------------------
        | Gallery Albums
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/album-galeri',
            [GalleryAlbumController::class, 'index']
        )->name('gallery-albums.index');

        Route::get(
            '/album-galeri/create',
            [GalleryAlbumController::class, 'create']
        )->name('gallery-albums.create');

        Route::post(
            '/album-galeri',
            [GalleryAlbumController::class, 'store']
        )->name('gallery-albums.store');

        Route::get(
            '/album-galeri/{galleryAlbum}/edit',
            [GalleryAlbumController::class, 'edit']
        )->name('gallery-albums.edit');

        Route::put(
            '/album-galeri/{galleryAlbum}',
            [GalleryAlbumController::class, 'update']
        )->name('gallery-albums.update');

        Route::delete(
            '/album-galeri/{galleryAlbum}',
            [GalleryAlbumController::class, 'destroy']
        )->name('gallery-albums.destroy');

        /*
        |--------------------------------------------------------------------------
        | Gallery Media
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/album-galeri/{galleryAlbum}/media',
            [GalleryMediaController::class, 'store']
        )->name('gallery-media.store');

        Route::put(
            '/album-galeri/{galleryAlbum}/media/{galleryMedia}',
            [GalleryMediaController::class, 'update']
        )->name('gallery-media.update');

        Route::delete(
            '/album-galeri/{galleryAlbum}/media/{galleryMedia}',
            [GalleryMediaController::class, 'destroy']
        )->name('gallery-media.destroy');

        /*
        |--------------------------------------------------------------------------
        | Contact Messages
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/pesan',
            [ContactMessageController::class, 'index']
        )->name('contact-messages.index');

        Route::get(
            '/pesan/{contactMessage}',
            [ContactMessageController::class, 'show']
        )->name('contact-messages.show');

        Route::patch(
            '/pesan/{contactMessage}/read',
            [ContactMessageController::class, 'markRead']
        )->name('contact-messages.read');

        Route::patch(
            '/pesan/{contactMessage}/unread',
            [ContactMessageController::class, 'markUnread']
        )->name('contact-messages.unread');

        Route::delete(
            '/pesan/{contactMessage}',
            [ContactMessageController::class, 'destroy']
        )->name('contact-messages.destroy');

        /*
        |--------------------------------------------------------------------------
        | Members
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/anggota',
            [MemberController::class, 'index']
        )->name('members.index');

        Route::get(
            '/anggota/create',
            [MemberController::class, 'create']
        )->name('members.create');

        Route::post(
            '/anggota',
            [MemberController::class, 'store']
        )->name('members.store');

        Route::get(
            '/anggota/{member}/edit',
            [MemberController::class, 'edit']
        )->name('members.edit');

        Route::put(
            '/anggota/{member}',
            [MemberController::class, 'update']
        )->name('members.update');
    });