<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];
    
    // Check if we are REMOVING the item
    if (isset($_GET['action']) && $_GET['action'] == 'remove') {
        // Remove the item completely from the session cart
        unset($_SESSION['cart'][$product_id]);
    } else {
        // Otherwise, ADD or increase quantity
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]++;
        } else {
            $_SESSION['cart'][$product_id] = 1;
        }
    }
}

// Instantly send the user back to the page they just came from
header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
?>