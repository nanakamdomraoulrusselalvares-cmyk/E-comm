<?php
// products.php - Product Listing
require_once 'includes/functions.php';

 $categorySlug = $_GET['category'] ?? null;
 $searchQuery = $_GET['search'] ?? null;

 $sql = "SELECT p.*, c.name as category_name FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.status = 'active'";
 $params = [];

if ($categorySlug) {
    $sql .= " AND c.slug = ?";
    $params[] = $categorySlug;
}

if ($searchQuery) {
    $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
    $params[] = "%$searchQuery%";
    $params[] = "%$searchQuery%";
}

 $sql .= " ORDER BY p.created_at DESC";

 $stmt = db()->prepare($sql);
 $stmt->execute($params);
 $products = $stmt->fetchAll();

 $pageTitle = 'Shop';
include 'includes/header.php';
?>

<div class="products-page">
    <div class="container">
        <div class="products-header" data-aos="fade-up">
            <h1>Shop Collection</h1>
            <p class="text-muted"><?= count($products) ?> products found</p>
        </div>
        
        <div class="product-grid">
            <?php foreach ($products as $index => $product): ?>
            <?php 
            $discount = 0;
            if ($product['sale_price'] && $product['price'] > 0) {
                $discount = round(($product['price'] - $product['sale_price']) / $product['price'] * 100);
            }
            ?>
            <div class="product-card" data-aos="fade-up" data-aos-delay="<?= ($index % 4) * 50 ?>">
                <div class="product-image">
                    <img src="<?= htmlspecialchars($product['image']) ?>" 
                         alt="<?= htmlspecialchars($product['name']) ?>"
                         loading="lazy">
                    
                    <?php if ($discount > 0): ?>
                    <span class="product-badge badge-sale">-<?= $discount ?>%</span>
                    <?php endif; ?>
                    
                    <div class="product-actions">
                        <button class="product-action-btn quick-view-btn" 
                                data-product-id="<?= $product['id'] ?>">
                            <i data-lucide="eye"></i>
                        </button>
                    </div>
                </div>
                
                <div class="product-content">
                    <span class="product-category"><?= htmlspecialchars($product['category_name'] ?? 'General') ?></span>
                    <h3 class="product-name">
                        <a href="product.php?id=<?= $product['id'] ?>"><?= htmlspecialchars($product['name']) ?></a>
                    </h3>
                    <div class="product-price">
                        <span class="price-current">
                            <?= formatPrice($product['sale_price'] ?: $product['price']) ?>
                        </span>
                        <?php if ($product['sale_price']): ?>
                        <span class="price-original"><?= formatPrice($product['price']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="product-footer">
                    <form action="cart.php" method="POST">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <button type="submit" class="btn btn-primary btn-sm" style="width: 100%;">
                            Add to Cart
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>