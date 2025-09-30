<?php
// Buat variabel array
$mahasiswa = [
    "nim" => "G.231.23.0104",
    "nama" => "Elisa",
    "prodi" => "Teknik Informatika",
    "semester" => 5,
    "matkul" => ["Algoritma", "Basis Data", "Data Mining"]
];

// Encode array ke JSON
$jsonMahasiswa = json_encode($mahasiswa, JSON_PRETTY_PRINT);

echo "=== ENCODE ARRAY KE JSON ===<br>";
echo $jsonMahasiswa;
?>
