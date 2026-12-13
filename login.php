<?php
require 'includes/db.php';
require 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
        setFlash('success', 'Welcome back, ' . $user['full_name'] . '!');
        header('Location: ' . ($user['role'] === 'admin' ? 'admin/dashboard.php' : 'customer/menu.php'));
        exit;
    } else {
        setFlash('danger', 'Invalid email or password.');
    }
}
$basePath = '';
require 'includes/header.php';
?>
<div class="card" style="max-width:420px; margin:0 auto;">
    <h3>Welcome Back!</h3>
    <form method="POST">
        <label>Email Address</label>
        <input type="email" name="email" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit" class="btn btn-coffee w-100">Login</button>
    </form>
    <p style="text-align:center; font-size:13px; margin-top:12px;">No account? <a href="register.php">Register here</a></p>
</div>
<?php require 'includes/footer.php'; ?>