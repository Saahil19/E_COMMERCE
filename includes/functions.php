<?php
// includes/functions.php
// Utility Functions

// Sanitize input
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Validate email
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Validate image upload
function validate_image($file) {
    $errors = [];
    
    // Check if file was uploaded
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        $errors[] = "No file uploaded";
        return $errors;
    }
    
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "Upload error occurred";
        return $errors;
    }
    
    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        $errors[] = "File size exceeds maximum allowed size (5MB)";
    }
    
    // Check file extension
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($file_extension, ALLOWED_EXTENSIONS)) {
        $errors[] = "Invalid file type. Allowed: " . implode(', ', ALLOWED_EXTENSIONS);
    }
    
    // Check if it's actually an image
    $check = getimagesize($file['tmp_name']);
    if ($check === false) {
        $errors[] = "File is not a valid image";
    }
    
    return $errors;
}

// Upload image with unique name
function upload_image($file) {
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $unique_name = uniqid('product_', true) . '.' . $file_extension;
    $target_file = UPLOAD_DIR . $unique_name;
    
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return $unique_name;
    }
    return false;
}

// Delete image file
function delete_image($filename) {
    $file_path = UPLOAD_DIR . $filename;
    if (file_exists($file_path)) {
        return unlink($file_path);
    }
    return false;
}

// Generate CSRF token
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verify CSRF token
function verify_csrf_token($token) {
    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        return false;
    }
    return true;
}

// Format currency
function format_currency($amount) {
    return '₹' . number_format($amount, 2);
}

// Format date
function format_date($date) {
    return date('d M Y, h:i A', strtotime($date));
}

// Check if user is logged in
function is_admin_logged_in() {
    return isset($_SESSION['admin_id']);
}

// Redirect with message
function redirect_with_message($url, $message, $type = 'success') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
    header("Location: $url");
    exit();
}

// Display flash message
function display_message() {
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        $type = $_SESSION['message_type'] ?? 'info';
        echo "<div class='alert alert-$type'>$message</div>";
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
    }
}

// Pagination helper
function get_pagination_data($total_items, $items_per_page, $current_page = 1) {
    $total_pages = ceil($total_items / $items_per_page);
    $current_page = max(1, min($current_page, $total_pages));
    $offset = ($current_page - 1) * $items_per_page;
    
    return [
        'total_pages' => $total_pages,
        'current_page' => $current_page,
        'offset' => $offset,
        'items_per_page' => $items_per_page
    ];
}

// Password hashing (PHP 5.5+)
function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Password verification
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}
?>