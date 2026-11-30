<?php
require_once __DIR__ . '/../middleware/auth.php';
requireRole('admin');
require_once __DIR__ . '/../config/database.php';
$totalUsers = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalGrades = (int)$pdo->query("SELECT COUNT(*) FROM nilai")->fetchColumn();
$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>
<h1>Admin Dashboard</h1>
<p>Welcome, <?= e($_SESSION['nama']) ?>. You have full user administration access.</p>
<div class="grid">
 <div class="card"><div class="stat"><?= $totalUsers ?></div>Total registered users</div>
 <div class="card"><div class="stat"><?= $totalGrades ?></div>Grade records</div>
</div>
<div class="card">
<h2>Administration</h2>
<div class="actions"><a class="button" href="users.php">Manage Users</a></div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
