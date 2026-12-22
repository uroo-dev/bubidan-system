<?php

use App\Http\Controllers\Immunizations\ImmunizationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('/imunisasi', [ImmunizationController::class, 'index'])->name('immunizations.index');
    Route::get('/imunisasi/create', [ImmunizationController::class, 'create'])->name('immunizations.create');
    Route::post('/imunisasi', [ImmunizationController::class, 'store'])->name('immunizations.store');
    Route::get('/imunisasi/{immunization}', [ImmunizationController::class, 'show'])->name('immunizations.show');
    Route::get('/imunisasi/{immunization}/edit', [ImmunizationController::class, 'edit'])->name('immunizations.edit');
    Route::patch('/imunisasi/{immunization}', [ImmunizationController::class, 'update'])->name('immunizations.update');
    Route::delete('/imunisasi/{immunization}', [ImmunizationController::class, 'destroy'])->name('immunizations.destroy');
});
