<?php
function hitungLuasPersegi($panjang, $lebar) {
    $luas = $panjang * $lebar;
    return $luas;
}

function sapaPengguna($nama, $waktu = "Pagi") {
    return "Selamat $waktu, $nama!";
} 

$hasil_luas = hitungLuasPersegi(12, 5);
echo sapaPengguna("Rina") . "<br>";
echo "Luas bidang adalah: " . $hasil_luas . "cm2";
?>