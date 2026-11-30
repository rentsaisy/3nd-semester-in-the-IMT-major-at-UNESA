<?php
require_once __DIR__ . '/../config/helpers.php';
$pageTitle = $pageTitle ?? 'Academic Information System';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="/praktikum_auth/assets/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="/praktikum_auth/index.php">Academic Portal</a>
    <nav>
        <?php if (!empty($_SESSION['user_id'])): ?>
            <span><?= e($_SESSION['nama']) ?> · <?= e(ucfirst($_SESSION['role'])) ?></span>
            <a href="/praktikum_auth/auth/logout.php">Logout</a>
        <?php else: ?>
            <a href="/praktikum_auth/auth/login.php">Login</a>
            <a href="/praktikum_auth/auth/register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
<?php show_flash(); ?>
