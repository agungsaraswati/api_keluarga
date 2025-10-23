<?php
$hashKey = 'R4h4s14';

// Function to compute hash exactly as needed (no normalization)
function computeHash($input) {
    global $hashKey;
    return strtoupper(hash('sha256', $input . $hashKey));
}

// Test cases
$testCases = [
    'Ayah' => ['Ayah', 'AYAH', 'ayah'],
    'Ibu' => ['Ibu', 'IBU', 'ibu'],
    'Anak-pertama' => ['Anak-pertama', 'ANAK-PERTAMA', 'anak-pertama'],
    'Anak-kedua' => ['Anak-kedua', 'ANAK-KEDUA', 'anak-kedua'],
    'Anak-ketiga' => ['Anak-ketiga', 'ANAK-KETIGA', 'anak-ketiga'],
    'Anak-keempat' => ['Anak-keempat', 'ANAK-KEEMPAT', 'anak-keempat']
];

foreach ($testCases as $base => $variations) {
    echo "\n=== $base ===\n";
    foreach ($variations as $variant) {
        $hash = computeHash($variant);
        echo sprintf("%s => %s\n", $variant, $hash);
    }
}