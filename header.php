<?php
/**
 * Header Include File
 * Café/Bar Management System
 * 
 * This file contains the header navigation and is included in all pages
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check session timeout
if (isset($_SESSION['last_activity'])) {
    $timeout = 300; // 5 minutes
    if (time() - $_SESSION['last_activity'] > $timeout) {
        session_destroy();
        header("Location: login.php?timeout=1");
        exit();
    }
}

// Update last activity time
$_SESSION['last_activity'] = time();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' - ' : ''; ?>Café/Bar Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">
                <span class="logo-icon">☕</span>
                <span>Café/Bar System</span>
            </div>
            <nav>
                <ul>
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="menu.php">Menu</a></li>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    <?php elseif (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                        <li><a href="admin/dashboard.php">Dashboard</a></li>
                        <li><a href="admin/users.php">Users</a></li>
                        <li><a href="admin/categories.php">Categories</a></li>
                        <li><a href="admin/products.php">Products</a></li>
                        <li><a href="admin/orders.php">Orders</a></li>
                    <?php elseif (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'staff'): ?>
                        <li><a href="staff/dashboard.php">Dashboard</a></li>
                        <li><a href="staff/orders.php">Orders</a></li>
                        <li><a href="staff/menu.php">Menu</a></li>
                    <?php else: ?>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="menu.php">Menu</a></li>
                        <li><a href="cart.php">Cart</a></li>
                    <?php endif; ?>
                </ul>
                <div class="user-menu">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="dropdown">
                            <span class="dropdown-toggle" onclick="toggleDropdown()">
                                👤 <?php echo htmlspecialchars($_SESSION['username']); ?>
                            </span>
                            <div class="dropdown-menu" id="dropdownMenu">
                                <a href="profile.php">My Profile</a>
                                <a href="logout.php">Logout</a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>

    <script>
        /**
         * Toggle dropdown menu
         */
        function toggleDropdown() {
            const menu = document.getElementById('dropdownMenu');
            if (menu) {
                menu.classList.toggle('show');
            }
        }

        /**
         * Close dropdown when clicking outside
         */
        document.addEventListener('click', function(event) {
            const dropdown = document.querySelector('.dropdown');
            const menu = document.getElementById('dropdownMenu');
            if (dropdown && !dropdown.contains(event.target) && menu) {
                menu.classList.remove('show');
            }
        });
    </script>
</body>
</html>
