<?php
// admin/inventory.php
// Inventory Management Page

require_once '../includes/config.php';
require_once '../includes/db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Handle stock update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_POST['product_id'];
    $new_stock = $_POST['new_stock'];

    $update_sql = "UPDATE products SET stock = '$new_stock' WHERE id = '$product_id'";
    if (mysqli_query($conn, $update_sql)) {
        $msg = "Stock updated successfully!";
    } else {
        $msg = "Error updating stock: " . mysqli_error($conn);
    }
}

// Fetch products
$sql = "SELECT id, name, stock FROM products ORDER BY stock ASC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Inventory</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="products.php">Manage Products</a></li>
            <li><a href="orders.php">View Orders</a></li>
            <li><a href="inventory.php" class="active">Inventory Stock</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1>Inventory Management</h1>
        <?php if (isset($msg)) echo "<p class='success'>$msg</p>"; ?>
        
        <table class="data-table">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Current Stock</th>
                    <th>Status</th>
                    <th>Update Stock</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr class="<?php echo ($row['stock'] < 5) ? 'low-stock' : ''; ?>">
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['stock']; ?></td>
                    <td>
                        <?php 
                        if ($row['stock'] == 0) echo "<span class='out-of-stock'>Out of Stock</span>";
                        elseif ($row['stock'] < 5) echo "<span class='warning'>Low Stock</span>";
                        else echo "<span class='in-stock'>In Stock</span>";
                        ?>
                    </td>
                    <td>
                        <form action="" method="POST" style="display:inline-flex;">
                            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                            <input type="number" name="new_stock" value="<?php echo $row['stock']; ?>" min="0" style="width: 80px;">
                            <button type="submit" class="btn btn-small">Update</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
