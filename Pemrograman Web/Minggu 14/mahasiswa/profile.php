<?php
require_once __DIR__ . '/../middleware/auth.php';
requireRole('mahasiswa');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$q=$pdo->prepare("SELECT * FROM mahasiswa WHERE user_id=?");
$q->execute([$_SESSION['user_id']]);
$profile=$q->fetch();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $nim=trim($_POST['nim']??'');
    $program=trim($_POST['program_studi']??'');
    $year=(int)($_POST['angkatan']??0);
    if ($nim==='' || $program==='' || $year<2000 || $year>(int)date('Y')+1) {
        flash('Please provide valid profile information.','error');
    } else {
        try {
            if ($profile) {
                $s=$pdo->prepare("UPDATE mahasiswa SET nim=?,program_studi=?,angkatan=? WHERE user_id=?");
                $s->execute([$nim,$program,$year,$_SESSION['user_id']]);
            } else {
                $s=$pdo->prepare("INSERT INTO mahasiswa (user_id,nim,program_studi,angkatan) VALUES (?,?,?,?)");
                $s->execute([$_SESSION['user_id'],$nim,$program,$year]);
            }
            flash('Profile saved.');
        } catch(PDOException $e) { flash('Could not save profile. The NIM may already be registered.','error'); }
    }
    redirect('profile.php');
}
$pageTitle='My Profile';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="card narrow"><h1>My Academic Profile</h1>
<form method="POST">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Student ID (NIM)</label><input name="nim" required value="<?= e($profile['nim']??'') ?>">
<label>Study Program</label><input name="program_studi" required value="<?= e($profile['program_studi']??'') ?>">
<label>Enrollment Year</label><input type="number" name="angkatan" min="2000" max="<?= (int)date('Y')+1 ?>" required value="<?= e($profile['angkatan']??date('Y')) ?>">
<button>Save Profile</button>
</form></section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
