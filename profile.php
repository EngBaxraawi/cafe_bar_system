<?php
/**
 * User Profile Page
 * Café/Bar Management System
 * 
 * Displays and allows editing of user profile information
 */

session_start();
require_once 'config.php';

$page_title = 'My Profile';

// Check if user is logged in
requireLogin();

$errors = [];
$success = false;
$user = [];

// Get user information
$query = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$query->bind_param("i", $_SESSION['user_id']);
$query->execute();
$result = $query->get_result();
if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
} else {
    header("Location: logout.php");
    exit();
}
$query->close();

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitize($_POST['first_name'] ?? '');
    $last_name = sanitize($_POST['last_name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $email = sanitize($_POST['email'] ?? '');

    // Validation
    if (empty($first_name)) {
        $errors[] = "First name is required.";
    }
    if (empty($last_name)) {
        $errors[] = "Last name is required.";
    }
    if (empty($phone)) {
        $errors[] = "Phone number is required.";
    }
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!validateEmail($email)) {
        $errors[] = "Invalid email format.";
    }

    // Check if email is already used by another user
    if (empty($errors) && $email !== $user['email']) {
        $check_email = $conn->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ?");
        $check_email->bind_param("si", $email, $_SESSION['user_id']);
        $check_email->execute();
        if ($check_email->get_result()->num_rows > 0) {
            $errors[] = "Email is already used by another user.";
        }
        $check_email->close();
    }

    // Update user information
    if (empty($errors)) {
        $update_user = $conn->prepare(
            "UPDATE users SET first_name = ?, last_name = ?, phone = ?, email = ? WHERE user_id = ?"
        );
        $update_user->bind_param("ssssi", $first_name, $last_name, $phone, $email, $_SESSION['user_id']);
        
        if ($update_user->execute()) {
            $success = true;
            // Update user array
            $user['first_name'] = $first_name;
            $user['last_name'] = $last_name;
            $user['phone'] = $phone;
            $user['email'] = $email;

            // Log activity
            $action = "Profile updated";
            $ip = $_SERVER['REMOTE_ADDR'];
            $log_activity = $conn->prepare("INSERT INTO activity_log (user_id, action, description, ip_address) VALUES (?, ?, ?, ?)");
            $log_activity->bind_param("isss", $_SESSION['user_id'], $action, $action, $ip);
            $log_activity->execute();
            $log_activity->close();
        } else {
            $errors[] = "Error updating profile. Please try again.";
        }
        $update_user->close();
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
                    <li><a href="profile.php" class="active">My Profile</a></li>
                    <li><a href="order_history.php">Order History</a></li>
                    <li><a href="change_password.php">Change Password</a></li>
                </ul>
            </aside>

            <!-- Main Content -->
            <div class="content">
                <div style="margin-bottom: 30px;">
                    <h1>My Profile</h1>
                    <p style="color: var(--text-light);">View and update your profile information</p>
                </div>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <strong>Success!</strong> Your profile has been updated successfully.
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
                        <h3>Personal Information</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="profile.php">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="first_name">First Name *</label>
                                    <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="last_name">Last Name *</label>
                                    <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="email">Email *</label>
                                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="phone">Phone Number *</label>
                                    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="username">Username</label>
                                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                                    <small style="color: var(--text-light);">Username cannot be changed</small>
                                </div>
                                <div class="form-group">
                                    <label for="sex">Sex</label>
                                    <input type="text" id="sex" name="sex" value="<?php echo htmlspecialchars($user['sex']); ?>" disabled>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="user_type">Account Type</label>
                                    <input type="text" id="user_type" name="user_type" value="<?php echo ucfirst($user['user_type']); ?>" disabled>
                                </div>
                                <div class="form-group">
                                    <label for="user_status">Account Status</label>
                                    <input type="text" id="user_status" name="user_status" value="<?php echo ucfirst($user['user_status']); ?>" disabled>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="created_at">Member Since</label>
                                    <input type="text" id="created_at" name="created_at" value="<?php echo date('F j, Y', strtotime($user['created_at'])); ?>" disabled>
                                </div>
                            </div>

                            <div class="button-group">
                                <input type="submit" value="Update Profile" class="btn-primary">
                                <a href="index.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>
