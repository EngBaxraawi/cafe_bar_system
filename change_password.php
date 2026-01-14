<?php
/**
 * Change Password Page
 * Café/Bar Management System
 * 
 * Allows users to change their password
 */

session_start();
require_once 'config.php';

$page_title = 'Change Password';

// Check if user is logged in
requireLogin();

$errors = [];
$success = false;

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validation
    if (empty($current_password)) {
        $errors[] = "Current password is required.";
    }
    if (empty($new_password)) {
        $errors[] = "New password is required.";
    } elseif (strlen($new_password) < 6) {
        $errors[] = "New password must be at least 6 characters long.";
    }
    if ($new_password !== $confirm_password) {
        $errors[] = "New passwords do not match.";
    }

    // Verify current password
    if (empty($errors)) {
        $query = $conn->prepare("SELECT password FROM users WHERE user_id = ?");
        $query->bind_param("i", $_SESSION['user_id']);
        $query->execute();
        $result = $query->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (!password_verify($current_password, $user['password'])) {
                $errors[] = "Current password is incorrect.";
            }
        }
        $query->close();
    }

    // Update password
    if (empty($errors)) {
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
        $update_password = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
        $update_password->bind_param("si", $hashed_password, $_SESSION['user_id']);
        
        if ($update_password->execute()) {
            $success = true;

            // Log activity
            $action = "Password changed";
            $ip = $_SERVER['REMOTE_ADDR'];
            $log_activity = $conn->prepare("INSERT INTO activity_log (user_id, action, description, ip_address) VALUES (?, ?, ?, ?)");
            $log_activity->bind_param("isss", $_SESSION['user_id'], $action, $action, $ip);
            $log_activity->execute();
            $log_activity->close();
        } else {
            $errors[] = "Error changing password. Please try again.";
        }
        $update_password->close();
    }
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
                    <li><a href="order_history.php">Order History</a></li>
                    <li><a href="change_password.php" class="active">Change Password</a></li>
                </ul>
            </aside>

            <!-- Main Content -->
            <div class="content">
                <div style="margin-bottom: 30px;">
                    <h1>Change Password</h1>
                    <p style="color: var(--text-light);">Update your account password</p>
                </div>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <strong>Success!</strong> Your password has been changed successfully.
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <strong>Errors:</strong>
                        <ul style="margin-top: 10px;">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <h3>Update Your Password</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="change_password.php">
                            <div class="form-group">
                                <label for="current_password">Current Password *</label>
                                <input type="password" id="current_password" name="current_password" required>
                            </div>

                            <div class="form-group">
                                <label for="new_password">New Password *</label>
                                <input type="password" id="new_password" name="new_password" required>
                                <small style="color: var(--text-light);">Minimum 6 characters</small>
                            </div>

                            <div class="form-group">
                                <label for="confirm_password">Confirm New Password *</label>
                                <input type="password" id="confirm_password" name="confirm_password" required>
                            </div>

                            <div class="button-group">
                                <input type="submit" value="Change Password" class="btn-primary">
                                <a href="profile.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card" style="margin-top: 30px; background-color: #FFF3CD; border-left: 4px solid var(--warning-color);">
                    <div class="card-header" style="border-bottom-color: var(--warning-color);">
                        <h4 style="color: var(--warning-color); margin: 0;">Password Security Tips</h4>
                    </div>
                    <div class="card-body">
                        <ul style="margin-left: 20px; color: #856404;">
                            <li>Use a strong password with at least 8 characters</li>
                            <li>Include uppercase and lowercase letters</li>
                            <li>Include numbers and special characters</li>
                            <li>Don't use personal information in your password</li>
                            <li>Never share your password with anyone</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>
