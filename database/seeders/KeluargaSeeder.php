<?php

namespace Database\Seeders;

use App\Models\Keluarga;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
class KeluargaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_lengkap' => 'Gung Aji', 'hubungan' => 'Ayah', 'tanggal_lahir' => '1972-08-28', 'telepon' => '081234567890', 'email' => 'gungaji@example.com', 'nik' => '320101198005150001'],
            ['nama_lengkap' => 'Bu Jro', 'hubungan' => 'Ibu', 'tanggal_lahir' => '1977-01-01', 'telepon' => '081298765432', 'email' => 'bujro@example.com', 'nik' => '320101198208200002'],
            ['nama_lengkap' => 'Gunggek Saras', 'hubungan' => 'Anak Pertama', 'tanggal_lahir' => '2004-12-25', 'telepon' => '082112345678', 'email' => 'gunggeksaras@example.com', 'nik' => '320101200501100003'],
            ['nama_lengkap' => 'Gunggek Widya', 'hubungan' => 'Anak Kedua', 'tanggal_lahir' => '2006-06-30', 'telepon' => '082139008234', 'email' => 'gunggekwidya@example.com', 'nik' => '320101200501100004'],
            ['nama_lengkap' => 'Gung Lanang', 'hubungan' => 'Anak Ketiga', 'tanggal_lahir' => '2010-03-01', 'telepon' => '089575735817', 'email' => 'gunglanang@example.com', 'nik' => '320101200501100005'],
            ['nama_lengkap' => 'Gunggek Cantika', 'hubungan' => 'Anak Keempat', 'tanggal_lahir' => '2012-06-16', 'telepon' => '087827797940', 'email' => 'gunggekcantika@example.com', 'nik' => '320101200501100006'],
        ];

        foreach ($data as $item) {
            Keluarga::create($item);
        }
    }
}