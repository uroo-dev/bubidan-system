<?php

use App\Http\Controllers\Patients\PatientController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('/pasien', [PatientController::class, 'index'])->name('patients.index');
    Route::get('/pasien/create', [PatientController::class, 'create'])->name('patients.create');
    Route::post('/pasien', [PatientController::class, 'store'])->name('patients.store');
    Route::get('/pasien/{patient}', [PatientController::class, 'show'])->name('patients.show');
    Route::get('/pasien/{patient}/edit', [PatientController::class, 'edit'])->name('patients.edit');
    Route::patch('/pasien/{patient}', [PatientController::class, 'update'])->name('patients.update');
    Route::delete('/pasien/{patient}', [PatientController::class, 'destroy'])->name('patients.destroy');
});
