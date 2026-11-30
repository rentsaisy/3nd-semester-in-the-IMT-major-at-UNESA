<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $message = 'Enter a name, valid email, and password with at least 8 characters.';
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $message = 'This email address is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, 'mahasiswa')");
            $stmt->execute([$nama, $email, $hash]);
            flash('Registration successful. You can now log in.');
            redirect('login.php');
        }
    }
}
$pageTitle = 'Register';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="card narrow">
<h1>Create an Account</h1>
<?php if ($message): ?><div class="alert error"><?= e($message) ?></div><?php endif; ?>
<form method="POST">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label>Full Name</label><input type="text" name="nama" required maxlength="100" value="<?= e($_POST['nama'] ?? '') ?>">
    <label>Email</label><input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
    <label>Password (minimum 8 characters)</label><input type="password" name="password" required minlength="8">
    <button type="submit">Register</button>
</form>
<p>Already registered? <a href="login.php">Log in</a>.</p>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
