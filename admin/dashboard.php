<?php
require_once '../includes/auth.php';
requireAdmin();

 $totalProducts = db()->query("SELECT COUNT(*) FROM products")->fetchColumn();
 $totalOrders = db()->query("SELECT COUNT(*) FROM orders")->fetchColumn();
 $totalRevenue = db()->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders")->fetchColumn();

 $pageTitle = 'Admin Dashboard';
include '../includes/header.php';
?>

<div class="admin-layout">
    <div class="admin-sidebar">
        <h2 style="color: var(--accent);">Admin</h2>
        <nav style="margin-top: 2rem; display: flex; flex-direction: column; gap: 0.5rem;">
            <a href="dashboard.php" class="btn btn-primary btn-block">Dashboard</a>
            <a href="products.php" class="btn btn-outline btn-block">Products</a>
            <a href="orders.php" class="btn btn-outline btn-block">Orders</a>
            <a href="../index.php" class="btn btn-ghost btn-block" style="margin-top: auto;">Back to Site</a>
        </nav>
    </div>
    
    <div class="admin-content">
        <h1 style="margin-bottom: 2rem;">Dashboard</h1>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon products"><i data-lucide="package"></i></div>
                <div class="stat-value"><?= $totalProducts ?></div>
                <div class="stat-label">Total Products</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orders"><i data-lucide="shopping-cart"></i></div>
                <div class="stat-value"><?= $totalOrders ?></div>
                <div class="stat-label">Total Orders</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon revenue"><i data-lucide="dollar-sign"></i></div>
                <div class="stat-value">$<?= number_format($totalRevenue, 2) ?></div>
                <div class="stat-label">Revenue</div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>