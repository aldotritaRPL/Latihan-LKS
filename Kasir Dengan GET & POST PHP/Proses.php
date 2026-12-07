<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proses_kasir'])) {
    $nama         = htmlspecialchars(trim($_POST['nama_pelanggan'] ?? ''));
    $email        = htmlspecialchars(trim($_POST['email_pelanggan'] ?? ''));
    $barang       = htmlspecialchars(trim($_POST['nama_barang'] ?? ''));

    $harga_satuan = max(0, (int) ($_POST['harga_satuan'] ?? 0));
    $qty          = max(1, (int) ($_POST['jumlah'] ?? 1));
    $diskon       = min(100, max(0, (float) ($_POST['diskon'] ?? 0)));
    $bayar        = max(0, (int) ($_POST['uang_bayar'] ?? 0));

    $subtotal     = $harga_satuan * $qty;
    $nilaiDiskon  = (int) round($subtotal * ($diskon / 100));
    $totalAkhir   = $subtotal - $nilaiDiskon;
    $selisih      = $bayar - $totalAkhir;

    $rupiah = fn(int $angka): string => 'Rp ' . number_format($angka, 0, ',', '.');

    echo "<pre>";
    echo "=== STRUK KASIR ===" . PHP_EOL;
    echo "Pelanggan   : " . $nama . " (" . $email . ")" . PHP_EOL;
    echo "Barang      : " . $barang . " (" . $qty . " x " . $rupiah($harga_satuan) . ")" . PHP_EOL;
    echo "Subtotal    : " . $rupiah($subtotal) . PHP_EOL;
    echo "Diskon (" . $diskon . "%): -" . $rupiah($nilaiDiskon) . PHP_EOL;
    echo "Total Bayar : " . $rupiah($totalAkhir) . PHP_EOL;
    echo "Uang Bayar  : " . $rupiah($bayar) . PHP_EOL;

    if ($selisih < 0) {
        echo "Status      : KURANG " . $rupiah(abs($selisih)) . PHP_EOL;
    } else {
        echo "Kembalian   : " . $rupiah($selisih) . PHP_EOL;
    }
    echo "</pre>";

    echo '<a href="index.php">Transaksi Baru</a>';
} else {
    echo "Akses langsung tidak diizinkan. Buka lewat Index.";
}
?>
