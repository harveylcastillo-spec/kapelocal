<?php
require '../includes/db.php';
require '../includes/auth.php';
requireCustomer('../');

$userId = (int)$_SESSION['user_id'];

if (isset($_GET['cancel'])) {
    $stmt = $pdo->prepare("DELETE FROM orders WHERE order_id = ? AND user_id = ? AND status = 'Pending'");
    $stmt->execute([(int)$_GET['cancel'], $userId]);
    setFlash('success', 'Pending order cancelled.');
    header('Location: my_orders.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['delivery_address'])) {
    $addr = trim($_POST['delivery_address']);
    if ($addr !== '') {
        $stmt = $pdo->prepare("UPDATE orders SET delivery_address = ? WHERE order_id = ? AND user_id = ? AND status = 'Pending'");
        $stmt->execute([$addr, (int)$_POST['order_id'], $userId]);
        setFlash('success', 'Delivery address updated.');
    }
    header('Location: my_orders.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT o.*, p.product_name 
    FROM orders o 
    JOIN products p ON o.product_id = p.product_id 
    WHERE o.user_id = ? 
    ORDER BY o.order_date DESC
");
$stmt->execute([$userId]);
$orders = $stmt->fetchAll();

$basePath = '../';
require '../includes/header.php';
?>
<h2>My Orders</h2>
<div class="card">
    <table>
        <thead><tr><th>Order #</th><th>Product</th><th>Qty</th><th>Total</th><th>Delivery Address</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td>#<?= $o['order_id'] ?></td>
                <td><?= e($o['product_name']) ?></td>
                <td><?= $o['quantity'] ?></td>
                <td>₱<?= number_format($o['total_price'], 2) ?></td>
                <td>
                    <?php if ($o['status'] === 'Pending'): ?>
                        <form method="POST" class="inline-form">
                            <input type="hidden" name="order_id" value="<?= $o['order_id'] ?>">
                            <input type="text" name="delivery_address" value="<?= e($o['delivery_address']) ?>" required>
                            <button type="submit" class="btn btn-sm btn-info">Update</button>
                        </form>
                    <?php else: ?>
                        <?= e($o['delivery_address']) ?>
                    <?php endif; ?>
                </td>
                <td><span class="badge"><?= e($o['status']) ?></span></td>
                <td>
                    <a href="receipt.php?id=<?= $o['order_id'] ?>" class="btn btn-sm btn-info">Receipt</a>
                    <?php if ($o['status'] === 'Pending'): ?>
                        <a href="?cancel=<?= $o['order_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Cancel this pending order?')">Cancel</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require '../includes/footer.php'; ?>
