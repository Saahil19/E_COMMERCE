<?php
// admin/orders.php
// Admin Orders Management Page

require_once '../includes/config.php';
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// DEBUG: Show session info (REMOVE after debugging)
echo "<div style='background:#fff3cd;padding:10px;margin:10px;border:1px solid #ffc107;'>";
echo "<strong>DEBUG INFO:</strong><br>";
echo "Session ID: " . session_id() . "<br>";
echo "Admin ID isset: " . (isset($_SESSION['admin_id']) ? 'YES - Value: ' . $_SESSION['admin_id'] : 'NO - Session empty') . "<br>";
echo "Session Status: " . session_status() . " (1=disabled, 2=active)<br>";
echo "</div>";

if (!isset($_SESSION['admin_id'])) {
    echo "<div style='background:#f8d7da;padding:10px;'>Redirecting to login because admin_id not found!</div>";
    // Check if user is accessing from dashboard - might be a different session issue
    header("Location: login.php");
    exit();
}

// Fetch all orders
$sql = "SELECT o.*, 
               GROUP_CONCAT(oi.product_id) as product_ids,
               GROUP_CONCAT(p.name) as product_names,
               GROUP_CONCAT(oi.quantity) as quantities
        FROM orders o
        LEFT JOIN order_items oi ON o.id = oi.order_id
        LEFT JOIN products p ON oi.product_id = p.id
        GROUP BY o.id
        ORDER BY o.created_at DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error fetching orders: " . mysqli_error($conn));
}

$orders = [];
while ($row = mysqli_fetch_assoc($result)) {
    $orders[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Orders - Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th, table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        table th {
            background-color: #34495e;
            color: white;
        }
        table tr:hover {
            background-color: #f5f5f5;
        }
        .status-paid {
            color: #27ae60;
            font-weight: bold;
        }
        .status-pending {
            color: #f39c12;
            font-weight: bold;
        }
        .action-btn {
            padding: 6px 12px;
            margin: 2px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 12px;
        }
        .view-btn {
            background-color: #3498db;
            color: white;
        }
        .delete-btn {
            background-color: #e74c3c;
            color: white;
        }
        .no-orders {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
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
        <h1>Orders Management</h1>

        <?php if (empty($orders)): ?>
            <div class="no-orders">
                <h3>No orders yet</h3>
                <p>No customer orders have been placed.</p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Products</th>
                        <th>Total Amount</th>
                        <th>Payment Method</th>
                        <th>Order Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?php echo $order['id']; ?></td>
                        <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                        <td><?php echo htmlspecialchars($order['customer_email']); ?></td>
                        <td><?php echo htmlspecialchars($order['customer_phone'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($order['product_names'] ?? 'N/A'); ?></td>
                        <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                        <td><?php echo strtoupper($order['payment_method']); ?></td>
                        <td><?php echo date('d-M-Y H:i', strtotime($order['created_at'])); ?></td>
                        <td>
                            <a href="order_details.php?id=<?php echo $order['id']; ?>" class="action-btn view-btn">View</a>
                            <a href="javascript:void(0);" onclick="deleteOrder(<?php echo $order['id']; ?>)" class="action-btn delete-btn">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <script>
        function deleteOrder(orderId) {
            if (confirm('Are you sure you want to delete this order?')) {
                window.location.href = 'delete_order.php?id=' + orderId;
            }
        }
    </script>
</body>
</html>