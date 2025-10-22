<?php
function hitungLuasLingkaran($jariJari) {
    $phi = 3.14; 
    $luas = $phi * $jariJari * $jariJari;
    return $luas;
}

function hitungKelilingLingkaran($jariJari) {
    $phi = 3.14;
    $keliling = 2 * $phi * $jariJari;
    return $keliling;
}

$jariJari = 7;
echo "Jari-jari = $jariJari cm\n";
echo "Luas Lingkaran = " . hitungLuasLingkaran($jariJari) . " cm²\n";
echo "Keliling Lingkaran = " . hitungKelilingLingkaran($jariJari) . " cm\n";
?>
