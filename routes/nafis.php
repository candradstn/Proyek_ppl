<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Khusus Resepsionis
Route::middleware(['auth', 'role:resepsionis'])->group(function () {
    Route::get('/dashboard', fn () => view('home'))->name('dashboard');

});
