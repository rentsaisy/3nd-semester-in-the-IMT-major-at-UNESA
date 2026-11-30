<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $now = time();
    $_SESSION['login_attempts'] = $_SESSION['login_attempts'] ?? [];
    $_SESSION['login_attempts'] = array_values(array_filter(
        $_SESSION['login_attempts'], fn($t) => $t > $now - 300
    ));

    if (count($_SESSION['login_attempts']) >= 5) {
        $message = 'Too many failed attempts. Please wait five minutes before trying again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];
            unset($_SESSION['login_attempts']);
            redirect('../index.php');
        } else {
            $_SESSION['login_attempts'][] = $now;
            $message = 'Incorrect email or password.';
        }
    }
}
$pageTitle = 'Login';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="card narrow">
<h1>Sign In</h1>
<?php if ($message): ?><div class="alert error"><?= e($message) ?></div><?php endif; ?>
<form method="POST">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label>Email</label><input type="email" name="email" required>
    <label>Password</label><input type="password" name="password" required>
    <button type="submit">Login</button>
</form>
<p>New user? <a href="register.php">Create an account</a>.</p>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
