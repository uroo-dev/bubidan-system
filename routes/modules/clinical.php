<?php

use App\Http\Controllers\Clinical\AncExaminationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('/klinis/anc', [AncExaminationController::class, 'index'])->name('anc.index');
    Route::get('/klinis/anc/create', [AncExaminationController::class, 'create'])->name('anc.create');
    Route::post('/klinis/anc', [AncExaminationController::class, 'store'])->name('anc.store');
    Route::get('/klinis/anc/{ancExamination}', [AncExaminationController::class, 'show'])->name('anc.show');
    Route::get('/klinis/anc/{ancExamination}/edit', [AncExaminationController::class, 'edit'])->name('anc.edit');
    Route::patch('/klinis/anc/{ancExamination}', [AncExaminationController::class, 'update'])->name('anc.update');
});
