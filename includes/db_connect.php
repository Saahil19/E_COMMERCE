<?php
// includes/db_connect.php
// Secure Database Connection Configuration

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ecommerce_db";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to prevent SQL injection
mysqli_set_charset($conn, "utf8mb4");

// Helper function for prepared statements
function executeQuery($conn, $sql, $types = "", $params = []) {
    $stmt = mysqli_prepare($conn, $sql);
    
    if ($stmt === false) {
        return false;
    }
    
    if (!empty($types) && !empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    
    mysqli_stmt_execute($stmt);
    return $stmt;
}

// Helper function to fetch results
function fetchResults($stmt) {
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Helper function to fetch single row
function fetchSingle($stmt) {
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}
?>