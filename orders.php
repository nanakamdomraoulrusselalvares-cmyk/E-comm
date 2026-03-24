<?php
// orders.php - User Order History
require_once 'includes/auth.php';
requireLogin();

 $stmt = db()->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
 $stmt->execute([$_SESSION['user_id']]);
 $orders = $stmt->fetchAll();

 $pageTitle = 'My Orders';
include 'includes/header.php';
?>

<div class="orders-page">
    <div class="container">
        <div class="orders-header" data-aos="fade-up">
            <h1>My Orders</h1>
            <p class="text-muted">Track your orders and view order history</p>
        </div>
        
        <?php if (empty($orders)): ?>
        <div class="empty-orders" data-aos="fade-up">
            <div class="empty-orders-icon">
                <i data-lucide="package"></i>
            </div>
            <h2>No orders yet</h2>
            <p>Start shopping to see your orders here.</p>
            <a href="products.php" class="btn btn-primary btn-lg">Start Shopping</a>
        </div>
        <?php else: ?>
        
        <?php foreach ($orders as $order): ?>
        <div class="order-card" data-aos="fade-up">
            <div class="order-header">
                <div>
                    <span class="order-number">#<?= htmlspecialchars($order['order_number']) ?></span>
                    <span class="order-date">
                        <?= date('F j, Y', strtotime($order['created_at'])) ?>
                    </span>
                </div>
                <span class="order-status status-<?= $order['status'] ?>">
                    <?= ucfirst($order['status']) ?>
                </span>
            </div>
            
            <div class="order-footer">
                <div class="order-total">
                    Total: <strong><?= formatPrice($order['total_amount']) ?></strong>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>