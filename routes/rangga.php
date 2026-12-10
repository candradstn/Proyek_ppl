<?php

use App\Http\Controllers\ChannelReservasiController;
use App\Http\Controllers\CleaningKamarController;
use App\Http\Controllers\JenisDendaController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

// Data Master Jenis Denda & Channel Reservasi (Khusus Admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('jenis-denda', JenisDendaController::class)
        ->except(['show'])
        ->parameters(['jenis-denda' => 'id']);

    Route::resource('channel-reservasi', ChannelReservasiController::class)
        ->except(['show'])
        ->parameters(['channel-reservasi' => 'id']);
});

// Laporan Operasional & Pendapatan (Khusus Admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');
});

// Cleaning Kamar (Khusus Housekeeper)
Route::middleware(['auth', 'role:housekeeper'])->group(function () {
    Route::get('/cleaning', [CleaningKamarController::class, 'index'])
        ->name('cleaning.index');
    Route::patch('/cleaning/{id}/mulai', [CleaningKamarController::class, 'mulai'])
        ->name('cleaning.mulai');
    Route::patch('/cleaning/{id}/selesai', [CleaningKamarController::class, 'selesai'])
        ->name('cleaning.selesai');
});
