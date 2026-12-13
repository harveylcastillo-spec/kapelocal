<?php
require '../includes/db.php';
require '../includes/auth.php';
requireAdmin('../');

$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalCustomers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue = $pdo->query("SELECT COALESCE(SUM(total_price), 0) FROM orders WHERE status != 'Cancelled'")->fetchColumn();

$recentOrders = $pdo->query("
    SELECT o.*, u.full_name, p.product_name 
    FROM orders o 
    JOIN users u ON o.user_id = u.user_id 
    JOIN products p ON o.product_id = p.product_id 
    ORDER BY o.order_date DESC LIMIT 5
")->fetchAll();

$basePath = '../';
require '../includes/header.php';
?>
<h2>Admin Dashboard</h2>
<div class="grid-4">
    <div class="card"><h4>Total Orders</h4><h2><?= $totalOrders ?></h2></div>
    <div class="card"><h4>Total Products</h4><h2><?= $totalProducts ?></h2></div>
    <div class="card"><h4>Total Users</h4><h2><?= $totalCustomers ?></h2></div>
    <div class="card"><h4>Total Revenue</h4><h2>₱<?= number_format($totalRevenue, 2) ?></h2></div>
</div>
<div class="card">
    <h3>Recent Customer Orders</h3>
    <table>
        <thead><tr><th>ID</th><th>Customer</th><th>Product</th><th>Qty</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($recentOrders as $o): ?>
            <tr>
                <td>#<?= $o['order_id'] ?></td>
                <td><?= e($o['full_name']) ?></td>
                <td><?= e($o['product_name']) ?></td>
                <td><?= $o['quantity'] ?></td>
                <td>₱<?= number_format($o['total_price'], 2) ?></td>
                <td><span class="badge"><?= e($o['status']) ?></span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require '../includes/footer.php'; ?>
