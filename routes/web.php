<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KeluargaWebController; // Pastikan ini ada

Route::get('/', function () {
    return view('welcome');
});

// Rute inilah yang akan kita gunakan
Route::get('/keluarga', [KeluargaWebController::class, 'index'])->name('keluarga.index');

