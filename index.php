<?php session_start(); 
// Calculate total items in cart
$cart_item_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cart_item_count += $qty;
    }
}
?>
<?php include 'includes/db-connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gracie! | Boutique Bakery</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="css/main.css">
</head>
<body>

    <header class="main-header">
        <nav class="navbar">
    
            <div class="nav-left">
                <ul class="nav-links">
                    <li><a href="index.php" class="active">Home</a></li>
                    
                    <li class="dropdown">
                        <a href="#" >Menu <i class="fa-solid fa-chevron-down"></i></a>
                        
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
        
        <!-- DYNAMIC USER ICON -->
        <?php if(isset($_SESSION['user_id'])): ?>
            <!-- If Logged In: Show Dropdown -->
            <li class="dropdown">
                <a href="account.php" class="user-btn" style="font-size: 1.2rem; color: #d63384; margin-right: 15px;">
                    <i class="fa-solid fa-user-check"></i>
                </a>
                <ul class="dropdown-menu" style="min-width: 150px; left: -50px;">
                    <li><a href="account.php">My Account</a></li>
                    <li><a href="edit-profile.php">Edit Profile</a></li>
                    <li><a href="logout.php" style="color: #dc3545; font-weight: bold;">Sign Out</a></li>
                </ul>
            </li>
        <?php else: ?>
            <!-- If NOT Logged In: Show Standard Icon -->
            <li>
                <a href="login.php" class="user-btn" style="font-size: 1.2rem; color: #555; margin-right: 15px;">
                    <i class="fa-regular fa-user"></i>
                </a>
            </li>
        <?php endif; ?>

        <li>
            <a href="billing.php" class="cart-btn">
                <i class="fa-solid fa-basket-shopping"></i>
                <span class="cart-count">2</span>
            </a>
        </li>
    </ul>
</div>
        </nav>
    </header>

    <section class="hero">
    <div class="hero-content" style="text-align: center;">
        <h1>Delight in every bite</h1>
        
        <!-- Only show the Sign In button if they are NOT logged in -->
        <?php if(!isset($_SESSION['user_id'])): ?>
            <a href="login.php" class="hero-sign-in">
                Sign In <span class="arrow"><i class="fa-solid fa-arrow-right"></i></span>
            </a>
        <?php endif; ?>
        
    </div>
</section>

    <section class="categories">
    <h2 class="section-title">In the mood for...</h2>
    
    <div class="product-grid" style="display: flex; gap: 20px; justify-content: center;">
        
        <!-- Cake Card -->
        <div class="card">
            <div class="card-image"><img src="https://i1-c.pinimg.com/1200x/52/70/08/5270083d9ade37cd63a923a302160775.jpg" alt="Cakes"></div>
            <div class="card-content">
                <h3>Cakes</h3>
                <p>Perfect for your special celebrations.</p>
                <!-- Notice the link here! -->
                <a href="menu.php?category=cakes" class="btn-shop">Shop Cakes</a>
            </div>
        </div>

        <!-- Dessert Card -->
        <div class="card">
            <div class="card-image"><img src="https://i1-c.pinimg.com/1200x/66/75/fe/6675fe80cec7c9ae75aedeb53a20134d.jpg" alt="Desserts"></div>
            <div class="card-content">
                <h3>Desserts</h3>
                <p>Sweet little treats just for you.</p>
                <a href="menu.php?category=desserts" class="btn-shop">Shop Desserts</a>
            </div>
        </div>

        <!-- Snack Card -->
        <div class="card">
            <div class="card-image"><img src="https://i1-c.pinimg.com/736x/38/19/a1/3819a163d2ae93ea60f4a3c85d821cf1.jpg" alt="Snacks"></div>
            <div class="card-content">
                <h3>Snacks</h3>
                <p>Savory bites for your cravings.</p>
                <a href="menu.php?category=snacks" class="btn-shop">Shop Snacks</a>
            </div>
        </div>

    </div>
</section>

    <footer class="main-footer">
        <div class="footer-container">
            
            <div class="footer-col">
                <h3>Contact Us</h3>
                <p>Have a sweet question?</p>
                <a href="mailto:hello@gracie.com" class="footer-link">hello@gracie.com</a>
                <p class="phone">+1 (555) 123-4567</p>
            </div>

            <div class="footer-col center-col">
                <a href="#" class="footer-logo">Gracie!</a>
                <div class="social-icons">
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-tiktok"></i></a>
                    <a href="#"><i class="fa-brands fa-pinterest"></i></a>
                </div>
            </div>

            <div class="footer-col">
                <h3>Visit Us</h3>
                <p>123 Sugar Lane</p>
                <p>Sweet Town, ST 98765</p>
                <p class="hours">Open Daily: 9am - 8pm</p>
            </div>
            
        </div>

        <div class="footer-bottom">
            <p>&copy; 2024 Gracie! Boutique Bakery. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
<?php mysqli_close($conn); ?>