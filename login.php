<?php
require_once __DIR__ . '/includes/init.php';

if (is_logged_in()) {
    redirect(APP_URL . '/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        flash('error', 'Invalid security token. Please try again.');
        redirect(APP_URL . '/login.php');
    }

    $email = sanitize_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        flash('error', 'Please enter both email and password.');
        redirect(APP_URL . '/login.php');
    }

    // Fetch user
    $stmt = mysqli_prepare($conn, "SELECT u.*, c.is_active as company_active, c.name as company_name FROM users u LEFT JOIN companies c ON u.company_id = c.id WHERE u.email = ? AND u.is_active = 1 LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$user || !verify_password($password, $user['password'])) {
        flash('error', 'Invalid email or password.');
        redirect(APP_URL . '/login.php');
    }

    // Check company is active (for non-super admins)
    if ($user['role'] !== 'super_admin' && $user['company_id']) {
        if (empty($user['company_active'])) {
            flash('error', 'Your company account is deactivated. Contact administrator.');
            redirect(APP_URL . '/login.php');
        }
    }

    // Update last login
    $stmt = mysqli_prepare($conn, "UPDATE users SET last_login = NOW() WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $user['id']);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // Set session
    set_user_session($user);

    // Audit log
    audit_log($conn, 'login', 'auth', 'User logged in: ' . $user['email']);

    flash('success', 'Welcome back, ' . $user['first_name'] . '!');
    redirect(APP_URL . '/index.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo APP_NAME; ?></title>
    <link rel="icon" type="image/svg+xml" href="<?php echo APP_URL; ?>/assets/images/favicon.svg">
    <link rel="icon" type="image/x-icon" href="<?php echo APP_URL; ?>/assets/images/favicon.ico">
    <link rel="shortcut icon" href="<?php echo APP_URL; ?>/assets/images/favicon.ico" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/style.css">
</head>
<body>
<div class="login-container">
    <div class="login-card">
        <div class="login-logo">
            <h1>HRMS</h1>
            <p>SaaS Platform</p>
        </div>
        <h2 class="login-title">Sign In</h2>
        <?php echo display_flash(); ?>
        <form method="POST" action="" id="loginForm">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" required placeholder="Enter your email" value="<?php echo sanitize_output($_POST['email'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div style="position:relative;">
                    <input type="password" id="password" name="password" class="form-control" required placeholder="Enter your password">
                    <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password')">Show</button>
                </div>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary w-100">Sign In</button>
            </div>
        </form>
        <div class="login-footer text-center text-muted">
            <small><?php echo APP_NAME; ?> v<?php echo APP_VERSION; ?></small>
        </div>
    </div>
</div>
<script src="<?php echo APP_URL; ?>/assets/js/app.js"></script>
</body>
</html>
