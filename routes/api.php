<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssetController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Digunakan untuk kebutuhan pihak ketiga (Mobile Apps/Frontend lain) [cite: 36]
*/

// Endpoint untuk mengambil data hasil rekapitulasi (bukan data mentah) 
Route::get('/reports', [AssetController::class, 'getApiReport']);

// Endpoint untuk melakukan transaksi via API dengan validasi yang sama [cite: 38]
Route::post('/transaction', [AssetController::class, 'pinjamBarang']);