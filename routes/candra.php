<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TipeKamarController;
use App\Http\Controllers\TamuController;

Route::middleware(['auth', 'role:resepsionis'])->group(function () {
    Route::resource('tipe-kamar', TipeKamarController::class)
        ->except(['show'])
        ->parameters(['tipe-kamar' => 'id']);

    Route::resource('tamu', TamuController::class)
        ->except(['show'])
        ->parameters(['tamu' => 'id']);
});
