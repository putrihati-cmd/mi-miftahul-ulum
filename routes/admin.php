<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PpdbController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\ExtracurricularController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\CurriculumController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes - MI Miftahul Ulum Tegalsari
|--------------------------------------------------------------------------
|
| Routes untuk admin panel (memerlukan autentikasi)
|
*/

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Posts CRUD
    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
    
    // Pages CRUD (edit only)
    Route::get('/pages', [PageController::class, 'index'])->name('pages.index');
    Route::get('/pages/{page}/edit', [PageController::class, 'edit'])->name('pages.edit');
    Route::put('/pages/{page}', [PageController::class, 'update'])->name('pages.update');
    
    // PPDB Management
    Route::get('/ppdb', [PpdbController::class, 'index'])->name('ppdb.index');
    Route::get('/ppdb/export', [PpdbController::class, 'export'])->name('ppdb.export');
    Route::get('/ppdb/{ppdb}', [PpdbController::class, 'show'])->name('ppdb.show');
    Route::patch('/ppdb/{ppdb}/status', [PpdbController::class, 'updateStatus'])->name('ppdb.updateStatus');
    Route::delete('/ppdb/{ppdb}', [PpdbController::class, 'destroy'])->name('ppdb.destroy');

    // =========================================
    // SNP MODULES
    // =========================================
    
    // Teachers CRUD
    Route::resource('teachers', TeacherController::class)->except(['show']);
    
    // Galleries CRUD
    Route::resource('galleries', GalleryController::class)->except(['show']);
    Route::delete('/galleries/image/{image}', [GalleryController::class, 'deleteImage'])->name('galleries.image.delete');
    
    // Achievements CRUD
    Route::resource('achievements', AchievementController::class)->except(['show']);
    
    
    // Extracurriculars CRUD
    Route::resource('extracurriculars', ExtracurricularController::class)->except(['show']);
    
    // Facilities CRUD
    Route::resource('facilities', FacilityController::class)->except(['show']);
    
    // Curriculum Management
    Route::prefix('curriculum')->name('curriculum.')->group(function () {
        // Structure
        Route::get('/structure', [CurriculumController::class, 'structureIndex'])->name('structure.index');
        Route::post('/structure', [CurriculumController::class, 'structureStore'])->name('structure.store');
        Route::put('/structure/{structure}', [CurriculumController::class, 'structureUpdate'])->name('structure.update');
        Route::delete('/structure/{structure}', [CurriculumController::class, 'structureDestroy'])->name('structure.destroy');
        
        // Calendar
        Route::get('/calendar', [CurriculumController::class, 'calendarIndex'])->name('calendar.index');
        Route::post('/calendar', [CurriculumController::class, 'calendarStore'])->name('calendar.store');
        Route::delete('/calendar/{event}', [CurriculumController::class, 'calendarDestroy'])->name('calendar.destroy');
        
        // Documents
        Route::get('/documents', [CurriculumController::class, 'documentIndex'])->name('documents.index');
        Route::post('/documents', [CurriculumController::class, 'documentStore'])->name('documents.store');
        Route::delete('/documents/{document}', [CurriculumController::class, 'documentDestroy'])->name('documents.destroy');
    });

    // Settings Management
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('index');
        Route::get('/general', [\App\Http\Controllers\Admin\SettingController::class, 'general'])->name('general');
        Route::put('/general', [\App\Http\Controllers\Admin\SettingController::class, 'updateGeneral'])->name('general.update');
        Route::get('/whatsapp', [\App\Http\Controllers\Admin\SettingController::class, 'whatsapp'])->name('whatsapp');
        Route::put('/whatsapp', [\App\Http\Controllers\Admin\SettingController::class, 'updateWhatsapp'])->name('whatsapp.update');
        Route::get('/social-media', [\App\Http\Controllers\Admin\SettingController::class, 'socialMedia'])->name('social-media');
        Route::put('/social-media', [\App\Http\Controllers\Admin\SettingController::class, 'updateSocialMedia'])->name('social-media.update');
        Route::get('/statistics', [\App\Http\Controllers\Admin\SettingController::class, 'statistics'])->name('statistics');
        Route::put('/statistics', [\App\Http\Controllers\Admin\SettingController::class, 'updateStatistics'])->name('statistics.update');
        Route::get('/privacy-policy', [\App\Http\Controllers\Admin\SettingController::class, 'privacyPolicy'])->name('privacy-policy');
        Route::put('/privacy-policy', [\App\Http\Controllers\Admin\SettingController::class, 'updatePrivacyPolicy'])->name('privacy-policy.update');
    });
});

