<?php
/**
 * Forgot Password Page
 * Café/Bar Management System
 * 
 * Allows users to reset their password
 */

session_start();
require_once 'config.php';

$page_title = 'Forgot Password';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    redirectByRole();
}

$errors = [];
$success = false;
$email = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');

    // Validation
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!validateEmail($email)) {
        $errors[] = "Invalid email format.";
    }

    // Check if email exists
    if (empty($errors)) {
        $query = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $query->bind_param("s", $email);
        $query->execute();
        $result = $query->get_result();

        if ($result->num_rows === 1) {
            // In a real application, you would send a password reset email here
            // For now, we'll show a success message
            $success = true;
            $email = '';
            
            // Log activity
            $action = "Password reset requested";
            $ip = $_SERVER['REMOTE_ADDR'];
            $log_activity = $conn->prepare("INSERT INTO activity_log (user_id, action, description, ip_address) VALUES (?, ?, ?, ?)");
            $log_activity->bind_param("isss", $result->fetch_assoc()['user_id'], $action, $action, $ip);
            $log_activity->execute();
            $log_activity->close();
        } else {
            // Don't reveal if email exists for security reasons
            $success = true;
            $email = '';
        }
        $query->close();
    }
}
?>
<?php include 'header.php'; ?>

<main>
    <div class="auth-container">
        <div class="auth-header">
            <h1>Forgot Password</h1>
            <p>Reset your account password</p>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <strong>Success!</strong> If an account with this email exists, you will receive password reset instructions shortly. Please check your email inbox.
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

        <form method="POST" action="forgot_password.php">
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required autofocus>
                <small style="color: var(--text-light);">Enter the email address associated with your account</small>
            </div>

            <div class="button-group">
                <input type="submit" value="Send Reset Link" class="btn-primary btn-block">
            </div>
        </form>

        <div class="auth-link">
            <p>Remember your password? <a href="login.php">Login here</a></p>
            <p>Don't have an account? <a href="register.php">Register here</a></p>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>
