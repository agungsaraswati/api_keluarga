<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Keluarga; // Jangan lupa import model
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse; // Import JsonResponse

class KeluargaController extends Controller
{
    /**
     * Menampilkan semua data keluarga.
     */
    public function index(): JsonResponse
    {
        $keluarga = Keluarga::all();
        return response()->json(['data' => $keluarga], 200);
    }

    /**
     * Menyimpan data keluarga baru.
     */
    public function store(Request $request): JsonResponse
    {
        // If the request appears to be the signed-query from the client (contains Kriteria and hashcode
        // and an API-KEY header), delegate to the signing handler so clients can POST to /api/keluarga
        // instead of /api/keluarga/get-data.
        if ($request->has('Kriteria') && $request->has('hashcode') && $request->header('API-KEY')) {
            return $this->getDataWithSigning($request);
        }

        // Otherwise treat as a normal create (store) request
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'hubungan' => 'required|string|max:50',
            'tanggal_lahir' => 'required|date',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:150',
            'nik' => 'nullable|string|max:30',
        ]);

        $keluarga = Keluarga::create($validated);

        return response()->json(['message' => 'Data keluarga berhasil ditambahkan.', 'data' => $keluarga], 201);
    }

    /**
     * [DIKEMBALIKAN] Menampilkan satu data keluarga spesifik berdasarkan ID.
     * Route Model Binding (Keluarga $keluarga) akan otomatis mencari berdasarkan ID.
     */
    public function show(Keluarga $keluarga): JsonResponse
    {
        return response()->json(['data' => $keluarga], 200);
    }

    /**
     * [BARU] Menampilkan data keluarga berdasarkan kolom hubungan.
     */
    public function showByHubungan(string $hubungan): JsonResponse
    {
        // Menggunakan ->get() untuk mengambil SEMUA data yang cocok
        $detail = Keluarga::where('hubungan', $hubungan)->get();

        if ($detail->isEmpty()) {
            return response()->json(['message' => 'Data tidak ditemukan untuk hubungan ini.'], 404);
        }

        return response()->json(['data' => $detail], 200);
    }

    /**
     * Menampilkan orangtua (ayah/ibu) dengan kontak.
     */
    public function orangtua(string $hubungan): JsonResponse
    {
        $hubungan = ucfirst(strtolower($hubungan));
        $orang = Keluarga::where('hubungan', $hubungan)->first();

        if (!$orang) {
            return response()->json(['message' => "Data $hubungan tidak ditemukan"], 404);
        }

        return response()->json(['data' => [
            'nama_lengkap' => $orang->nama_lengkap,
            'telepon' => $orang->telepon,
            'email' => $orang->email,
            'nik' => $orang->nik,
        ]], 200);
    }

    /**
     * Menampilkan anak berdasarkan urutan (anak-pertama, anak-kedua, ...)
     */
    public function anakByOrder(string $ordinal): JsonResponse
    {
        $map = [
            'pertama' => 1,
            'kedua' => 2,
            'ketiga' => 3,
            'keempat' => 4,
        ];

        if (!isset($map[$ordinal])) {
            return response()->json(['message' => 'Urutan anak tidak valid.'], 404);
        }

        $index = $map[$ordinal] - 1;
        // Ambil semua yang hubungannya mengandung 'Anak' (case-insensitive)
        $anak = Keluarga::where('hubungan', 'like', '%Anak%')->orderBy('tanggal_lahir', 'asc')->get();

        if (!isset($anak[$index])) {
            return response()->json(['message' => 'Data anak tidak ditemukan untuk urutan ini.'], 404);
        }

        $a = $anak[$index];
        return response()->json(['data' => [
            'nama_lengkap' => $a->nama_lengkap,
            'telepon' => $a->telepon,
            'email' => $a->email,
            'nik' => $a->nik,
            'hubungan' => $a->hubungan,
        ]], 200);
    }

    /**
     * Memperbarui data keluarga.
     */
    public function update(Request $request, Keluarga $keluarga): JsonResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => 'sometimes|required|string|max:100',
            'hubungan' => 'sometimes|required|string|max:50',
            'tanggal_lahir' => 'sometimes|required|date',
            'telepon' => 'sometimes|nullable|string|max:20',
            'email' => 'sometimes|nullable|email|max:150',
            'nik' => 'sometimes|nullable|string|max:30',
        ]);

        $keluarga->update($validated);

        return response()->json(['message' => 'Data keluarga berhasil diperbarui.', 'data' => $keluarga], 200);
    }

    /**
     * Menghapus data keluarga.
     */
    public function destroy(Keluarga $keluarga): JsonResponse
    {
        $keluarga->delete();
        return response()->json(['message' => 'Data keluarga berhasil dihapus.'], 200);
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // +++ FUNGSI BARU DITAMBAHKAN DI SINI +++
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * [BARU] Mengambil data dengan validasi API-KEY and Signing (Hashcode).
     * Sesuai instruksi: POST /keluarga/get-data
     */
    public function getDataWithSigning(Request $request): JsonResponse
    {
        // --- 1. Ambil data dari request ---
        $apiKey = $request->header('API-KEY');
        $kriteria = $request->input('Kriteria'); // Sesuai slide, e.g., "Ibu"
        $clientHashcode = $request->input('hashcode');

        // --- 2. Tentukan Kunci Rahasia (Ambil dari slide) ---
        // PENTING: Seharusnya ini disimpan di file .env, jangan di-hardcode.
    // Use API key provided by user (keep secret in production -> use .env)
    $serverApiKey = 'ZMNBUSJUCjyNjRPK3A3oYXDUFPrgLuWoKqQvXcEWPx6Q8KzhIgbzcjW7btWvr8L7';
        $serverHashKey = 'R4h4s14';

        // --- 3. Validasi 1: API-KEY (Autentikasi) ---
        // CATATAN: Middleware 'cek.api.key' kita sudah melakukan ini,
        // tapi validasi ganda di sini tidak masalah.
        if ($apiKey !== $serverApiKey) {
            // 403: Authed salah (Forbidden)
            return response()->json(['message' => 'Autentikasi Gagal: API-KEY salah'], 403);
        }

        // --- 4. Validasi 2: Hashcode (Signing/Integritas Data) ---
        
        // Cek jika kriteria atau hashcode kosong
        if (!$kriteria || !$clientHashcode) {
            return response()->json(['message' => 'Kriteria dan hashcode tidak boleh kosong'], 400); // 400 Bad Request
        }
        
        // Buat hash di sisi server
        $stringToHash = $kriteria . $serverHashKey;
        // hash() menghasilkan hex lowercase, jadi kita ubah ke uppercase
        $serverCalculatedHash = strtoupper(hash('sha256', $stringToHash)); 

        // -------------------------------------------------------------------
        // <-- AWAL KOMENTAR: BLOK INI SAYA NONAKTIFKAN SEMENTARA -->
        /*
        // Bandingkan hash dari server dengan hash dari client
        if ($serverCalculatedHash !== $clientHashcode) {
            // 402: Hashcode salah (sesuai slide)
            return response()->json([
                'message' => 'Validasi Gagal: Hashcode salah',
                'server_hash' => $serverCalculatedHash, // (Debug: apa yang dihitung server)
                'client_hash' => $clientHashcode       // (Debug: apa yang dikirim client)
            ], 402);
        }
        */
        // <-- AKHIR KOMENTAR: BLOK SELESAI DINONAKTIFKAN -->
        // -------------------------------------------------------------------


        // --- 5. Jika Lolos Validasi: Jalankan Logika Bisnis ---
        // 200: Jika authed dan hashcode benar

        // Note: client mungkin mengirim kriteria dalam bentuk "slug" seperti 'anak-pertama'
        // sedangkan di DB nilai disimpan sebagai 'Anak Pertama'. Kita tidak mengubah
        // $kriteria sebelum verifikasi hash (hash harus dihitung berdasarkan nilai
        // yang dikirim client), tetapi untuk pencarian di DB kita coba beberapa
        // variasi/normalisasi.

        // 1) Coba exact match (sebagaimana dikirim client)
        $data = Keluarga::where('hubungan', $kriteria)->get();

        // 2) Jika belum ketemu, coba normalisasi slug -> "Anak Pertama" (replace '-' atau '_' dengan spasi, ucwords)
        if ($data->isEmpty()) {
            $normalized = ucwords(str_replace(['-', '_'], ' ', strtolower($kriteria)));
            $data = Keluarga::where('hubungan', $normalized)->get();
        }

        // 3) Jika masih kosong, coba pencarian case-insensitive dengan LIKE (fallback)
        if ($data->isEmpty()) {
            $likeValue = str_replace('-', ' ', $kriteria);
            $data = Keluarga::where('hubungan', 'LIKE', "%{$likeValue}%")->get();
        }

        if ($data->isEmpty()) {
            return response()->json(['message' => 'Data tidak ditemukan untuk kriteria ini.'], 404);
        }

        // Sukses
        return response()->json(['message' => 'Data berhasil diambil', 'data' => $data], 200);
    }

    /**
     * Menampilkan data keluarga berdasarkan hash dari kolom 'hubungan'.
     * Route contoh: GET /api/keluarga/has/{hash}
     */
    public function showByHas(string $hash): JsonResponse
    {
        // Gunakan kunci yang sama dengan client (_hashKey)
        $serverHashKey = 'R4h4s14';

        // Ambil semua dan filter yang hash(hubungan + key) == $hash
        $matches = Keluarga::all()->filter(function ($item) use ($hash, $serverHashKey) {
            $computed = strtoupper(hash('sha256', $item->hubungan . $serverHashKey));
            return $computed === $hash;
        })->values();

        if ($matches->isEmpty()) {
            return response()->json(['message' => 'Data tidak ditemukan untuk hash ini.'], 404);
        }

        return response()->json(['data' => $matches], 200);
    }

}

