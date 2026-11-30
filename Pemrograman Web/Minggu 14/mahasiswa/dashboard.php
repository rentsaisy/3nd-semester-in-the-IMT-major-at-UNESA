<?php
require_once __DIR__ . '/../middleware/auth.php';
requireRole('mahasiswa');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$q=$pdo->prepare("SELECT * FROM mahasiswa WHERE user_id=?");
$q->execute([$_SESSION['user_id']]);
$profile=$q->fetch();
$pageTitle='Student Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>
<h1>Student Dashboard</h1>
<p>Welcome, <?= e($_SESSION['nama']) ?>.</p>
<div class="card">
<h2>Academic Profile</h2>
<?php if ($profile): ?>
<p><strong>NIM:</strong> <?= e($profile['nim']) ?></p>
<p><strong>Study Program:</strong> <?= e($profile['program_studi']) ?></p>
<p><strong>Enrollment Year:</strong> <?= e($profile['angkatan']) ?></p>
<?php else: ?><p>Your academic profile has not been completed.</p><?php endif; ?>
<a class="button" href="profile.php">Edit Profile</a>
<a class="button secondary" href="grades.php">View My Grades</a>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
