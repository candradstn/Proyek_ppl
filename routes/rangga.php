<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JenisDendaController;
use App\Http\Controllers\ChannelReservasiController;
use App\Http\Controllers\CleaningKamarController;

// Grup khusus Resepsionis (M5: Jenis Denda & M6: Channel Reservasi)
Route::middleware(['auth', 'role:resepsionis'])->group(function () {
    Route::resource('jenis-denda', JenisDendaController::class)
        ->except(['show'])
        ->parameters(['jenis-denda' => 'id']);

    Route::resource('channel-reservasi', ChannelReservasiController::class)
        ->except(['show'])
        ->parameters(['channel-reservasi' => 'id']);
});

// Bisa diakses Housekeeper & Resepsionis (tanpa spasi setelah koma)
Route::middleware(['auth', 'role:housekeeper,resepsionis'])->group(function () {
    Route::get('/cleaning-kamar', [CleaningKamarController::class, 'index'])
        ->name('cleaning-kamar.index');
});

// Khusus Housekeeper untuk mengubah status pembersihan
Route::middleware(['auth', 'role:housekeeper'])->group(function () {
    Route::patch('/cleaning-kamar/{id}/mulai', [CleaningKamarController::class, 'mulai'])
        ->name('cleaning-kamar.mulai');
    Route::patch('/cleaning-kamar/{id}/selesai', [CleaningKamarController::class, 'selesai'])
        ->name('cleaning-kamar.selesai');
});
