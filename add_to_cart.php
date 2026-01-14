<?php 
/**
 * Add to Cart Handler
 */
session_start(); // Must be the very first line
require_once 'config.php';

// 1. Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. Initialize cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// 3. Get and sanitize inputs
$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

if ($quantity < 1) $quantity = 1;

if ($product_id > 0) {
    // 4. Verify product exists in Database
    $stmt = $conn->prepare("SELECT product_id, product_name, price FROM products WHERE product_id = ? AND product_status = 'available'");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows === 1) {
        $product = $result->fetch_assoc();
        
        // 5. Add to session cart
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = [
                'product_id' => $product['product_id'],
                'product_name' => $product['product_name'],
                'price' => $product['price'],
                'quantity' => $quantity
            ];
        }
        // Set success message
        $_SESSION['cart_message'] = "Added " . htmlspecialchars($product['product_name']) . " to cart!";
    } else {
        $_SESSION['cart_message'] = "Error: Item is currently unavailable.";
    }
    $stmt->close();
}

// 6. Redirect back to menu
header("Location: menu.php");
exit();
?>


<?php 
session_start();
require_once 'config.php';

// Uses your config.php function
requireLogin();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
if ($quantity < 1) $quantity = 1;

if ($product_id > 0) {
    // Check database to get price and name
    $stmt = $conn->prepare("SELECT product_id, product_name, price FROM products WHERE product_id = ? AND product_status = 'available'");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $product = $result->fetch_assoc();
        
        // Add or Update
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = [
                'product_id' => $product['product_id'],
                'product_name' => $product['product_name'],
                'price' => $product['price'],
                'quantity' => $quantity
            ];
        }
        $_SESSION['cart_message'] = "Added " . htmlspecialchars($product['product_name']) . " to cart!";
    }
    $stmt->close();
}

header("Location: menu.php");
exit();