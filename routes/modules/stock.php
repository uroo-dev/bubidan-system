<?php

use App\Http\Controllers\Stock\ItemController;
use App\Http\Controllers\Stock\StockMovementController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('/stok', [ItemController::class, 'index'])->name('items.index');
    Route::get('/stok/create', [ItemController::class, 'create'])->name('items.create');
    Route::post('/stok', [ItemController::class, 'store'])->name('items.store');
    Route::get('/stok/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
    Route::patch('/stok/{item}', [ItemController::class, 'update'])->name('items.update');
    Route::delete('/stok/{item}', [ItemController::class, 'destroy'])->name('items.destroy');
    Route::post('/stok/masuk', [StockMovementController::class, 'receive'])->name('stock.receive');
    Route::post('/stok/koreksi', [StockMovementController::class, 'adjust'])->name('stock.adjust');
});
