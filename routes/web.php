<?php

require __DIR__.'/candra.php';
require __DIR__.'/nafis.php';
require __DIR__.'/rangga.php';

use App\Http\Controllers\HomeController;
use App\Models\Kamar;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Guest — read-only melihat kamar kosong)

Auth::routes();

// Dashboard Admin & Resepsionis
Route::middleware(['auth', 'role:admin,resepsionis'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index'])
        ->name('dashboard');
});

// Khusus Housekeeper (dan Resepsionis jika perlu memantau)
Route::middleware(['auth', 'role:housekeeper,resepsionis'])->group(function () {});
