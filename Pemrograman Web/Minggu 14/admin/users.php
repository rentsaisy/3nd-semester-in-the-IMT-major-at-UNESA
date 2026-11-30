<?php
require_once __DIR__ . '/../middleware/auth.php';
requireRole('admin');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $name = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'mahasiswa';
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8 || !in_array($role, ['admin','dosen','mahasiswa'], true)) {
            flash('Invalid user data. Check all fields and password length.', 'error');
        } else {
            try {
                $q = $pdo->prepare("INSERT INTO users (nama,email,password,role) VALUES (?,?,?,?)");
                $q->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$role]);
                flash('User created successfully.');
            } catch (PDOException $e) { flash('Could not create user. The email may already exist.', 'error'); }
        }
    } elseif ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $role = $_POST['role'] ?? '';
        if ($id === (int)$_SESSION['user_id'] && $role !== 'admin') {
            flash('You cannot remove your own administrator role.', 'error');
        } elseif ($name === '' || !filter_var($email,FILTER_VALIDATE_EMAIL) || !in_array($role,['admin','dosen','mahasiswa'],true)) {
            flash('Invalid user data.', 'error');
        } else {
            try {
                $q = $pdo->prepare("UPDATE users SET nama=?, email=?, role=? WHERE id=?");
                $q->execute([$name,$email,$role,$id]);
                flash('User updated successfully.');
            } catch (PDOException $e) { flash('Could not update user. Check whether the email is already used.', 'error'); }
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id === (int)$_SESSION['user_id']) {
            flash('You cannot delete your own account while signed in.', 'error');
        } else {
            $q = $pdo->prepare("DELETE FROM users WHERE id=?");
            $q->execute([$id]);
            flash('User deleted.');
        }
    }
    redirect('users.php');
}
$users = $pdo->query("SELECT id,nama,email,role,created_at FROM users ORDER BY id DESC")->fetchAll();
$pageTitle = 'Manage Users';
require_once __DIR__ . '/../includes/header.php';
?>
<h1>Manage Users</h1>
<section class="card">
<h2>Add a User</h2>
<form method="POST" class="grid">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="create">
<div><label>Name</label><input name="nama" required></div>
<div><label>Email</label><input type="email" name="email" required></div>
<div><label>Temporary Password</label><input type="password" name="password" minlength="8" required></div>
<div><label>Role</label><select name="role"><option value="mahasiswa">Student</option><option value="dosen">Lecturer</option><option value="admin">Admin</option></select></div>
<div><button>Create User</button></div>
</form>
</section>
<section class="card">
<h2>Registered Users</h2>
<div class="table-wrap"><table><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Update</th><th>Delete</th></tr></thead><tbody>
<?php foreach ($users as $u): ?><tr>
<td><?= (int)$u['id'] ?></td><td><?= e($u['nama']) ?></td><td><?= e($u['email']) ?></td>
<td>
<form method="POST" class="inline">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
<input name="nama" value="<?= e($u['nama']) ?>" required>
<input type="email" name="email" value="<?= e($u['email']) ?>" required>
<select name="role"><?php foreach(['admin'=>'Admin','dosen'=>'Lecturer','mahasiswa'=>'Student'] as $v=>$label): ?><option value="<?= $v ?>" <?= $u['role']===$v?'selected':'' ?>><?= $label ?></option><?php endforeach; ?></select>
<button>Save</button>
</form>
</td><td></td><td>
<form method="POST" onsubmit="return confirm('Delete this user?')">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
<button class="button danger">Delete</button></form>
</td></tr><?php endforeach; ?>
</tbody></table></div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
