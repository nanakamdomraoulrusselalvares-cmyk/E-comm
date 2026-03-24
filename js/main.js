/**
 * LUXE E-commerce - Main JavaScript
 * Premium Shopping Experience
 */

// Initialize AOS (Animate On Scroll)
document.addEventListener('DOMContentLoaded', function() {
    AOS.init({
        duration: 800,
        easing: 'ease-out-cubic',
        once: true,
        offset: 50,
        disable: window.matchMedia('(prefers-reduced-motion: reduce)').matches
    });
    
    // Initialize Lucide icons
    lucide.createIcons();
    
    // Initialize all components
    initMobileNav();
    initSearch();
    initDropdowns();
    initQuickView();
    initFlashMessages();
    initQuantityButtons();
    initModals();
    initSmoothScroll();
    initProductActions();
});

/**
 * Mobile Navigation
 */
function initMobileNav() {
    const menuToggle = document.querySelector('.mobile-menu-toggle');
    const mobileNav = document.querySelector('.mobile-nav');
    const mobileNavOverlay = document.querySelector('.mobile-nav-overlay');
    const mobileNavClose = document.querySelector('.mobile-nav-close');
    const mobileSubmenuToggles = document.querySelectorAll('.mobile-submenu-toggle');
    
    if (!menuToggle || !mobileNav) return;
    
    function openMobileNav() {
        mobileNav.classList.add('active');
        mobileNavOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    
    function closeMobileNav() {
        mobileNav.classList.remove('active');
        mobileNavOverlay.classList.remove('active');
        document.body.style.overflow = '';
    }
    
    menuToggle.addEventListener('click', openMobileNav);
    
    if (mobileNavClose) {
        mobileNavClose.addEventListener('click', closeMobileNav);
    }
    
    if (mobileNavOverlay) {
        mobileNavOverlay.addEventListener('click', closeMobileNav);
    }
    
    // Mobile submenu toggles
    mobileSubmenuToggles.forEach(toggle => {
        toggle.addEventListener('click', function() {
            const submenu = this.nextElementSibling;
            if (submenu && submenu.classList.contains('mobile-submenu')) {
                this.classList.toggle('active');
                submenu.classList.toggle('active');
            }
        });
    });
    
    // Close on escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeMobileNav();
        }
    });
}

/**
 * Search Overlay
 */
function initSearch() {
    const searchToggle = document.querySelector('.search-toggle');
    const searchOverlay = document.querySelector('.search-overlay');
    const searchClose = document.querySelector('.search-close');
    const searchInput = document.querySelector('.search-input');
    
    if (!searchToggle || !searchOverlay) return;
    
    searchToggle.addEventListener('click', () => {
        searchOverlay.classList.add('active');
        if (searchInput) {
            setTimeout(() => searchInput.focus(), 100);
        }
    });
    
    if (searchClose) {
        searchClose.addEventListener('click', () => {
            searchOverlay.classList.remove('active');
        });
    }
    
    // Close on escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && searchOverlay.classList.contains('active')) {
            searchOverlay.classList.remove('active');
        }
    });
}

/**
 * Dropdowns
 */
function initDropdowns() {
    const dropdowns = document.querySelectorAll('.nav-dropdown, .user-dropdown');
    
    dropdowns.forEach(dropdown => {
        const link = dropdown.querySelector('.nav-link, .header-action-btn');
        const menu = dropdown.querySelector('.dropdown-menu');
        
        if (!menu) return;
        
        // Keyboard navigation
        if (link) {
            link.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    menu.style.opacity = menu.style.opacity === '1' ? '0' : '1';
                    menu.style.visibility = menu.style.visibility === 'visible' ? 'hidden' : 'visible';
                }
            });
        }
    });
}

/**
 * Quick View Modal
 */
