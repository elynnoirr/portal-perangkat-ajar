<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\MaterialTypeController;
use App\Http\Controllers\Admin\TeachingMaterialController;
use App\Http\Controllers\Admin\SiteProfileController;

// Public Portal Routes
Route::get('/', [PortalController::class, 'home'])->name('home');
Route::get('/profil', [PortalController::class, 'profile'])->name('profile');

Route::get('/program-studi', [PortalController::class, 'studyPrograms'])->name('study-programs.index');
Route::get('/program-studi/{slug}', [PortalController::class, 'studyProgramDetail'])->name('study-programs.show');

Route::get('/perangkat-ajar', [PortalController::class, 'teachingMaterials'])->name('teaching-materials.index');
Route::get('/perangkat-ajar/{slug}', [PortalController::class, 'teachingMaterialDetail'])->name('teaching-materials.show');
Route::get('/perangkat-ajar/{slug}/unduh', [PortalController::class, 'downloadMaterial'])->name('teaching-materials.download');

Route::get('/berita', [PortalController::class, 'news'])->name('news.index');
Route::get('/berita/{slug}', [PortalController::class, 'newsDetail'])->name('news.show');

Route::get('/pengumuman', [PortalController::class, 'announcements'])->name('announcements.index');
Route::get('/fasilitas', [PortalController::class, 'facilities'])->name('facilities.index');

// Admin Auth Routes
Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Protected Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::resource('news', NewsController::class)->names('news');
    Route::resource('announcements', AnnouncementController::class)->names('announcements');
    Route::resource('study-programs', StudyProgramController::class)->names('study-programs');
    Route::resource('facilities', FacilityController::class)->names('facilities');
    Route::resource('material-types', MaterialTypeController::class)->names('material-types');
    Route::resource('teaching-materials', TeachingMaterialController::class)->names('teaching-materials');

    Route::get('/site-profiles', [SiteProfileController::class, 'index'])->name('site-profiles.index');
    Route::get('/site-profiles/edit', [SiteProfileController::class, 'edit'])->name('site-profiles.edit');
    Route::put('/site-profiles', [SiteProfileController::class, 'update'])->name('site-profiles.update');
});
