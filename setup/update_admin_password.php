<?php
// setup/update_admin_password.php
// One-time script to update admin password with proper hash
// Run this file once after database setup, then delete it

require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// Default admin credentials
$username = 'admin';
$password = 'admin123';
$hashed_password = hash_password($password);

// Update the password
$sql = "UPDATE users SET password = ? WHERE username = ? AND role = 'admin'";
$stmt = executeQuery($conn, $sql, "ss", [$hashed_password, $username]);

if ($stmt) {
    echo "✅ Admin password updated successfully!<br>";
    echo "Username: admin<br>";
    echo "Password: admin123<br>";
    echo "<br><strong style='color: red;'>IMPORTANT: Delete this file (update_admin_password.php) for security!</strong>";
} else {
    echo "❌ Error updating password";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>