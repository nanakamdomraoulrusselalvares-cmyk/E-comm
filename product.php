<?php
// product.php - Single Product Page
require_once 'includes/functions.php';

 $id = (int)($_GET['id'] ?? 0);
 $product = getProduct($id);

if (!$product) {
    header('HTTP/1.0 404 Not Found');
    die('Product not found');
}

// Handle AJAX Quick View Request
if (isset($_GET['ajax'])) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'product' => $product
    ]);
    exit;
}

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $qty = (int)($_POST['quantity'] ?? 1);
    addToCart($id, $qty);
    setFlash('success', 'Product added to cart!');
    header('Location: product.php?id=' . $id);
    exit;
}

 $pageTitle = $product['name'];
include 'includes/header.php';
?>

<div class="product-detail">
    <div class="container">
        <div class="product-detail-grid">
            <!-- Product Images -->
            <div class="product-gallery" data-aos="fade-right">
                <div class="product-main-image">
                    <img src="<?= htmlspecialchars($product['image']) ?>" 
                         alt="<?= htmlspecialchars($product['name']) ?>" 
                         id="mainImage">
                </div>
            </div>
            
            <!-- Product Info -->
            <div class="product-info" data-aos="fade-left">
                <span class="product-info-category">
                    <?= htmlspecialchars($product['category_name'] ?? 'Product') ?>
                </span>
                
                <h1 class="product-info-name"><?= htmlspecialchars($product['name']) ?></h1>
                
                <div class="product-info-price">
                    <span class="price-current">
                        <?= formatPrice($product['sale_price'] ?: $product['price']) ?>
                    </span>
                    <?php if ($product['sale_price']): ?>
                    <span class="price-original"><?= formatPrice($product['price']) ?></span>
                    <?php endif; ?>
                </div>
                
                <p class="product-info-description">
                    <?= htmlspecialchars($product['description']) ?>
                </p>
                
                <form method="POST" class="product-add-to-cart">
                    <div class="quantity-selector">
                        <button type="button" class="quantity-btn minus">-</button>
                        <input type="number" name="quantity" value="1" min="1" 
                               max="<?= $product['stock_quantity'] ?>" class="quantity-input">
                        <button type="button" class="quantity-btn plus">+</button>
                    </div>
                    
                    <button type="submit" name="add_to_cart" class="btn btn-primary btn-lg">
                        <i data-lucide="shopping-bag"></i>
                        Add to Cart
                    </button>
                </form>
                
                <div class="product-meta">
                    <div class="product-meta-item">
                        <i data-lucide="truck"></i>
                        <span>Free shipping on orders over $100</span>
                    </div>
                    <div class="product-meta-item">
                        <i data-lucide="package"></i>
                        <span><?= $product['stock_quantity'] ?> in stock</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>