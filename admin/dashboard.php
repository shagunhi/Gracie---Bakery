<?php
// 1. Start the Session and Security Check
session_start();

// If they are not logged in, OR if their role is not 'member', kick them out!
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') {
    header("Location: ../login.php");
    exit();
}

// 2. Connect to the database (Notice the ../ because we are inside the admin folder)
include '../includes/db-connect.php';

// --- DATA FETCHING FOR THE DASHBOARD ---

// Get Total Revenue (from completed orders)
$rev_query = "SELECT SUM(total_amount) as total_rev FROM orders WHERE status = 'completed'";
$rev_result = mysqli_fetch_assoc(mysqli_query($conn, $rev_query));
$total_revenue = $rev_result['total_rev'] ? $rev_result['total_rev'] : 0.00;

// Get Active Orders count
$active_query = "SELECT COUNT(*) as active_count FROM orders WHERE status = 'pending'";
$active_result = mysqli_fetch_assoc(mysqli_query($conn, $active_query));
$active_orders = $active_result['active_count'];

// Get Total Customers
$cust_query = "SELECT COUNT(*) as cust_count FROM users WHERE role = 'customer'";
$cust_result = mysqli_fetch_assoc(mysqli_query($conn, $cust_query));
$total_customers = $cust_result['cust_count'];

// Get Total Inventory Items
$inv_query = "SELECT COUNT(*) as item_count FROM products";
$inv_result = mysqli_fetch_assoc(mysqli_query($conn, $inv_query));
$total_items = $inv_result['item_count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Gracie!</title>
    <!-- We need the ../ to go up one folder to find the CSS -->
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background-color: #f4f7f6; font-family: 'Quicksand', sans-serif;">

    <!-- Very Simple Admin Navbar -->
    <header style="background: #333; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center;">
        <h2 style="margin: 0; font-family: 'Dancing Script', cursive;">Gracie! Admin</h2>
        <div>
            <span style="margin-right: 20px;">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php" style="color: #ffb3c6; text-decoration: none; font-weight: bold;">Logout</a>
        </div>
    </header>

    <main style="padding: 40px; max-width: 1200px; margin: 0 auto;">
        <h1 style="color: #333; margin-bottom: 30px;">Overview Dashboard</h1>

        <!-- The 4 Stat Cards -->
        <div style="display: flex; gap: 20px; flex-wrap: wrap; justify-content: space-between;">
            
            <!-- Revenue Card -->
            <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); flex: 1; min-width: 200px; text-align: center; border-bottom: 4px solid #28a745;">
                <i class="fa-solid fa-indian-rupee-sign" style="font-size: 2rem; color: #28a745; margin-bottom: 10px;"></i>
                <h3 style="color: #666; font-size: 1.1rem; margin-bottom: 5px;">Total Revenue</h3>
                <p style="font-size: 1.8rem; font-weight: bold; color: #333; margin: 0;">₹<?php echo number_format($total_revenue, 2); ?></p>
            </div>

            <!-- Active Orders Card -->
            <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); flex: 1; min-width: 200px; text-align: center; border-bottom: 4px solid #ffc107;">
                <i class="fa-solid fa-box-open" style="font-size: 2rem; color: #ffc107; margin-bottom: 10px;"></i>
                <h3 style="color: #666; font-size: 1.1rem; margin-bottom: 5px;">Active Orders</h3>
                <p style="font-size: 1.8rem; font-weight: bold; color: #333; margin: 0;"><?php echo $active_orders; ?></p>
            </div>

            <!-- Total Customers Card -->
            <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); flex: 1; min-width: 200px; text-align: center; border-bottom: 4px solid #17a2b8;">
                <i class="fa-solid fa-users" style="font-size: 2rem; color: #17a2b8; margin-bottom: 10px;"></i>
                <h3 style="color: #666; font-size: 1.1rem; margin-bottom: 5px;">Registered Customers</h3>
                <p style="font-size: 1.8rem; font-weight: bold; color: #333; margin: 0;"><?php echo $total_customers; ?></p>
            </div>

            <!-- Inventory Card -->
            <div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); flex: 1; min-width: 200px; text-align: center; border-bottom: 4px solid #d63384;">
                <i class="fa-solid fa-cake-candles" style="font-size: 2rem; color: #d63384; margin-bottom: 10px;"></i>
                <h3 style="color: #666; font-size: 1.1rem; margin-bottom: 5px;">Menu Items</h3>
                <p style="font-size: 1.8rem; font-weight: bold; color: #333; margin: 0;"><?php echo $total_items; ?></p>
            </div>

        </div>
    </main>

</body>
</html>