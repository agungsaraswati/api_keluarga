<?php
$k = ['Ayah','Ibu','Anak Pertama','Anak Kedua','Anak Ketiga','Anak Keempat'];
foreach ($k as $v) {
    $normalized = strtolower(trim($v));
    $hash = strtoupper(hash('sha256', $normalized . 'R4h4s14'));
    echo "$v => $hash\n";
}
