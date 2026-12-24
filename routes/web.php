<?php

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KarierController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\PmbController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\TourPackageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/profil', [ProfilController::class, 'index'])->name('profil');

Route::get('/prodi', [ProdiController::class, 'index'])->name('prodi.index');
Route::get('/prodi/{programStudi:slug}', [ProdiController::class, 'show'])->name('prodi.show');

Route::get('/pmb', [PmbController::class, 'index'])->name('pmb');

Route::get('/wisata-edukasi', [TourPackageController::class, 'index'])->name('wisata-edukasi.index');
Route::get('/wisata-edukasi/{tourPackage:slug}', [TourPackageController::class, 'show'])->name('wisata-edukasi.show');

Route::get('/galeri', [GalleryController::class, 'index'])->name('galeri.index');

Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{berita:slug}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/karier', [KarierController::class, 'index'])->name('karier.index');

Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
Route::post('/kontak', [KontakController::class, 'store'])->name('kontak.store');
