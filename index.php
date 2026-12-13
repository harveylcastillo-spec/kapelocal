<?php
session_start();
if (isset($_SESSION['role'])) {
    header('Location: ' . ($_SESSION['role'] === 'admin' ? 'admin/dashboard.php' : 'customer/menu.php'));
    exit;
}
$basePath = '';
require 'includes/header.php';
?>
<div class="card" style="text-align:center; padding:50px 20px;">
    <h1>Good Coffee, Good Mood!</h1>
    <p>Browse our freshly brewed coffee and baked pastries, place your order online, and track delivery.</p>
    <a href="login.php" class="btn btn-coffee">Login to Order</a>
    <a href="register.php" class="btn btn-secondary">Create Account</a>
</div>
<?php require 'includes/footer.php'; ?>