<?php 
// 1. Start the session backpack
session_start();


$cart_item_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cart_item_count += $qty;
    }
}

// 2. The Bouncer: If they are not logged in, send them to login.php!
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit(); // Stop loading the rest of the page
}

// 3. Connect to the database
include 'includes/db-connect.php'; 


$chosen_category = isset($_GET['category']) ? $_GET['category'] : 'cakes';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gracie! | <?php echo ucfirst($chosen_category); ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Make sure this links to your actual CSS file! -->
    <link rel="stylesheet" href="css/main.css"> 
</head>
<body>

    <!-- 1. The exact same Navbar -->
    <header class="main-header">
        <nav class="navbar">
            <div class="nav-left">
                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li class="dropdown">
                        <a href="#" class="active">Menu <i class="fa-solid fa-chevron-down"></i></a>
                        <ul class="dropdown-menu">
    <li><a href="menu.php?category=desserts">Desserts</a></li>
    <li class="sub-dropdown">
        <a href="menu.php?category=cakes">Cakes</a>
    </li>
    <li class="sub-dropdown">
        <a href="menu.php?category=snacks">Snacks</a>
    </li>
</ul>
                    </li>
                    <li><a href="about.php">About</a></li>
                </ul>
            </div>
            <div class="logo-center">
                <a href="index.php">Gracie!</a>
            </div>
            <div class="nav-right">
                <ul class="nav-links">
                    <li><a href="contact.php">Contact Us</a></li>
                    <li>
                        <a href="billing.php" class="cart-btn">
                            <i class="fa-solid fa-basket-shopping"></i>
                            <span class="cart-count"><?php echo $cart_item_count; ?></span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- 2. The exact same Hero Image -->
    <section class="hero">
        <div class="hero-content">
            <h1>Delight in every bite</h1>
        </div>
    </section>

    <!-- 3. The Menu Section -->
    <section class="categories">
        
        <!-- Dynamically changes title based on what they clicked! -->
        <h2 class="section-title">In the mood for <?php echo ucfirst($chosen_category); ?>...</h2>
        
        <!-- THIS line fixes your weird card layout! It forces them into a horizontal row -->
        <div class="product-grid" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 30px; padding: 20px;">
            
            <?php
            // Fetch ONLY the items that match the chosen category
            $safe_category = mysqli_real_escape_string($conn, $chosen_category);
            $query = "SELECT * FROM products WHERE category = '$safe_category' AND stock_status = 'available'";
            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) > 0) {
                while ($product = mysqli_fetch_assoc($result)) {
            ?>
                    <!-- This loop generates your cards horizontally -->
                    <div class="card" style="width: 300px;"> <!-- Added width to keep them uniform -->
                        <div class="card-image">
                            <!-- We are pulling the live Unsplash image links here -->
                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 100%; height: 250px; object-fit: cover;">
                        </div>
                        <div class="card-content">
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p><?php echo htmlspecialchars($product['description']); ?></p>
                            <p class="price" style="font-weight: bold; margin-top: 10px; margin-bottom: 15px; color: #d63384;">₹<?php echo number_format($product['price'], 2); ?></p>
                            <a href="add-to-cart.php?id=<?php echo $product['id']; ?>" class="btn-shop">Add to Cart</a>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo "<p style='text-align:center; width:100%;'>We are currently baking a fresh batch! Check back soon.</p>";
            }
            ?>

        </div>
    </section>

    <!-- 4. The exact same Footer -->
    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-col">
                <h3>Contact Us</h3>
                <a href="mailto:hello@gracie.com" class="footer-link">hello@gracie.com</a>
                <p class="phone">+1 (555) 123-4567</p>
            </div>
            <div class="footer-col center-col">
                <a href="#" class="footer-logo">Gracie!</a>
                <div class="social-icons">
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h3>Visit Us</h3>
                <p>123 Sugar Lane<br>Sweet Town, ST 98765</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 Gracie! Boutique Bakery. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>