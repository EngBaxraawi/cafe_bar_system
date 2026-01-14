<?php
/**
 * Database Configuration File
 * Café/Bar Management System
 * 
 * This file contains database connection parameters and configuration settings
 * for the entire application.
 */

// Database connection parameters
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'cafe_bar_system');

// Session configuration
define('SESSION_TIMEOUT', 300); // 5 minutes in seconds
define('COOKIE_EXPIRE', 2592000); // 30 days in seconds

// Application settings
define('APP_NAME', 'Café/Bar Management System');
define('APP_VERSION', '1.0.0');

// Create database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8");

// Function to sanitize user input
function sanitize($data) {
    global $conn;
    return $conn->real_escape_string(trim($data));
}

// Function to validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

// Function to check user role
function hasRole($role) {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}

// Function to redirect to login if not authenticated
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

// Function to redirect based on user role
function redirectByRole() {
    if (hasRole('admin')) {
        header("Location: admin/dashboard.php");
    } elseif (hasRole('staff')) {
        header("Location: staff/dashboard.php");
    } else {
        header("Location: index.php");
    }
    exit();
}

?>
