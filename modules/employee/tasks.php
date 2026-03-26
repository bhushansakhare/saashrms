<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['employee','company_admin','hr_manager','department_manager','finance_admin']);
$page_title = 'My Tasks';
$company_id = get_company_id();
$emp_id = get_employee_id();

// For non-employee roles: look up employee_id from users table if not in session
if (!$emp_id) {
    $user_emp = db_query_one($conn, "SELECT id FROM employees WHERE user_id=? AND company_id=?", [get_user_id(), $company_id], 'ii');
    if ($user_emp) {
        $emp_id = $user_emp['id'];
    }
}
// Auto-create employee record from user data if still not found
if (!$emp_id) {
    $udata = db_query_one($conn, "SELECT * FROM users WHERE id=? AND company_id=?", [get_user_id(), $company_id], 'ii');
    if ($udata) {
        $emp_code = generate_employee_code($conn, $company_id);
        $stmt = mysqli_prepare($conn, "INSERT INTO employees (company_id, employee_code, first_name, last_name, email, phone, date_of_joining, employment_type, employment_status, is_active, user_id, created_at) VALUES (?,?,?,?,?,?,CURDATE(),'full_time','active',1,?,NOW())");
        $uid = get_user_id();
        mysqli_stmt_bind_param($stmt, "isssssi", $company_id, $emp_code, $udata['first_name'], $udata['last_name'], $udata['email'], $udata['phone'], $uid);
        mysqli_stmt_execute($stmt);
        $emp_id = mysqli_stmt_insert_id($stmt);
        mysqli_stmt_close($stmt);
        $stmt2 = mysqli_prepare($conn, "UPDATE users SET employee_id=? WHERE id=?");
        mysqli_stmt_bind_param($stmt2, "ii", $emp_id, $uid);
        mysqli_stmt_execute($stmt2); mysqli_stmt_close($stmt2);
    } else {
        flash('error', 'No employee record linked to your account. Please contact the administrator.');
        redirect(APP_URL . '/modules/company/dashboard.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $task_id = intval($_POST['task_id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $progress = intval($_POST['progress'] ?? 0);
        if ($task_id && $status) {
            $completed_at_val = ($status === 'completed') ? date('Y-m-d H:i:s') : null;
            $stmt = mysqli_prepare($conn, "UPDATE tasks SET status=?, progress=?, completed_at=?, updated_at=NOW() WHERE id=? AND assigned_to=? AND company_id=?");
            mysqli_stmt_bind_param($stmt, "sissii", $status, $progress, $completed_at_val, $task_id, $emp_id, $company_id);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            flash('success', 'Task updated.');
        }
    }
    redirect(APP_URL . '/modules/employee/tasks.php');
}

$tasks = db_query($conn, "SELECT * FROM tasks WHERE assigned_to=? AND company_id=? ORDER BY FIELD(status,'in_progress','pending','on_hold','completed','cancelled'), FIELD(priority,'urgent','high','medium','low')", [$emp_id, $company_id], 'ii');

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>My Tasks (<?php echo count($tasks); ?>)</h3></div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>Task</th><th>Priority</th><th>Due</th><th>Status</th><th>Progress</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($tasks as $t): ?>
        <tr>
            <td><strong><?php echo sanitize_output($t['title']); ?></strong><?php if ($t['description']): ?><br><small class="text-muted"><?php echo sanitize_output(truncate_text($t['description'], 50)); ?></small><?php endif; ?></td>
            <td><span class="badge badge-<?php echo $t['priority']==='urgent'||$t['priority']==='high'?'danger':($t['priority']==='medium'?'warning':'info'); ?>"><?php echo ucfirst($t['priority']); ?></span></td>
            <td><?php echo $t['due_date'] ? format_date($t['due_date']) : '-'; ?></td>
            <td><span class="badge badge-<?php echo $t['status']==='completed'?'success':($t['status']==='in_progress'?'info':'warning'); ?>"><?php echo ucfirst(str_replace('_',' ',$t['status'])); ?></span></td>
            <td><div class="progress-bar" style="width:60px"><div class="progress-fill" style="width:<?php echo $t['progress']; ?>%"></div></div></td>
            <td>
                <?php if ($t['status'] !== 'completed' && $t['status'] !== 'cancelled'): ?>
                <form method="POST" style="display:inline"><?php echo csrf_field(); ?><input type="hidden" name="task_id" value="<?php echo $t['id']; ?>">
                    <select name="status" class="form-control" style="width:auto;display:inline">
                        <?php foreach(['pending','in_progress','completed'] as $s): ?><option value="<?php echo $s; ?>" <?php echo $t['status']===$s?'selected':''; ?>><?php echo ucfirst(str_replace('_',' ',$s)); ?></option><?php endforeach; ?>
                    </select>
                    <input type="number" name="progress" value="<?php echo $t['progress']; ?>" class="form-control" style="width:60px;display:inline" min="0" max="100">
                    <button class="btn btn-sm btn-primary">Update</button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($tasks)): ?><tr><td colspan="6" class="text-center text-muted">No tasks assigned</td></tr><?php endif; ?>
        </tbody></table>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
