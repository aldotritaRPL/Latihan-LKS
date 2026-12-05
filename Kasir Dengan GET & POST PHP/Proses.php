<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proses_kasir'])) {
    $nama  = htmlspecialchars(trim($_POST['nama_pelanggan'] ??''));
    $email = htmlspecialchars(trim($_POST['email_pelanggan']??''));

    echo "=== DATA KASIR ===" . PHP_EOL;
    echo "Nama: " . $nama . PHP_EOL;
    echo "Email: " . $email . PHP_EOL;
} else {
    "Akses langsung tidak diizinkan. Buka lewat Index.";
    }