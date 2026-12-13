<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$base = $basePath ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KapeLokal | Coffee & Pastries</title>
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>
<nav class="navbar no-print">
    <div>
        <a href="<?= $base ?>index.php" style="font-size:18px;">KapeLokal</a>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="<?= $base ?>admin/dashboard.php">Dashboard</a>
            <a href="<?= $base ?>admin/categories.php">Categories</a>
            <a href="<?= $base ?>admin/products.php">Products</a>
            <a href="<?= $base ?>admin/orders.php">Orders</a>
            <a href="<?= $base ?>admin/users.php">Users</a>
        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'customer'): ?>
            <a href="<?= $base ?>customer/menu.php">Menu</a>
            <a href="<?= $base ?>customer/my_orders.php">My Orders</a>
        <?php endif; ?>
    </div>
    <div>
        <?php if (isset($_SESSION['user_id'])): ?>
            <span style="margin-right:12px;">Hi, <?= htmlspecialchars($_SESSION['full_name']) ?> (<?= htmlspecialchars($_SESSION['role']) ?>)</span>
            <a href="<?= $base ?>logout.php" class="btn btn-danger btn-sm">Logout</a>
        <?php else: ?>
            <a href="<?= $base ?>login.php">Login</a>
            <a href="<?= $base ?>register.php">Register</a>
        <?php endif; ?>
    </div>
</nav>
<div class="container">
<?php if (isset($_SESSION['flash'])): ?>
    <div class="alert alert-<?= $_SESSION['flash']['type'] ?> no-print">
        <?= htmlspecialchars($_SESSION['flash']['message']) ?>
    </div>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>