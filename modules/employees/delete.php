<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager']);
$company_id = get_company_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/employees/list.php'); }
    $id = intval($_POST['id'] ?? 0);
    $employee = db_query_one($conn, "SELECT * FROM employees WHERE id=? AND company_id=?", [$id, $company_id], 'ii');
    if ($employee) {
        $stmt = mysqli_prepare($conn, "UPDATE employees SET is_active=0, employment_status='terminated', updated_at=NOW() WHERE id=? AND company_id=?");
        mysqli_stmt_bind_param($stmt, "ii", $id, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);

        if ($employee['user_id']) {
            $stmt = mysqli_prepare($conn, "UPDATE users SET is_active=0, updated_at=NOW() WHERE id=?");
            mysqli_stmt_bind_param($stmt, "i", $employee['user_id']);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        }

        audit_log($conn, 'delete', 'employees', "Deactivated employee: {$employee['first_name']} {$employee['last_name']} (ID: $id)");
        flash('success', 'Employee deactivated successfully.');
    } else {
        flash('error', 'Employee not found.');
    }
}
redirect(APP_URL . '/modules/employees/list.php');
