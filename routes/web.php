<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StudentProjectController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PublicPortalController;
use Illuminate\Support\Facades\Route;

// Public Portal Routes
Route::get('/', [PublicPortalController::class, 'home'])->name('home');
Route::get('/profil', [PublicPortalController::class, 'profile'])->name('profile');

Route::get('/program-studi', [PublicPortalController::class, 'studyPrograms'])->name('study-programs.index');
Route::get('/program-studi/{slug}', [PublicPortalController::class, 'studyProgramDetail'])->name('study-programs.show');

Route::get('/fasilitas', [PublicPortalController::class, 'facilities'])->name('facilities.index');
Route::get('/fasilitas/{slug}', [PublicPortalController::class, 'facilityDetail'])->name('facilities.show');

Route::get('/berita', [PublicPortalController::class, 'news'])->name('news.index');
Route::get('/berita/{slug}', [PublicPortalController::class, 'newsDetail'])->name('news.show');

Route::get('/pengumuman', [PublicPortalController::class, 'announcements'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [PublicPortalController::class, 'announcementDetail'])->name('announcements.show');

// Special Module: Student Projects Portfolio with Tags
Route::get('/portofolio', [PublicPortalController::class, 'portfolio'])->name('portfolio.index');
Route::get('/portofolio/{slug}', [PublicPortalController::class, 'portfolioDetail'])->name('portfolio.show');

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Admin & Editor Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,editor'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('news', NewsController::class)->except(['show']);
    Route::resource('announcements', AnnouncementController::class)->except(['show']);
    Route::resource('projects', StudentProjectController::class)->except(['show']);
    Route::resource('tags', TagController::class)->except(['show']);

    // Admin-Only Routes (Editor receives HTTP 403)
    Route::middleware('role:admin')->group(function () {
        Route::resource('study-programs', StudyProgramController::class)->except(['show']);
        Route::resource('facilities', FacilityController::class)->except(['show']);
        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::resource('users', UserController::class)->except(['show']);
    });
});
