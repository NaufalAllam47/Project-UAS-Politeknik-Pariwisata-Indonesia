<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FasilitasController as AdminFasilitasController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\JadwalPmbController as AdminJadwalPmbController;
use App\Http\Controllers\Admin\MitraIndustriController as AdminMitraIndustriController;
use App\Http\Controllers\Admin\PendaftarPmbController as AdminPendaftarPmbController;
use App\Http\Controllers\Admin\PengaturanController as AdminPengaturanController;
use App\Http\Controllers\Admin\PesanKontakController as AdminPesanKontakController;
use App\Http\Controllers\Admin\ProgramStudiController as AdminProgramStudiController;
use App\Http\Controllers\Admin\TourPackageController as AdminTourPackageController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KarierController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\PendaftaranPmbController;
use App\Http\Controllers\PmbController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\TourPackageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/profil', [ProfilController::class, 'index'])->name('profil');

Route::get('/prodi', [ProdiController::class, 'index'])->name('prodi.index');
Route::get('/prodi/{programStudi:slug}', [ProdiController::class, 'show'])->name('prodi.show');

Route::get('/pmb', [PmbController::class, 'index'])->name('pmb');
Route::get('/pmb/daftar', [PendaftaranPmbController::class, 'create'])->name('pmb.daftar.form');
Route::post('/pmb/daftar', [PendaftaranPmbController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('pmb.daftar.store');
Route::get('/pmb/daftar/sukses', [PendaftaranPmbController::class, 'sukses'])->name('pmb.daftar.sukses');

Route::get('/wisata-edukasi', [TourPackageController::class, 'index'])->name('wisata-edukasi.index');
Route::get('/wisata-edukasi/{tourPackage:slug}', [TourPackageController::class, 'show'])->name('wisata-edukasi.show');

Route::get('/galeri', [GalleryController::class, 'index'])->name('galeri.index');

Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{berita:slug}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/karier', [KarierController::class, 'index'])->name('karier.index');

Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
Route::post('/kontak', [KontakController::class, 'store'])->name('kontak.store');

/*
|--------------------------------------------------------------------------
| Panel Admin (CMS)
|--------------------------------------------------------------------------
| admin  : akses penuh (konten, master data, pengguna, pengaturan)
| editor : dashboard, berita, galeri, paket wisata edukasi, pesan kontak
*/

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.submit');

    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        Route::middleware('role:admin,editor')->group(function () {
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

            Route::resource('berita', AdminBeritaController::class)
                ->except(['show'])
                ->parameters(['berita' => 'berita']);
            Route::resource('galeri', AdminGalleryController::class)->except(['show']);
            Route::resource('tour-packages', AdminTourPackageController::class)
                ->except(['show'])
                ->parameters(['tour-packages' => 'tourPackage']);

            Route::get('pesan', [AdminPesanKontakController::class, 'index'])->name('pesan.index');
            Route::get('pesan/{pesan}', [AdminPesanKontakController::class, 'show'])->name('pesan.show');
            Route::patch('pesan/{pesan}/status', [AdminPesanKontakController::class, 'updateStatus'])->name('pesan.status');
            Route::delete('pesan/{pesan}', [AdminPesanKontakController::class, 'destroy'])
                ->middleware('role:admin')
                ->name('pesan.destroy');
        });

        Route::middleware('role:admin')->group(function () {
            Route::resource('prodi', AdminProgramStudiController::class)
                ->except(['show'])
                ->parameters(['prodi' => 'programStudi']);
            Route::resource('fasilitas', AdminFasilitasController::class)
                ->except(['show'])
                ->parameters(['fasilitas' => 'fasilitas']);
            Route::resource('jadwal-pmb', AdminJadwalPmbController::class)
                ->except(['show'])
                ->parameters(['jadwal-pmb' => 'jadwalPmb']);
            Route::resource('mitra', AdminMitraIndustriController::class)
                ->except(['show'])
                ->parameters(['mitra' => 'mitraIndustri']);
            Route::resource('users', AdminUserController::class)->except(['show']);

            Route::get('pendaftar', [AdminPendaftarPmbController::class, 'index'])->name('pendaftar.index');
            Route::get('pendaftar/{pendaftar}', [AdminPendaftarPmbController::class, 'show'])->name('pendaftar.show');
            Route::patch('pendaftar/{pendaftar}/status', [AdminPendaftarPmbController::class, 'updateStatus'])->name('pendaftar.status');
            Route::delete('pendaftar/{pendaftar}', [AdminPendaftarPmbController::class, 'destroy'])->name('pendaftar.destroy');

            Route::get('pengaturan', [AdminPengaturanController::class, 'index'])->name('pengaturan.index');
            Route::put('pengaturan', [AdminPengaturanController::class, 'update'])->name('pengaturan.update');
        });
    });
});
