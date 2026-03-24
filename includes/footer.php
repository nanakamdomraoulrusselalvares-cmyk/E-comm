<?php
// includes/footer.php
?>

    </main>
    
    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-grid">
                <!-- Brand Column -->
                <div class="footer-brand">
                    <a href="index.php" class="logo">
                        <span class="logo-text">LUXE</span>
                        <span class="logo-accent">.</span>
                    </a>
                    <p class="footer-tagline">Premium shopping experience with curated products for the modern lifestyle.</p>
                    <div class="footer-social">
                        <a href="#" class="social-link" aria-label="Facebook">
                            <i data-lucide="facebook"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Instagram">
                            <i data-lucide="instagram"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Twitter">
                            <i data-lucide="twitter"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Youtube">
                            <i data-lucide="youtube"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Shop Links -->
                <div class="footer-links">
                    <h4>Shop</h4>
                    <ul>
                        <li><a href="products.php">All Products</a></li>
                        <li><a href="products.php?featured=1">Featured</a></li>
                        <li><a href="products.php?sale=1">On Sale</a></li>
                        <li><a href="products.php?new=1">New Arrivals</a></li>
                    </ul>
                </div>
                
                <!-- Categories -->
                <div class="footer-links">
                    <h4>Categories</h4>
                    <ul>
                        <?php foreach (array_slice(getCategories(), 0, 4) as $cat): ?>
                        <li><a href="products.php?category=<?= $cat['slug'] ?>"><?= htmlspecialchars($cat['name']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <!-- Support -->
                <div class="footer-links">
                    <h4>Support</h4>
                    <ul>
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">FAQs</a></li>
                        <li><a href="#">Shipping Info</a></li>
                        <li><a href="#">Returns</a></li>
                    </ul>
                </div>
                
                <!-- Newsletter -->
                <div class="footer-newsletter">
                    <h4>Stay Updated</h4>
                    <p>Subscribe to get special offers and updates.</p>
                    <form class="newsletter-form" action="#" method="POST">
                        <input type="email" name="email" placeholder="Your email" required>
                        <button type="submit" class="btn btn-primary">
                            <i data-lucide="arrow-right"></i>
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> LUXE Store. All rights reserved.</p>
                <div class="footer-bottom-links">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Quick View Modal -->
    <div class="modal" id="quickViewModal">
        <div class="modal-overlay"></div>
        <div class="modal-content">
            <button class="modal-close" aria-label="Close modal">
                <i data-lucide="x"></i>
            </button>
            <div class="quick-view-content">
                <!-- Content loaded via JS -->
            </div>
        </div>
    </div>
    
    <!-- Flash Messages -->
    <?php 
    $flash = getFlash();
    if ($flash): 
    ?>
    <div class="flash-message flash-<?= $flash['type'] ?>" data-auto-dismiss="5000">
        <div class="container">
            <div class="flash-content">
                <i data-lucide="<?= $flash['type'] === 'success' ? 'check-circle' : ($flash['type'] === 'error' ? 'alert-circle' : 'info') ?>"></i>
                <span><?= htmlspecialchars($flash['message']) ?></span>
                <button class="flash-close" aria-label="Close">
                    <i data-lucide="x"></i>
                </button>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="js/main.js"></script>
</body>
</html>