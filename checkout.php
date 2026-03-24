<?php
// checkout.php - Checkout Page
require_once 'includes/auth.php';
requireLogin();

 $items = getCartItems();
 $total = getCartTotal();

if (empty($items)) {
    header('Location: cart.php');
    exit;
}

 $user = getCurrentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderNumber = generateOrderNumber();
    
    // Create Order
    $stmt = db()->prepare("INSERT INTO orders (user_id, order_number, total_amount, status, shipping_name, shipping_email, shipping_phone, shipping_address, shipping_city, shipping_country) VALUES (?, ?, ?, 'pending', ?, ?, ?, ?, ?, ?)");
    
    $stmt->execute([
        $_SESSION['user_id'],
        $orderNumber,
        $total,
        sanitize($_POST['name']),
        sanitize($_POST['email']),
        sanitize($_POST['phone']),
        sanitize($_POST['address']),
        sanitize($_POST['city']),
        'US'
    ]);
    
    $orderId = db()->lastInsertId();
    
    // Add Order Items
    foreach ($items as $item) {
        $stmt = db()->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$orderId, $item['id'], $item['name'], $item['quantity'], $item['price']]);
        
        // Update Stock
        db()->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?")
            ->execute([$item['quantity'], $item['id']]);
    }
    
    // Clear Cart
    $_SESSION['cart'] = [];
    
    setFlash('success', 'Order placed successfully! Order #: ' . $orderNumber);
    header('Location: orders.php');
    exit;
}

 $pageTitle = 'Checkout';
include 'includes/header.php';
?>

<div class="checkout-page">
    <div class="container">
        <h1 data-aos="fade-up">Checkout</h1>
        
        <div class="checkout-layout">
            <div class="checkout-section" data-aos="fade-up">
                <form method="POST">
                    <h3 class="checkout-section-title">
                        <span>1</span> Shipping Information
                    </h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="name" class="form-input" 
                                   value="<?= htmlspecialchars($user['name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-input" 
                                   value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Phone</label>
                        <input type="tel" name="phone" class="form-input" 
                               value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Address *</label>
                        <input type="text" name="address" class="form-input" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">City *</label>
                            <input type="text" name="city" class="form-input" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg" style="margin-top: 1rem;">
                        Place Order - <?= formatPrice($total) ?>
                    </button>
                </form>
            </div>
            
            <div class="cart-summary" data-aos="fade-up" data-aos-delay="100">
                <h3 class="summary-title">Your Order</h3>
                
                <div class="order-items">
                    <?php foreach ($items as $item): ?>
                    <div class="order-item">
                        <div class="order-item-image">
                            <img src="<?= htmlspecialchars($item['image']) ?>" alt="">
                        </div>
                        <div class="order-item-details">
                            <span class="order-item-name"><?= htmlspecialchars($item['name']) ?></span>
                            <span class="order-item-meta">Qty: <?= $item['quantity'] ?></span>
                        </div>
                        <span class="order-item-price"><?= formatPrice($item['subtotal']) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="summary-row total">
                    <span>Total</span>
                    <span><?= formatPrice($total) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>