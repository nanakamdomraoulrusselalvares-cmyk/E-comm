<?php
// cart.php - Shopping Cart
require_once 'includes/functions.php';

// Handle Remove
if (isset($_GET['remove'])) {
    removeFromCart((int)$_GET['remove']);
    header('Location: cart.php');
    exit;
}

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $id => $qty) {
        updateCart((int)$id, (int)$qty);
    }
    header('Location: cart.php');
    exit;
}

 $items = getCartItems();
 $total = getCartTotal();

 $pageTitle = 'Shopping Cart';
include 'includes/header.php';
?>

<div class="cart-page">
    <div class="container">
        <div class="cart-header" data-aos="fade-up">
            <h1 class="cart-title">Shopping Cart</h1>
            <div class="cart-breadcrumb">
                <a href="index.php">Home</a>
                <span>/</span>
                <span>Cart</span>
            </div>
        </div>
        
        <?php if (empty($items)): ?>
        <div class="empty-cart" data-aos="fade-up">
            <div class="empty-cart-icon">
                <i data-lucide="shopping-bag"></i>
            </div>
            <h2>Your cart is empty</h2>
            <p>Looks like you haven't added anything to your cart yet.</p>
            <a href="products.php" class="btn btn-primary btn-lg">Continue Shopping</a>
        </div>
        <?php else: ?>
        
        <div class="cart-layout">
            <div class="cart-items" data-aos="fade-up">
                <form method="POST">
                    <?php foreach ($items as $item): ?>
                    <div class="cart-item">
                        <div class="cart-item-image">
                            <img src="<?= htmlspecialchars($item['image']) ?>" 
                                 alt="<?= htmlspecialchars($item['name']) ?>">
                        </div>
                        
                        <div class="cart-item-details">
                            <h3 class="cart-item-name">
                                <a href="product.php?id=<?= $item['id'] ?>">
                                    <?= htmlspecialchars($item['name']) ?>
                                </a>
                            </h3>
                            <div class="cart-item-price">
                                <?= formatPrice($item['price']) ?>
                            </div>
                            
                            <div class="cart-item-quantity">
                                <input type="number" name="quantity[<?= $item['id'] ?>]" 
                                       value="<?= $item['quantity'] ?>" min="1" 
                                       class="quantity-input">
                            </div>
                        </div>
                        
                        <div class="cart-item-subtotal">
                            <span class="subtotal-price">
                                <?= formatPrice($item['subtotal']) ?>
                            </span>
                            <a href="cart.php?remove=<?= $item['id'] ?>" 
                               class="cart-item-remove" 
                               onclick="return confirm('Remove this item?')">
                                <i data-lucide="trash-2"></i>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <div style="margin-top: 1rem;">
                        <button type="submit" name="update_cart" class="btn btn-outline">
                            Update Cart
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="cart-summary" data-aos="fade-up" data-aos-delay="100">
                <h3 class="summary-title">Order Summary</h3>
                
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span><?= formatPrice($total) ?></span>
                </div>
                <div class="summary-row">
                    <span>Shipping</span>
                    <span>Free</span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span><?= formatPrice($total) ?></span>
                </div>
                
                <a href="checkout.php" class="btn btn-primary btn-block btn-lg checkout-btn">
                    Proceed to Checkout
                </a>
                
                <a href="products.php" class="continue-shopping">
                    Continue Shopping
                </a>
            </div>
        </div>
        
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>