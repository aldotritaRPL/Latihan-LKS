<?php
// 1. Fungsi konversi suhu Celcius ke Fahrenheit
function celciusKeFahrenheit($c) {
    return ($c * 9 / 5) + 32;
}

// 2. Fungsi pengecekan kelulusan (batas lulus minimal 70)
function cekKelulusan($nilai) {
    if ($nilai >= 70) {
        return "Lulus";
    } else {
        return "Tidak Lulus";
    }
}
echo "<h2>Hasil Konversi Suhu (Celcius ke Fahrenheit)</h2>";

$suhu_uji = [0, 25, 37, 100];

foreach ($suhu_uji as $c) {
    $f = celciusKeFahrenheit($c);
    echo $c . "°C = " . $f . "°F<br>";
}

echo "<hr>";
echo "<h2>Hasil Pengecekan Kelulusan</h2>";

$nilai_uji = [85, 70, 69.5, 55];

foreach ($nilai_uji as $nilai) {
    $status = cekKelulusan($nilai);
    echo "Nilai " . $nilai . " : <strong>" . $status . "</strong><br>";
}
?>