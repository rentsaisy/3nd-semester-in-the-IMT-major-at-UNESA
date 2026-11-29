<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Nested Loop</title>
</head>
<body>
    <h2>Persegi Bintang</h2>
    <?php
    for ($i = 1; $i <= 5; $i++) {
        for ($j = 1; $j <= 5; $j++) {
            echo "* ";
        }
        echo "<br>";
    }
    ?>
</body>
</html>
