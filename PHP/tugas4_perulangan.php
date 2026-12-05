<?php
echo "<h2>Bagian 1: Tabel Perkalian 7</h2>";

for ($i = 1; $i <= 10; $i++) {
    $hasil = 7 * $i;
    echo "7 x " . $i . " = " . $hasil . "<br>";
}

echo "<hr>";
echo "<h2>Bagian 2: Daftar Nama Siswa</h2>";

$daftar_siswa = [
    "Andi Pratama",
    "Budi Santoso",
    "Citra Lestari",
    "Dewi Anggraini",
    "Eko Wijaya"
];

echo "<ul>";
foreach ($daftar_siswa as $nama_siswa) {
    echo "<li>" . htmlspecialchars($nama_siswa) . "</li>";
}
echo "</ul>";
?>