<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\Pelanggan;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Sistem Informasi Pengaduan Pelanggan PDAM Desa Pulau Aro
|--------------------------------------------------------------------------
*/

// Publik
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/cek-status', [BerandaController::class, 'cekStatus'])->name('cek-status');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
});
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// Pelanggan
Route::middleware(['auth', 'role:pelanggan'])->prefix('pelanggan')->name('pelanggan.')->group(function () {
    Route::get('/dashboard', Pelanggan\DashboardController::class)->name('dashboard');
    Route::get('/pengaduan', [Pelanggan\PengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/buat', [Pelanggan\PengaduanController::class, 'create'])->name('pengaduan.create');
    Route::post('/pengaduan', [Pelanggan\PengaduanController::class, 'store'])->name('pengaduan.store');
    Route::get('/pengaduan/{pengaduan}', [Pelanggan\PengaduanController::class, 'show'])->name('pengaduan.show');

    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'password'])->name('profil.password');
});

// Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', Admin\DashboardController::class)->name('dashboard');

    Route::get('/pengaduan', [Admin\PengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/{pengaduan}', [Admin\PengaduanController::class, 'show'])->name('pengaduan.show');
    Route::post('/pengaduan/{pengaduan}/tanggapan', [Admin\PengaduanController::class, 'tanggapan'])->name('pengaduan.tanggapan');
    Route::delete('/pengaduan/{pengaduan}', [Admin\PengaduanController::class, 'destroy'])->name('pengaduan.destroy');

    Route::resource('pelanggan', Admin\PelangganController::class)->except('show');

    Route::get('/laporan', [Admin\LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [Admin\LaporanController::class, 'cetak'])->name('laporan.cetak');
    Route::get('/laporan/pdf', [Admin\LaporanController::class, 'pdf'])->name('laporan.pdf');

    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'password'])->name('profil.password');
});
