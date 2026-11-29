<?php
require_once __DIR__ . "/koneksi.php";
$result = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Buku Perpustakaan</title>
    <style>
        :root {
            color-scheme: light;
            --brown-dark: #4a2c20;
            --brown: #795548;
            --brown-light: #a9826d;
            --cream: #f7f0e8;
            --cream-dark: #eadbce;
            --text: #35231c;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 48px 20px;
            background: linear-gradient(135deg, #f8f1ea, #e4d0c0);
            color: var(--text);
            font-family: Arial, sans-serif;
        }

        .container {
            width: min(1100px, 100%);
            margin: 0 auto;
            padding: 32px;
            background: rgba(255, 251, 247, 0.94);
            border: 1px solid var(--cream-dark);
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(74, 44, 32, 0.14);
        }

        h2 {
            margin: 0 0 8px;
            color: var(--brown-dark);
            font-size: clamp(24px, 4vw, 32px);
        }

        .subtitle {
            margin: 0 0 24px;
            color: #76594b;
        }

        .add-button {
            display: inline-block;
            margin-bottom: 24px;
            padding: 11px 18px;
            border-radius: 8px;
            background: var(--brown);
            color: #fff;
            font-weight: bold;
            text-decoration: none;
            transition: background 0.2s, transform 0.2s;
        }

        .add-button:hover {
            background: var(--brown-dark);
            transform: translateY(-1px);
        }

        .table-wrapper {
            overflow-x: auto;
            border: 1px solid var(--cream-dark);
            border-radius: 10px;
        }

        table {
            width: 100%;
            min-width: 760px;
            border-collapse: collapse;
            background: #fff;
        }

        th {
            padding: 14px 12px;
            background: var(--brown-dark);
            color: #fff;
            text-align: left;
        }

        td {
            padding: 13px 12px;
            border-bottom: 1px solid var(--cream-dark);
        }

        tr:nth-child(even) {
            background: var(--cream);
        }

        tr:last-child td {
            border-bottom: 0;
        }

        td a {
            color: var(--brown);
            font-weight: bold;
            text-decoration: none;
        }

        td a:hover {
            color: var(--brown-dark);
            text-decoration: underline;
        }
    </style>
</head>
<body>
<main class="container">
    <h2>Sistem Manajemen Buku Perpustakaan</h2>
    <p class="subtitle">Kelola koleksi buku dengan mudah.</p>
    <a class="add-button" href="tambah.php">+ Tambah Buku</a>
    <div class="table-wrapper">
        <table>
            <tr><th>No</th><th>Kode Buku</th><th>Judul</th><th>Penulis</th><th>Penerbit</th><th>Tahun</th><th>Aksi</th></tr>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row["kode_buku"]); ?></td>
                <td><?= htmlspecialchars($row["judul"]); ?></td>
                <td><?= htmlspecialchars($row["penulis"]); ?></td>
                <td><?= htmlspecialchars($row["penerbit"]); ?></td>
                <td><?= (int)$row["tahun"]; ?></td>
                <td>
                    <a href="edit.php?id=<?= (int)$row["id"]; ?>">Edit</a> |
                    <a href="hapus.php?id=<?= (int)$row["id"]; ?>" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</main>
</body>
</html>
