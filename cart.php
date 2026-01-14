<?php
session_start();
require_once 'config.php';
requireLogin(); // Ensure this is defined in config.php

$page_title = 'Shopping Cart';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'update') {
        foreach ($_POST['quantities'] ?? [] as $product_id => $quantity) {
            $product_id = (int)$product_id;
            $qty = (int)$quantity;
            if ($qty > 0) {
                $_SESSION['cart'][$product_id]['quantity'] = $qty;
            } else {
                unset($_SESSION['cart'][$product_id]);
            }
        }
        header("Location: cart.php"); exit();
    } 
    
    if ($action === 'remove') {
        $product_id = (int)$_POST['product_id'];
        unset($_SESSION['cart'][$product_id]);
        header("Location: cart.php"); exit();
    }

    if ($action === 'checkout' && !empty($_SESSION['cart'])) {
        $total_amount = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total_amount += $item['price'] * $item['quantity'];
        }

        $conn->begin_transaction();
        try {
            $notes = sanitize($_POST['notes'] ?? '');
            $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, notes, order_status) VALUES (?, ?, ?, 'pending')");
            $stmt->bind_param("ids", $_SESSION['user_id'], $total_amount, $notes);
            $stmt->execute();
            $order_id = $stmt->insert_id;

            $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, subtotal) VALUES (?, ?, ?, ?, ?)");
            foreach ($_SESSION['cart'] as $item) {
                $subtotal = $item['price'] * $item['quantity'];
                $item_stmt->bind_param("iiidd", $order_id, $item['product_id'], $item['quantity'], $item['price'], $subtotal);
                $item_stmt->execute();
            }

            $conn->commit();
            $_SESSION['cart'] = [];
            header("Location: order_history.php?success=1&order=" . $order_id);
            exit();
        } catch (Exception $e) {
            $conn->rollback();
            $errors[] = "Checkout failed: " . $e->getMessage();
        }
    }
}

$cart_total = 0;
foreach ($_SESSION['cart'] as $item) {
    $cart_total += $item['price'] * $item['quantity'];
}

include 'header.php';
?>

<main class="container" style="margin-top: 50px;">
    <h1>Your Cart</h1>
    
    <?php if (!empty($errors)): ?>
        <div style="color: red; background: #ffdada; padding: 10px; margin-bottom: 20px;">
            <?php foreach ($errors as $error) echo $error . "<br>"; ?>
        </div>
    <?php endif; ?>

    <?php if (empty($_SESSION['cart'])): ?>
        <div style="text-align: center; padding: 50px;">
            <p>Your cart is empty.</p>
            <a href="menu.php" class="btn btn-primary">Go to Menu</a>
        </div>
    <?php else: ?>
        <div style="display: flex; gap: 30px;">
            <div style="flex: 2;">
                <form method="POST" action="cart.php">
                    <input type="hidden" name="action" value="update">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 2px solid #eee; text-align: left;">
                                <th style="padding: 10px;">Item</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                                <tr style="border-bottom: 1px solid #eee;">
                                    <td style="padding: 10px;"><?= htmlspecialchars($item['product_name']) ?></td>
                                    <td>$<?= number_format($item['price'], 2) ?></td>
                                    <td>
                                        <input type="number" name="quantities[<?= $id ?>]" value="<?= $item['quantity'] ?>" min="1" style="width: 50px;">
                                    </td>
                                    <td>$<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                                    <td>
                                        <button type="submit" name="action" value="remove" onclick="this.form.product_id.value='<?= $id ?>'; this.form.action.value='remove';" style="color: red; border: none; background: none; cursor: pointer;">Remove</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <input type="hidden" name="product_id" value="">
                    <button type="submit" class="btn btn-secondary" style="margin-top: 15px;">Update Quantities</button>
                </form>
            </div>

            <div style="flex: 1; background: #f9f9f9; padding: 20px; border-radius: 8px;">
                <h3>Summary</h3>
                <hr>
                <div style="display: flex; justify-content: space-between; margin: 15px 0;">
                    <span>Total Amount:</span>
                    <span style="font-weight: bold; font-size: 1.2em;">$<?= number_format($cart_total, 2) ?></span>
                </div>
                <form method="POST" action="cart.php">
                    <input type="hidden" name="action" value="checkout">
                    <textarea name="notes" placeholder="Special instructions..." style="width: 100%; height: 80px; margin-bottom: 15px;"></textarea>
                    <button type="submit" style="width: 100%; background: #28a745; color: white; border: none; padding: 12px; cursor: pointer; border-radius: 5px;">Place Order</button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>