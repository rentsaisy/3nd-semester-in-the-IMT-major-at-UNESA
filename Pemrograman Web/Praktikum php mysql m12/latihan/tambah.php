<?php
require_once __DIR__ . "/koneksi.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Mahasiswa</title>
</head>
<body>

<h2>Tambah Data Mahasiswa</h2>

<form method="post">
    Nama: <br>
    <input type="text" name="nama"><br><br>

    NIM: <br>
    <input type="text" name="nim"><br><br>

    Program Studi: <br>
    <input type="text" name="prodi"><br><br>

    <input type="submit" name="simpan" value="Simpan">
</form>

<?php
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $prodi = $_POST['prodi'];

    mysqli_query($koneksi, "INSERT INTO mahasiswa (nama, nim, prodi)
    VALUES ('$nama', '$nim', '$prodi')");

    echo "<script>
        alert('Data berhasil disimpan');
        window.location='tambah.php';
    </script>";
}
?>

</body>
</html>