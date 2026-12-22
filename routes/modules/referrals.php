<?php

use App\Http\Controllers\Referrals\ReferralController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('/rujukan', [ReferralController::class, 'index'])->name('referrals.index');
    Route::get('/rujukan/create', [ReferralController::class, 'create'])->name('referrals.create');
    Route::post('/rujukan', [ReferralController::class, 'store'])->name('referrals.store');
    Route::get('/rujukan/{referral}', [ReferralController::class, 'show'])->name('referrals.show');
    Route::get('/rujukan/{referral}/edit', [ReferralController::class, 'edit'])->name('referrals.edit');
    Route::patch('/rujukan/{referral}', [ReferralController::class, 'update'])->name('referrals.update');
    Route::patch('/rujukan/{referral}/feedback', [ReferralController::class, 'updateFeedback'])->name('referrals.feedback');
    Route::get('/rujukan/{referral}/cetak', [ReferralController::class, 'printPdf'])->name('referrals.print');
    Route::delete('/rujukan/{referral}', [ReferralController::class, 'destroy'])->name('referrals.destroy');
});
