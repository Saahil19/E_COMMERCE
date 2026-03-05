<?php
// includes/config.php
// Application Configuration

// Site Settings
define('SITE_NAME', 'Smart E-Commerce Shop');
define('SITE_URL', 'http://localhost/DBMS_PROJECT');

// Upload Settings
define('UPLOAD_DIR', '../public/images/');
define('MAX_FILE_SIZE', 5242880);
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Pagination
define('PRODUCTS_PER_PAGE', 12);
define('ORDERS_PER_PAGE', 20);

// Stock Alert Threshold
define('LOW_STOCK_THRESHOLD', 5);

// Session Settings (Only if session NOT started)
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', 0);
    session_start();
}

// Start session AFTER settings
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Asia/Kolkata');
?>
