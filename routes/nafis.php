<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\MetodePembayaranController;
use App\Http\Controllers\FolioController;
use App\Http\Controllers\CheckOutController;



// Khusus Resepsionis
Route::middleware(['auth', 'role:resepsionis'])->group(function () {
    Route::get('/dashboard', fn () => view('home'))->name('dashboard');
    Route::resource('kamar', KamarController::class)
    ->except(['show'])
    ->parameters(['kamar' => 'id']);

Route::resource('metode-pembayaran', MetodePembayaranController::class)
    ->except(['show'])
    ->parameters(['metode-pembayaran' => 'id']);
    Route::get('/folios', [FolioController::class, 'index'])
    ->name('folio.index');

Route::get('/folios/{id}/checkout', [CheckOutController::class, 'show'])
    ->name('checkout.show');

Route::post('/folios/{id}/checkout', [CheckOutController::class, 'store'])
    ->name('checkout.store');

});

Route::middleware(['auth', 'role:housekeeper,resepsionis'])->group(function () {
    Route::get('/cleaning/inspection', function () {
        return view('cleaning.inspection', [
            'kamarMenungguInspeksi' => [],
        ]);
    })->name('cleaning.inspection');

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
