<?php
require '../includes/db.php';
require '../includes/auth.php';
requireCustomer('../');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $prodId = (int)$_POST['product_id'];
    $qty = (int)($_POST['quantity'] ?? 1);
    $address = trim($_POST['delivery_address'] ?? '');

    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->execute([$prodId]);
    $prod = $stmt->fetch();

    if (!$prod || $qty < 1 || $qty > $prod['stock_qty'] || $address === '') {
        setFlash('danger', 'Invalid quantity, insufficient stock, or missing address.');
    } else {
        $total = $prod['price'] * $qty;
        $ins = $pdo->prepare("INSERT INTO orders (user_id, product_id, quantity, total_price, delivery_address) VALUES (?, ?, ?, ?, ?)");
        $ins->execute([$_SESSION['user_id'], $prodId, $qty, $total, $address]);

        $upd = $pdo->prepare("UPDATE products SET stock_qty = stock_qty - ? WHERE product_id = ?");
        $upd->execute([$qty, $prodId]);

        setFlash('success', 'Order placed! Track it under My Orders.');
        header('Location: my_orders.php');
        exit;
    }
}

$search = trim($_GET['search'] ?? '');
$catFilter = (int)($_GET['category'] ?? 0);
$sort = $_GET['sort'] ?? 'newest';

$sql = "SELECT p.*, c.category_name FROM products p JOIN categories c ON p.category_id = c.category_id WHERE p.stock_qty > 0";
$params = [];
if ($search !== '') { $sql .= " AND p.product_name LIKE ?"; $params[] = "%$search%"; }
if ($catFilter > 0) { $sql .= " AND p.category_id = ?"; $params[] = $catFilter; }
$sql .= match($sort) {
    'price_asc' => " ORDER BY p.price ASC",
    'price_desc' => " ORDER BY p.price DESC",
    default => " ORDER BY p.product_id DESC"
};

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

$basePath = '../';
require '../includes/header.php';
?>
<h2>KapeLokal Menu</h2>
<div class="card">
    <form method="GET" class="filter-bar">
        <input type="text" name="search" placeholder="Search menu..." value="<?= e($search) ?>">
        <select name="category">
            <option value="0">All Categories</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['category_id'] ?>" <?= $catFilter == $c['category_id'] ? 'selected' : '' ?>><?= e($c['category_name']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="sort">
            <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
            <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low-High</option>
            <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High-Low</option>
        </select>
        <button type="submit" class="btn btn-coffee">Search</button>
    </form>
</div>

<div class="grid-3">
<?php foreach ($products as $p): ?>
    <div class="card">
        <?php if (!empty($p['image_path']) && file_exists('../' . $p['image_path'])): ?>
            <img src="../<?= e($p['image_path']) ?>" style="width:100%; height:160px; object-fit:cover; border-radius:6px; margin-bottom:10px;">
        <?php endif; ?>
        <span class="badge"><?= e($p['category_name']) ?></span>
        <h3 style="margin:8px 0;"><?= e($p['product_name']) ?></h3>
        <p style="font-size:13px; color:#555;"><?= e($p['description']) ?></p>
        <p><strong>₱<?= number_format($p['price'], 2) ?></strong> <small>(<?= $p['stock_qty'] ?> in stock)</small></p>
        <form method="POST">
            <input type="hidden" name="product_id" value="<?= $p['product_id'] ?>">
            <input type="number" name="quantity" min="1" max="<?= $p['stock_qty'] ?>" value="1" required>
            <input type="text" name="delivery_address" placeholder="Delivery address..." required>
            <button type="submit" class="btn btn-coffee w-100">Order Now</button>
        </form>
    </div>
<?php endforeach; ?>
</div>
<?php require '../includes/footer.php'; ?>