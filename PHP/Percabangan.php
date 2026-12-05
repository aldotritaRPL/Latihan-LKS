<?php
    $nilai = 84;
if ($nilai >= 85) {
    $predikat = "A (Sangat Baik)";
} elseif ($nilai >= 75) {
    $predikat = "B (Baik)";
} elseif ($nilai >= 60) {
    $predikat = "C (Cukup)";
} else {
    $predikat = "D (Kurang)";
}

echo "Nilai Anda: $nilai | Predikat: $predikat";
?>