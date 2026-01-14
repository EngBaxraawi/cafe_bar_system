<?php
/**
 * Order History Page
 * Café/Bar Management System
 * 
 * Customers can view their order history
 */

session_start();
require_once 'config.php';

$page_title = 'Order History';

// Check if user is logged in
requireLogin();

// Get user's orders
$orders = [];
$query = $conn->prepare(
    "SELECT o.order_id, o.order_date, o.total_amount, o.order_status 
     FROM orders o 
     WHERE o.user_id = ? 
     ORDER BY o.order_date DESC"
);
$query->bind_param("i", $_SESSION['user_id']);
$query->execute();
$result = $query->get_result();
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}
$query->close();

// Get order details if viewing
$view_order_id = isset($_GET['view']) ? (int)$_GET['view'] : 0;
$order_details = [];
$order_items = [];

if ($view_order_id > 0) {
    $query = $conn->prepare(
        "SELECT o.* FROM orders o 
         WHERE o.order_id = ? AND o.user_id = ?"
    );
    $query->bind_param("ii", $view_order_id, $_SESSION['user_id']);
    $query->execute();
    $result = $query->get_result();
    if ($result->num_rows === 1) {
        $order_details = $result->fetch_assoc();

        // Get order items
        $items_query = $conn->prepare(
            "SELECT oi.*, p.product_name FROM order_items oi 
             JOIN products p ON oi.product_id = p.product_id 
             WHERE oi.order_id = ?"
        );
        $items_query->bind_param("i", $view_order_id);
        $items_query->execute();
        $items_result = $items_query->get_result();
        while ($row = $items_result->fetch_assoc()) {
            $order_items[] = $row;
        }
        $items_query->close();
    }
    $query->close();
}
?>
<?php include 'header.php'; ?>

<main>
    <div class="container">
        <div class="page-wrapper">
            <!-- Sidebar -->
            <aside class="sidebar">
                <h3>Profile Menu</h3>
                <ul>
                    <li><a href="profile.php">My Profile</a></li>
                    <li><a href="order_history.php" class="active">Order History</a></li>
                    <li><a href="change_password.php">Change Password</a></li>
                </ul>
            </aside>

            <!-- Main Content -->
            <div class="content">
                <div style="margin-bottom: 30px;">
                    <h1>Order History</h1>
                    <p style="color: var(--text-light);">View your past orders</p>
                </div>

                <?php if ($view_order_id > 0 && !empty($order_details)): ?>
                    <!-- Order Details View -->
                    <div class="card">
                        <div class="card-header">
                            <h3>Order #<?php echo $order_details['order_id']; ?> Details</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Order Date</label>
                                    <input type="text" value="<?php echo date('M d, Y H:i', strtotime($order_details['order_date'])); ?>" disabled>
                                </div>
                                <div class="form-group">
                                    <label>Total Amount</label>
                                    <input type="text" value="$<?php echo number_format($order_details['total_amount'], 2); ?>" disabled>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>Order Status</label>
                                    <input type="text" value="<?php echo ucfirst($order_details['order_status']); ?>" disabled>
                                </div>
                            </div>

                            <h4 style="margin-top: 30px; margin-bottom: 15px;">Order Items</h4>
                            <?php if (!empty($order_items)): ?>
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Quantity</th>
                                            <th>Price</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($order_items as $item): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                                <td><?php echo $item['quantity']; ?></td>
                                                <td>$<?php echo number_format($item['price'], 2); ?></td>
                                                <td>$<?php echo number_format($item['subtotal'], 2); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>

                            <div style="margin-top: 20px; text-align: right;">
                                <h3>Total: $<?php echo number_format($order_details['total_amount'], 2); ?></h3>
                            </div>

                            <div class="button-group" style="margin-top: 30px;">
                                <a href="order_history.php" class="btn btn-secondary">Back to History</a>
                            </div>
                        </div>
                    </div>

                <?php else: ?>
                    <!-- Orders List -->
                    <div class="card">
                        <div class="card-body">
                            <?php if (!empty($orders)): ?>
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Date</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($orders as $order): ?>
                                            <tr>
                                                <td>#<?php echo $order['order_id']; ?></td>
                                                <td><?php echo date('M d, Y H:i', strtotime($order['order_date'])); ?></td>
                                                <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                                                <td><span class="badge badge-<?php echo $order['order_status']; ?>"><?php echo ucfirst($order['order_status']); ?></span></td>
                                                <td>
                                                    <div class="table-actions">
                                                        <a href="order_history.php?view=<?php echo $order['order_id']; ?>" class="btn btn-small btn-info">View</a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <p style="color: var(--text-light);">You haven't placed any orders yet.</p>
                                <a href="menu.php" class="btn btn-primary" style="margin-top: 20px;">Browse Menu</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>
