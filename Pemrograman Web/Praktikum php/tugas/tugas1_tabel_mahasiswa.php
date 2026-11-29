<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 1 - Tabel Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; }
        table { border-collapse: collapse; width: 100%; max-width: 600px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #e8f2e8; }
    </style>
</head>
<body>
    <h2>Daftar Nilai Mahasiswa</h2>
    <?php
    $mahasiswa = [
        ["nama" => "Andi", "nilai" => 85],
        ["nama" => "Budi", "nilai" => 78],
        ["nama" => "Citra", "nilai" => 90],
        ["nama" => "Dewi", "nilai" => 70],
        ["nama" => "Eko",  "nilai" => 88]
    ];
    ?>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Nilai</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($mahasiswa as $index => $data): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($data["nama"]) ?></td>
                    <td><?= htmlspecialchars((string) $data["nilai"]) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
