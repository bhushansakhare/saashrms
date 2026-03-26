<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager']);
$page_title = 'Onboarding Templates';
$company_id = get_company_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/onboarding/templates.php'); }
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = sanitize_input($_POST['name'] ?? '');
        $desc = sanitize_input($_POST['description'] ?? '');
        $dept_id = intval($_POST['department_id'] ?? 0) ?: null;
        if ($name) {
            $stmt = mysqli_prepare($conn, "INSERT INTO onboarding_templates (company_id, name, description, department_id, is_active, created_at) VALUES (?,?,?,?,1,NOW())");
            mysqli_stmt_bind_param($stmt, "issi", $company_id, $name, $desc, $dept_id);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            flash('success', 'Template created. Add tasks to it.');
        }
    } elseif ($action === 'add_task') {
        $template_id = intval($_POST['template_id'] ?? 0);
        $title = sanitize_input($_POST['title'] ?? '');
        $desc = sanitize_input($_POST['description'] ?? '');
        $category = sanitize_input($_POST['category'] ?? 'general');
        $days = intval($_POST['due_days'] ?? 7);
        $order = intval($_POST['sort_order'] ?? 0);
        if ($title && $template_id) {
            $stmt = mysqli_prepare($conn, "INSERT INTO onboarding_tasks (company_id, template_id, title, description, category, due_days, sort_order, status, created_at) VALUES (?,?,?,?,?,?,?,'pending',NOW())");
            mysqli_stmt_bind_param($stmt, "iisssii", $company_id, $template_id, $title, $desc, $category, $days, $order);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            flash('success', 'Task added to template.');
        }
    } elseif ($action === 'delete_task') {
        $task_id = intval($_POST['task_id'] ?? 0);
        $stmt = mysqli_prepare($conn, "DELETE FROM onboarding_tasks WHERE id=? AND company_id=? AND employee_id IS NULL");
        mysqli_stmt_bind_param($stmt, "ii", $task_id, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        flash('success', 'Task removed.');
    }
    redirect(APP_URL . '/modules/onboarding/templates.php');
}

$templates = db_query($conn, "SELECT t.*, d.name as dept_name, (SELECT COUNT(*) FROM onboarding_tasks ot WHERE ot.template_id=t.id AND ot.employee_id IS NULL) as task_count FROM onboarding_templates t LEFT JOIN departments d ON t.department_id=d.id WHERE t.company_id=? ORDER BY t.name", [$company_id], 'i');
$departments = db_query($conn, "SELECT id, name FROM departments WHERE company_id=? AND is_active=1 ORDER BY name", [$company_id], 'i');

$template_id = intval($_GET['template_id'] ?? 0);
$template_tasks = [];
if ($template_id) {
    $template_tasks = db_query($conn, "SELECT * FROM onboarding_tasks WHERE template_id=? AND company_id=? AND employee_id IS NULL ORDER BY sort_order, id", [$template_id, $company_id], 'ii');
}

include __DIR__ . '/../../includes/header.php';
?>
<div class="card mb-3">
    <div class="card-header"><h3>Onboarding Templates</h3><button class="btn btn-sm btn-primary" onclick="openModal('addTplModal')">+ Add Template</button></div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>Template</th><th>Department</th><th>Tasks</th><th>Status</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($templates as $t): ?>
        <tr>
            <td><strong><?php echo sanitize_output($t['name']); ?></strong><?php if ($t['description']): ?><br><small class="text-muted"><?php echo sanitize_output($t['description']); ?></small><?php endif; ?></td>
            <td><?php echo sanitize_output($t['dept_name'] ?? 'All'); ?></td>
            <td><?php echo $t['task_count']; ?></td>
            <td><span class="badge badge-<?php echo $t['is_active']?'success':'danger'; ?>"><?php echo $t['is_active']?'Active':'Inactive'; ?></span></td>
            <td><a href="?template_id=<?php echo $t['id']; ?>" class="btn btn-sm btn-outline">Manage Tasks</a></td>
        </tr>
        <?php endforeach; ?>
        </tbody></table>
    </div>
</div>

<?php if ($template_id): $tpl = db_query_one($conn, "SELECT name FROM onboarding_templates WHERE id=? AND company_id=?", [$template_id, $company_id], 'ii'); ?>
<div class="card">
    <div class="card-header"><h3>Tasks: <?php echo sanitize_output($tpl['name'] ?? ''); ?></h3><button class="btn btn-sm btn-primary" onclick="openModal('addTaskModal')">+ Add Task</button></div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>#</th><th>Task</th><th>Category</th><th>Due Days</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($template_tasks as $i => $tt): ?>
        <tr>
            <td><?php echo $i + 1; ?></td>
            <td><strong><?php echo sanitize_output($tt['title']); ?></strong><?php if ($tt['description']): ?><br><small class="text-muted"><?php echo sanitize_output($tt['description']); ?></small><?php endif; ?></td>
            <td><?php echo ucfirst($tt['category']); ?></td>
            <td><?php echo $tt['due_days']; ?> days</td>
            <td><form method="POST" style="display:inline" onsubmit="return confirm('Remove?')"><?php echo csrf_field(); ?><input type="hidden" name="action" value="delete_task"><input type="hidden" name="task_id" value="<?php echo $tt['id']; ?>"><button class="btn btn-sm btn-danger">Remove</button></form></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($template_tasks)): ?><tr><td colspan="5" class="text-center text-muted">No tasks in this template</td></tr><?php endif; ?>
        </tbody></table>
    </div>
</div>

<div class="modal-overlay" id="addTaskModal">
    <div class="modal"><div class="modal-header"><h3>Add Task</h3><button class="modal-close" onclick="closeModal('addTaskModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="add_task"><input type="hidden" name="template_id" value="<?php echo $template_id; ?>">
        <div class="form-group"><label class="form-label">Task Title *</label><input type="text" name="title" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
        <div class="form-row">
            <div class="form-col"><div class="form-group"><label class="form-label">Category</label><select name="category" class="form-control"><option value="general">General</option><option value="hr">HR</option><option value="it">IT</option><option value="admin">Admin</option><option value="training">Training</option></select></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Due in Days</label><input type="number" name="due_days" class="form-control" value="7"></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Order</label><input type="number" name="sort_order" class="form-control" value="0"></div></div>
        </div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Add Task</button></div></form></div>
</div>
<?php endif; ?>

<div class="modal-overlay" id="addTplModal">
    <div class="modal"><div class="modal-header"><h3>Add Template</h3><button class="modal-close" onclick="closeModal('addTplModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="add">
        <div class="form-group"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
        <div class="form-group"><label class="form-label">Department</label><select name="department_id" class="form-control"><option value="">All Departments</option><?php foreach($departments as $d): ?><option value="<?php echo $d['id']; ?>"><?php echo sanitize_output($d['name']); ?></option><?php endforeach; ?></select></div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Create</button></div></form></div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
