<?php
// Perulangan for untuk deret angka
echo "Nomor Urut: ";
for ($i = 1; $i <= 5; $i++) {
    echo $i . " ";
}

echo "<br>Daftar Bahasa:<br>";
$bahasa = ["PHP",  "JavaScript", "Python", "SQL"];
foreach ($bahasa as $index => $item) {
    $no = $index + 1;
    echo "$no. $item <br>";
}
?>