<?php
echo "<h4>Soal 1 - Array 1 Dimensi</h4>";

$buah = ["Apel", "Jeruk", "Mangga", "Pisang", "Anggur"];

echo "Daftar Buah:<br>";
for ($i = 0; $i < count($buah); $i++) {
    echo ($i + 1) . ". " . $buah[$i] . "<br>";
}

echo "<br><hr>";
?>
