<?php
echo "<h4>Soal 1 - Array 1 Dimensi</h4>";

$nama = ["Alica", "Kuroo", "Luffy", "Zoro", "Nami"];

echo "Daftar Nama : <br>";

for($i = 0; $i < count($nama); $i++)
{
    echo ($i + 1) . ". " . $nama[$i] . "<br>";
}
?>
