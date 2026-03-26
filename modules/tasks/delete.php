<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager']);
$company_id = get_company_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/tasks/list.php'); }
    $id = intval($_POST['id'] ?? 0);
    $task = db_query_one($conn, "SELECT * FROM tasks WHERE id=? AND company_id=?", [$id, $company_id], 'ii');
    if ($task) {
        $stmt = mysqli_prepare($conn, "DELETE FROM task_time_logs WHERE task_id=?");
        mysqli_stmt_bind_param($stmt, "i", $id); mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        $stmt = mysqli_prepare($conn, "DELETE FROM task_comments WHERE task_id=?");
        mysqli_stmt_bind_param($stmt, "i", $id); mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        $stmt = mysqli_prepare($conn, "DELETE FROM tasks WHERE id=? AND company_id=?");
        mysqli_stmt_bind_param($stmt, "ii", $id, $company_id); mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        audit_log($conn, 'delete', 'tasks', "Deleted task: {$task['title']} (ID: $id)");
        flash('success', 'Task deleted.');
    }
}
redirect(APP_URL . '/modules/tasks/list.php');
