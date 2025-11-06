<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\KeluargaController;
use App\Http\Controllers\Api\LoginController; // <-- TAMBAHAN 1: Import LoginController

/*
|--------------------------------------------------------------------------
| Rute Publik (Tidak Perlu Keamanan)
|--------------------------------------------------------------------------
*/

// TAMBAHAN 2: Rute untuk Login (harus publik, tanpa middleware)
Route::post('/login', [LoginController::class, 'login']);


/*
|--------------------------------------------------------------------------
| Rute Aman (Perlu Keamanan)
|--------------------------------------------------------------------------
*/

// Rute spesifik untuk setiap hubungan
// Kita tetap memanggil fungsi 'showByHubungan',
// tapi kita memberikan nilai default untuk parameter 'hubungan'
// Orangtua kontak (nama + telepon/email/nik)
Route::post('/keluarga/ayah', [KeluargaController::class, 'orangtua'])
    ->defaults('hubungan', 'Ayah')
    ->middleware(['auth:api', 'cek.api.key']); // <-- TAMBAHAN 3: Perintah Keamanan

Route::post('/keluarga/ibu', [KeluargaController::class, 'orangtua'])
    ->defaults('hubungan', 'Ibu')
    ->middleware(['auth:api', 'cek.api.key']); // <-- TAMBAHAN 3: Perintah Keamanan

// Anak berdasarkan urutan: /keluarga/anak/pertama, /keluarga/anak/kedua, ...
Route::post('/keluarga/anak/{ordinal}', [KeluargaController::class, 'anakByOrder'])
    ->where('ordinal', 'pertama|kedua|ketiga|keempat')
    ->middleware(['auth:api', 'cek.api.key']); // <-- TAMBAHAN 3: Perintah Keamanan

// Rute ini dipertahankan untuk fungsionalitas CRUD standar
// seperti GET /keluarga (dengan/tanpa signing), POST /keluarga, dll.
// PENTING: POST /keluarga akan memanggil method 'store' di controller Anda
Route::apiResource('/keluarga', KeluargaController::class)
    ->middleware(['auth:api', 'cek.api.key']); // <-- TAMBAHAN 3: Perintah Keamanan

// Rute untuk menampilkan data berdasarkan hash
Route::get('keluarga/has/{hash}', [KeluargaController::class, 'showByHas'])
    ->middleware(['auth:api', 'cek.api.key']); // <-- TAMBAHAN 3: Perintah Keamanan

// Route 'keluarga/get-data' SUDAH DIHAPUS sesuai permintaan Anda.

