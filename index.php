<?php
/**
 * Public Home Page
 * Café/Bar Management System
 * 
 * Landing page for public visitors and customers
 */

session_start();
require_once 'config.php';

$page_title = 'Home';

// Get featured products
$featured_products = [];
$query = "SELECT p.product_id, p.product_name, p.product_description, p.price, c.category_name 
          FROM products p 
          JOIN categories c ON p.category_id = c.category_id 
          WHERE p.product_status = 'available' 
          LIMIT 6";
$result = $conn->query($query);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $featured_products[] = $row;
    }
}

// Get categories count
$categories_count = 0;
$query = "SELECT COUNT(*) as count FROM categories WHERE category_status = 'active'";
$result = $conn->query($query);
if ($result) {
    $row = $result->fetch_assoc();
    $categories_count = $row['count'];
}

// Get products count
$products_count = 0;
$query = "SELECT COUNT(*) as count FROM products WHERE product_status = 'available'";
$result = $conn->query($query);
if ($result) {
    $row = $result->fetch_assoc();
    $products_count = $row['count'];
}
?>
<?php include 'header.php'; ?>

<main>
    <div class="container">
        <!-- Hero Section -->
        <section style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: white; padding: 60px 40px; border-radius: 8px; margin-bottom: 40px; text-align: center;">
            <h1 style="color: var(--accent-color); margin-bottom: 20px;">Welcome to Our Café/Bar</h1>
            <p style="font-size: 1.2rem; margin-bottom: 30px; color: white;">
    Experience the finest beverages and delicious food in a comfortable atmosphere
</p>
            <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                <a href="menu.php" class="btn btn-primary">Browse Menu</a>
                <a href="register.php" class="btn btn-secondary">Join Us</a>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="stats-grid" style="margin-bottom: 40px;">
            <div class="stat-card">
                <div class="stat-label">Menu Categories</div>
                <div class="stat-value"><?php echo $categories_count; ?></div>
            </div>
            <div class="stat-card success">
                <div class="stat-label">Available Items</div>
                <div class="stat-value"><?php echo $products_count; ?></div>
            </div>
            <div class="stat-card warning">
                <div class="stat-label">Hours</div>
                <div class="stat-value">7 AM - 10 PM</div>
            </div>
            <div class="stat-card info">
                <div class="stat-label">Satisfaction</div>
                <div class="stat-value">100%</div>
            </div>
        </section>

        <!-- Featured Products -->
        <section style="margin-bottom: 40px;">
            <h2 style="margin-bottom: 30px; text-align: center;">Featured Items</h2>
            <div class="card-grid">
                <?php if (!empty($featured_products)): ?>
                    <?php foreach ($featured_products as $product): ?>
                        <div class="menu-item">
                            <div class="menu-item-image">
                                🍽️
                            </div>
                            <div class="menu-item-content">
                                <div class="menu-item-name"><?php echo htmlspecialchars($product['product_name']); ?></div>
                                <div class="menu-item-description"><?php echo htmlspecialchars(substr($product['product_description'] ?? '', 0, 50)) . '...'; ?></div>
                                <div class="menu-item-price">$<?php echo number_format($product['price'], 2); ?></div>
                                <small style="color: var(--text-light);"><?php echo htmlspecialchars($product['category_name']); ?></small>
                                <div style="margin-top: 10px;">
                                    <a href="menu.php" class="btn btn-small btn-primary">View Menu</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="grid-column: 1/-1; text-align: center; color: var(--text-light);">No products available at the moment.</p>
                <?php endif; ?>
            </div>
        </section>

        <!-- About Section -->
        <section style="background: var(--white); padding: 40px; border-radius: 8px; box-shadow: var(--shadow); margin-bottom: 40px;">
            <h2 style="margin-bottom: 20px;">About Our Café/Bar</h2>
            <p>Our café/bar is dedicated to providing the finest quality beverages and food items in a welcoming and comfortable atmosphere. With a diverse menu featuring everything from specialty coffees and teas to delicious pastries and sandwiches, we have something for everyone.</p>
            <p style="margin-top: 15px;">Whether you're looking for a quick coffee break, a casual meal with friends, or a relaxing evening with a drink, our experienced staff is here to make your visit memorable.</p>
            
            <h3 style="margin-top: 30px; margin-bottom: 15px;">Why Choose Us?</h3>
            <ul style="margin-left: 20px; color: var(--text-light);">
                <li style="margin-bottom: 10px;">✓ High-quality ingredients and beverages</li>
                <li style="margin-bottom: 10px;">✓ Professional and friendly staff</li>
                <li style="margin-bottom: 10px;">✓ Comfortable and clean environment</li>
                <li style="margin-bottom: 10px;">✓ Convenient online ordering system</li>
                <li style="margin-bottom: 10px;">✓ Competitive prices</li>
                <li style="margin-bottom: 10px;">✓ Regular promotions and special offers</li>
            </ul>
        </section>

        <!-- Contact Section -->
        <section style="background: var(--light-bg); padding: 40px; border-radius: 8px; text-align: center;">
            <h2 style="margin-bottom: 20px;">Get in Touch</h2>
            <p style="margin-bottom: 20px;">Have questions or want to make a reservation? Contact us today!</p>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 30px;">
                <div>
                    <h4>📞 Phone</h4>
                    <p>+252 61678-4567</p>
                </div>
                <div>
                    <h4>📧 Email</h4>
                    <p>info@cafebar.com</p>
                </div>
                <div>
                    <h4>📍 Location</h4>
                    <p>Digfeer Street<br>Mogadishu City, Somalia</p>
                </div>
                <div>
                    <h4>⏰ Hours</h4>
                    <p>Mon-Sun: 5 AM - 11 PM</p>
                </div>
            </div>
        </section>
    </div>
</main>

<?php include 'footer.php'; ?>
