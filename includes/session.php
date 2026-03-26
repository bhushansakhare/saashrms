<?php
/**
 * Session management with RBAC
 */

function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        flash('error', 'Please login to continue.');
        redirect(APP_URL . '/login.php');
    }
}

function require_role($roles) {
    require_login();
    if (is_string($roles)) {
        $roles = [$roles];
    }
    if (!in_array(get_user_role(), $roles)) {
        flash('error', 'You do not have permission to access this page.');
        redirect(APP_URL . '/index.php');
    }
}

function is_super_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'super_admin';
}

function is_company_user() {
    return isset($_SESSION['company_id']) && !empty($_SESSION['company_id']);
}

function get_user_id() {
    return $_SESSION['user_id'] ?? 0;
}

function get_company_id() {
    return $_SESSION['company_id'] ?? 0;
}

function get_user_role() {
    return $_SESSION['role'] ?? '';
}

function get_user_name() {
    $first = $_SESSION['first_name'] ?? '';
    $last = $_SESSION['last_name'] ?? '';
    return trim($first . ' ' . $last);
}

function get_employee_id() {
    return $_SESSION['employee_id'] ?? 0;
}

function set_user_session($user) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['company_id'] = $user['company_id'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['first_name'] = $user['first_name'];
    $_SESSION['last_name'] = $user['last_name'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['employee_id'] = $user['employee_id'] ?? null;
    $_SESSION['login_time'] = time();
}

function destroy_session() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}
