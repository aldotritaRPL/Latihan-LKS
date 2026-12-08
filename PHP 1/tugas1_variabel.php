<?php
// Deklarasi variabel
$nama_barang = "Buku Tulis";
$harga_satuan = 5000;
$jumlah_beli = 4;

// Perhitungan total bayar
$total_bayar = $harga_satuan * $jumlah_beli;

// Menampilkan rincian belanja ke layar
echo "=== RINCIAN BELANJA ===\n";
echo "Nama Barang   : " . $nama_barang . "\n";
echo "Harga Satuan  : Rp " . number_format($harga_satuan, 0, ",", ".") . "\n";
echo "Jumlah Beli   : " . $jumlah_beli . "\n";
echo "Total Bayar   : Rp " . number_format($total_bayar, 0, ",", ".") . "\n";