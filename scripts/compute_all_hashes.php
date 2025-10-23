<?php
$hashKey = 'R4h4s14';
$relations = [
    'Ayah' => ['Ayah', 'AYAH', 'ayah'],
    'Ibu' => ['Ibu', 'IBU', 'ibu'],
    'Anak Pertama' => ['Anak Pertama', 'ANAK PERTAMA', 'anak pertama', 'anak-pertama', 'ANAK-PERTAMA'],
    'Anak Kedua' => ['Anak Kedua', 'ANAK KEDUA', 'anak kedua', 'anak-kedua', 'ANAK-KEDUA'],
    'Anak Ketiga' => ['Anak Ketiga', 'ANAK KETIGA', 'anak ketiga', 'anak-ketiga', 'ANAK-KETIGA'],
    'Anak Keempat' => ['Anak Keempat', 'ANAK KEEMPAT', 'anak keempat', 'anak-keempat', 'ANAK-KEEMPAT']
];

foreach ($relations as $base => $variations) {
    echo "\n=== $base ===\n";
    foreach ($variations as $var) {
        $hash = strtoupper(hash('sha256', $var . $hashKey));
        echo "$var => $hash\n";
    }
}