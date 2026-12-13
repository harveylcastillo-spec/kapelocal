<?php
require 'includes/db.php';
require 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
        setFlash('danger', 'Please provide a valid name, email, and password (min 6 chars).');
    } else {
        $check = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            setFlash('danger', 'That email is already registered.');
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, 'customer')");
            $stmt->execute([$name, $email, $hash]);
            setFlash('success', 'Registration successful! Please log in.');
            header('Location: login.php');
            exit;
        }
    }
}
$basePath = '';
require 'includes/header.php';
?>
<div class="card" style="max-width:420px; margin:0 auto;">
    <h3>Customer Registration</h3>
    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="full_name" required>
        <label>Email Address</label>
        <input type="email" name="email" required>
        <label>Password (min 6 characters)</label>
        <input type="password" name="password" minlength="6" required>
        <button type="submit" class="btn btn-coffee w-100">Register</button>
    </form>
</div>
<?php require 'includes/footer.php'; ?>