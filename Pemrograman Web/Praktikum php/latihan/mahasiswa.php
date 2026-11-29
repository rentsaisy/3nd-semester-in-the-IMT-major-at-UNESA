<?php
$mahasiswa = ["Satria", "Budi", "Cici", "Dinda", "Eko"];

foreach ($mahasiswa as $i => $nama) {
    echo ($i + 1) . ". " . htmlspecialchars($nama) . "<br>";
}
?>