function initQuickView() {
    const quickViewBtns = document.querySelectorAll('.quick-view-btn');
    const modal = document.getElementById('quickViewModal');
    
    if (!modal) return;
    
    quickViewBtns.forEach(btn => {
        btn.addEventListener('click', async function(e) {
            e.preventDefault();
            const productId = this.dataset.productId;
            
            if (!productId) return;
            
            try {
                // Fetch product data
                const response = await fetch(`product.php?id=${productId}&ajax=1`);
                const data = await response.json();
                
                if (data.success) {
                    updateQuickViewModal(data.product);
                    openModal(modal);
                }
            } catch (error) {
                console.error('Error loading product:', error);
            }
        });
    });
}

function updateQuickViewModal(product) {
    const content = document.querySelector('.quick-view-content');
    if (!content) return;
    
    content.innerHTML = `
        <div class="quick-view-image">
            <img src="${product.image || 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500'}" 
                 alt="${product.name}">
        </div>
        <div class="quick-view-details">
            <span class="quick-view-category">${product.category_name || 'Product'}</span>
            <h2 class="quick-view-name">${product.name}</h2>
            <div class="quick-view-price">
                ${product.sale_price ? 
                    `<span class="price-current">$${parseFloat(product.sale_price).toFixed(2)}</span>
                     <span class="price-original">$${parseFloat(product.price).toFixed(2)}</span>` :
                    `$${parseFloat(product.price).toFixed(2)}`
                }
            </div>
            <p class="quick-view-description">${product.description || 'No description available.'}</p>
            <form class="quick-view-form" action="cart.php" method="POST">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="${product.id}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i data-lucide="shopping-bag"></i>
                    Add to Cart
                </button>
                <a href="product.php?id=${product.id}" class="btn btn-outline btn-lg">View Details</a>
            </form>
        </div>
    `;
    
    // Re-initialize Lucide icons
    lucide.createIcons();
}

/**
 * Modal Functions
 */
function initModals() {
    const modals = document.querySelectorAll('.modal');
    
    modals.forEach(modal => {
        const overlay = modal.querySelector('.modal-overlay');
        const closeBtn = modal.querySelector('.modal-close');
        
        if (overlay) {
            overlay.addEventListener('click', () => closeModal(modal));
        }
        
        if (closeBtn) {
            closeBtn.addEventListener('click', () => closeModal(modal));
        }
    });
}

function openModal(modal) {
    if (!modal) return;
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
    
    // Focus trap
    const focusableElements = modal.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
    if (focusableElements.length > 0) {
        focusableElements[0].focus();
    }
}

function closeModal(modal) {
    if (!modal) return;
    modal.classList.remove('active');
    document.body.style.overflow = '';
}

/**
 * Flash Messages
 */
function initFlashMessages() {
    const flashMessages = document.querySelectorAll('.flash-message');
    
    flashMessages.forEach(flash => {
        const closeBtn = flash.querySelector('.flash-close');
        const autoDismiss = flash.dataset.autoDismiss;
        
        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                flash.remove();
            });
        }
        
        if (autoDismiss) {
            setTimeout(() => {
                flash.style.animation = 'slideUp 0.3s ease forwards';
                setTimeout(() => flash.remove(), 300);
            }, parseInt(autoDismiss));
        }
    });
}

/**
 * Quantity Buttons
 */
function initQuantityButtons() {
    const quantityContainers = document.querySelectorAll('.cart-item-quantity, .quantity-selector');
    
    quantityContainers.forEach(container => {
        const minusBtn = container.querySelector('.quantity-btn.minus');
        const plusBtn = container.querySelector('.quantity-btn.plus');
        const input = container.querySelector('.quantity-input');
        
        if (!input) return;
        
        if (minusBtn) {
            minusBtn.addEventListener('click', () => {
                const currentValue = parseInt(input.value) || 1;
                const minValue = parseInt(input.min) || 1;
                if (currentValue > minValue) {
                    input.value = currentValue - 1;
                    input.dispatchEvent(new Event('change'));
                }
            });
        }
        
        if (plusBtn) {
            plusBtn.addEventListener('click', () => {
                const currentValue = parseInt(input.value) || 1;
                const maxValue = parseInt(input.max) || 999;
                if (currentValue < maxValue) {
                    input.value = currentValue + 1;
                    input.dispatchEvent(new Event('change'));
                }
            });
        }
    });
}

