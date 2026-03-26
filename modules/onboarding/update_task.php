<?php
require_once __DIR__ . '/../../includes/init.php';
require_login();
$company_id = get_company_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/employee/dashboard.php'); }

    $task_id = intval($_POST['task_id'] ?? 0);
    $status = $_POST['status'] ?? 'pending';
    if (empty($status)) $status = 'pending';
    $emp_id = get_employee_id();

    $task = db_query_one($conn, "SELECT * FROM onboarding_tasks WHERE id=? AND company_id=? AND employee_id=?", [$task_id, $company_id, $emp_id], 'iii');
    if ($task) {
        $completed = ($status === 'completed') ? date('Y-m-d H:i:s') : null;
        $stmt = mysqli_prepare($conn, "UPDATE onboarding_tasks SET status=?, completed_at=?, updated_at=NOW() WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssi", $status, $completed, $task_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        flash('success', 'Task updated.');
    }
}

$ref = $_SERVER['HTTP_REFERER'] ?? APP_URL . '/modules/employee/dashboard.php';
redirect($ref);
