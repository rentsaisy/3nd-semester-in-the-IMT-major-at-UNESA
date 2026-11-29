<?php
require_once __DIR__ . "/koneksi.php";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) { die("ID tidak valid."); }

$stmt = mysqli_prepare($koneksi, "SELECT * FROM buku WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$data) { die("Data buku tidak ditemukan."); }

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kode = trim($_POST["kode_buku"] ?? "");
    $judul = trim($_POST["judul"] ?? "");
    $penulis = trim($_POST["penulis"] ?? "");
    $penerbit = trim($_POST["penerbit"] ?? "");
    $tahun = filter_input(INPUT_POST, "tahun", FILTER_VALIDATE_INT);

    if ($kode === "" || $judul === "" || $penulis === "" || $penerbit === "" || !$tahun || $tahun < 1000 || $tahun > (int)date("Y")) {
        $error = "Isi semua kolom dengan benar. Tahun harus berupa tahun yang valid.";
    } else {
        $update = mysqli_prepare($koneksi, "UPDATE buku SET kode_buku = ?, judul = ?, penulis = ?, penerbit = ?, tahun = ? WHERE id = ?");
        mysqli_stmt_bind_param($update, "ssssii", $kode, $judul, $penulis, $penerbit, $tahun, $id);
        if (mysqli_stmt_execute($update)) {
            header("Location: index.php");
            exit;
        }
        $error = mysqli_stmt_errno($update) === 1062 ? "Kode buku sudah digunakan." : "Data gagal diperbarui.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku</title>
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
    <h2>Edit Data Buku</h2>
    <?php if ($error): ?><p class="error"><?= htmlspecialchars($error); ?></p><?php endif; ?>
    <form method="post">
        <label for="kode_buku">Kode Buku</label>
        <input id="kode_buku" type="text" name="kode_buku" maxlength="20" value="<?= htmlspecialchars($_POST["kode_buku"] ?? $data["kode_buku"]); ?>" required>
        <label for="judul">Judul</label>
        <input id="judul" type="text" name="judul" maxlength="100" value="<?= htmlspecialchars($_POST["judul"] ?? $data["judul"]); ?>" required>
        <label for="penulis">Penulis</label>
        <input id="penulis" type="text" name="penulis" maxlength="100" value="<?= htmlspecialchars($_POST["penulis"] ?? $data["penulis"]); ?>" required>
        <label for="penerbit">Penerbit</label>
        <input id="penerbit" type="text" name="penerbit" maxlength="100" value="<?= htmlspecialchars($_POST["penerbit"] ?? $data["penerbit"]); ?>" required>
        <label for="tahun">Tahun Terbit</label>
        <input id="tahun" type="number" name="tahun" min="1000" max="<?= date("Y"); ?>" value="<?= htmlspecialchars((string)($_POST["tahun"] ?? $data["tahun"])); ?>" required>
        <button type="submit">Update Buku</button>
        <a class="back-link" href="index.php">Kembali</a>
    </form>
</main>
</body>
</html>
