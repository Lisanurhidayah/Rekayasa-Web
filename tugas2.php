<?php
// Variabel JSON
$jsonText = '{
    "nim": "G.231.23.0104",
    "nama": "Elisa",
    "prodi": "Teknik Informasi",
    "semester": 3,
    "matkul": ["Mobile Programming", "Jaringan", "Kewirausahaan"]
}';

// Decode ke PHP Object
$obj = json_decode($jsonText);

echo "=== DECODE KE PHP OBJECT ===<br>";
echo "NIM: " . $obj->nim . "<br>";
echo "Nama: " . $obj->nama . "<br>";
echo "Matkul pertama: " . $obj->matkul[0] . "<br><br>";

// Decode ke PHP Array
$arr = json_decode($jsonText, true);

echo "=== DECODE KE PHP ARRAY ===<br>";
echo "NIM: " . $arr["nim"] . "<br>";
echo "Nama: " . $arr["nama"] . "<br>";
echo "Matkul pertama: " . $arr["matkul"][0] . "<br>";
?>
