<?php
require_once '../includes/auth.php';
requireAdmin();

// Handle Status Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $orderId = (int)$_POST['order_id'];
    $status = sanitize($_POST['status']);
    
    $stmt = db()->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $orderId]);
    
    header('Location: orders.php');
    exit;
}

 $orders = db()->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();

 $pageTitle = 'Manage Orders';
include '../includes/header.php';
?>

<div class="admin-layout">
    <div class="admin-sidebar">
        <h2 style="color: var(--accent);">Admin</h2>
        <nav style="margin-top: 2rem; display: flex; flex-direction: column; gap: 0.5rem;">
            <a href="dashboard.php" class="btn btn-outline btn-block">Dashboard</a>
            <a href="products.php" class="btn btn-outline btn-block">Products</a>
            <a href="orders.php" class="btn btn-primary btn-block">Orders</a>
            <a href="../index.php" class="btn btn-ghost btn-block" style="margin-top: auto;">Back to Site</a>
        </nav>
    </div>
    
    <div class="admin-content">
        <h1 style="margin-bottom: 2rem;">Manage Orders</h1>
        
        <div class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $o): ?>
                    <tr>
                        <td><?= htmlspecialchars($o['order_number']) ?></td>
                        <td><?= htmlspecialchars($o['shipping_name']) ?></td>
                        <td>$<?= number_format($o['total_amount'], 2) ?></td>
                        <td>
                            <span class="order-status status-<?= $o['status'] ?>">
                                <?= ucfirst($o['status']) ?>
                            </span>
                        </td>
                        <td>
                            <form method="POST" style="display: flex; gap: 0.5rem; align-items: center;">
                                <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                <select name="status" class="form-input" style="padding: 0.5rem;">
                                    <option value="pending" <?= $o['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="processing" <?= $o['status'] == 'processing' ? 'selected' : '' ?>>Processing</option>
                                    <option value="shipped" <?= $o['status'] == 'shipped' ? 'selected' : '' ?>>Shipped</option>
                                    <option value="delivered" <?= $o['status'] == 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-primary btn-sm">Update</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>