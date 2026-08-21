<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TempatPklController;
use App\Http\Controllers\PengajuanPklController;
use App\Http\Controllers\PemetaanPklController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\LoginController;

// Halaman Landing Page Utama (Terbuka untuk siapa saja)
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

    /**
     * ==========================================
     * 1. HAK AKSES KHUSUS SISWA
     * ==========================================
     */
    Route::resource('pengajuan-pkl', PengajuanPklController::class)->middleware('role:siswa');


    /**
     * ==========================================
     * 2. HAK AKSES KHUSUS GURU
     * ==========================================
     */
    Route::get('guru/validasi-pengajuan', [PemetaanPklController::class, 'validasi'])->name('guru.validasi')->middleware('role:guru');
    Route::resource('pemetaan-pkl', PemetaanPklController::class)->middleware('role:guru');


    /**
     * ==========================================
     * 3. HAK AKSES KHUSUS ADMIN
     * ==========================================
     */
    Route::resource('users', UserController::class)->middleware('role:admin');
    Route::resource('tempat-pkl', TempatPklController::class)->middleware('role:admin');
    Route::get('pantau-pengajuan', [TempatPklController::class, 'pantauPengajuan'])->name('admin.pantau')->middleware('role:admin');
    Route::get('cetak-pemetaan', [TempatPklController::class, 'cetakPemetaan'])->name('admin.cetak')->middleware('role:admin');

});
