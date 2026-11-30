<?php
require_once __DIR__ . '/../middleware/auth.php';
requireRole('dosen');
require_once __DIR__ . '/../config/database.php';
$count = (int)$pdo->query("SELECT COUNT(*) FROM mahasiswa")->fetchColumn();
$pageTitle = 'Lecturer Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>
<h1>Lecturer Dashboard</h1>
<p>Welcome, <?= e($_SESSION['nama']) ?>.</p>
<div class="card"><div class="stat"><?= $count ?></div>Student profiles</div>
<a class="button" href="grades.php">Manage Student Grades</a>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
