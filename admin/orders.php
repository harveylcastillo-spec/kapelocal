<?php
require '../includes/db.php';
require '../includes/auth.php';
requireAdmin('../');

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM orders WHERE order_id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    setFlash('success', 'Order deleted.');
    header('Location: orders.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
    $stmt->execute([$_POST['status'], (int)$_POST['order_id']]);
    setFlash('success', 'Order status updated.');
    header('Location: orders.php');
    exit;
}

$orders = $pdo->query("
    SELECT o.*, u.full_name, p.product_name 
    FROM orders o 
    JOIN users u ON o.user_id = u.user_id 
    JOIN products p ON o.product_id = p.product_id 
    ORDER BY o.order_date DESC
")->fetchAll();

$basePath = '../';
require '../includes/header.php';
?>
<h2>Manage Customer Orders</h2>
<div class="card">
    <table>
        <thead><tr><th>ID</th><th>Customer</th><th>Product</th><th>Qty</th><th>Total</th><th>Address</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td>#<?= $o['order_id'] ?></td>
                <td><?= e($o['full_name']) ?></td>
                <td><?= e($o['product_name']) ?></td>
                <td><?= $o['quantity'] ?></td>
                <td>₱<?= number_format($o['total_price'], 2) ?></td>
                <td><?= e($o['delivery_address']) ?></td>
                <td>
                    <form method="POST" class="inline-form">
                        <input type="hidden" name="order_id" value="<?= $o['order_id'] ?>">
                        <select name="status">
                            <?php foreach (['Pending', 'Preparing', 'Delivered', 'Cancelled'] as $st): ?>
                                <option value="<?= $st ?>" <?= $o['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-sm btn-info">Save</button>
                    </form>
                </td>
                <td><a href="?delete=<?= $o['order_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this order?')">Delete</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require '../includes/footer.php'; ?>
