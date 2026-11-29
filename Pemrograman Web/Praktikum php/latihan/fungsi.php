<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Function PHP</title>
</head>
<body>
    <h2>Contoh Fungsi</h2>
    <?php
    // Fungsi tanpa parameter
    function salam() {
        echo "Selamat datang di praktikum PHP dasar!<br>";
    }

    // Fungsi dengan parameter untuk menghitung luas
    function luasPersegiPanjang($panjang, $lebar) {
        return $panjang * $lebar;
    }

    // Fungsi untuk menghitung keliling
    function kelilingPersegiPanjang($panjang, $lebar) {
        return 2 * ($panjang + $lebar);
    }

    // Pemanggilan fungsi
    salam();

    $p = 10;
    $l = 5;
    echo "Panjang: $p, Lebar: $l<br>";
    echo "Luas Persegi Panjang = " . luasPersegiPanjang($p, $l) . "<br>";
    echo "Keliling Persegi Panjang = " . kelilingPersegiPanjang($p, $l) . "<br>";
    ?>
</body>
</html>
