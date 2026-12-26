<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Destroy all session data
session_unset();
session_destroy();

// Delete cookies individually
if (isset($_COOKIE['fullname'])) {
    setcookie("fullname", "", time() - 3600, "/");  // Expire cookie
}
if (isset($_COOKIE['user_id'])) {
    setcookie("user_id", "", time() - 3600, "/");   // Expire cookie
}

// Redirect to homepage
header("Location: /Lost_And_Found/PHP_proj/index.php");
exit;
