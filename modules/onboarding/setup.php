<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager']);
$page_title = 'Setup Onboarding';
$company_id = get_company_id();

$emp_id = intval($_GET['employee_id'] ?? $_POST['employee_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/onboarding/setup.php'); }
    $action = $_POST['action'] ?? '';

    if ($action === 'apply_template') {
        $template_id = intval($_POST['template_id'] ?? 0);
        $emp_id = intval($_POST['employee_id'] ?? 0);
        $emp = db_query_one($conn, "SELECT date_of_joining FROM employees WHERE id=? AND company_id=?", [$emp_id, $company_id], 'ii');
        $tasks = db_query($conn, "SELECT * FROM onboarding_tasks WHERE template_id=? AND company_id=? AND employee_id IS NULL ORDER BY sort_order", [$template_id, $company_id], 'ii');
        $count = 0;
        foreach ($tasks as $t) {
            $due = date('Y-m-d', strtotime($emp['date_of_joining'] . " +{$t['due_days']} days"));
            $stmt = mysqli_prepare($conn, "INSERT INTO onboarding_tasks (company_id, employee_id, template_id, title, description, category, due_date, due_days, sort_order, status, created_at) VALUES (?,?,?,?,?,?,?,?,?,'pending',NOW())");
            mysqli_stmt_bind_param($stmt, "iiissssii", $company_id, $emp_id, $template_id, $t['title'], $t['description'], $t['category'], $due, $t['due_days'], $t['sort_order']);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            $count++;
        }
        audit_log($conn, 'create', 'onboarding', "Applied template to employee ID: $emp_id. Tasks: $count");
        flash('success', "$count onboarding tasks created.");
        redirect(APP_URL . '/modules/onboarding/setup.php?employee_id=' . $emp_id);
    } elseif ($action === 'update_task') {
        $task_id = intval($_POST['task_id'] ?? 0);
        $status = $_POST['status'] ?? 'pending';
        if (empty($status)) $status = 'pending';
        $completed = ($status === 'completed') ? date('Y-m-d H:i:s') : null;
        $stmt = mysqli_prepare($conn, "UPDATE onboarding_tasks SET status=?, completed_at=?, updated_at=NOW() WHERE id=? AND company_id=?");
        mysqli_stmt_bind_param($stmt, "ssii", $status, $completed, $task_id, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        flash('success', 'Task updated.');
        redirect(APP_URL . '/modules/onboarding/setup.php?employee_id=' . $emp_id);
    }
}

$employees = db_query($conn, "SELECT id, first_name, last_name, employee_code FROM employees WHERE company_id=? AND is_active=1 ORDER BY first_name", [$company_id], 'i');
$templates = db_query($conn, "SELECT id, name FROM onboarding_templates WHERE company_id=? AND is_active=1 ORDER BY name", [$company_id], 'i');

$emp_tasks = [];
$employee = null;
if ($emp_id) {
    $employee = db_query_one($conn, "SELECT * FROM employees WHERE id=? AND company_id=?", [$emp_id, $company_id], 'ii');
    $emp_tasks = db_query($conn, "SELECT * FROM onboarding_tasks WHERE employee_id=? AND company_id=? ORDER BY sort_order, due_date", [$emp_id, $company_id], 'ii');
}

include __DIR__ . '/../../includes/header.php';
?>
<div class="card mb-3">
    <div class="card-header"><h3>Setup Onboarding</h3></div>
    <div class="card-body">
        <form method="GET" class="filter-bar">
            <div class="form-group"><select name="employee_id" class="form-control" required><option value="">Select Employee</option><?php foreach($employees as $emp): ?><option value="<?php echo $emp['id']; ?>" <?php echo $emp_id==$emp['id']?'selected':''; ?>><?php echo sanitize_output($emp['first_name'].' '.$emp['last_name'].' ('.$emp['employee_code'].')'); ?></option><?php endforeach; ?></select></div>
            <button type="submit" class="btn btn-primary btn-sm">Load</button>
        </form>
    </div>
</div>

<?php if ($employee): ?>
<div class="card mb-3">
    <div class="card-header"><h3>Apply Template</h3></div>
    <div class="card-body">
        <form method="POST" class="filter-bar"><?php echo csrf_field(); ?><input type="hidden" name="action" value="apply_template"><input type="hidden" name="employee_id" value="<?php echo $emp_id; ?>">
            <div class="form-group"><select name="template_id" class="form-control" required><option value="">Select Template</option><?php foreach($templates as $t): ?><option value="<?php echo $t['id']; ?>"><?php echo sanitize_output($t['name']); ?></option><?php endforeach; ?></select></div>
            <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm('Apply this template?')">Apply</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3>Tasks for <?php echo sanitize_output($employee['first_name'].' '.$employee['last_name']); ?></h3></div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>#</th><th>Task</th><th>Category</th><th>Due Date</th><th>Status</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($emp_tasks as $i => $t): ?>
        <tr>
            <td><?php echo $i + 1; ?></td>
            <td><strong><?php echo sanitize_output($t['title']); ?></strong><?php if ($t['description']): ?><br><small class="text-muted"><?php echo sanitize_output($t['description']); ?></small><?php endif; ?></td>
            <td><?php echo ucfirst($t['category']); ?></td>
            <td><?php echo $t['due_date'] ? format_date($t['due_date']) : '-'; ?></td>
            <td><span class="badge badge-<?php echo $t['status']==='completed'?'success':($t['status']==='in_progress'?'info':'warning'); ?>"><?php echo ucfirst(str_replace('_',' ',$t['status'])); ?></span></td>
            <td>
                <form method="POST" style="display:inline"><?php echo csrf_field(); ?><input type="hidden" name="action" value="update_task"><input type="hidden" name="task_id" value="<?php echo $t['id']; ?>"><input type="hidden" name="employee_id" value="<?php echo $emp_id; ?>">
                    <select name="status" class="form-control" style="width:auto;display:inline" onchange="this.form.submit()">
                        <?php foreach(['pending','in_progress','completed'] as $s): ?><option value="<?php echo $s; ?>" <?php echo $t['status']===$s?'selected':''; ?>><?php echo ucfirst(str_replace('_',' ',$s)); ?></option><?php endforeach; ?>
                    </select>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($emp_tasks)): ?><tr><td colspan="6" class="text-center text-muted">No tasks. Apply a template above.</td></tr><?php endif; ?>
        </tbody></table>
    </div>
</div>
<?php endif; ?>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
