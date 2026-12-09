<?php

use App\Http\Controllers\CheckInController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\TamuController;
use App\Http\Controllers\TipeKamarController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:tamu'])->group(function () {
    Route::get('/booking', [ReservasiController::class, 'bookingIndex'])->name('booking.index');
    Route::post('/booking', [ReservasiController::class, 'bookingStore'])->name('booking.store');
    Route::get('/booking/bayar/{kodeBooking}', [ReservasiController::class, 'bookingBayar'])->name('booking.bayar');
    Route::post('/booking/bayar/{kodeBooking}', [ReservasiController::class, 'bookingBayarStore'])->name('booking.bayar.store');
    Route::get('/booking/sukses/{kodeBooking}', [ReservasiController::class, 'bookingSukses'])->name('booking.sukses');
    Route::get('/reservasi-saya', [ReservasiController::class, 'riwayatSaya'])->name('reservasi.saya');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('tipe-kamar', TipeKamarController::class)
        ->except(['show'])
        ->parameters(['tipe-kamar' => 'id']);
});

Route::middleware(['auth', 'role:admin,resepsionis'])->group(function () {
    Route::resource('tamu', TamuController::class)
        ->except(['show'])
        ->parameters(['tamu' => 'id']);
});

Route::middleware(['auth', 'role:resepsionis'])->group(function () {
    Route::get('/reservasi', [ReservasiController::class, 'index'])->name('reservasi.index');
    Route::post('/reservasi/walk-in', [ReservasiController::class, 'walkInStore'])->name('reservasi.walkin.store');

    Route::get('/check-in', [CheckInController::class, 'index'])->name('check-in.index');
    Route::get('/check-in/{id}/proses', [CheckInController::class, 'create'])->name('check-in.create');
    Route::post('/check-in/{id}/proses', [CheckInController::class, 'store'])->name('check-in.store');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/cek-kamar-tersedia', [ReservasiController::class, 'cekKamarTersedia'])
        ->name('kamar.cek-tersedia');
});
