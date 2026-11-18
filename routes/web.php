<?php

use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::middleware('log.request')->group(function () {
    Route::get('/', [SupplierController::class, 'index'])->name('suppliers.index');

    Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');

    Route::put('/suppliers/{id}', [SupplierController::class, 'update'])->name('suppliers.update');

    Route::delete('/suppliers/{id}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');
});
