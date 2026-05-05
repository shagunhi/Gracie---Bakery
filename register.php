<?php
session_start();
include 'includes/db-connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    // Check if username already exists
    $check_query = "SELECT * FROM users WHERE username = '$username'";
    if (mysqli_num_rows(mysqli_query($conn, $check_query)) > 0) {
        $message = "<p style='color: red;'>Username already taken!</p>";
    } else {
        // Insert new customer
        $insert_query = "INSERT INTO users (username, password, email, phone, address, role) 
                         VALUES ('$username', '$password', '$email', '$phone', '$address', 'customer')";
        
        if (mysqli_query($conn, $insert_query)) {
            $message = "<p style='color: green;'>Account created successfully! <a href='login.php'>Login here</a>.</p>";
        } else {
            $message = "<p style='color: red;'>Error creating account.</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Gracie! | Sign Up</title>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
</head>
<body style="background-color: #fcf5f5; font-family: 'Quicksand', sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh;">

    <div style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); width: 100%; max-width: 400px; text-align: center;">
        <h2 style="font-family: 'Dancing Script', cursive; font-size: 2.5rem; color: #d63384; margin-bottom: 10px;">Join Gracie!</h2>
        <p style="color: #666; margin-bottom: 20px;">Create your sweet account</p>
        
        <?php echo $message; ?>

        <form action="register.php" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
            <input type="text" name="username" placeholder="Username" required style="padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            <input type="password" name="password" placeholder="Password" required style="padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            <input type="email" name="email" placeholder="Email Address" required style="padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            <input type="text" name="phone" placeholder="Phone Number" style="padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            <textarea name="address" placeholder="Delivery Address" rows="3" style="padding: 10px; border: 1px solid #ddd; border-radius: 5px;"></textarea>
            
            <button type="submit" style="background-color: #d63384; color: white; padding: 12px; border: none; border-radius: 5px; font-weight: bold; cursor: pointer;">Sign Up</button>
        </form>
        <p style="margin-top: 15px;">Already have an account? <a href="login.php" style="color: #d63384;">Sign In</a></p>
    </div>

</body>
</html>