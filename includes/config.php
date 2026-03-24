<?php
// includes/config.php
// Site Configuration

define('SITE_NAME', 'LUXE Store');
define('SITE_TAGLINE', 'Premium Shopping Experience');
define('SITE_URL', 'http://localhost/ecommerce');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'ecommerce_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Security
define('HASH_KEY', 'your-secret-key-change-in-production');

// Currency
define('CURRENCY_SYMBOL', '$');
define('CURRENCY_CODE', 'USD');

// Error Reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Session Configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);

// Time Zone
date_default_timezone_set('UTC');

// Start Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>