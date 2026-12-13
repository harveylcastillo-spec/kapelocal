<?php
require '../includes/db.php';
require '../includes/auth.php';
requireAdmin('../');

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE product_id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    setFlash('success', 'Product deleted.');
    header('Location: products.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['product_id'] ?? 0);
    $catId = (int)($_POST['category_id'] ?? 0);
    $name = trim($_POST['product_name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock_qty'] ?? 0);
    $imagePath = $_POST['existing_image'] ?? '';

    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $newName = 'item_' . time() . '_' . rand(100, 999) . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], '../assets/uploads/' . $newName)) {
                $imagePath = 'assets/uploads/' . $newName;
            }
        }
    }

    if ($name === '' || $price <= 0) {
        setFlash('danger', 'Valid product name and price are required.');
    } elseif ($id > 0) {
        $stmt = $pdo->prepare("UPDATE products SET category_id=?, product_name=?, description=?, price=?, stock_qty=?, image_path=? WHERE product_id=?");
        $stmt->execute([$catId, $name, $desc, $price, $stock, $imagePath, $id]);
        setFlash('success', 'Product updated.');
    } else {
        $stmt = $pdo->prepare("INSERT INTO products (category_id, product_name, description, price, stock_qty, image_path) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$catId, $name, $desc, $price, $stock, $imagePath]);
        setFlash('success', 'Product added.');
    }
    header('Location: products.php');
    exit;
}

$editProd = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editProd = $stmt->fetch();
}

$search = trim($_GET['search'] ?? '');
$catFilter = (int)($_GET['category'] ?? 0);
$sort = $_GET['sort'] ?? 'newest';

$sql = "SELECT p.*, c.category_name FROM products p JOIN categories c ON p.category_id = c.category_id WHERE 1=1";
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
<h2>Product Inventory</h2>
<div class="split">
    <div class="card">
        <h3><?= $editProd ? 'Edit Product' : 'Add Product' ?></h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="product_id" value="<?= $editProd['product_id'] ?? 0 ?>">
            <input type="hidden" name="existing_image" value="<?= e($editProd['image_path'] ?? '') ?>">
            <label>Category</label>
            <select name="category_id" required>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['category_id'] ?>" <?= ($editProd && $editProd['category_id'] == $c['category_id']) ? 'selected' : '' ?>><?= e($c['category_name']) ?></option>
                <?php endforeach; ?>
            </select>
            <label>Product Name</label>
            <input type="text" name="product_name" value="<?= e($editProd['product_name'] ?? '') ?>" required>
            <label>Description</label>
            <textarea name="description"><?= e($editProd['description'] ?? '') ?></textarea>
            <label>Price (₱)</label>
            <input type="number" step="0.01" min="1" name="price" value="<?= e($editProd['price'] ?? '') ?>" required>
            <label>Stock Quantity</label>
            <input type="number" min="0" name="stock_qty" value="<?= e($editProd['stock_qty'] ?? 10) ?>" required>
            <label>Product Image (Optional)</label>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
            <button type="submit" class="btn btn-coffee"><?= $editProd ? 'Update' : 'Add Product' ?></button>
            <?php if ($editProd): ?><a href="products.php" class="btn btn-secondary">Cancel</a><?php endif; ?>
        </form>
    </div>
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
            <button type="submit" class="btn btn-coffee">Filter</button>
        </form>
        <table>
            <thead><tr><th>Photo</th><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td>
                        <?php if (!empty($p['image_path']) && file_exists('../' . $p['image_path'])): ?>
                            <img src="../<?= e($p['image_path']) ?>" width="45" height="45" style="object-fit:cover; border-radius:4px;">
                        <?php else: ?>
                            <span class="badge">No img</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e($p['product_name']) ?></td>
                    <td><?= e($p['category_name']) ?></td>
                    <td>₱<?= number_format($p['price'], 2) ?></td>
                    <td><?= $p['stock_qty'] ?></td>
                    <td>
                        <a href="?edit=<?= $p['product_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="?delete=<?= $p['product_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require '../includes/footer.php'; ?>