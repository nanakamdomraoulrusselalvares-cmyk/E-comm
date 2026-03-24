<?php
// includes/header.php
require_once 'functions.php';
 $currentUser = getCurrentUser();
 $cartCount = getCartCount();
 $categories = getCategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= SITE_TAGLINE ?>">
    <title><?= isset($pageTitle) ? $pageTitle . ' - ' : '' ?><?= SITE_NAME ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Announcement Bar -->
    <div class="announcement-bar">
        <p>Free shipping on orders over $100 | Use code WELCOME15 for 15% off</p>
    </div>
    
    <!-- Header -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <!-- Mobile Menu Toggle -->
                <button class="mobile-menu-toggle" aria-label="Toggle menu">
                    <i data-lucide="menu"></i>
                </button>
                
                <!-- Logo -->
                <a href="index.php" class="logo">
                    <span class="logo-text">LUXE</span>
                    <span class="logo-accent">.</span>
                </a>
                
                <!-- Navigation -->
                <nav class="main-nav">
                    <ul class="nav-list">
                        <li><a href="index.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">Home</a></li>
                        <li class="nav-dropdown">
                            <a href="products.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : '' ?>">
                                Shop
                                <i data-lucide="chevron-down" class="dropdown-icon"></i>
                            </a>
                            <div class="dropdown-menu">
                                <?php foreach ($categories as $cat): ?>
                                <a href="products.php?category=<?= $cat['slug'] ?>" class="dropdown-link">
                                    <?= htmlspecialchars($cat['name']) ?>
                                </a>
                                <?php endforeach; ?>
                            </div>
                        </li>
                        <li><a href="products.php?featured=1" class="nav-link">Featured</a></li>
                        <li><a href="products.php?sale=1" class="nav-link">Sale</a></li>
                    </ul>
                </nav>
                
                <!-- Header Actions -->
                <div class="header-actions">
                    <!-- Search -->
                    <button class="header-action-btn search-toggle" aria-label="Search">
                        <i data-lucide="search"></i>
                    </button>
                    
                    <!-- User -->
                    <?php if (isLoggedIn()): ?>
                    <div class="user-dropdown">
                        <button class="header-action-btn" aria-label="User menu">
                            <i data-lucide="user"></i>
                        </button>
                        <div class="dropdown-menu user-menu">
                            <span class="dropdown-greeting">Hi, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                            <a href="profile.php" class="dropdown-link">
                                <i data-lucide="user-circle"></i> My Profile
                            </a>
                            <a href="orders.php" class="dropdown-link">
                                <i data-lucide="package"></i> My Orders
                            </a>
                            <?php if (isAdmin()): ?>
                            <a href="admin/dashboard.php" class="dropdown-link admin-link">
                                <i data-lucide="settings"></i> Admin Panel
                            </a>
                            <?php endif; ?>
                            <a href="logout.php" class="dropdown-link logout-link">
                                <i data-lucide="log-out"></i> Logout
                            </a>
                        </div>
                    </div>
                    <?php else: ?>
                    <a href="login.php" class="header-action-btn" aria-label="Login">
                        <i data-lucide="user"></i>
                    </a>
                    <?php endif; ?>
                    
                    <!-- Cart -->
                    <a href="cart.php" class="header-action-btn cart-btn" aria-label="Cart">
                        <i data-lucide="shopping-bag"></i>
                        <?php if ($cartCount > 0): ?>
                        <span class="cart-count"><?= $cartCount ?></span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Search Overlay -->
        <div class="search-overlay">
            <div class="container">
                <form action="products.php" method="GET" class="search-form">
                    <input type="text" name="search" placeholder="Search products..." class="search-input" autocomplete="off">
                    <button type="submit" class="search-submit">
                        <i data-lucide="search"></i>
                    </button>
                    <button type="button" class="search-close">
                        <i data-lucide="x"></i>
                    </button>
                </form>
            </div>
        </div>
    </header>
    
    <!-- Mobile Navigation -->
    <div class="mobile-nav-overlay"></div>
    <nav class="mobile-nav">
        <div class="mobile-nav-header">
            <span class="logo">LUXE<span class="logo-accent">.</span></span>
            <button class="mobile-nav-close">
                <i data-lucide="x"></i>
            </button>
        </div>
        <ul class="mobile-nav-list">
            <li><a href="index.php">Home</a></li>
            <li><a href="products.php">Shop All</a></li>
            <li class="mobile-submenu-toggle">
                <span>Categories</span>
                <i data-lucide="chevron-down"></i>
            </li>
            <ul class="mobile-submenu">
                <?php foreach ($categories as $cat): ?>
                <li><a href="products.php?category=<?= $cat['slug'] ?>"><?= htmlspecialchars($cat['name']) ?></a></li>
                <?php endforeach; ?>
            </ul>
            <li><a href="products.php?featured=1">Featured</a></li>
            <li><a href="products.php?sale=1">Sale</a></li>
        </ul>
        <div class="mobile-nav-footer">
            <?php if (isLoggedIn()): ?>
            <a href="profile.php" class="btn btn-outline btn-block">My Account</a>
            <a href="logout.php" class="btn btn-ghost btn-block">Logout</a>
            <?php else: ?>
            <a href="login.php" class="btn btn-primary btn-block">Login</a>
            <a href="register.php" class="btn btn-outline btn-block">Register</a>
            <?php endif; ?>
        </div>
    </nav>
    
    <main class="main-content"></main>