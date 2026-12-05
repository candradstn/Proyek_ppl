<?php
require __DIR__.'/candra.php';
require __DIR__.'/nafis.php';
require __DIR__.'/rangga.php';

use App\Models\Kamar;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Guest — read-only melihat kamar kosong)
Route::get('/', function () {
    $kamarKosong = Kamar::with('tipeKamar')
        ->where('status_kamar', 'Tersedia')
        ->orderBy('nomor_kamar')
        ->get();

    return view('welcome', compact('kamarKosong'));
})->name('katalog');

Auth::routes();

// Khusus Resepsionis
Route::middleware(['auth', 'role:resepsionis'])->group(function () {
    Route::get('/dashboard', fn () => 'Halaman Dashboard Resepsionis (OK)')->name('dashboard');
});

// Khusus Housekeeper (dan Resepsionis jika perlu memantau)
Route::middleware(['auth', 'role:housekeeper,resepsionis'])->group(function () {
    Route::get('/cleaning', fn () => 'Halaman Cleaning Housekeeper (OK)')->name('cleaning.index');
});

// Khusus Tamu yang sudah login
Route::middleware(['auth', 'role:tamu'])->group(function () {
    Route::get('/booking', fn () => 'Halaman Booking Tamu Online (OK)')->name('booking.index');
});
