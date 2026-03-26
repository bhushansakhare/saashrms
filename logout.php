<?php
require_once __DIR__ . '/includes/init.php';

if (is_logged_in()) {
    audit_log($conn, 'logout', 'auth', 'User logged out: ' . ($_SESSION['email'] ?? ''));
}
destroy_session();
header("Location: " . APP_URL . "/login.php");
exit;