/**
 * Smooth Scroll
 */
function initSmoothScroll() {
    const links = document.querySelectorAll('a[href^="#"]');
    
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href === '#') return;
            
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

/**
 * Product Actions (Add to Cart, Wishlist, etc.)
 */
function initProductActions() {
    // Add to cart buttons
    const addToCartBtns = document.querySelectorAll('.add-to-cart-btn, .add-to-cart-form');
    
    addToCartBtns.forEach(btn => {
        btn.addEventListener('submit', async function(e) {
            if (this.tagName === 'FORM') {
                // Let form submit normally
                return;
            }
            
            e.preventDefault();
            const productId = this.dataset.productId;
            
            if (!productId) return;
            
            try {
                const formData = new FormData();
                formData.append('action', 'add');
                formData.append('product_id', productId);
                formData.append('quantity', 1);
                
                const response = await fetch('cart.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    updateCartCount(result.cartCount);
                    showNotification('Product added to cart!', 'success');
                } else {
                    showNotification(result.message || 'Error adding to cart', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Error adding to cart', 'error');
            }
        });
    });
}

/**
 * Update Cart Count
 */
function updateCartCount(count) {
    const cartCountElements = document.querySelectorAll('.cart-count');
    cartCountElements.forEach(el => {
        if (count > 0) {
            el.textContent = count;
            el.style.display = 'flex';
        } else {
            el.style.display = 'none';
        }
    });
}

/**
 * Show Notification
 */
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `flash-message flash-${type}`;
    notification.innerHTML = `
        <div class="container">
            <div class="flash-content">
                <i data-lucide="${type === 'success' ? 'check-circle' : type === 'error' ? 'alert-circle' : 'info'}"></i>
                <span>${message}</span>
                <button class="flash-close" aria-label="Close">
                    <i data-lucide="x"></i>
                </button>
            </div>
        </div>
    `;
    
    document.body.appendChild(notification);
    lucide.createIcons();
    
    // Auto dismiss after 5 seconds
    setTimeout(() => {
        notification.style.animation = 'slideUp 0.3s ease forwards';
        setTimeout(() => notification.remove(), 300);
    }, 5000);
    
    // Close button
    notification.querySelector('.flash-close').addEventListener('click', () => {
        notification.remove();
    });
}

/**
 * Form Validation
 */
function validateForm(form) {
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            isValid = false;
            field.classList.add('error');
            
            // Show error message
            let errorMsg = field.nextElementSibling;
            if (!errorMsg || !errorMsg.classList.contains('form-error')) {
                errorMsg = document.createElement('span');
                errorMsg.className = 'form-error';
                errorMsg.textContent = 'This field is required';
                field.parentNode.appendChild(errorMsg);
            }
        } else {
            field.classList.remove('error');
            const errorMsg = field.nextElementSibling;
            if (errorMsg && errorMsg.classList.contains('form-error')) {
                errorMsg.remove();
            }
        }
    });
    
    return isValid;
}

/**
 * Image Preview for Admin
 */
function previewImage(input, previewContainer) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            let preview = previewContainer.querySelector('img');
            if (!preview) {
                preview = document.createElement('img');
                previewContainer.appendChild(preview);
            }
            preview.src = e.target.result;
            previewContainer.classList.add('has-preview');
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}

/**
 * Debounce Helper
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Throttle Helper
 */
function throttle(func, limit) {
    let inThrottle;
    return function(...args) {
        if (!inThrottle) {
            func.apply(this, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

// Expose functions globally
window.openModal = openModal;
window.closeModal = closeModal;
window.showNotification = showNotification;
window.updateCartCount = updateCartCount;
window.previewImage = previewImage;