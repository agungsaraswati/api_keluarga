<?php

namespace App\Http\Controllers;

use App\Models\Keluarga; // 1. Import Model Keluarga agar bisa mengambil data
use Illuminate\Http\Request;
use Illuminate\View\View;   // 2. Import class View karena kita akan mengembalikan tampilan HTML

class KeluargaWebController extends Controller
{
    /**
     * Menampilkan daftar semua anggota keluarga ke halaman web.
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        // Langkah 1: Ambil semua data dari tabel 'keluargas' menggunakan Model
        $daftarKeluarga = Keluarga::all();

        // Langkah 2: Kirim data tersebut ke sebuah file 'view'
        // 'keluarga.index' artinya kita akan memanggil file:
        // resources/views/keluarga/index.blade.php
        // Data dikirim dalam bentuk array, di mana 'keluargas' akan menjadi nama variabel di file view
        return view('keluarga.index', [
            'keluargas' => $daftarKeluarga
        ]);
    }
}

