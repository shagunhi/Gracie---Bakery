<?php
include 'includes/db-connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate inputs
    $customer_name = mysqli_real_escape_string($conn, trim($_POST['customer_name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    $total_price = (float)$_POST['total_price'];
    $delivery_address = mysqli_real_escape_string($conn, trim($_POST['delivery_address']));

    // Validate inputs
    if (empty($customer_name) || empty($email) || empty($phone) || $product_id <= 0 || $quantity <= 0) {
        header("Location: order-form.php?error=invalid_data");
        exit();
    }

    // Insert order into database
    $query = "INSERT INTO orders (customer_name, email, phone, product_id, quantity, total_price, delivery_address) 
              VALUES ('$customer_name', '$email', '$phone', $product_id, $quantity, $total_price, '$delivery_address')";

    if (mysqli_query($conn, $query)) {
        header("Location: order-form.php?success=1");
    } else {
        header("Location: order-form.php?error=database");
    }
} else {
    header("Location: order-form.php");
}

mysqli_close($conn);
?>