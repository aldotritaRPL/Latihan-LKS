<?php
// Variabel total belanja (bisa diubah untuk menguji baerbagai skenario)
$total_belanja = 5000000;

$persen_diskon = 0;

// Aturan percabangan diskon
if ($total_belanja >= 5000000) {
    $persen_diskon = 20;
} elseif ($total_belanja >= 250000) {
    $persen_diskon = 10;
} else {
    $persen_diskon = 0;
}

// Hitung nominal diskon dan total akhir
$nominal_diskon = ($persen_diskon / 100) * $total_belanja;
$total_bayar    = $total_belanja - $nominal_diskon;

// Tampilakan hasil
echo "<h2>Rincian Pembayaran</h2>";
echo "Total Belanja : Rp " . number_format($total_belanja, 0, ',', ',') . "<br>";
echo "Diskon (" . $persen_diskon . "%) : Rp " . number_format($nominal_diskon, 0, ',', ',') . "<br>";
echo "Total Bayar : Rp " . number_format($total_bayar, 0, ',', ',') . "<br>";
?>