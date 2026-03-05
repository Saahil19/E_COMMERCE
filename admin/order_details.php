<?php
// admin/order_details.php
// View Specific Order Details

require_once '../includes/config.php';
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit();
}

$order_id = (int)$_GET['id'];

// Get Order Info
$order_sql = "SELECT * FROM orders WHERE id = ?";
$stmt = mysqli_prepare($conn, $order_sql);
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$order_result = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($order_result);
mysqli_stmt_close($stmt);

if (!$order) {
    die("Order not found!");
}

// Get Order Items
$items_sql = "SELECT oi.*, p.name, p.image 
              FROM order_items oi 
              LEFT JOIN products p ON oi.product_id = p.id 
              WHERE oi.order_id = ?";
$stmt_items = mysqli_prepare($conn, $items_sql);
mysqli_stmt_bind_param($stmt_items, "i", $order_id);
mysqli_stmt_execute($stmt_items);
$items_result = mysqli_stmt_get_result($stmt_items);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details #<?php echo $order['id']; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .order-details {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .detail-row {
            display: grid;
            grid-template-columns: 200px 1fr;
            margin: 10px 0;
            padding: 10px 0;
            border-bottom: 1px solid #ecf0f1;
        }
        .detail-label {
            font-weight: bold;
            color: #34495e;
        }
        .detail-value {
            color: #555;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .items-table th, .items-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .items-table th {
            background-color: #34495e;
            color: white;
        }
        .items-table tr:hover {
            background-color: #f5f5f5;
        }
        .back-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .back-btn:hover {
            background-color: #2980b9;
        }
        .total-amount {
            font-size: 20px;
            font-weight: bold;
            color: #27ae60;
            text-align: right;
            padding: 20px;
            background: #e8f5e9;
            border-radius: 4px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="products.php">Manage Products</a></li>
            <li><a href="orders.php" class="active">View Orders</a></li>
            <li><a href="inventory.php">Inventory Stock</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <a href="orders.php" class="back-btn">← Back to Orders</a>
        
        <h1>Order #<?php echo $order['id']; ?> Details</h1>

        <div class="order-details">
            <h2>Customer Information</h2>
            
            <div class="detail-row">
                <div class="detail-label">Customer Name:</div>
                <div class="detail-value"><?php echo htmlspecialchars($order['customer_name']); ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Email:</div>
                <div class="detail-value"><?php echo htmlspecialchars($order['customer_email']); ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Phone:</div>
                <div class="detail-value"><?php echo htmlspecialchars($order['customer_phone'] ?? 'N/A'); ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Shipping Address:</div>
                <div class="detail-value"><?php echo htmlspecialchars($order['customer_address']); ?></div>
            </div>
        </div>

        <div class="order-details">
            <h2>Order Information</h2>
            
            <div class="detail-row">
                <div class="detail-label">Order ID:</div>
                <div class="detail-value">#<?php echo $order['id']; ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Order Date:</div>
                <div class="detail-value"><?php echo date('d-M-Y H:i:s', strtotime($order['created_at'] ?? $order['order_date'])); ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Payment Method:</div>
                <div class="detail-value"><?php echo strtoupper($order['payment_method']); ?></div>
            </div>
        </div>

        <div class="order-details">
            <h2>Order Items</h2>
            
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($item = mysqli_fetch_assoc($items_result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name'] ?? 'Unknown Product'); ?></td>
                        <td>₹<?php echo number_format($item['price'], 2); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            
            <div class="total-amount">
                Total Amount: ₹<?php echo number_format($order['total_amount'], 2); ?>
            </div>
        </div>
    </div>
</body>
</html>
