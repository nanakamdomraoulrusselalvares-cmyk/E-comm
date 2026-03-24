<?php
// register.php - User Registration
require_once 'includes/auth.php';

if (isLoggedIn()) {
    redirect('index.php');
}

 $pageTitle = 'Create Account';
 $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        $result = registerUser($name, $email, $password);
        
        if ($result['success']) {
            // Auto login after registration
            loginUser($email, $password);
            redirect('index.php');
        } else {
            $error = $result['message'];
        }
    }
}

include 'includes/header.php';
?>

<div class="auth-page">
    <div class="auth-container" data-aos="fade-up">
        <div class="auth-card">
            <div class="auth-header">
                <a href="index.php" class="logo">LUXE<span class="logo-accent">.</span></a>
                <h1 class="auth-title">Create Account</h1>
                <p class="auth-subtitle">Join us and start shopping today</p>
            </div>
            
            <?php if ($error): ?>
            <div class="flash-message flash-error" style="position: static; transform: none; animation: none; margin-bottom: 1rem;">
                <div class="flash-content">
                    <i data-lucide="alert-circle"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            </div>
            <?php endif; ?>
            
            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" id="name" name="name" class="form-input" 
                           placeholder="Enter your full name" required
                           value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                </div>
                
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" id="email" name="email" class="form-input" 
                           placeholder="Enter your email" required
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-input" 
                           placeholder="Create a password (min. 8 characters)" required minlength="8">
                </div>
                
                <div class="form-group">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" 
                           class="form-input" placeholder="Confirm your password" required>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block btn-lg">
                    Create Account
                </button>
            </form>
            
            <div class="auth-footer" style="margin-top: 1.5rem;">
                Already have an account? <a href="login.php">Sign in</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>