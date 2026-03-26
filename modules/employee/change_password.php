<?php
require_once __DIR__ . '/../../includes/init.php';
require_login();
$page_title = 'Change Password';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/employee/change_password.php'); }

    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $user_id = get_user_id();

    $user = db_query_one($conn, "SELECT password FROM users WHERE id=?", [$user_id], 'i');
    if (!$user || !verify_password($current, $user['password'])) {
        flash('error', 'Current password is incorrect.');
    } elseif (strlen($new) < 8) {
        flash('error', 'New password must be at least 8 characters.');
    } elseif ($new !== $confirm) {
        flash('error', 'New passwords do not match.');
    } else {
        $hash = hash_password($new);
        $stmt = mysqli_prepare($conn, "UPDATE users SET password=?, updated_at=NOW() WHERE id=?");
        mysqli_stmt_bind_param($stmt, "si", $hash, $user_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        audit_log($conn, 'update', 'users', "Changed password");
        flash('success', 'Password changed successfully.');
    }
    redirect(APP_URL . '/modules/employee/change_password.php');
}

include __DIR__ . '/../../includes/header.php';
?>
<div class="card" style="max-width:500px">
    <div class="card-header"><h3>Change Password</h3></div>
    <div class="card-body">
        <form method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group"><label class="form-label">Current Password *</label><input type="password" name="current_password" class="form-control" required></div>
            <div class="form-group"><label class="form-label">New Password *</label><input type="password" name="new_password" class="form-control" required minlength="8"></div>
            <div class="form-group"><label class="form-label">Confirm New Password *</label><input type="password" name="confirm_password" class="form-control" required></div>
            <button type="submit" class="btn btn-primary">Change Password</button>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
