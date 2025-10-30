<?php
echo "<h4>Soal 3 - Array 2 Dimensi + Associative Array</h4>";

$nilai = [
    [
        "nama" => "Rani",
        "matkul" => "Pemrograman Web",
        "nilai" => 90
    ],
    [
        "nama" => "Budi",
        "matkul" => "Struktur Data",
        "nilai" => 85
    ],
    [
        "nama" => "Siti",
        "matkul" => "Basis Data",
        "nilai" => 88
    ]
];

echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Nama</th><th>Mata Kuliah</th><th>Nilai</th></tr>";

foreach ($nilai as $n) {
    echo "<tr>";
    echo "<td>" . $n["nama"] . "</td>";
    echo "<td>" . $n["matkul"] . "</td>";
    echo "<td>" . $n["nilai"] . "</td>";
    echo "</tr>";
}

echo "</table>";
echo "<br><hr>";
?>
