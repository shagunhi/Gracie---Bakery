<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'includes/db-connect.php';
$user_id = $_SESSION['user_id'];
$message = "";

if (isset($_POST['update_profile'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    $update_query = "UPDATE users SET email='$email', phone='$phone', gender='$gender', dob='$dob', address='$address' WHERE id=$user_id";
    
    if (mysqli_query($conn, $update_query)) {
        $message = "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;'>Profile updated successfully!</div>";
    } else {
        $message = "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px;'>Error updating profile.</div>";
    }
}

if (isset($_POST['delete_account'])) {
    mysqli_query($conn, "DELETE FROM wishlist WHERE user_id=$user_id");
    if (mysqli_query($conn, "DELETE FROM users WHERE id=$user_id")) {
        session_unset();
        session_destroy();
        header("Location: index.php"); 
        exit();
    }
}

$user_query = "SELECT * FROM users WHERE id = $user_id";
$user_data = mysqli_fetch_assoc(mysqli_query($conn, $user_query));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile | Gracie!</title>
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

    <!-- EDIT PROFILE CONTENT -->
    <main style="display: flex; justify-content: center; align-items: center; padding: 60px 20px;">
        <div style="background: #fff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(255, 182, 193, 0.2); width: 100%; max-width: 600px;">
            
            <h2 style="font-family: var(--logo-font); font-size: 3rem; color: #502419; text-align: center; margin-bottom: 10px;">Edit Profile</h2>
            <p style="text-align: center; color: #8E6E79; margin-bottom: 30px;">Update your sweet details</p>

            <?php echo $message; ?>

            <form action="edit-profile.php" method="POST" style="display: flex; flex-direction: column; gap: 20px;">
                
                <div>
                    <label style="font-weight: bold; font-size: 0.95rem; color: var(--text-dark);">Email Address</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($user_data['email'] ?? ''); ?>" style="width: 100%; padding: 12px; border: 2px solid var(--bg-pink); border-radius: 8px; margin-top: 8px; font-family: inherit; outline: none;" onfocus="this.style.borderColor='var(--accent-pink)'" onblur="this.style.borderColor='var(--bg-pink)'">
                </div>

                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 200px;">
                        <label style="font-weight: bold; font-size: 0.95rem; color: var(--text-dark);">Phone Number</label>
                        <input type="text" name="phone" value="<?php echo htmlspecialchars($user_data['phone'] ?? ''); ?>" style="width: 100%; padding: 12px; border: 2px solid var(--bg-pink); border-radius: 8px; margin-top: 8px; font-family: inherit; box-sizing: border-box; outline: none;" onfocus="this.style.borderColor='var(--accent-pink)'" onblur="this.style.borderColor='var(--bg-pink)'">
                    </div>
                    <div style="flex: 1; min-width: 200px;">
                        <label style="font-weight: bold; font-size: 0.95rem; color: var(--text-dark);">Date of Birth</label>
                        <input type="date" name="dob" value="<?php echo htmlspecialchars($user_data['dob'] ?? ''); ?>" style="width: 100%; padding: 12px; border: 2px solid var(--bg-pink); border-radius: 8px; margin-top: 8px; font-family: inherit; box-sizing: border-box; outline: none;" onfocus="this.style.borderColor='var(--accent-pink)'" onblur="this.style.borderColor='var(--bg-pink)'">
                    </div>
                </div>

                <div>
                    <label style="font-weight: bold; font-size: 0.95rem; color: var(--text-dark);">Gender</label>
                    <select name="gender" style="width: 100%; padding: 12px; border: 2px solid var(--bg-pink); border-radius: 8px; margin-top: 8px; font-family: inherit; outline: none; background: white;" onfocus="this.style.borderColor='var(--accent-pink)'" onblur="this.style.borderColor='var(--bg-pink)'">
                        <option value="prefer_not_to_say" <?php if(($user_data['gender'] ?? '') == 'prefer_not_to_say') echo 'selected'; ?>>Prefer not to say</option>
                        <option value="female" <?php if(($user_data['gender'] ?? '') == 'female') echo 'selected'; ?>>Female</option>
                        <option value="male" <?php if(($user_data['gender'] ?? '') == 'male') echo 'selected'; ?>>Male</option>
                        <option value="other" <?php if(($user_data['gender'] ?? '') == 'other') echo 'selected'; ?>>Other</option>
                    </select>
                </div>

                <div>
                    <label style="font-weight: bold; font-size: 0.95rem; color: var(--text-dark);">Delivery Address</label>
                    <textarea name="address" rows="4" style="width: 100%; padding: 12px; border: 2px solid var(--bg-pink); border-radius: 8px; margin-top: 8px; font-family: inherit; box-sizing: border-box; outline: none;" onfocus="this.style.borderColor='var(--accent-pink)'" onblur="this.style.borderColor='var(--bg-pink)'"><?php echo htmlspecialchars($user_data['address'] ?? ''); ?></textarea>
                </div>
                
                <button type="submit" name="update_profile" class="btn-shop" style="width: 100%; border: none; font-size: 1.1rem; padding: 15px; margin-top: 10px; cursor: pointer;">
                    Save Changes
                </button>
            </form>

            <hr style="border: 0; height: 1px; background: rgba(255, 105, 180, 0.2); margin: 30px 0;">

            <form action="edit-profile.php" method="POST" onsubmit="return confirm('Are you completely sure? This will permanently delete your account and wishlist!');">
                <button type="submit" name="delete_account" style="background-color: transparent; color: #dc3545; border: 2px solid #dc3545; padding: 12px; border-radius: 30px; font-weight: bold; width: 100%; cursor: pointer; transition: 0.3s;" onmouseover="this.style.background='#dc3545'; this.style.color='white';" onmouseout="this.style.background='transparent'; this.style.color='#dc3545';">
                    <i class="fa-solid fa-trash-can"></i> Delete Account
                </button>
            </form>

        </div>
    </main>
</body>
</html>