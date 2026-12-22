<?php

use App\Http\Controllers\Billing\InvoiceController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('/kasir', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/kasir/create', [InvoiceController::class, 'create'])->name('invoices.create');
    Route::post('/kasir', [InvoiceController::class, 'store'])->name('invoices.store');
    Route::get('/kasir/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
    Route::patch('/kasir/{invoice}/bayar', [InvoiceController::class, 'pay'])->name('invoices.pay');
});
