<?php

use App\Http\Controllers\Auth\PortalLoginController;
use App\Http\Controllers\Portal\ActivationController;
use App\Http\Controllers\Portal\PatientAccountController;
use App\Http\Controllers\Portal\PortalController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    // Portal pasien (hanya-baca)
    Route::get('/portal', [PortalController::class, 'dashboard'])->name('portal.dashboard');
    Route::get('/portal/kehamilan', [PortalController::class, 'kehamilan'])->name('portal.kehamilan');
    Route::get('/portal/pemeriksaan', [PortalController::class, 'pemeriksaan'])->name('portal.pemeriksaan');
    Route::get('/portal/kesehatan', [PortalController::class, 'kesehatan'])->name('portal.kesehatan');
    Route::get('/portal/kb-imunisasi', [PortalController::class, 'kbImunisasi'])->name('portal.kb-imunisasi');
    Route::get('/portal/tagihan', [PortalController::class, 'tagihan'])->name('portal.tagihan');
});

Route::prefix('portal')->group(function () {
    // Aktivasi akun pasien (tidak memerlukan auth)
    Route::get('/aktivasi/{token}', [ActivationController::class, 'show'])->name('portal.aktivasi.show');
    Route::post('/aktivasi', [ActivationController::class, 'activate'])->name('portal.activate');

    // Login dengan nomor HP (tidak memerlukan auth)
    Route::get('/masuk', [PortalLoginController::class, 'show'])->name('portal.login');
    Route::post('/masuk', [PortalLoginController::class, 'login'])->name('portal.login.post');
});

// Route untuk admin/bidan membuat akun pasien (memerlukan auth)
Route::middleware(['auth'])->prefix('portal/akun')->group(function () {
    Route::post('/', [PatientAccountController::class, 'store'])->name('portal.accounts.store');
});
