<?php
/**
 * User Login Page
 * Café/Bar Management System
 * 
 * Authenticates users and creates sessions/cookies
 */

session_start();
require_once 'config.php';

$page_title = 'Login';

// Initialize variables
$errors = [];
$username = '';
$remember_me = false;

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    redirectByRole();
}

// Check for timeout message
$timeout_msg = '';
if (isset($_GET['timeout'])) {
    $timeout_msg = "Your session has expired. Please login again.";
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember_me = isset($_POST['remember_me']);

    // Validation
    if (empty($username)) {
        $errors[] = "Username is required.";
    }
    if (empty($password)) {
        $errors[] = "Password is required.";
    }

    // Check credentials
    if (empty($errors)) {
        $query = $conn->prepare("SELECT user_id, username, password, user_type, user_status FROM users WHERE username = ?");
        $query->bind_param("s", $username);
        $query->execute();
        $result = $query->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Check if account is active
            if ($user['user_status'] !== 'active') {
                $errors[] = "Your account is inactive. Please contact administrator.";
            } elseif (password_verify($password, $user['password'])) {
                // Password is correct
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_role'] = $user['user_role'];
                $_SESSION['last_activity'] = time();

                // Set remember me cookie if checked
                if ($remember_me) {
                    setcookie('remember_username', $username, time() + COOKIE_EXPIRE, '/');
                    setcookie('user_id', $user['user_id'], time() + COOKIE_EXPIRE, '/');
                }

                // Log activity
                $action = "User logged in";
                $ip = $_SERVER['REMOTE_ADDR'];
                $log_activity = $conn->prepare("INSERT INTO activity_log (user_id, action, description, ip_address) VALUES (?, ?, ?, ?)");
                $log_activity->bind_param("isss", $user['user_id'], $action, $action, $ip);
                $log_activity->execute();
                $log_activity->close();

                // Redirect based on role
                redirectByRole();
            } else {
                $errors[] = "Invalid username or password.";
            }
        } else {
            $errors[] = "Invalid username or password.";
        }
        $query->close();
    }
}

// Check for remember me cookie
if (isset($_COOKIE['remember_username']) && empty($username)) {
    $username = $_COOKIE['remember_username'];
    $remember_me = true;
}
?>
<?php include 'header.php'; ?>

<main>
    <div class="auth-container">
        <div class="auth-header">
            <h1>Login</h1>
            <p>Access your account</p>
        </div>

        <?php if ($timeout_msg): ?>
            <div class="alert alert-warning">
                <?php echo htmlspecialchars($timeout_msg); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <strong>Login Failed:</strong>
                <ul style="margin-top: 10px;">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="username">Username *</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password *</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="remember-me">
                <input type="checkbox" id="remember_me" name="remember_me" <?php echo $remember_me ? 'checked' : ''; ?>>
                <label for="remember_me" style="margin: 0;">Remember me</label>
            </div>

            <div class="button-group">
                <input type="submit" value="Login" class="btn-primary btn-block">
            </div>
        </form>

        <div class="auth-link">
            <p>Don't have an account? <a href="register.php">Register here</a></p>
            <p><a href="forgot_password.php">Forgot your password?</a></p>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>
