<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PpdbController;
use App\Http\Controllers\PpdbRegistrationController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\AchievementController;
use App\Http\Controllers\ExtracurricularController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CurriculumController;
use App\Http\Controllers\ParentPortalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - MI Miftahul Ulum Tegalsari
|--------------------------------------------------------------------------
*/

// =========================================
// HOMEPAGE
// =========================================
Route::get('/', [HomeController::class, 'index'])->name('home');

// =========================================
// HALAMAN STATIS (Blade langsung)
// =========================================
Route::get('/profil', fn () => view('profil'))->name('profil');
Route::get('/visi-misi', fn () => view('visi-misi'))->name('visi-misi');
Route::get('/kontak', fn () => view('kontak'))->name('kontak');

// =========================================
// GURU & STAFF
// =========================================
Route::get('/guru-staff', [TeacherController::class, 'index'])->name('guru-staff.index');
Route::get('/guru-staff/{teacher:slug}', [TeacherController::class, 'show'])->name('guru-staff.show');

// =========================================
// GALERI
// =========================================
Route::get('/galeri', [GalleryController::class, 'index'])->name('galeri.index');
Route::get('/galeri/{gallery:slug}', [GalleryController::class, 'show'])->name('galeri.show');

// =========================================
// PRESTASI
// =========================================
Route::get('/prestasi', [AchievementController::class, 'index'])->name('prestasi.index');
Route::get('/prestasi/{achievement:slug}', [AchievementController::class, 'show'])->name('prestasi.show');

// =========================================
// EKSTRAKURIKULER
// =========================================
Route::get('/ekstrakurikuler', [ExtracurricularController::class, 'index'])->name('ekskul.index');
Route::get('/ekstrakurikuler/{extracurricular:slug}', [ExtracurricularController::class, 'show'])->name('ekskul.show');

// =========================================
// FASILITAS
// =========================================
Route::get('/fasilitas', [FacilityController::class, 'index'])->name('fasilitas.index');
Route::get('/fasilitas/{slug}', [FacilityController::class, 'show'])->name('fasilitas.show');

// =========================================
// KURIKULUM
// =========================================
Route::get('/kurikulum', [CurriculumController::class, 'index'])->name('kurikulum.index');
Route::get('/kalender-akademik', [CurriculumController::class, 'calendar'])->name('kurikulum.calendar');
Route::get('/dokumen-kurikulum', [CurriculumController::class, 'documents'])->name('kurikulum.documents');
Route::get('/dokumen-kurikulum/{slug}', [CurriculumController::class, 'showDocument'])->name('kurikulum.document');

// =========================================
// PORTAL ORANG TUA (Authenticated)
// =========================================
Route::prefix('portal-orangtua')->middleware('auth')->name('parent.')->group(function () {
    Route::get('/dashboard', [ParentPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/presensi/{student}', [ParentPortalController::class, 'attendance'])->name('attendance');
    Route::get('/nilai/{student}', [ParentPortalController::class, 'grades'])->name('grades');
    Route::get('/komunikasi', [ParentPortalController::class, 'messages'])->name('messages');
    Route::post('/komunikasi/kirim', [ParentPortalController::class, 'sendMessage'])->name('messages.send');
});

// =========================================
// PPDB (Public)
// =========================================
Route::get('/ppdb', [PpdbController::class, 'index'])->name('ppdb');
Route::get('/ppdb/daftar', [PpdbRegistrationController::class, 'create'])->name('ppdb.daftar');
Route::post('/ppdb/daftar', [PpdbRegistrationController::class, 'store'])->name('ppdb.daftar.store');
Route::get('/ppdb/sukses', [PpdbRegistrationController::class, 'success'])->name('ppdb.sukses');

// =========================================
// KONTEN DINAMIS - LIST
// =========================================
Route::get('/cerita', [PostController::class, 'stories'])->name('cerita.index');
Route::get('/artikel', [PostController::class, 'articles'])->name('artikel.index');
Route::get('/pengumuman', [PostController::class, 'announcements'])->name('pengumuman.index');

// =========================================
// HALAMAN LEGAL
// =========================================
Route::get('/kebijakan-privasi', function () {
    $content = \App\Models\Setting::get('privacy_policy', '<h2>Kebijakan Privasi</h2><p>Konten belum tersedia.</p>');
    return view('legal.privacy-policy', compact('content'));
})->name('privacy-policy');

Route::get('/syarat-ketentuan', function () {
    $content = \App\Models\Setting::get('terms_of_service', '<h2>Syarat dan Ketentuan</h2><p>Konten belum tersedia.</p>');
    return view('legal.terms', compact('content'));
})->name('terms');

// Legacy route - redirect ke cerita
Route::get('/berita', fn () => redirect()->route('cerita.index'))->name('berita');

// =========================================
// KONTEN DINAMIS - DETAIL
// =========================================
Route::get('/cerita/{slug}', [PostController::class, 'showStory'])->name('cerita.show');
Route::get('/artikel/{slug}', [PostController::class, 'showArticle'])->name('artikel.show');
Route::get('/pengumuman/{slug}', [PostController::class, 'showAnnouncement'])->name('pengumuman.show');

// =========================================
// BREEZE AUTH PROFILE
// =========================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// =========================================
// HALAMAN DINAMIS DARI DATABASE (harus di akhir)
// =========================================
Route::get('/{slug}', [PageController::class, 'show'])
    ->where('slug', '^(?!cerita|artikel|pengumuman|profil|visi-misi|kontak|ppdb|login|register|logout|admin|guru-staff|galeri|prestasi|ekstrakurikuler|kurikulum|kalender-akademik|dokumen-kurikulum|portal-orangtua).*$')
    ->name('page.show');

require __DIR__.'/auth.php';
