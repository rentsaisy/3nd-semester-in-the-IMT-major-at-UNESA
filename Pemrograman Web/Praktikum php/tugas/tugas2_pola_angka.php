<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 2 - Pola Angka Segitiga</title>
</head>
<body>
    <h2>Pola Angka Segitiga</h2>
    <pre><?php
    for ($baris = 1; $baris <= 5; $baris++) {
        for ($angka = 1; $angka <= $baris; $angka++) {
            echo $angka;
        }
        echo "\n";
    }
    ?></pre>
</body>
</html>
