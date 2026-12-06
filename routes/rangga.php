<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JenisDendaController;
use App\Http\Controllers\ChannelReservasiController;
use App\Http\Controllers\CleaningKamarController;
use App\Http\Controllers\LaporanController;

// 1. Khusus Resepsionis (M5, M6, dan Laporan)
Route::middleware(['auth', 'role:resepsionis'])->group(function () {
    Route::resource('jenis-denda', JenisDendaController::class)
        ->except(['show'])
        ->parameters(['jenis-denda' => 'id']);

    Route::resource('channel-reservasi', ChannelReservasiController::class)
        ->except(['show'])
        ->parameters(['channel-reservasi' => 'id']);

    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');
});

// 2. Monitoring Cleaning Kamar (Bisa diakses Housekeeper & Resepsionis)
Route::middleware(['auth', 'role:housekeeper,resepsionis'])->group(function () {
    Route::get('/cleaning-kamar', [CleaningKamarController::class, 'index'])
        ->name('cleaning-kamar.index');
});

// 3. Eksekusi Cleaning Kamar (Khusus Housekeeper)
Route::middleware(['auth', 'role:housekeeper'])->group(function () {
    Route::patch('/cleaning-kamar/{id}/mulai', [CleaningKamarController::class, 'mulai'])
        ->name('cleaning-kamar.mulai');
    Route::patch('/cleaning-kamar/{id}/selesai', [CleaningKamarController::class, 'selesai'])
        ->name('cleaning-kamar.selesai');
});
