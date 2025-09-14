<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\RoleMiddleware;

use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\KartuKeluargaController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\WargaController;
use App\Http\Controllers\Admin\PagesController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StrukturOrganisasiController;
use App\Http\Controllers\Admin\DokumenController;


use App\Http\Controllers\HomeController;



Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/pegawai', [HomeController::class, 'indexPegawai'])->name('pegawai.index');
Route::get('/faq', [HomeController::class, 'indexFaq'])->name('faq.index');
Route::get('/berita', [HomeController::class, 'indexBerita'])->name('berita.index');
Route::get('/informasi', [HomeController::class, 'indexPage'])->name('informasi.index');
Route::get('/kegiatan', [HomeController::class, 'indexkegiatan'])->name('kegiatan.index');
Route::get('/berita/{slug}', [HomeController::class, 'detailBerita'])->name('berita.detail');
Route::get('/informasi/{slug}', [HomeController::class, 'detailPage'])->name('page.detail');
Route::get('/kegiatan/{id}', [HomeController::class, 'detailKegiatan'])->name('kegiatan.detail');

Route::middleware(['auth', RoleMiddleware::class . ':admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::resource('kegiatan', KegiatanController::class);
        Route::resource('media', MediaController::class);
        Route::resource('kartu-keluarga', KartuKeluargaController::class);
        Route::resource('berita', BeritaController::class);
        Route::resource('warga', WargaController::class);
        Route::resource('pages', PagesController::class);
        Route::resource('faq', FaqController::class);
        Route::resource('setting', SettingController::class);
        Route::resource('struktur', StrukturOrganisasiController::class);
       Route::resource('dokumen', DokumenController::class)->parameters([
            'dokumen' => 'dokumen' // Gunakan nama yang sama
        ]);

        // Add other admin routes here
    });

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
