<?php
// Fungsi konversi suhu dari Celcius ke Fahrenheit
function celciusKeFahrenheit(float $c): float {
    return ($c * 9 / 5) + 32;
}

// fungsi pengecekan status kelulusan
function cekKelulusan(int|float $nilai): string {
    if ($nilai >= 70) {
        return "Lulus";
    } else {
        return "Tidak Lulus";
    }

}

// Pengujian Fungsi
echo "=== Pengujian Konversi Suhu (Celcius ke Fahrenheit) ===\n";
$dataSuhu = [0.0, 25.0, 37.0, 100.0, -10.0];

foreach ($dataSuhu as $c) {
    $f = celciusKeFahrenheit($c);
    echo "$c °C = $f °F\n";
}

echo "\n=== Pengujian Status Kelulusan ===\n";
$dataNilai = [56, 69, 70.5, 85, 100];

foreach ($dataNilai as $nilai) {
    $status = cekKelulusan($nilai);
    echo "Nilai $nilai : $status\n";
}
?>
