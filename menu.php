<?php
session_start(); // Ensure session is active
require_once 'config.php';

$page_title = 'Menu';

// --- DATABASE LOGIC ---
$selected_category = isset($_GET['category']) ? (int)$_GET['category'] : 0;

$categories = [];
$catResult = $conn->query("SELECT category_id, category_name FROM categories WHERE category_status = 'active' ORDER BY category_name");
while ($row = $catResult->fetch_assoc()) { $categories[] = $row; }

$products = [];
if ($selected_category > 0) {
    $stmt = $conn->prepare("SELECT p.product_id, p.product_name, p.product_description, p.price, c.category_name FROM products p JOIN categories c ON p.category_id = c.category_id WHERE p.product_status = 'available' AND p.category_id = ? ORDER BY p.product_name");
    $stmt->bind_param("i", $selected_category);
} else {
    $stmt = $conn->prepare("SELECT p.product_id, p.product_name, p.product_description, p.price, c.category_name FROM products p JOIN categories c ON p.category_id = c.category_id WHERE p.product_status = 'available' ORDER BY c.category_name, p.product_name");
}
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) { $products[] = $row; }
$stmt->close();

include 'header.php'; 
?>

<main>
    <div class="container">
        <div class="page-wrapper" style="display: flex; gap: 20px;">
            <aside class="sidebar" style="width: 250px;">
                <h3>Categories</h3>
                <ul>
                    <li><a href="menu.php" class="<?= $selected_category === 0 ? 'active' : '' ?>">All Items</a></li>
                    <?php foreach ($categories as $cat): ?>
                        <li><a href="menu.php?category=<?= $cat['category_id'] ?>" class="<?= $selected_category === $cat['category_id'] ? 'active' : '' ?>"><?= htmlspecialchars($cat['category_name']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </aside>

            <div class="content" style="flex: 1;">
                <h1>Our Menu</h1>

                <?php if (isset($_SESSION['cart_message'])): ?>
                    <div style="background: #d4edda; color: #155724; padding: 15px; border: 1px solid #c3e6cb; border-radius: 5px; margin-bottom: 20px;">
                        <?= $_SESSION['cart_message']; unset($_SESSION['cart_message']); ?>
                    </div>
                <?php endif; ?>

                <div class="card-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
                    <?php foreach ($products as $product): ?>
                        <div class="menu-item" style="border: 1px solid #ddd; padding: 15px; border-radius: 8px;">
                            <div class="menu-item-name"><strong><?= htmlspecialchars($product['product_name']) ?></strong></div>
                            <div class="menu-item-price">$<?= number_format($product['price'], 2) ?></div>
                            
                            <div class="menu-item-footer" style="margin-top: 15px;">
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <form method="POST" action="add_to_cart.php" style="display: flex; gap: 5px;">
                                        <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
                                        <input type="number" name="quantity" value="1" min="1" style="width: 50px;">
                                        <button type="submit" style="background: #8b4513; color: white; border: none; padding: 5px 10px; cursor: pointer;">Add to Cart</button>
                                    </form>
                                <?php else: ?>
                                    <a href="login.php" style="display: block; text-align: center; background: #eee; padding: 5px; text-decoration: none; color: #333;">Login to Order</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>