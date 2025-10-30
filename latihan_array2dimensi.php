<?php
echo "<h4>Soal 2 - Array 2 Dimensi</h4>";

$mahasiswa = [
    ["Alica", "23001", "Pendidikan Sistem dan Teknologi Informasi"],
    ["Kuroo", "23002", "Sistem Telekomunikasi"],
    ["Luffy", "23003", "Rekayasa Perangkat Lunak"],
    ["Zoro", "23004", "Teknik Komputer"],
    ["Nami", "23005", "Teknik Informatika"]
];

echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Nama</th><th>NIM</th><th>Jurusan</th></tr>";

foreach($mahasiswa as $mhs){
    echo "<tr>";
    echo "<td>$mhs[0]</td>";
    echo "<td>$mhs[1]</td>";
    echo "<td>$mhs[2]</td>";
    echo "</tr>";
}

echo "</table>";
?>
