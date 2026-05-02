<?php 
include 'includes/db-connect.php';

// Get product details if product_id is provided
$selected_product = null;
if (isset($_GET['product_id'])) {
    $product_id = (int)$_GET['product_id'];
    $query = "SELECT * FROM products WHERE id = $product_id";
    $result = mysqli_query($conn, $query);
    $selected_product = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Order - Boutique Bakery</title>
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
        <div class="order-container">
            <h2>Place Your Order</h2>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert success">Order placed successfully! We'll contact you soon.</div>
            <?php endif; ?>

            <form action="process-order.php" method="POST" class="order-form">
                <div class="form-group">
                    <label for="customer_name">Full Name *</label>
                    <input type="text" id="customer_name" name="customer_name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" id="phone" name="phone" required>
                </div>

                <div class="form-group">
                    <label for="product_id">Select Product *</label>
                    <select id="product_id" name="product_id" required onchange="updatePrice()">
                        <option value="">-- Choose a product --</option>
                        <?php
                        $products_query = "SELECT * FROM products WHERE stock_status = 'available'";
                        $products_result = mysqli_query($conn, $products_query);
                        while ($product = mysqli_fetch_assoc($products_result)) {
                            $selected = ($selected_product && $product['id'] == $selected_product['id']) ? 'selected' : '';
                            echo "<option value='{$product['id']}' data-price='{$product['price']}' $selected>";
                            echo htmlspecialchars($product['name']) . " - ₹" . number_format($product['price'], 2);
                            echo "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="quantity">Quantity *</label>
                    <input type="number" id="quantity" name="quantity" min="1" value="1" required onchange="updatePrice()">
                </div>

                <div class="form-group">
                    <label>Total Price</label>
                    <input type="text" id="total_price_display" readonly value="₹0.00">
                    <input type="hidden" id="total_price" name="total_price" value="0">
                </div>

                <div class="form-group">
                    <label for="delivery_address">Delivery Address *</label>
                    <textarea id="delivery_address" name="delivery_address" rows="3" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Place Order</button>
            </form>
        </div>
    </main>

    <script>
        function updatePrice() {
            const productSelect = document.getElementById('product_id');
            const quantityInput = document.getElementById('quantity');
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            
            if (selectedOption.value) {
                const price = parseFloat(selectedOption.dataset.price);
                const quantity = parseInt(quantityInput.value) || 1;
                const total = price * quantity;
                
                document.getElementById('total_price_display').value = '₹' + total.toFixed(2);
                document.getElementById('total_price').value = total.toFixed(2);
            }
        }
        
        // Initialize price on load
        window.onload = updatePrice;
    </script>

    <footer>
        <p>&copy; 2024 Boutique Bakery. All rights reserved.</p>
    </footer>
</body>
</html>
<?php mysqli_close($conn); ?>