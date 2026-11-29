<?php
require_once __DIR__ . "/koneksi.php";

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE id='$id'");

echo "<script>
    alert('Data berhasil dihapus');
    window.location='index.php';
</script>";
?>