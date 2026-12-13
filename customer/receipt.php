<?php
require '../includes/db.php';
require '../includes/auth.php';
requireCustomer('../');

$stmt = $pdo->prepare("
    SELECT o.*, u.full_name, u.email, p.product_name, p.price 
    FROM orders o 
    JOIN users u ON o.user_id = u.user_id 
    JOIN products p ON o.product_id = p.product_id 
    WHERE o.order_id = ? AND o.user_id = ?
");
$stmt->execute([(int)($_GET['id'] ?? 0), (int)$_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    setFlash('danger', 'Order not found.');
    header('Location: my_orders.php');
    exit;
}

$basePath = '../';
require '../includes/header.php';
?>
<div class="card" style="max-width:500px; margin:0 auto;">
    <div style="text-align:center; border-bottom:1px solid #ddd; padding-bottom:10px; margin-bottom:15px;">
        <h2>KapeLokal Coffee & Pastries</h2>
        <small>Official Order Receipt</small>
    </div>
    <p><strong>Receipt #:</strong> <?= $order['order_id'] ?></p>
    <p><strong>Date:</strong> <?= e($order['order_date']) ?></p>
    <p><strong>Customer:</strong> <?= e($order['full_name']) ?> (<?= e($order['email']) ?>)</p>
    <p><strong>Delivery Address:</strong> <?= e($order['delivery_address']) ?></p>
    <table>
        <thead><tr><th>Item</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr></thead>
        <tbody>
            <tr>
                <td><?= e($order['product_name']) ?></td>
                <td><?= $order['quantity'] ?></td>
                <td>₱<?= number_format($order['price'], 2) ?></td>
                <td>₱<?= number_format($order['total_price'], 2) ?></td>
            </tr>
        </tbody>
    </table>
    <h3 style="text-align:right; margin-top:15px;">Total Paid: ₱<?= number_format($order['total_price'], 2) ?></h3>
    <div class="no-print" style="display:flex; justify-content:space-between; margin-top:20px;">
        <a href="my_orders.php" class="btn btn-secondary">Back</a>
        <button onclick="window.print()" class="btn btn-coffee">Print Receipt</button>
    </div>
</div>
<?php require '../includes/footer.php'; ?>