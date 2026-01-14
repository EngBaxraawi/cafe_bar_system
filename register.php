<?php
/**
 * User Registration Page
 * Café/Bar Management System
 * 
 * Allows new users to create an account
 */

session_start();
require_once 'config.php';

$page_title = 'Register';

// Initialize variables
$errors = [];
$success = false;
$form_data = [];

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input
    $first_name = sanitize($_POST['first_name'] ?? '');
    $last_name = sanitize($_POST['last_name'] ?? '');
    $sex = sanitize($_POST['sex'] ?? '');
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $phone = sanitize($_POST['phone'] ?? '');
    $email = sanitize($_POST['email'] ?? '');

    // Store form data for re-display
    $form_data = [
        'first_name' => $first_name,
        'last_name' => $last_name,
        'sex' => $sex,
        'username' => $username,
        'phone' => $phone,
        'email' => $email
    ];

    // Validation
    if (empty($first_name)) {
        $errors[] = "First name is required.";
    }
    if (empty($last_name)) {
        $errors[] = "Last name is required.";
    }
    if (empty($sex)) {
        $errors[] = "Sex is required.";
    }
    if (empty($username)) {
        $errors[] = "Username is required.";
    } elseif (strlen($username) < 4) {
        $errors[] = "Username must be at least 4 characters long.";
    }
    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long.";
    }
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!validateEmail($email)) {
        $errors[] = "Invalid email format.";
    }
    if (empty($phone)) {
        $errors[] = "Phone number is required.";
    }

    // Check if username already exists
    if (empty($errors)) {
        $check_username = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
        $check_username->bind_param("s", $username);
        $check_username->execute();
        if ($check_username->get_result()->num_rows > 0) {
            $errors[] = "Username already exists. Please choose another.";
        }
        $check_username->close();
    }

    // Check if email already exists
    if (empty($errors)) {
        $check_email = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $check_email->bind_param("s", $email);
        $check_email->execute();
        if ($check_email->get_result()->num_rows > 0) {
            $errors[] = "Email already exists. Please use another.";
        }
        $check_email->close();
    }

    // If no errors, insert user
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        
        $insert_user = $conn->prepare(
            "INSERT INTO users (first_name, last_name, sex, username, password, phone, email, user_type, user_status) 
             VALUES (?, ?, ?, ?, ?, ?, ?, 'customer', 'active')"
        );
        $insert_user->bind_param("sssssss", $first_name, $last_name, $sex, $username, $hashed_password, $phone, $email);
        
        if ($insert_user->execute()) {
            $success = true;
            $form_data = [];
            // Log activity
            $user_id = $insert_user->insert_id;
            $activity = "User registered successfully";
            $ip = $_SERVER['REMOTE_ADDR'];
            $log_activity = $conn->prepare("INSERT INTO activity_log (user_id, action, description, ip_address) VALUES (?, ?, ?, ?)");
            $log_activity->bind_param("isss", $user_id, $activity, $activity, $ip);
            $log_activity->execute();
            $log_activity->close();
        } else {
            $errors[] = "Error creating account. Please try again.";
        }
        $insert_user->close();
    }
}
?>
<?php include 'header.php'; ?>

<main>
    <div class="auth-container">
        <div class="auth-header">
            <h1>Create Account</h1>
            <p>Join our café/bar community today</p>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <strong>Success!</strong> Your account has been created successfully. You can now <a href="login.php">login here</a>.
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

        <form method="POST" action="register.php">
            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">First Name *</label>
                    <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($form_data['first_name'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="last_name">Last Name *</label>
                    <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($form_data['last_name'] ?? ''); ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="sex">Sex *</label>
                <select id="sex" name="sex" required>
                    <option value="">-- Select --</option>
                    <option value="Male" <?php echo ($form_data['sex'] ?? '') === 'Male' ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo ($form_data['sex'] ?? '') === 'Female' ? 'selected' : ''; ?>>Female</option>
                    <option value="Other" <?php echo ($form_data['sex'] ?? '') === 'Other' ? 'selected' : ''; ?>>Other</option>
                </select>
            </div>

            <div class="form-group">
                <label for="username">Username *</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($form_data['username'] ?? ''); ?>" required>
                <small style="color: var(--text-light);">Minimum 4 characters</small>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password" required>
                    <small style="color: var(--text-light);">Minimum 6 characters</small>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm Password *</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number *</label>
                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($form_data['phone'] ?? ''); ?>" required>
            </div>

            <div class="button-group">
                <input type="submit" value="Register" class="btn-primary">
                <input type="reset" value="Clear">
            </div>
        </form>

        <div class="auth-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>
