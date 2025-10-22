<?php
function hitungRataRata($nilaiArray) {
    if (count($nilaiArray) === 0) {
        return 0;
    }

    $total = array_sum($nilaiArray);
    $rataRata = $total / count($nilaiArray);
    return $rataRata;
}

function tentukanPredikat($rataRata) {
    if ($rataRata >= 90) {
        return "A";
    } elseif ($rataRata >= 80) {
        return "B";
    } elseif ($rataRata >= 70) {
        return "C";
    } elseif ($rataRata >= 60) {
        return "D";
    } elseif ($rataRata >= 50) {
        return "E";
    } else {
        return "F"; // kalau di bawah 50
    }
}

$nilaiSiswa = [42, 60, 74, 17, 84];

echo "Nilai siswa: " . implode(", ", $nilaiSiswa) . "\n";

$rataRata = hitungRataRata($nilaiSiswa);
echo "Nilai rata-rata: " . $rataRata . "\n";

$predikat = tentukanPredikat($rataRata);
echo "Predikat: " . $predikat . "\n";
?>
