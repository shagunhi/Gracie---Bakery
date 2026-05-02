<?php
// 1. Start the Session (This must be the very first line!)
session_start();

// 2. Bring in your database connection
include 'includes/db-connect.php';

$error_message = "";

// 3. Check if the user clicked the Submit button
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Protect against hackers trying to inject SQL code
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    // 4. Look for the user in the database
    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        // 5. Store user info in the Session Backpack!
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        
        // 6. The Magic Routing: Send them to different pages based on their role
        if ($user['role'] == 'member') {
            header("Location: admin/dashboard.php"); // Members go to the back office
            exit();
        } else {
            header("Location: index.php"); // Customers go to the shopping page
            exit();
        }
    } else {
        $error_message = "Invalid username or password. Please try again!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gracie! | Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/main.css">
</head>
<body style="background-color: #fcf5f5;"> <!-- Matching your soft pastel background -->

    <!-- Your existing Navbar goes here. I've left it out to keep the code short, 
         but you should copy-paste your <header> here! -->

    <main style="display: flex; justify-content: center; align-items: center; min-height: 70vh;">
        
        <div class="login-container" style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); width: 100%; max-width: 400px; text-align: center;">
            
            <h2 style="font-family: 'Dancing Script', cursive; font-size: 2.5rem; color: #d63384; margin-bottom: 10px;">Welcome Back!</h2>
            <p style="margin-bottom: 25px; color: #666;">Sign in to your account</p>

            <!-- Display error message if login fails -->
            <?php if(!empty($error_message)): ?>
                <p style="color: red; background: #ffe6e6; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                    <?php echo $error_message; ?>
                </p>
            <?php endif; ?>

            <!-- The Login Form -->
            <form action="login.php" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
                
                <input type="text" name="username" placeholder="Username" required 
                       style="padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-family: 'Quicksand', sans-serif;">
                
                <input type="password" name="password" placeholder="Password" required 
                       style="padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-family: 'Quicksand', sans-serif;">
                
                <button type="submit" class="btn-shop" style="width: 100%; margin-top: 10px; border: none; cursor: pointer;">
                    Sign In
                </button>
                
            </form>

            <p style="margin-top: 20px; font-size: 0.9rem;">
                Don't have an account? <a href="register.php" style="color: #d63384; text-decoration: none; font-weight: bold;">Create one</a>
            </p>

        </div>

    </main>

    <!-- Your existing Footer goes here! -->

</body>
</html>