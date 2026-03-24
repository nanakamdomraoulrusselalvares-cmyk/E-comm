<?php
require_once '../includes/auth.php';
requireAdmin();

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = db()->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    header('Location: products.php');
    exit;
}

// Handle Add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = sanitize($_POST['name']);
    $price = floatval($_POST['price']);
    $desc = sanitize($_POST['description']);
    $catId = (int)$_POST['category_id'];
    
    $stmt = db()->prepare("INSERT INTO products (name, price, description, category_id, image, status, slug) VALUES (?, ?, ?, ?, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500', 'active', ?)");
    $slug = strtolower(str_replace(' ', '-', $name));
    $stmt->execute([$name, $price, $desc, $catId, $slug]);
    
    header('Location: products.php');
    exit;
}

 $products = getProducts();
 $categories = getCategories();

 $pageTitle = 'Manage Products';
include '../includes/header.php';
?>

<div class="admin-layout">
    <div class="admin-sidebar">
        <h2 style="color: var(--accent);">Admin</h2>
        <nav style="margin-top: 2rem; display: flex; flex-direction: column; gap: 0.5rem;">
            <a href="dashboard.php" class="btn btn-outline btn-block">Dashboard</a>
            <a href="products.php" class="btn btn-primary btn-block">Products</a>
            <a href="orders.php" class="btn btn-outline btn-block">Orders</a>
            <a href="../index.php" class="btn btn-ghost btn-block" style="margin-top: auto;">Back to Site</a>
        </nav>
    </div>
    
    <div class="admin-content">
        <h1 style="margin-bottom: 2rem;">Manage Products</h1>
        
        <!-- Add Product Form -->
        <div class="admin-form" style="margin-bottom: 2rem;">
            <h3>Add New Product</h3>
            <form method="POST" style="margin-top: 1rem;">
                <div class="admin-form-row">
                    <div class="form-group">
                        <input type="text" name="name" class="form-input" placeholder="Product Name" required>
                    </div>
                    <div class="form-group">
                        <input type="number" step="0.01" name="price" class="form-input" placeholder="Price ($)" required>
                    </div>
                </div>
                <div class="form-group">
                    <select name="category_id" class="form-input">
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <textarea name="description" class="form-input" rows="3" placeholder="Description"></textarea>
                </div>
                <button type="submit" name="add_product" class="btn btn-primary">Add Product</button>
            </form>
        </div>
        
        <!-- Products Table -->
        <div class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                    <tr>
                        <td>
                            <div class="table-product">
                                <span><?= htmlspecialchars($p['name']) ?></span>
                            </div>
                        </td>
                        <td><?= formatPrice($p['price']) ?></td>
                        <td><?= $p['stock_quantity'] ?></td>
                        <td>
                            <span style="color: <?= $p['status'] === 'active' ? 'var(--success)' : 'var(--text-muted)' ?>">
                                <?= ucfirst($p['status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="?delete=<?= $p['id'] ?>" 
                               class="btn btn-sm btn-outline" 
                               style="color: var(--error); border-color: var(--error);"
                               onclick="return confirm('Are you sure?')">
                                Delete
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>