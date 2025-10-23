<?php
$hashKey = 'R4h4s14';

function computeHash($kriteria) {
    global $hashKey;
    return strtoupper(hash('sha256', $kriteria . $hashKey));
}

$variations = [
    'Ayah' => ['Ayah', 'AYAH', 'ayah'],
    'Ibu' => ['Ibu', 'IBU', 'ibu'],
    'Anak-Pertama' => ['Anak-Pertama', 'ANAK-PERTAMA', 'anak-pertama'],
    'Anak-Kedua' => ['Anak-Kedua', 'ANAK-KEDUA', 'anak-kedua'],
    'Anak-Ketiga' => ['Anak-Ketiga', 'ANAK-KETIGA', 'anak-ketiga'],
    'Anak-Keempat' => ['Anak-Keempat', 'ANAK-KEEMPAT', 'anak-keempat']
];

foreach ($variations as $base => $cases) {
    echo "\n=== $base ===\n";
    foreach ($cases as $case) {
        echo "$case => " . computeHash($case) . "\n";
    }
}