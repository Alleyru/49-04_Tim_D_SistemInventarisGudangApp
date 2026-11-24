<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\ZonasiRakController;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Rute CRUD Data Barang (Devan)
Route::resource('barang', BarangController::class)->middleware('auth');

// Rute CRUD Zonasi & Rak Gudang (Alden)
Route::middleware('auth')->group(function () {
    Route::get('/zonasi', [ZonasiRakController::class, 'index'])->name('zonasi.index');
    Route::get('/zonasi/tambah', [ZonasiRakController::class, 'create'])->name('zonasi.create');
    Route::post('/zonasi', [ZonasiRakController::class, 'store'])->name('zonasi.store');
    Route::get('/zonasi/{id}/edit', [ZonasiRakController::class, 'edit'])->name('zonasi.edit');
    Route::put('/zonasi/{id}', [ZonasiRakController::class, 'update'])->name('zonasi.update');
    Route::delete('/zonasi/{id}', [ZonasiRakController::class, 'destroy'])->name('zonasi.destroy');
});