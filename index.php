<?php
// index.php - Homepage
require_once 'includes/functions.php';

 $pageTitle = 'Premium Shopping Experience';
 $products = getProducts(8, null, true); // Featured products
 $categories = getCategories();

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-bg">
        <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1920" 
             alt="" class="hero-bg-image">
        <div class="hero-bg-overlay"></div>
        <div class="hero-bg-noise"></div>
    </div>
    
    <div class="container">
        <div class="hero-content" data-aos="fade-up">
            <span class="hero-label">New Collection 2024</span>
            <h1 class="hero-title">
                Discover <span>Premium</span> Products for Modern Living
            </h1>
            <p class="hero-description">
                Curated selection of high-quality products that combine style, 
                functionality, and exceptional value. Experience luxury shopping 
                from the comfort of your home.
            </p>
            <div class="hero-buttons">
                <a href="products.php" class="btn btn-primary btn-lg">
                    Shop Now
                    <i data-lucide="arrow-right"></i>
                </a>
                <a href="products.php?featured=1" class="btn btn-outline btn-lg">
                    View Featured
                </a>
            </div>
            
            <div class="hero-stats">
                <div class="hero-stat" data-aos="fade-up" data-aos-delay="200">
                    <div class="hero-stat-value">10K+</div>
                    <div class="hero-stat-label">Happy Customers</div>
                </div>
                <div class="hero-stat" data-aos="fade-up" data-aos-delay="300">
                    <div class="hero-stat-value">500+</div>
                    <div class="hero-stat-label">Products</div>
                </div>
                <div class="hero-stat" data-aos="fade-up" data-aos-delay="400">
                    <div class="hero-stat-value">4.9</div>
                    <div class="hero-stat-label">Avg. Rating</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Floating Product Images -->
    <div class="hero-float hero-float-1" data-aos="fade-left" data-aos-delay="500">
        <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=300" 
             alt="Premium Headphones" style="border-radius: 16px; box-shadow: 0 25px 50px rgba(0,0,0,0.5);">
    </div>
    <div class="hero-float hero-float-2" data-aos="fade-left" data-aos-delay="700">
        <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=200" 
             alt="Smart Watch" style="border-radius: 12px; box-shadow: 0 25px 50px rgba(0,0,0,0.5);">
    </div>
</section>

<!-- Categories Section -->
<section class="section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div>
                <h2 class="section-title">Shop by Category</h2>
                <p class="section-subtitle">Find exactly what you're looking for</p>
            </div>
            <a href="products.php" class="section-link">
                View All Categories
                <i data-lucide="arrow-right"></i>
            </a>
        </div>
        
        <div class="categories-grid">
            <?php foreach ($categories as $index => $category): ?>
            <?php 
            $images = [
                'electronics' => 'https://images.unsplash.com/photo-1498049794561-7780e7231661?w=500',
                'fashion' => 'https://images.unsplash.com/photo-1445205170230-053b83016050?w=500',
                'home-living' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=500',
                'sports' => 'https://images.unsplash.com/photo-1461896836934- voices?w=500'
            ];
            $image = $images[$category['slug']] ?? 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=500';
            ?>
            <div class="category-card" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                <img src="<?= $image ?>" alt="<?= htmlspecialchars($category['name']) ?>">
                <div class="category-overlay">
                    <h3 class="category-name"><?= htmlspecialchars($category['name']) ?></h3>
                    <span class="category-count">Explore Collection</span>
                </div>
                <a href="products.php?category=<?= $category['slug'] ?>" class="category-link"></a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="section" style="background: var(--bg-secondary);">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <div>
                <h2 class="section-title">Featured Products</h2>
                <p class="section-subtitle">Hand-picked favorites from our collection</p>
            </div>
            <a href="products.php?featured=1" class="section-link">
                View All Products
                <i data-lucide="arrow-right"></i>
            </a>
        </div>
        
        <div class="product-grid">
            <?php foreach ($products as $index => $product): ?>
            <?php 
            $discount = 0;
            if ($product['sale_price'] && $product['price'] > 0) {
                $discount = round(($product['price'] - $product['sale_price']) / $product['price'] * 100);
            }
            ?>
            <div class="product-card" data-aos="fade-up" data-aos-delay="<?= ($index % 4) * 100 ?>">
                <div class="product-image">
                    <img src="<?= htmlspecialchars($product['image']) ?>" 
                         alt="<?= htmlspecialchars($product['name']) ?>"
                         loading="lazy">
                    
                    <div class="product-badges">
                        <?php if ($discount > 0): ?>
                        <span class="product-badge badge-sale">-<?= $discount ?>%</span>
                        <?php endif; ?>
                        <?php if ($product['featured']): ?>
                        <span class="product-badge badge-featured">Featured</span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="product-actions">
                        <button class="product-action-btn quick-view-btn" 
                                data-product-id="<?= $product['id'] ?>"
                                aria-label="Quick view">
                            <i data-lucide="eye"></i>
                        </button>
                        <button class="product-action-btn wishlist-btn" 
                                data-product-id="<?= $product['id'] ?>"
                                aria-label="Add to wishlist">
                            <i data-lucide="heart"></i>
                        </button>
                    </div>
                </div>
                
                <div class="product-content">
                    <span class="product-category"><?= htmlspecialchars($product['category_name'] ?? 'Product') ?></span>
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
                    <div class="product-rating">
                        <i data-lucide="star"></i>
                        <span>4.8 (120)</span>
                    </div>
                    <form action="cart.php" method="POST" class="add-to-cart-form">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="add-to-cart-btn">
                            <i data-lucide="shopping-bag"></i>
                            Add
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="section">
    <div class="container">
        <div class="features-grid">
            <div class="feature-card" data-aos="fade-up" data-aos-delay="0">
                <div class="feature-icon">
                    <i data-lucide="truck"></i>
                </div>
                <h4 class="feature-title">Free Shipping</h4>
                <p class="feature-description">Free shipping on orders over $100. Fast and reliable delivery.</p>
            </div>
            
            <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-icon">
                    <i data-lucide="shield-check"></i>
                </div>
                <h4 class="feature-title">Secure Payment</h4>
                <p class="feature-description">Your payment information is safe with our encryption.</p>
            </div>
            
            <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-icon">
                    <i data-lucide="refresh-cw"></i>
                </div>
                <h4 class="feature-title">Easy Returns</h4>
                <p class="feature-description">30-day return policy for your peace of mind.</p>
            </div>
            
            <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-icon">
                    <i data-lucide="headphones"></i>
                </div>
                <h4 class="feature-title">24/7 Support</h4>
                <p class="feature-description">Our support team is here to help you anytime.</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>