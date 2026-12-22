<?php

use App\Http\Controllers\Reminders\ReminderController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('/pengingat', [ReminderController::class, 'index'])->name('reminders.index');
});
