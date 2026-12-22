<?php

use App\Http\Controllers\Visits\VisitController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('/kunjungan', [VisitController::class, 'index'])->name('visits.index');
    Route::get('/kunjungan/create', [VisitController::class, 'create'])->name('visits.create');
    Route::post('/kunjungan', [VisitController::class, 'store'])->name('visits.store');
    Route::get('/kunjungan/{visit}', [VisitController::class, 'show'])->name('visits.show');
    Route::get('/kunjungan/{visit}/edit', [VisitController::class, 'edit'])->name('visits.edit');
    Route::patch('/kunjungan/{visit}', [VisitController::class, 'update'])->name('visits.update');
    Route::patch('/kunjungan/{visit}/status', [VisitController::class, 'updateStatus'])->name('visits.update-status');
    Route::delete('/kunjungan/{visit}', [VisitController::class, 'destroy'])->name('visits.destroy');
});
