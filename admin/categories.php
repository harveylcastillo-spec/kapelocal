<?php
require '../includes/db.php';
require '../includes/auth.php';
requireAdmin('../');

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM categories WHERE category_id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    setFlash('success', 'Category deleted.');
    header('Location: categories.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['category_id'] ?? 0);
    $name = trim($_POST['category_name'] ?? '');
    $desc = trim($_POST['description'] ?? '');

    if ($name === '') {
        setFlash('danger', 'Category name is required.');
    } elseif ($id > 0) {
        $stmt = $pdo->prepare("UPDATE categories SET category_name = ?, description = ? WHERE category_id = ?");
        $stmt->execute([$name, $desc, $id]);
        setFlash('success', 'Category updated.');
    } else {
        $stmt = $pdo->prepare("INSERT INTO categories (category_name, description) VALUES (?, ?)");
        $stmt->execute([$name, $desc]);
        setFlash('success', 'Category added.');
    }
    header('Location: categories.php');
    exit;
}

$editCat = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE category_id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editCat = $stmt->fetch();
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY category_id DESC")->fetchAll();
$basePath = '../';
require '../includes/header.php';
?>
<h2>Manage Categories</h2>
<div class="split">
    <div class="card">
        <h3><?= $editCat ? 'Edit Category' : 'Add Category' ?></h3>
        <form method="POST">
            <input type="hidden" name="category_id" value="<?= $editCat['category_id'] ?? 0 ?>">
            <label>Category Name</label>
            <input type="text" name="category_name" value="<?= e($editCat['category_name'] ?? '') ?>" required>
            <label>Description</label>
            <textarea name="description"><?= e($editCat['description'] ?? '') ?></textarea>
            <button type="submit" class="btn btn-coffee"><?= $editCat ? 'Update' : 'Add' ?></button>
            <?php if ($editCat): ?><a href="categories.php" class="btn btn-secondary">Cancel</a><?php endif; ?>
        </form>
    </div>
    <div class="card">
        <table>
            <thead><tr><th>ID</th><th>Name</th><th>Description</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($categories as $c): ?>
                <tr>
                    <td><?= $c['category_id'] ?></td>
                    <td><?= e($c['category_name']) ?></td>
                    <td><?= e($c['description']) ?></td>
                    <td>
                        <a href="?edit=<?= $c['category_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="?delete=<?= $c['category_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require '../includes/footer.php'; ?>
