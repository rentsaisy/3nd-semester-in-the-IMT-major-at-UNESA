<?php
require_once __DIR__ . '/../middleware/auth.php';
requireRole('dosen');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $student = (int)($_POST['mahasiswa_id'] ?? 0);
        $course = trim($_POST['mata_kuliah'] ?? '');
        $grade = filter_var($_POST['nilai'] ?? null, FILTER_VALIDATE_FLOAT);
        $semester = trim($_POST['semester'] ?? '');
        if ($student < 1 || $course === '' || $grade === false || $grade < 0 || $grade > 100 || $semester === '') {
            flash('Please enter valid grade data (0–100).', 'error');
        } else {
            if ($id) {
                $q=$pdo->prepare("UPDATE nilai SET mahasiswa_id=?,mata_kuliah=?,nilai=?,semester=? WHERE id=?");
                $q->execute([$student,$course,$grade,$semester,$id]);
            } else {
                $q=$pdo->prepare("INSERT INTO nilai (mahasiswa_id,mata_kuliah,nilai,semester) VALUES (?,?,?,?)");
                $q->execute([$student,$course,$grade,$semester]);
            }
            flash('Grade saved.');
        }
    } elseif ($action === 'delete') {
        $q=$pdo->prepare("DELETE FROM nilai WHERE id=?");
        $q->execute([(int)$_POST['id']]);
        flash('Grade deleted.');
    }
    redirect('grades.php');
}
$students = $pdo->query("SELECT m.id,m.nim,u.nama FROM mahasiswa m JOIN users u ON u.id=m.user_id ORDER BY u.nama")->fetchAll();
$grades = $pdo->query("SELECT n.*,m.nim,u.nama FROM nilai n JOIN mahasiswa m ON m.id=n.mahasiswa_id JOIN users u ON u.id=m.user_id ORDER BY n.id DESC")->fetchAll();
$pageTitle = 'Manage Grades';
require_once __DIR__ . '/../includes/header.php';
?>
<h1>Manage Student Grades</h1>
<section class="card">
<h2>Add Grade</h2>
<?php if (!$students): ?><p>No student profile exists yet. Ask students to complete their profile first.</p><?php else: ?>
<form method="POST" class="grid">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="save">
<div><label>Student</label><select name="mahasiswa_id" required><?php foreach($students as $s): ?><option value="<?= (int)$s['id'] ?>"><?= e($s['nama']) ?> (<?= e($s['nim']) ?>)</option><?php endforeach; ?></select></div>
<div><label>Course</label><input name="mata_kuliah" required></div>
<div><label>Grade (0–100)</label><input type="number" name="nilai" min="0" max="100" step="0.01" required></div>
<div><label>Semester</label><input name="semester" placeholder="Semester 2" required></div>
<div><button>Save Grade</button></div>
</form><?php endif; ?>
</section>
<section class="card"><h2>Grade Records</h2><div class="table-wrap"><table><tr><th>Student</th><th>NIM</th><th>Course</th><th>Grade</th><th>Semester</th><th>Actions</th></tr>
<?php foreach($grades as $g): ?><tr>
<td><?= e($g['nama']) ?></td><td><?= e($g['nim']) ?></td>
<td colspan="3">
<form method="POST" class="grid">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)$g['id'] ?>">
<input type="hidden" name="mahasiswa_id" value="<?= (int)$g['mahasiswa_id'] ?>">
<div><label>Course</label><input name="mata_kuliah" value="<?= e($g['mata_kuliah']) ?>" required></div>
<div><label>Grade</label><input type="number" name="nilai" min="0" max="100" step="0.01" value="<?= e($g['nilai']) ?>" required></div>
<div><label>Semester</label><input name="semester" value="<?= e($g['semester']) ?>" required></div>
<div><button>Update</button></div>
</form>
</td><td><form method="POST" onsubmit="return confirm('Delete this grade?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$g['id'] ?>"><button class="button danger">Delete</button></form></td>
</tr><?php endforeach; ?>
</table></div></section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
