<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortalController;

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
