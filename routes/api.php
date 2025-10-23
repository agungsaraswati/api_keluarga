<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\KeluargaController;

// Rute spesifik untuk setiap hubungan
// Kita tetap memanggil fungsi 'showByHubungan',
// tapi kita memberikan nilai default untuk parameter 'hubungan'
// Orangtua kontak (nama + telepon/email/nik)
Route::post('/keluarga/ayah', [KeluargaController::class, 'orangtua'])->defaults('hubungan', 'Ayah');
Route::post('/keluarga/ibu', [KeluargaController::class, 'orangtua'])->defaults('hubungan', 'Ibu');

// Anak berdasarkan urutan: /keluarga/anak/pertama, /keluarga/anak/kedua, ...
Route::post('/keluarga/anak/{ordinal}', [KeluargaController::class, 'anakByOrder'])
	->where('ordinal', 'pertama|kedua|ketiga|keempat');

// Rute ini dipertahankan untuk fungsionalitas CRUD standar
// seperti GET /keluarga (dengan/tanpa signing), POST /keluarga, dll.
Route::apiResource('/keluarga', KeluargaController::class);

// Rute untuk menampilkan data berdasarkan hash
Route::get('keluarga/has/{hash}', [KeluargaController::class, 'showByHas']);

// Route untuk menerima POST dengan signing dari client Flutter / other clients
Route::post('keluarga/get-data', [KeluargaController::class, 'getDataWithSigning']);

