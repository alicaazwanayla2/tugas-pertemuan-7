<?php
echo "<h4>Soal 3 - Array 2 Dimensi + Associative Array</h4>";

$nilai = [
    ["nama" => "Alica", "matkul" => "Pemrograman Web", "nilai" => 95],
    ["nama" => "Kuroo", "matkul" => "Struktur Data", "nilai" => 88],
    ["nama" => "Luffy", "matkul" => "Basis Data", "nilai" => 92],
    ["nama" => "Zoro", "matkul" => "Jaringan Komputer", "nilai" => 85],
    ["nama" => "Nami", "matkul" => "Kecerdasan Buatan", "nilai" => 90]
];

echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Nama</th><th>Mata Kuliah</th><th>Nilai</th></tr>";

foreach($nilai as $n){
    echo "<tr>";
    echo "<td>" . $n["nama"] . "</td>";
    echo "<td>" . $n["matkul"] . "</td>";
    echo "<td>" . $n["nilai"] . "</td>";
    echo "</tr>";
}

echo "</table>";
?>
