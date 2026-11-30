<?php
require_once __DIR__ . '/../middleware/auth.php';
requireRole('mahasiswa');
require_once __DIR__ . '/../config/database.php';
$q=$pdo->prepare("SELECT n.mata_kuliah,n.nilai,n.semester FROM nilai n JOIN mahasiswa m ON m.id=n.mahasiswa_id WHERE m.user_id=? ORDER BY n.semester,n.mata_kuliah");
$q->execute([$_SESSION['user_id']]);
$grades=$q->fetchAll();
$pageTitle='My Grades';
require_once __DIR__ . '/../includes/header.php';
?>
<h1>My Academic Grades</h1>
<section class="card"><div class="table-wrap"><table><tr><th>Course</th><th>Grade</th><th>Semester</th></tr>
<?php foreach($grades as $g): ?><tr><td><?= e($g['mata_kuliah']) ?></td><td><?= e($g['nilai']) ?></td><td><?= e($g['semester']) ?></td></tr><?php endforeach; ?>
<?php if (!$grades): ?><tr><td colspan="3">No grades are available yet.</td></tr><?php endif; ?>
</table></div></section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
