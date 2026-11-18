<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ZonasiRakController;

// Halaman utama mengarah ke halaman login Breeze
Route::get('/', function () {
    return view('auth.login');
});

// Grup rute yang diproteksi sistem Autentikasi (Wajib Login)
Route::middleware(['auth', 'verified'])->group(function () {
    // Rute dashboard default Breeze diarahkan langsung ke Zonasi Rak
    Route::get('/dashboard', [ZonasiRakController::class, 'index'])->name('dashboard');

    // Rute CRUD Zonasi & Rak Gudang
    Route::get('/zonasi', [ZonasiRakController::class, 'index'])->name('zonasi.index');
    Route::get('/zonasi/tambah', [ZonasiRakController::class, 'create'])->name('zonasi.create');
    Route::post('/zonasi', [ZonasiRakController::class, 'store'])->name('zonasi.store');
    Route::get('/zonasi/{id}/edit', [ZonasiRakController::class, 'edit'])->name('zonasi.edit');
    Route::put('/zonasi/{id}', [ZonasiRakController::class, 'update'])->name('zonasi.update');
    Route::delete('/zonasi/{id}', [ZonasiRakController::class, 'destroy'])->name('zonasi.destroy');
});

require __DIR__.'/auth.php';