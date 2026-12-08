<?php
echo "<h2>Bagian 1: Tabel Perkalian 7</h2>";

for ($i = 1; $i <= 10; $i++) {
    $hasil = 7 * $i;
    $status = ($hasil % 2 === 0) ? "Genap" : "Ganjil";

    echo "7 x " . $i . " = " . $hasil . " <em>(" . $status . ")</em><br>";
}

echo "<hr>";
echo "<h2>Bagian 2: Daftar Nama Siswa</h2>";

$daftar_siswa = [
    ["nama" =>"Andi Pratama", "nilai" => 88, "hadir" => true],
    ["nama" =>"Budi Santoso", "nilai" => 92, "hadir" => true],
    ["nama" =>"Citra Lestari", "nilai" => 75, "hadir" => false],
    ["nama" =>"Dewi Anggraini", "nilai" => 85, "hadir" => true],
    ["nama" =>"Eko Wijaya", "nilai" => 90, "hadir" => true]
];

echo "<ol>";
foreach ($daftar_siswa as $index => $siswa) {
    $no = $index + 1;
    $namaAman = htmlspecialchars($siswa["nama"]);
    $ketLulus = ($siswa["nilai"] >= 75) ? "Lulus" : "Remidi";
    $ketHadir = $siswa["hadir"] ? "hadir" : "Tidak Hadir";

    echo "<li><strong>{$namaAman}</strong> — Nilai: {$siswa['nilai']} ({ketLulus}) | Status: {$ketHadir}</li>";
}
echo "</ol>";

echo "<hr>";
echo "<h2>Bagian 3: Pola Segitiga Bintang (Nested Loop)</h2>";

$tinggi = 5;
for ($baris = 1; $baris <= $tinggi; $baris++) {
    for ($kolom = 1; $kolom <= $baris; $kolom++) {
        echo "* ";
    }
    echo "<br>";
}

echo "<hr>";
echo "<h2>Bagian 4: Hitung Mundur dengan While & Continue/Break</h2>";

$angka = 10;
while ($angka > 0) {
    if ($angka === 6) {
        $angka--;
        continue;
    }

    if ($angka === 2) {
        echo "Berhenti di angka 2!<br>";
        break;
    }

    echo "Hitung mundur: " . $angka . "<br>";
    $angka--;
}

echo "<hr>";
echo "<h2>Bagian 5: Simulasi Percobaan dengan Do-White</h2>";

$percobaan = 1;
$maksPercobaan = 3;

do {
    echo "Percobaan ke-{$percobaan} sedang dijalankan...<br>";
    $percobaan++;
} while ($percobaan <= $maksPercobaan);
?>