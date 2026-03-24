<?php
// profile.php - User Profile Page
require_once 'includes/auth.php';
requireLogin();

 $user = getCurrentUser();
 $success = '';
 $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $city = sanitize($_POST['city']);
    
    // Update user
    $stmt = db()->prepare("UPDATE users SET name = ?, phone = ?, address = ?, city = ? WHERE id = ?");
    if ($stmt->execute([$name, $phone, $address, $city, $_SESSION['user_id']])) {
        $_SESSION['user_name'] = $name;
        $success = 'Profile updated successfully!';
        $user = getCurrentUser(); // Refresh data
    } else {
        $error = 'Failed to update profile.';
    }
}

 $pageTitle = 'My Profile';
include 'includes/header.php';
?>

<div class="profile-page">
    <div class="container">
        <div class="profile-grid">
            <!-- Sidebar -->
            <div class="profile-sidebar" data-aos="fade-right">
                <div class="profile-avatar">
                    <?= strtoupper(substr($user['name'], 0, 1)) ?>
                </div>
                <h2 class="profile-name"><?= htmlspecialchars($user['name']) ?></h2>
                <p class="profile-email"><?= htmlspecialchars($user['email']) ?></p>
                
                <ul class="profile-nav">
                    <li class="profile-nav-item">
                        <a href="profile.php" class="profile-nav-link active">
                            <i data-lucide="user"></i> My Profile
                        </a>
                    </li>
                    <li class="profile-nav-item">
                        <a href="orders.php" class="profile-nav-link">
                            <i data-lucide="package"></i> My Orders
                        </a>
                    </li>
                    <li class="profile-nav-item">
                        <a href="logout.php" class="profile-nav-link">
                            <i data-lucide="log-out"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Main Content -->
            <div class="profile-content" data-aos="fade-left">
                <h2 class="profile-section-title">Profile Information</h2>
                
                <?php if ($success): ?>
                <div class="flash-message flash-success" style="position: static; animation: none; margin-bottom: 1rem;">
                    <div class="flash-content">
                        <i data-lucide="check-circle"></i>
                        <span><?= $success ?></span>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                <div class="flash-message flash-error" style="position: static; animation: none; margin-bottom: 1rem;">
                    <div class="flash-content">
                        <i data-lucide="alert-circle"></i>
                        <span><?= $error ?></span>
                    </div>
                </div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-input" 
                                   value="<?= htmlspecialchars($user['name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-input" 
                                   value="<?= htmlspecialchars($user['email']) ?>" disabled>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" name="phone" class="form-input" 
                               value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-input" 
                               value="<?= htmlspecialchars($user['address'] ?? '') ?>">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-input" 
                                   value="<?= htmlspecialchars($user['city'] ?? '') ?>">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg">
                        Save Changes
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>