<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormatNomorSuratController;
use App\Http\Controllers\KodeKlasifikasiController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WilayahKerjaController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->middleware('throttle:6,1')->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Application Routes
Route::middleware(['auth'])->group(function () {
    // Dashboard, Panduan, & Account Password
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/panduan', [DashboardController::class, 'panduan'])->name('panduan');
    Route::get('/password', [AuthController::class, 'showChangePasswordForm'])->name('password.edit');
    Route::put('/password', [AuthController::class, 'updatePassword'])->name('password.update');
    Route::get('/pengaturan/format-nomor-surat', [FormatNomorSuratController::class, 'edit'])->name('format-nomor.edit');
    Route::put('/pengaturan/format-nomor-surat', [FormatNomorSuratController::class, 'update'])->name('format-nomor.update');

    // Print, Export, Attachment, Recap & API Routes
    Route::get('/surats/rekap-klasifikasi', [SuratController::class, 'rekapKlasifikasi'])->name('surats.rekap-klasifikasi');
    Route::get('/surats/rekap-klasifikasi/cetak', [SuratController::class, 'cetakRekapKlasifikasi'])->name('surats.cetak-rekap-klasifikasi');
    Route::get('/surats/cetak', [SuratController::class, 'cetak'])->name('surats.cetak');
    Route::get('/surats/export', [SuratController::class, 'export'])->name('surats.export');
    Route::get('/surats/{surat}/cetak-lembar', [SuratController::class, 'cetakLembar'])->name('surats.cetak-lembar');
    Route::get('/surats/{surat}/lampiran', [SuratController::class, 'lampiran'])->name('surats.lampiran');
    Route::get('/api/live-search', [SuratController::class, 'liveSearch'])->name('api.live-search');

    // Resource Routes
    Route::resource('surats', SuratController::class);
    Route::resource('users', UserController::class)->except(['show']);
    Route::resource('wilayah-kerja', WilayahKerjaController::class)->except(['show']);
    Route::resource('kode-klasifikasi', KodeKlasifikasiController::class)->except(['show']);
    Route::resource('pegawai', PegawaiController::class)->except(['show']);
});
