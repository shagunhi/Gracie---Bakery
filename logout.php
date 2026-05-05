<?php
session_start();
session_unset();    // Empties the backpack
session_destroy();  // Destroys the backpack completely
header("Location: index.php"); // Sends you back to the homepage
exit();
?>