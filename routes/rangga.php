<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JenisDendaController;
use App\Http\Controllers\ChannelReservasiController;
use App\Http\Controllers\CleaningKamarController;
use App\Http\Controllers\LaporanController;

// Khusus Resepsionis (M5, M6, dan Laporan)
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

// Monitoring Cleaning Kamar (Housekeeper & Resepsionis)
Route::middleware(['auth', 'role:housekeeper,resepsionis'])->group(function () {
    Route::get('/cleaning', [CleaningKamarController::class, 'index'])
        ->name('cleaning.index');
});

// Eksekusi Cleaning Kamar (Khusus Housekeeper)
Route::middleware(['auth', 'role:housekeeper'])->group(function () {
    Route::patch('/cleaning/{id}/mulai', [CleaningKamarController::class, 'mulai'])
        ->name('cleaning.mulai');
    Route::patch('/cleaning/{id}/selesai', [CleaningKamarController::class, 'selesai'])
        ->name('cleaning.selesai');
});
