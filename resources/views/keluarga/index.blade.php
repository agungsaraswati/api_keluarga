<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Anggota Keluarga</title>
    {{-- Menggunakan Tailwind CSS bawaan Laravel 11 --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Penataan gaya sederhana jika Vite tidak berjalan */
        body { font-family: sans-serif; background-color: #f3f4f6; color: #1f2937; padding: 2rem; }
        .container { max-width: 800px; margin: auto; background: white; padding: 2rem; border-radius: 0.5rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h1 { font-size: 1.5rem; font-weight: bold; margin-bottom: 1.5rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.75rem; text-align: left; border-bottom: 1px solid #e5e7eb; }
        th { background-color: #f9fafb; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Daftar Anggota Keluarga</h1>

        <table>
            <thead>
                <tr>
                    <th>Nama Lengkap</th>
                    <th>Hubungan</th>
                    <th>Tanggal Lahir</th>
                </tr>
            </thead>
            <tbody>
                {{-- Ini adalah perulangan Blade untuk menampilkan data dari controller --}}
                @forelse ($keluargas as $anggota)
                    <tr>
                        <td>{{ $anggota->nama_lengkap }}</td>
                        <td>{{ $anggota->hubungan }}</td>
                        {{-- Format tanggal agar lebih mudah dibaca --}}
                        <td>{{ \Carbon\Carbon::parse($anggota->tanggal_lahir)->format('d F Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">Tidak ada data untuk ditampilkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>