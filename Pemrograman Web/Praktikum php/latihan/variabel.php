<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Variabel</title>
</head>
<body>
    <h2>Input Data Mahasiswa</h2>
    <form method="post">
        <label for="nama">Nama:</label>
        <input type="text" id="nama" name="nama" required>
        <br><br>

        <label for="umur">Umur:</label>
        <input type="number" id="umur" name="umur" min="1" required>
        <br><br>

        <input type="submit" value="Kirim">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $nama = htmlspecialchars(trim($_POST["nama"] ?? ""));
        $umur = (int) ($_POST["umur"] ?? 0);

        echo "<h3>Hasil Input:</h3>";
        echo "Halo, " . $nama . "!<br>";
        echo "Usiamu adalah " . $umur . " tahun.";
    }
    ?>
</body>
</html>
