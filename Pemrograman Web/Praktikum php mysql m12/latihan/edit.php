<?php
require_once __DIR__ . "/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa
WHERE id='$id'");

$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Mahasiswa</title>
</head>
<body>

<h2>Edit Data Mahasiswa</h2>

<form method="post">

    <input type="hidden" name="id" value="<?= $d['id']; ?>">

    Nama: <br>
    <input type="text" name="nama"
           value="<?= $d['nama']; ?>"><br><br>

    NIM: <br>
    <input type="text" name="nim"
           value="<?= $d['nim']; ?>"><br><br>

    Jurusan: <br>
    <input type="text" name="prodi"
           value="<?= $d['prodi']; ?>"><br><br>

    <input type="submit" name="update" value="Update">

</form>

<?php
if (isset($_POST['update'])) {

    mysqli_query($koneksi, "UPDATE mahasiswa SET
        nama='$_POST[nama]',
        nim='$_POST[nim]',
        prodi='$_POST[prodi]'
        WHERE id='$_POST[id]'");

    echo "<script>
        alert('Data berhasil diupdate');
        window.location='index.php';
    </script>";
}
?>

</body>
</html>