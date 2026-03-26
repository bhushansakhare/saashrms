<?php
/**
 * Security functions: CSRF, XSS, audit, file upload, notifications
 */

function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function csrf_field() {
    $token = generate_csrf_token();
    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

function sanitize_input($data) {
    if (is_array($data)) {
        return array_map('sanitize_input', $data);
    }
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

function sanitize_output($data) {
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}

function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validate_phone($phone) {
    return preg_match('/^[+]?[\d\s\-()]{7,20}$/', $phone);
}

function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
}

function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

function audit_log($conn, $action_type, $module, $description, $old_values = null, $new_values = null) {
    $company_id = isset($_SESSION['company_id']) ? $_SESSION['company_id'] : null;
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $old_json = $old_values ? json_encode($old_values) : null;
    $new_json = $new_values ? json_encode($new_values) : null;

    $stmt = mysqli_prepare($conn, "INSERT INTO audit_logs (company_id, user_id, action_type, module, description, ip_address, old_values, new_values, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "iissssss", $company_id, $user_id, $action_type, $module, $description, $ip_address, $old_json, $new_json);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

function system_log($conn, $level, $message, $file = '', $line = 0, $context = '') {
    if (!$conn) return;
    $stmt = mysqli_prepare($conn, "INSERT INTO system_logs (level, message, file, line, context, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssis", $level, $message, $file, $line, $context);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

function validate_file_upload($file, $allowed_types = [], $max_size = null) {
    if ($max_size === null) $max_size = MAX_FILE_SIZE;
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'File exceeds server limit.',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds form limit.',
            UPLOAD_ERR_PARTIAL => 'File partially uploaded.',
            UPLOAD_ERR_NO_FILE => 'No file uploaded.',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temp folder.',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file.',
        ];
        return ['success' => false, 'error' => $errors[$file['error']] ?? 'Unknown upload error.'];
    }
    if ($file['size'] > $max_size) {
        return ['success' => false, 'error' => 'File size exceeds ' . round($max_size / 1024 / 1024, 1) . 'MB limit.'];
    }
    if (!empty($allowed_types)) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed_types)) {
            return ['success' => false, 'error' => 'File type .' . $ext . ' is not allowed.'];
        }
    }
    return ['success' => true];
}

function handle_file_upload($file, $destination_dir, $allowed_types = [], $max_size = null) {
    $validation = validate_file_upload($file, $allowed_types, $max_size);
    if (!$validation['success']) {
        return $validation;
    }
    if (!is_dir($destination_dir)) {
        mkdir($destination_dir, 0755, true);
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = uniqid('file_', true) . '.' . $ext;
    $filepath = rtrim($destination_dir, '/\\') . '/' . $filename;

    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'path' => $filepath, 'filename' => $filename];
    }
    return ['success' => false, 'error' => 'Failed to move uploaded file.'];
}

function create_notification($conn, $user_id, $title, $message, $type = 'info', $module = '', $reference_id = null) {
    $company_id = isset($_SESSION['company_id']) ? $_SESSION['company_id'] : null;
    $stmt = mysqli_prepare($conn, "INSERT INTO notifications (company_id, user_id, title, message, type, module, reference_id, is_read, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, 0, NOW())");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "iissssi", $company_id, $user_id, $title, $message, $type, $module, $reference_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

/**
 * Send notification to all users with specific roles in the same company.
 * Excludes the current user (the one triggering the action).
 */
function notify_role($conn, $roles, $title, $message, $type = 'info', $module = '', $reference_id = null) {
    $company_id = isset($_SESSION['company_id']) ? $_SESSION['company_id'] : null;
    $current_user = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
    if (!$company_id) return;

    if (is_string($roles)) $roles = [$roles];
    $placeholders = implode(',', array_fill(0, count($roles), '?'));
    $types_str = 'i' . str_repeat('s', count($roles));
    $params = array_merge([$company_id], $roles);

    $users = db_query($conn, "SELECT id FROM users WHERE company_id=? AND role IN ($placeholders) AND is_active=1", $params, $types_str);
    if ($users && is_array($users)) {
        foreach ($users as $u) {
            if ($u['id'] != $current_user) {
                create_notification($conn, $u['id'], $title, $message, $type, $module, $reference_id);
            }
        }
    }
}

/**
 * Send notification to a specific employee's user account.
 */
function notify_employee($conn, $employee_id, $title, $message, $type = 'info', $module = '', $reference_id = null) {
    $emp = db_query_one($conn, "SELECT user_id FROM employees WHERE id=?", [$employee_id], 'i');
    if ($emp && $emp['user_id']) {
        create_notification($conn, $emp['user_id'], $title, $message, $type, $module, $reference_id);
    }
}

/**
 * Send notification to an employee's reporting manager.
 */
function notify_manager($conn, $employee_id, $title, $message, $type = 'info', $module = '', $reference_id = null) {
    $emp = db_query_one($conn, "SELECT reporting_manager_id FROM employees WHERE id=?", [$employee_id], 'i');
    if ($emp && $emp['reporting_manager_id']) {
        $mgr = db_query_one($conn, "SELECT user_id FROM employees WHERE id=?", [$emp['reporting_manager_id']], 'i');
        if ($mgr && $mgr['user_id']) {
            create_notification($conn, $mgr['user_id'], $title, $message, $type, $module, $reference_id);
        }
    }
}
