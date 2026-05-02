<?php include 'includes/db-connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Products - Boutique Bakery</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav>
            <h1>🍰 Boutique Bakery</h1>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="order-form.php">Order Now</a></li>
                <li><a href="admin/login.php">Admin</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Our Products</h2>
        
        <!-- Category Filter -->
        <div class="category-filter">
            <a href="products.php" class="filter-btn">All</a>
            <a href="products.php?category=Cakes" class="filter-btn">Cakes</a>
            <a href="products.php?category=Pastries" class="filter-btn">Pastries</a>
            <a href="products.php?category=Breads" class="filter-btn">Breads</a>
            <a href="products.php?category=Cupcakes" class="filter-btn">Cupcakes</a>
        </div>

        <div class="product-grid">
            <?php
            // Build query based on category filter
            $query = "SELECT * FROM products WHERE stock_status = 'available'";
            
            if (isset($_GET['category'])) {
                $category = mysqli_real_escape_string($conn, $_GET['category']);
                $query .= " AND category = '$category'";
            }
            
            $query .= " ORDER BY created_at DESC";
            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) > 0) {
                while ($product = mysqli_fetch_assoc($result)) {
                    ?>
                    <div class="product-card">
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <span class="category-badge"><?php echo htmlspecialchars($product['category']); ?></span>
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p><?php echo htmlspecialchars(substr($product['description'], 0, 100)); ?>...</p>
                        <p class="price">₹<?php echo number_format($product['price'], 2); ?></p>
                        <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="btn">View Details</a>
                        <a href="order-form.php?product_id=<?php echo $product['id']; ?>" class="btn btn-primary">Order Now</a>
                    </div>
                    <?php
                }
            } else {
                echo "<p>No products found in this category.</p>";
            }
            ?>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 Boutique Bakery. All rights reserved.</p>
    </footer>
</body>
</html>
<?php mysqli_close($conn); ?>