<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AssetController; 
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// --- RUTE API UNTUK POSTMAN (DI LUAR AUTH) ---
// Postman akan menembak rute ini tanpa perlu login
Route::post('/pinjam-barang', [AssetController::class, 'pinjamBarang'])->name('pinjam.barang');
Route::post('/kembali-barang/{id}', [AssetController::class, 'kembalikanBarang'])->name('kembalikan.barang');

// --- RUTE UNTUK BROWSER (BUTUH AUTH) ---
Route::get('/dashboard', [AssetController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute administratif yang tetap butuh login di web
    Route::post('/assets/store', [AssetController::class, 'store'])->name('assets.store');
    Route::delete('/assets/{id}', [AssetController::class, 'destroy'])->name('assets.destroy');
});

require __DIR__.'/auth.php';