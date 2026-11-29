<?php
require_once __DIR__ . "/koneksi.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $penulis = trim($_POST["penulis"] ?? "");
    $penerbit = trim($_POST["penerbit"] ?? "");
    $tahun = filter_input(INPUT_POST, "tahun", FILTER_VALIDATE_INT);

    if ($judul === "" || $penulis === "" || $penerbit === "" || !$tahun || $tahun < 1000 || $tahun > (int)date("Y")) {
        $error = "Isi semua kolom dengan benar. Tahun harus berupa tahun yang valid.";
    } else {
        $nextIdResult = mysqli_query($koneksi, "SELECT COALESCE(MAX(id), 0) + 1 AS next_id FROM buku");
        if (!$nextIdResult) {
            $error = "Kode buku gagal dibuat.";
        } else {
            $nextId = (int)mysqli_fetch_assoc($nextIdResult)["next_id"];
            $kode = "BK" . str_pad((string)$nextId, 3, "0", STR_PAD_LEFT);
            $stmt = mysqli_prepare($koneksi, "INSERT INTO buku (kode_buku, judul, penulis, penerbit, tahun) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssssi", $kode, $judul, $penulis, $penerbit, $tahun);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: index.php");
                exit;
            }
            $error = mysqli_stmt_errno($stmt) === 1062 ? "Kode buku sudah digunakan." : "Data gagal disimpan.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku</title>
    <style>
        :root { --brown-dark: #4a2c20; --brown: #795548; --cream: #f7f0e8; --cream-dark: #eadbce; --text: #35231c; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; padding: 48px 20px; background: linear-gradient(135deg, #f8f1ea, #e4d0c0); color: var(--text); font-family: Arial, sans-serif; }
        .container { width: min(620px, 100%); margin: 0 auto; padding: 32px; background: rgba(255, 251, 247, 0.94); border: 1px solid var(--cream-dark); border-radius: 16px; box-shadow: 0 12px 30px rgba(74, 44, 32, 0.14); }
        h2 { margin: 0 0 24px; color: var(--brown-dark); }
        .error { margin-bottom: 20px; padding: 12px 14px; border-radius: 8px; background: #f3d9d2; color: #842d20; }
        label { display: block; margin: 16px 0 7px; color: var(--brown-dark); font-weight: bold; }
        input { width: 100%; padding: 11px 12px; border: 1px solid #c9ab99; border-radius: 7px; color: var(--text); font-size: 15px; }
        input:focus { outline: 2px solid #c39b82; border-color: var(--brown); }
        button, .back-link { display: inline-block; margin-top: 24px; padding: 11px 18px; border: 0; border-radius: 8px; background: var(--brown); color: #fff; font-weight: bold; text-decoration: none; cursor: pointer; }
        button:hover, .back-link:hover { background: var(--brown-dark); color: #fff; }
        .back-link { margin-left: 8px; background: var(--cream-dark); color: var(--brown-dark); }
    </style>
</head>
<body>
<main class="container">
    <h2>Tambah Buku</h2>
    <?php if ($error): ?><p class="error"><?= htmlspecialchars($error); ?></p><?php endif; ?>
    <form method="post">
        <label for="judul">Judul</label>
        <input id="judul" type="text" name="judul" maxlength="100" required>
        <label for="penulis">Penulis</label>
        <input id="penulis" type="text" name="penulis" maxlength="100" required>
        <label for="penerbit">Penerbit</label>
        <input id="penerbit" type="text" name="penerbit" maxlength="100" required>
        <label for="tahun">Tahun Terbit</label>
        <input id="tahun" type="number" name="tahun" min="1000" max="<?= date("Y"); ?>" required>
        <button type="submit">Simpan Buku</button>
        <a class="back-link" href="index.php">Kembali</a>
    </form>
</main>
</body>
</html>
