<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Modul aplikasi BUBIDAN
require __DIR__.'/modules/patients.php';
require __DIR__.'/modules/visits.php';
require __DIR__.'/modules/clinical.php';
require __DIR__.'/modules/immunizations.php';
require __DIR__.'/modules/referrals.php';
require __DIR__.'/modules/reminders.php';
require __DIR__.'/modules/billing.php';
require __DIR__.'/modules/stock.php';
require __DIR__.'/modules/reports.php';
require __DIR__.'/modules/portal.php';

require __DIR__.'/auth.php';
