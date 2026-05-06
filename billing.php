<?php
session_start();
include 'includes/db-connect.php';

// Calculate total items (so the navbar still works on this page)
$cart_item_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cart_item_count += $qty;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart | Gracie!</title>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/main.css">
</head>
<body style="background-color: var(--white); font-family: 'Quicksand', sans-serif;">

    <!-- PASTE YOUR NORMAL NAVBAR HERE SO THEY CAN NAVIGATE -->

    <main style="max-width: 900px; margin: 40px auto; padding: 20px;">
        <h1 style="font-family: var(--logo-font); font-size: 3.5rem; color: #502419; text-align: center; margin-bottom: 30px;">Your Sweet Cart</h1>

        <div style="background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(255, 182, 193, 0.2);">
            
            <?php if(empty($_SESSION['cart'])): ?>
                <div style="text-align: center; padding: 40px;">
                    <i class="fa-solid fa-basket-shopping" style="font-size: 3rem; color: #ccc; margin-bottom: 20px;"></i>
                    <p style="font-size: 1.2rem; color: #8E6E79;">Your cart is currently empty!</p>
                    <a href="index.php" class="btn-shop" style="margin-top: 20px;">Return to Shop</a>
                </div>
            <?php else: ?>
<table style="width: 100%; border-collapse: collapse; text-align: left;">
    <tr style="background: var(--bg-pink); color: var(--text-dark); border-bottom: 2px solid var(--soft-pink);">
        <th style="padding: 15px; border-radius: 10px 0 0 0;">Product</th>
        <th style="padding: 15px;">Price</th>
        <th style="padding: 15px;">Quantity</th>
        <th style="padding: 15px;">Subtotal</th>
        <th style="padding: 15px; text-align: center; border-radius: 0 10px 0 0;">Action</th>
    </tr>
    
    <?php 
    $grand_total = 0;
    foreach($_SESSION['cart'] as $product_id => $quantity): 
        $query = "SELECT * FROM products WHERE id = $product_id";
        $result = mysqli_query($conn, $query);
        $product = mysqli_fetch_assoc($result);
        
        $subtotal = $product['price'] * $quantity;
        $grand_total += $subtotal;
    ?>
        <tr style="border-bottom: 1px solid #eee;">
            <td style="padding: 15px; display: flex; align-items: center; gap: 15px;">
                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                <span style="font-weight: bold; color: var(--text-dark);"><?php echo htmlspecialchars($product['name']); ?></span>
            </td>
            <td style="padding: 15px; color: #8E6E79;">₹<?php echo number_format($product['price'], 2); ?></td>
            <td style="padding: 15px; font-weight: bold;"><?php echo $quantity; ?></td>
            <td style="padding: 15px; font-weight: bold; color: var(--accent-pink);">₹<?php echo number_format($subtotal, 2); ?></td>
            
            <!-- THE NEW REMOVE BUTTON -->
            <td style="padding: 15px; text-align: center;">
                <a href="add-to-cart.php?action=remove&id=<?php echo $product_id; ?>" style="color: #dc3545; font-size: 1.2rem; text-decoration: none; transition: transform 0.2s; display: inline-block;" onmouseover="this.style.transform='scale(1.2)'" onmouseout="this.style.transform='scale(1)'">
                    <i class="fa-solid fa-trash-can"></i>
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

                <!-- Total and Checkout Area -->
                <div style="margin-top: 30px; text-align: right; padding-top: 20px; border-top: 2px solid #eee;">
                    <h3 style="font-size: 1.5rem; color: #502419; margin-bottom: 20px;">Grand Total: <span style="color: var(--accent-pink);">₹<?php echo number_format($grand_total, 2); ?></span></h3>
                    <a href="#" class="btn-shop" style="font-size: 1.2rem; padding: 15px 40px; border-radius: 50px;">Proceed to Checkout <i class="fa-solid fa-arrow-right" style="margin-left: 10px;"></i></a>
                </div>
            <?php endif; ?>

        </div>
    </main>

</body>
</html>