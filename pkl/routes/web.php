<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TempatPklController;
use App\Http\Controllers\PengajuanPklController;
use App\Http\Controllers\PemetaanPklController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\LoginController;

// Halaman Landing Page Utama
Route::get('/', function () {
    return view('welcome');
});

// Kelompok Rute Khusus Pengguna yang BELUM LOGIN (Guest)
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Kelompok Rute Khusus Pengguna yang SUDAH LOGIN (Auth)
Route::middleware(['auth'])->group(function () {

    // Tombol Keluar Sistem
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // 1. SISWA
    Route::resource('pengajuan-pkl', PengajuanPklController::class);

    // 2. GURU
    Route::get('guru/validasi-pengajuan', [PemetaanPklController::class, 'validasi'])->name('guru.validasi');
    Route::resource('pemetaan-pkl', PemetaanPklController::class);

    // 3. ADMIN
    Route::resource('users', UserController::class);
    Route::resource('tempat-pkl', TempatPklController::class);
    Route::get('pantau-pengajuan', [TempatPklController::class, 'pantauPengajuan'])->name('admin.pantau');
    Route::get('cetak-pemetaan', [TempatPklController::class, 'cetakPemetaan'])->name('admin.cetak');

});
