<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 3 - Diskon Pembelian</title>
</head>
<body>
    <h2>Kalkulator Diskon Pembelian</h2>
    <form method="post">
        <label for="total">Total belanja (Rp):</label>
        <input type="number" id="total" name="total" min="0" step="1000" required>
        <button type="submit">Hitung Diskon</button>
    </form>

    <?php
    function hitungDiskon(float $total): array {
        if ($total >= 500000) {
            $persentase = 20;
        } elseif ($total >= 250000) {
            $persentase = 10;
        } else {
            $persentase = 0;
        }

        $diskon = $total * $persentase / 100;
        $totalBayar = $total - $diskon;

        return [
            "persentase" => $persentase,
            "diskon" => $diskon,
            "total_bayar" => $totalBayar
        ];
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $total = max(0, (float) ($_POST["total"] ?? 0));
        $hasil = hitungDiskon($total);

        echo "<h3>Hasil Perhitungan</h3>";
        echo "Total belanja: Rp " . number_format($total, 0, ",", ".") . "<br>";
        echo "Diskon: " . $hasil["persentase"] . "% (Rp "
            . number_format($hasil["diskon"], 0, ",", ".") . ")<br>";
        echo "<strong>Total yang harus dibayar: Rp "
            . number_format($hasil["total_bayar"], 0, ",", ".") . "</strong>";
    }
    ?>
</body>
</html>
