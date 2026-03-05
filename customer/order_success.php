<?php
// customer/order_success.php
// Order Confirmation Page

if (isset($_GET['id'])) {
    $order_id = $_GET['id'];
} else {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .success-message {
            text-align: center;
            padding: 50px;
            background: #d4edda;
            color: #155724;
            border-radius: 5px;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-message">
            <h1>Thank You for Your Order!</h1>
            <p>Your order #<?php echo $order_id; ?> has been placed successfully.</p>
            <p>We will contact you shortly.</p>
            <br>
            <a href="index.php" class="btn">Continue Shopping</a>
        </div>
    </div>
</body>
</html>
