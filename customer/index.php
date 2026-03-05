<?php
// customer/index.php
// Public Product Listing Page

include '../includes/db_connect.php';

// Fetch available products (stock > 0)
$sql = "SELECT * FROM products WHERE stock > 0 ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Shop - Home</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Smart E-Commerce Shop</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="../admin/login.php">Admin Login</a>
            </nav>
        </div>
    </header>

    <div class="container main">
        <h2>Our Products</h2>
        <div class="product-grid">
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="product-card">
                <img src="../public/images/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                <h3><?php echo $row['name']; ?></h3>
                <p><?php echo $row['description']; ?></p>
                <p class="price">$<?php echo $row['price']; ?></p>
                
                <?php if ($row['stock'] > 0): ?>
                    <a href="order.php?id=<?php echo $row['id']; ?>" class="btn">Order Now</a>
                    <p class="stock-info">Scale: <?php echo $row['stock']; ?> left</p>
                <?php else: ?>
                    <button class="btn btn-disabled" disabled>Out of Stock</button>
                <?php endif; ?>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Smart E-Commerce Project</p>
    </footer>
</body>
</html>
