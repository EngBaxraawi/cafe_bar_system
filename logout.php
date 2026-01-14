<?php
/**
 * User Logout Page
 * Café/Bar Management System
 * 
 * Destroys user sessions and cookies
 */

session_start();
require_once 'config.php';

// Log the logout activity
if (isset($_SESSION['user_id'])) {
    $action = "User logged out";
    $description = "User logged out from the system";
    $ip = $_SERVER['REMOTE_ADDR'];
    $log_activity = $conn->prepare("INSERT INTO activity_log (user_id, action, description, ip_address) VALUES (?, ?, ?, ?)");
    $log_activity->bind_param("isss", $_SESSION['user_id'], $action, $description, $ip);
    $log_activity->execute();
    $log_activity->close();
}

// Destroy session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Delete remember me cookies
if (isset($_COOKIE['remember_username'])) {
    setcookie('remember_username', '', time() - 3600, '/');
}
if (isset($_COOKIE['user_id'])) {
    setcookie('user_id', '', time() - 3600, '/');
}

// Redirect to login page
header("Location: login.php?logout=1");
exit();
?>
