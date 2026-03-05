<?php
// customer/order.php
// Place Order Page

include '../includes/db_connect.php';

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];
    $sql = "SELECT * FROM products WHERE id = $product_id";
    $result = mysqli_query($conn, $sql);
    $product = mysqli_fetch_assoc($result);
} else {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $quantity = (int)$_POST['quantity'];
    $total_amount = $product['price'] * $quantity;

    // Check Stock
    if ($quantity > $product['stock']) {
        $error = "Insufficient stock available!";
    } else {
        // Insert Order
        $sql_order = "INSERT INTO orders (customer_name, customer_email, customer_address, total_amount) VALUES ('$name', '$email', '$address', '$total_amount')";
        
        if (mysqli_query($conn, $sql_order)) {
            $order_id = mysqli_insert_id($conn);
            
            // Insert Order Item -> Trigger updates stock
            $sql_item = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ('$order_id', '$product_id', '$quantity', '{$product['price']}')";
            
            if (mysqli_query($conn, $sql_item)) {
                header("Location: order_success.php?id=$order_id");
            } else {
                 $error = "Error adding item: " . mysqli_error($conn);
            }
        } else {
            $error = "Error creating order: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Order</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container main">
        <h2>Place Order</h2>
        <div class="order-form-container">
            <h3>Product: <?php echo $product['name']; ?></h3>
            <p>Price: $<?php echo $product['price']; ?></p>
            <p>Available Stock: <?php echo $product['stock']; ?></p>
            
            <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
            
            <form action="" method="POST">
                <div class="form-group">
                    <label>Full Name:</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Shipping Address:</label>
                    <textarea name="address" required></textarea>
                </div>
                <div class="form-group">
                    <label>Quantity:</label>
                    <input type="number" name="quantity" min="1" max="<?php echo $product['stock']; ?>" required>
                </div>
                <button type="submit" class="btn">Confirm Order</button>
            </form>
            <a href="index.php">Cancel</a>
        </div>
    </div>
</body>
</html>
