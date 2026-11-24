<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\ZonasiRakController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\PerawatanController;
use App\Http\Controllers\SupplierController;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\LogRequestMiddleware;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Rute CRUD Data Barang (Devan)
Route::resource('barang', BarangController::class)->middleware('auth');

// Grup Rute Terproteksi Login
Route::middleware('auth')->group(function () {
    // Rute CRUD Zonasi & Rak Gudang (Alden)
    Route::get('/zonasi', [ZonasiRakController::class, 'index'])->name('zonasi.index');
    Route::get('/zonasi/tambah', [ZonasiRakController::class, 'create'])->name('zonasi.create');
    Route::post('/zonasi', [ZonasiRakController::class, 'store'])->name('zonasi.store');
    Route::get('/zonasi/{id}/edit', [ZonasiRakController::class, 'edit'])->name('zonasi.edit');
    Route::put('/zonasi/{id}', [ZonasiRakController::class, 'update'])->name('zonasi.update');
    Route::delete('/zonasi/{id}', [ZonasiRakController::class, 'destroy'])->name('zonasi.destroy');

    // Rute Kendaraan & Perawatan (Darryl)
    Route::get('/kendaraan', [KendaraanController::class, 'index'])->name('kendaraan.index');
    Route::post('/kendaraan', [KendaraanController::class, 'store'])->name('kendaraan.store');

    Route::middleware(RoleMiddleware::class . ':admin')->group(function () {
        Route::post('/perawatan', [PerawatanController::class, 'store'])->name('perawatan.store');
        Route::get('/kendaraan/{kendaraan}/edit', [KendaraanController::class, 'edit'])->name('kendaraan.edit');
        Route::put('/kendaraan/{kendaraan}', [KendaraanController::class, 'update'])->name('kendaraan.update');
        Route::delete('/kendaraan/{kendaraan}', [KendaraanController::class, 'destroy'])->name('kendaraan.destroy');
        Route::delete('/perawatan/{perawatan}', [PerawatanController::class, 'destroy'])->name('perawatan.destroy');
    });

    // Rute CRUD Supplier (Ibnu)
    Route::middleware(LogRequestMiddleware::class)->group(function () {
        Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
        Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
        Route::put('/suppliers/{id}', [SupplierController::class, 'update'])->name('suppliers.update');
        Route::delete('/suppliers/{id}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');
    });
});