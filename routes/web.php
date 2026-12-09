<?php

require __DIR__.'/candra.php';
require __DIR__.'/nafis.php';
require __DIR__.'/rangga.php';

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Guest — read-only melihat kamar kosong)

Auth::routes();

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index'])
        ->name('dashboard');
});
