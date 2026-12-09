<?php

use App\Http\Controllers\CheckOutController;
use App\Http\Controllers\FolioController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\MetodePembayaranController;
use App\Http\Controllers\ReservasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KatalogController::class, 'index'])->name('katalog');

// CRUD Master Kamar & Metode Pembayaran (Admin & Resepsionis)
Route::middleware(['auth', 'role:admin,resepsionis'])->group(function () {
    Route::resource('kamar', KamarController::class)
        ->except(['show'])
        ->parameters(['kamar' => 'id']);

    Route::resource('metode-pembayaran', MetodePembayaranController::class)
        ->except(['show'])
        ->parameters(['metode-pembayaran' => 'id']);
});

// Khusus Resepsionis
Route::middleware(['auth', 'role:resepsionis'])->group(function () {
    Route::get('/folios', [FolioController::class, 'index'])
        ->name('folio.index');

    Route::get('/folios/{id}/checkout', [CheckOutController::class, 'show'])
        ->name('checkout.show');

    Route::post('/folios/{id}/checkout', [CheckOutController::class, 'store'])
        ->name('checkout.store');
});

Route::get('/kamar/{id}/detail', [KamarController::class, 'show'])
    ->name('kamar.detail');

Route::middleware(['auth', 'role:housekeeper,resepsionis'])->group(function () {

    // Hanya untuk melihat layout form; belum menyimpan laporan
    Route::get('/cleaning/report-preview', function () {
        return view('cleaning.report');
    })->name('cleaning.report.preview');

    // Tugas membersihkan kamar setelah Check-Out
    Route::get('/cleaning', function () {
        return view('cleaning.index');
    })->name('cleaning.index');

    Route::get('/cleaning/inspection', [FolioController::class, 'inspection'])
        ->name('cleaning.inspection');

    Route::get('/folios/{id}', [FolioController::class, 'show'])
        ->name('folio.show');

    Route::post('/folios/{id}/details', [FolioController::class, 'storeDetail'])
        ->name('folio.details.store');

});

Route::middleware(['auth', 'role:tamu'])->group(function () {
    Route::get('/booking', [ReservasiController::class, 'bookingIndex'])
        ->name('booking.index');

    // Route::post('/booking', [ReservasiController::class, 'storeOnline']) ->name('booking.store');
});
