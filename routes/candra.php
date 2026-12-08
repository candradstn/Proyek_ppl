<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TipeKamarController;
use App\Http\Controllers\TamuController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\CheckInController;

Route::middleware(['auth', 'role:resepsionis'])->group(function () {
    Route::resource('tipe-kamar', TipeKamarController::class)
        ->except(['show'])
        ->parameters(['tipe-kamar' => 'id']);

    Route::resource('tamu', TamuController::class)
        ->except(['show'])
        ->parameters(['tamu' => 'id']);
});

Route::middleware(['auth', 'role:tamu'])->group(function () {
    Route::get('/booking', [ReservasiController::class, 'bookingIndex'])->name('booking.index');
    Route::post('/booking', [ReservasiController::class, 'storeOnline'])->name('booking.store');
    Route::get('/booking/sukses/{kodeBooking}', [ReservasiController::class, 'bookingSukses'])->name('booking.sukses');
    Route::get('/reservasi-saya', [ReservasiController::class, 'riwayatSaya'])->name('reservasi.saya');
});

Route::middleware(['auth', 'role:resepsionis'])->group(function () {
    Route::resource('tipe-kamar', TipeKamarController::class)
        ->except(['show'])
        ->parameters(['tipe-kamar' => 'id']);

    Route::resource('tamu', TamuController::class)
        ->except(['show'])
        ->parameters(['tamu' => 'id']);

    Route::get('/reservasi', [ReservasiController::class, 'index'])->name('reservasi.index');
    Route::post('/reservasi/walk-in', [ReservasiController::class, 'storeWalkIn'])->name('reservasi.walkin.store');
    Route::patch('/reservasi/{id}/verifikasi', [ReservasiController::class, 'verifikasi'])->name('reservasi.verifikasi');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/cek-kamar-tersedia', [ReservasiController::class, 'cekKamarTersedia'])
        ->name('kamar.cek-tersedia');
});

Route::get('/check-in', [CheckInController::class, 'index'])->name('check-in.index');
Route::get('/check-in/{id}/proses', [CheckInController::class, 'create'])->name('check-in.create');
Route::post('/check-in/{id}/proses', [CheckInController::class, 'store'])->name('check-in.store');
