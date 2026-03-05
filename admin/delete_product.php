<?php
// admin/delete_product.php
// Delete Code for Products

require_once '../includes/config.php';
require_once '../includes/db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM products WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        header("Location: products.php");
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}
?>
