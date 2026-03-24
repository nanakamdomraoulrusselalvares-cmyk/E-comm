<?php
// admin/users.php - User Management
require_once '../includes/auth.php';
requireAdmin();

// Handle Admin Status Toggle
if (isset($_GET['toggle_admin'])) {
    $userId = (int)$_GET['toggle_admin'];
    
    // Prevent admin from removing their own admin status
    if ($userId == $_SESSION['user_id']) {
        setFlash('error', 'You cannot change your own admin status.');
    } else {
        // Fetch current status
        $stmt = db()->prepare("SELECT is_admin FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
        
        if ($user) {
            $newStatus = $user['is_admin'] ? 0 : 1;
            $update = db()->prepare("UPDATE users SET is_admin = ? WHERE id = ?");
            $update->execute([$newStatus, $userId]);
            setFlash('success', 'User role updated successfully.');
        }
    }
    header('Location: users.php');
    exit;
}

// Fetch all users
 $users = db()->query("SELECT id, name, email, is_admin, created_at FROM users ORDER BY created_at DESC")->fetchAll();

 $pageTitle = 'Manage Users';
include '../includes/header.php';
?>

<div class="admin-layout">
    <!-- Sidebar -->
    <div class="admin-sidebar">
        <h2 style="color: var(--accent);">Admin</h2>
        <nav style="margin-top: 2rem; display: flex; flex-direction: column; gap: 0.5rem;">
            <a href="dashboard.php" class="btn btn-outline btn-block">Dashboard</a>
            <a href="products.php" class="btn btn-outline btn-block">Products</a>
            <a href="orders.php" class="btn btn-outline btn-block">Orders</a>
            <a href="users.php" class="btn btn-primary btn-block">Users</a>
            <a href="../index.php" class="btn btn-ghost btn-block" style="margin-top: auto;">Back to Site</a>
        </nav>
    </div>
    
    <!-- Main Content -->
    <div class="admin-content">
        <h1 style="margin-bottom: 2rem;">Manage Users</h1>
        
        <!-- Users Table -->
        <div class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td>
                            <div class="table-product">
                                <!-- Displaying Name with Icon -->
                                <span style="font-weight: 500;"><?= htmlspecialchars($user['name']) ?></span>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td>
                            <?php if ($user['is_admin']): ?>
                                <span style="color: var(--accent); font-weight: 600;">Admin</span>
                            <?php else: ?>
                                <span style="color: var(--text-secondary);">Customer</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?= date('M j, Y', strtotime($user['created_at'])) ?>
                        </td>
                        <td>
                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                <?php if ($user['is_admin']): ?>
                                    <a href="users.php?toggle_admin=<?= $user['id'] ?>" 
                                       class="btn btn-sm btn-outline"
                                       onclick="return confirm('Remove admin privileges?')">
                                        Remove Admin
                                    </a>
                                <?php else: ?>
                                    <a href="users.php?toggle_admin=<?= $user['id'] ?>" 
                                       class="btn btn-sm btn-primary">
                                        Make Admin
                                    </a>
                                <?php endif; ?>
                            <?php else: ?>
                                <span style="color: var(--text-muted); font-size: 0.85rem;">Current User</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>