<?php
require '../includes/db.php';
require '../includes/auth.php';
requireAdmin('../');

if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    if ($delId !== (int)$_SESSION['user_id']) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
        $stmt->execute([$delId]);
        setFlash('success', 'User deleted.');
    } else {
        setFlash('danger', 'You cannot delete your own account.');
    }
    header('Location: users.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['user_id'] ?? 0);
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] === 'admin' ? 'admin' : 'customer';

    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, role = ? WHERE user_id = ?");
        $stmt->execute([$name, $email, $role, $id]);
        setFlash('success', 'User updated.');
    }
    header('Location: users.php');
    exit;
}

$editUser = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editUser = $stmt->fetch();
}

$users = $pdo->query("SELECT user_id, full_name, email, role, created_at FROM users ORDER BY user_id DESC")->fetchAll();
$basePath = '../';
require '../includes/header.php';
?>
<h2>Manage Users</h2>
<?php if ($editUser): ?>
<div class="card">
    <h3>Edit User #<?= $editUser['user_id'] ?></h3>
    <form method="POST" class="filter-bar">
        <input type="hidden" name="user_id" value="<?= $editUser['user_id'] ?>">
        <input type="text" name="full_name" value="<?= e($editUser['full_name']) ?>" required>
        <input type="email" name="email" value="<?= e($editUser['email']) ?>" required>
        <select name="role">
            <option value="customer" <?= $editUser['role'] === 'customer' ? 'selected' : '' ?>>customer</option>
            <option value="admin" <?= $editUser['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
        </select>
        <div>
            <button type="submit" class="btn btn-coffee btn-sm">Save</button>
            <a href="users.php" class="btn btn-secondary btn-sm">Cancel</a>
        </div>
    </form>
</div>
<?php endif; ?>

<div class="card">
    <table>
        <thead><tr><th>ID</th><th>Full Name</th><th>Email</th><th>Role</th><th>Joined</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= $u['user_id'] ?></td>
                <td><?= e($u['full_name']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><span class="badge"><?= e($u['role']) ?></span></td>
                <td><?= e($u['created_at']) ?></td>
                <td>
                    <a href="?edit=<?= $u['user_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <?php if ($u['user_id'] != $_SESSION['user_id']): ?>
                        <a href="?delete=<?= $u['user_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')">Delete</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require '../includes/footer.php'; ?>