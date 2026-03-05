<?php
// admin/index.php
// Admin Dashboard - Main Overview

require_once '../includes/config.php';
require_once '../includes/db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch key metrics
$sql_products = "SELECT COUNT(*) as total_products FROM products";
$result_products = mysqli_query($conn, $sql_products);
$total_products = mysqli_fetch_assoc($result_products)['total_products'];

$sql_orders = "SELECT COUNT(*) as total_orders FROM orders";
$result_orders = mysqli_query($conn, $sql_orders);
$total_orders = mysqli_fetch_assoc($result_orders)['total_orders'];

$sql_low_stock = "SELECT COUNT(*) as low_stock FROM products WHERE stock < 5";
$result_low_stock = mysqli_query($conn, $sql_low_stock);
$low_stock_count = mysqli_fetch_assoc($result_low_stock)['low_stock'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="index.php" class="active">Dashboard</a></li>
            <li><a href="products.php">Manage Products</a></li>
            <li><a href="orders.php">View Orders</a></li>
            <li><a href="inventory.php">Inventory Stock</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1>Welcome, <?php echo $_SESSION['admin_username']; ?>!</h1>
        
        <div class="dashboard-cards">
            <div class="card">
                <h3>Total Products</h3>
                <p><?php echo $total_products; ?></p>
            </div>
            <div class="card">
                <h3>Total Orders</h3>
                <p><?php echo $total_orders; ?></p>
            </div>
            <div class="card warning">
                <h3>Low Stock Items (< 5)</h3>
                <p><?php echo $low_stock_count; ?></p>
            </div>
        </div>

        <div class="recent-activity">
            <h3>Quick Actions</h3>
            <a href="add_product.php" class="btn">Add New Product</a>
        </div>
    </div>
</body>
</html>
