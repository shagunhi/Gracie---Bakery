<?php
session_start();

// Kick out anyone who isn't logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'includes/db-connect.php';
$user_id = $_SESSION['user_id'];

// 1. Fetch User Details
$user_query = "SELECT * FROM users WHERE id = $user_id";
$user_data = mysqli_fetch_assoc(mysqli_query($conn, $user_query));

// 2. Fetch Order History
$orders_query = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC";
$orders_result = mysqli_query($conn, $orders_query);

// 3. Fetch Wishlist Items (using a JOIN to get product details)
$wishlist_query = "SELECT products.* FROM products 
                   JOIN wishlist ON products.id = wishlist.product_id 
                   WHERE wishlist.user_id = $user_id";
$wishlist_result = mysqli_query($conn, $wishlist_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Account | Gracie!</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/main.css">
</head>
<body style="background-color: var(--white); font-family: 'Quicksand', sans-serif;">

    <!-- FULL NAVBAR PRESERVED -->
    <header class="main-header">
        <nav class="navbar">
            <div class="nav-left">
                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    
                    <li class="dropdown">
                        <a href="#">Menu <i class="fa-solid fa-chevron-down"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="menu.php?category=desserts">Desserts</a></li>
                            <li class="sub-dropdown"><a href="menu.php?category=cakes">Cakes</a></li>
                            <li class="sub-dropdown"><a href="menu.php?category=snacks">Snacks</a></li>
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
                    
                    <!-- DYNAMIC USER ICON WITH CHEVRON -->
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="dropdown">
                            <!-- Added flexbox here to line up the icon and the arrow perfectly -->
                            <a href="account.php" class="user-btn" style="font-size: 1.2rem; color: var(--accent-pink); margin-right: 15px; display: inline-flex; align-items: center; gap: 5px;">
                                <i class="fa-solid fa-user-check"></i>
                                <i class="fa-solid fa-chevron-down" style="font-size: 0.8rem; transition: transform 0.3s ease;"></i>
                            </a>
                            <ul class="dropdown-menu" style="min-width: 150px; left: -20px;">
                                <li><a href="account.php">My Account</a></li>
                                <li><a href="edit-profile.php">Edit Profile</a></li>
                                <li><a href="logout.php" style="color: #dc3545; font-weight: bold;">Sign Out</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li>
                            <a href="login.php" class="user-btn" style="font-size: 1.2rem; color: var(--text-dark); margin-right: 15px;">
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

    <!-- ACCOUNT CONTENT -->
    <main style="max-width: 1000px; margin: 40px auto; padding: 20px;">
        <h1 style="font-family: var(--logo-font); font-size: 3.5rem; color: #502419; text-align: center; margin-bottom: 40px;">My Account</h1>

        <div style="display: flex; gap: 30px; flex-wrap: wrap;">
            
            <!-- SECTION 1: Profile Details -->
            <div style="flex: 1; min-width: 300px; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(255, 182, 193, 0.2);">
                <h3 style="color: var(--text-dark); border-bottom: 2px solid var(--soft-pink); padding-bottom: 10px; margin-bottom: 15px;">Personal Details</h3>
                <p><strong>Username:</strong> <?php echo htmlspecialchars($user_data['username']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user_data['email'] ?? 'Not provided'); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($user_data['phone'] ?? 'Not provided'); ?></p>
                <p><strong>Gender:</strong> <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $user_data['gender'] ?? 'Not provided'))); ?></p>
                <p><strong>DOB:</strong> <?php echo htmlspecialchars($user_data['dob'] ?? 'Not provided'); ?></p>
                <p><strong>Address:</strong> <?php echo htmlspecialchars($user_data['address'] ?? 'Not provided'); ?></p>
                
                <a href="edit-profile.php" style="display: inline-block; margin-top: 15px; padding: 10px 20px; background: var(--bg-pink); color: var(--accent-pink); text-decoration: none; border-radius: 30px; font-weight: bold;">Edit Profile</a>
            </div>

            <!-- SECTION 2: Order History -->
            <div style="flex: 2; min-width: 400px; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(255, 182, 193, 0.2);">
                <h3 style="color: var(--text-dark); border-bottom: 2px solid var(--soft-pink); padding-bottom: 10px; margin-bottom: 15px;">Past Orders</h3>
                
                <?php if (mysqli_num_rows($orders_result) > 0): ?>
                    <table style="width: 100%; border-collapse: collapse; text-align: left;">
                        <tr style="background: var(--bg-pink); color: var(--text-dark);">
                            <th style="padding: 10px; border-radius: 5px 0 0 5px;">Order ID</th>
                            <th style="padding: 10px;">Date</th>
                            <th style="padding: 10px;">Status</th>
                            <th style="padding: 10px; border-radius: 0 5px 5px 0;">Total</th>
                        </tr>
                        <?php while($order = mysqli_fetch_assoc($orders_result)): ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 15px 10px;">#<?php echo $order['id']; ?></td>
                            <td style="padding: 15px 10px;"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                            <td style="padding: 15px 10px; text-transform: capitalize; color: <?php echo ($order['status'] == 'completed') ? 'green' : 'orange'; ?>;"><?php echo $order['status']; ?></td>
                            <td style="padding: 15px 10px; font-weight: bold;">₹<?php echo number_format($order['total_amount'], 2); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </table>
                <?php else: ?>
                    <p style="color: #8E6E79;">You haven't placed any orders yet. <a href="index.php" style="color: var(--accent-pink); font-weight: bold;">Start shopping!</a></p>
                <?php endif; ?>
            </div>

        </div>

        <!-- SECTION 3: Wishlist -->
        <div style="margin-top: 30px; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(255, 182, 193, 0.2);">
            <h3 style="color: var(--text-dark); border-bottom: 2px solid var(--soft-pink); padding-bottom: 10px; margin-bottom: 20px;">My Wishlist</h3>
            
            <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                <?php if (mysqli_num_rows($wishlist_result) > 0): ?>
                    <?php while($item = mysqli_fetch_assoc($wishlist_result)): ?>
                        <div style="border: 1px solid #eee; padding: 15px; border-radius: 10px; width: 200px; text-align: center; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                            <img src="<?php echo htmlspecialchars($item['image_url']); ?>" style="width: 100%; height: 150px; object-fit: cover; border-radius: 5px; margin-bottom: 10px;">
                            <h4 style="margin: 0 0 5px 0; color: var(--text-dark);"><?php echo htmlspecialchars($item['name']); ?></h4>
                            <p style="margin: 0 0 10px 0; font-weight: bold; color: var(--accent-pink);">₹<?php echo number_format($item['price'], 2); ?></p>
                            <button class="btn-shop" style="padding: 8px 15px; font-size: 0.8rem; width: 100%; cursor: pointer;">Add to Cart</button>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="color: #8E6E79;">Your wishlist is currently empty.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>