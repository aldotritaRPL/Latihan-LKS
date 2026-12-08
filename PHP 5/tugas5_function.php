<?php
// Konversi Celsius ke Fahrenheit
function celciusKeFahrenheit($c) {
    return ($c * 9 / 5) + 32;
}

// Konversi Celsius ke Kelvin
function celciusKeKelvin($c) {
    return $c + 273.15;
}

// Konversi Celsius ke Reamur
function celciusKeReamur($c) {
    return $c * 4 / 5;
}

// Kategori kondisi suhu berdasarkan derajat Celsius
function kategoriSuhu($c) {
    if ($c <= 0) {
        return "Beku";
    } elseif ($c < 20) {
        return "Dingin";
    } elseif ($c <= 30) {
        return "Normal / Nyaman";
    } elseif ($c <= 37) {
        return "Hangat";
    } else {
        return "Panas / Ekstrem";
    }
}

// Menentukan predikat huruf berdasarkan nilai
function predikatNilai($nilai) {
    if ($nilai >= 85) {
        return "A";
    } elseif ($nilai >= 75) {
        return "B";
    } elseif ($nilai >= 70) {
        return "C";
    } elseif ($nilai >= 55) {
        return "D";
    } else {
        return "E";
    }
}

// Menentukan status kelulusan (bisa pakai batas KKM kustom)
function cekKelulusan($nilai, $kkm = 70) {
    if ($nilai >= $kkm) {
        return "Lulus";
    } else {
        return "Tidak Lulus";
    }
}

// Menghitung rata-rata dari array nilai
function hitungRataRata($daftarNilai) {
    if (empty($daftarNilai)) {
        return 0;
    }
    return array_sum($daftarNilai) / count($daftarNilai);
}

echo "=== PENGUJIAN KONVERSI & KATEGORI SUHU ===\n";
$dataSuhu = [0.0, 25.0, 37.0, 100.0, -10.0];

foreach ($dataSuhu as $c) {
    $f = round(celciusKeFahrenheit($c), 2);
    $k = round(celciusKeKelvin($c), 2);
    $r = round(celciusKeReamur($c), 2);
    $kategori = kategoriSuhu($c);

    echo "$c °C | $f °F | $k K | $r °R | Kategori: $kategori\n";
}

echo "\n=== PENGUJIAN NILAI, PREDIKAT & KELULUSAN ===\n";
$dataSiswa = [
    ["nama" => "Budi", "nilai" => 56],
    ["nama" => "Siti", "nilai" => 69],
    ["nama" => "Andi", "nilai" => 70.5],
    ["nama" => "Rina", "nilai" => 85],
    ["nama" => "Dedi", "nilai" => 100],
];

$kumpulanNilai = [];
$jumlahLulus = 0;

foreach ($dataSiswa as $siswa) {
    $nama = $siswa["nama"];
    $nilai = $siswa["nilai"];
    $kumpulanNilai[] = $nilai;

    $predikat = predikatNilai($nilai);
    $status = cekKelulusan($nilai);

    if ($status === "Lulus") {
        $jumlahLulus++;
    }

    echo "$nama -> Nilai: $nilai | Predikat: $predikat | Status: $status\n";
}

$rataRata = round(hitungRataRata($kumpulanNilai), 2);
$totalSiswa = count($dataSiswa);
$jumlahTidakLulus = $totalSiswa - $jumlahLulus;

echo "\n--- Ringkasan Kelas ---\n";
echo "Total Siswa : $totalSiswa\n";
echo "Lulus       : $jumlahLulus\n";
echo "Tidak Lulus : $jumlahTidakLulus\n";
echo "Rata-rata   : $rataRata\n";
?>