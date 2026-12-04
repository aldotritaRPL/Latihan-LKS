<?php
// Mengecek apkah form dikirim menggunakan metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Menangkap data dari form & mengamankannya dengan htmlspecialchars()
    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);

    echo "<h2>Data Berhasil Diterima</h2>";
    echo "Nama: " . $nama . "<br>";
    echo "Email: " . $email;

} else {
    // Jika file diakses langsung tanpa submit form
    echo "Akses tidak valid. Silahkan isi form terlebih dahulu.";
}
?>