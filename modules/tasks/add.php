<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager','department_manager','finance_admin']);
$page_title = 'New Task';
$company_id = get_company_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/tasks/add.php'); }

    $title = sanitize_input($_POST['title'] ?? '');
    $desc = sanitize_input($_POST['description'] ?? '');
    $assigned_to = intval($_POST['assigned_to'] ?? 0) ?: null;
    $priority = $_POST['priority'] ?? 'medium';
    if (empty($priority)) $priority = 'medium';
    $due = $_POST['due_date'] ?? null; if (empty($due)) $due = null;
    $created_by = get_user_id();

    $start_date = $_POST['start_date'] ?? null; if (empty($start_date)) $start_date = null;
    $is_recurring = !empty($_POST['is_recurring']) ? 1 : 0;
    $recurrence_pattern = sanitize_input($_POST['recurrence_pattern'] ?? '');
    if (empty($recurrence_pattern) || !$is_recurring) $recurrence_pattern = null;

    if ($title) {
        $stmt = mysqli_prepare($conn, "INSERT INTO tasks (company_id, title, description, assigned_to, priority, start_date, due_date, is_recurring, recurrence_pattern, status, progress, created_by, created_at) VALUES (?,?,?,?,?,?,?,?,?,'pending',0,?,NOW())");
        mysqli_stmt_bind_param($stmt, "ississsisi", $company_id, $title, $desc, $assigned_to, $priority, $start_date, $due, $is_recurring, $recurrence_pattern, $created_by);
        mysqli_stmt_execute($stmt);
        $task_id = mysqli_stmt_insert_id($stmt);
        mysqli_stmt_close($stmt);

        if ($assigned_to) {
            $emp = db_query_one($conn, "SELECT user_id FROM employees WHERE id=?", [$assigned_to], 'i');
            if ($emp && $emp['user_id']) {
                create_notification($conn, $emp['user_id'], 'New Task Assigned', "Task: $title", 'info', 'tasks', $task_id);
            }
        }

        audit_log($conn, 'create', 'tasks', "Created task: $title (ID: $task_id)");
        flash('success', 'Task created.');
        redirect(APP_URL . '/modules/tasks/view.php?id=' . $task_id);
    }
    flash('error', 'Title is required.');
    redirect(APP_URL . '/modules/tasks/add.php');
}

$employees = db_query($conn, "SELECT id, first_name, last_name, employee_code FROM employees WHERE company_id=? AND is_active=1 ORDER BY first_name", [$company_id], 'i');
include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>New Task</h3></div>
    <div class="card-body">
        <form method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group"><label class="form-label">Title *</label><input type="text" name="title" class="form-control" required></div>
            <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
            <div class="form-row">
                <div class="form-col"><div class="form-group"><label class="form-label">Assign To</label><select name="assigned_to" class="form-control"><option value="">Unassigned</option><?php foreach($employees as $emp): ?><option value="<?php echo $emp['id']; ?>"><?php echo sanitize_output($emp['first_name'].' '.$emp['last_name']); ?></option><?php endforeach; ?></select></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">Priority</label><select name="priority" class="form-control"><option value="low">Low</option><option value="medium" selected>Medium</option><option value="high">High</option><option value="urgent">Urgent</option></select></div></div>
            </div>
            <div class="form-row">
                <div class="form-col"><div class="form-group"><label class="form-label">Start Date</label><input type="date" name="start_date" class="form-control"></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">Due Date</label><input type="date" name="due_date" class="form-control"></div></div>
            </div>
            <div class="form-row">
                <div class="form-col"><div class="form-group"><label class="form-label">Recurring Task</label><div class="form-check"><input type="checkbox" name="is_recurring" value="1" id="isRecurring" onchange="document.getElementById('recurrenceField').style.display=this.checked?'block':'none'"> <label for="isRecurring">This is a recurring task</label></div></div></div>
                <div class="form-col"><div class="form-group" id="recurrenceField" style="display:none"><label class="form-label">Recurrence Type</label><select name="recurrence_pattern" class="form-control"><option value="">Select</option><option value="daily">Daily</option><option value="weekly">Weekly</option><option value="monthly">Monthly</option><option value="quarterly">Quarterly</option><option value="yearly">Yearly</option></select></div></div>
            </div>
            <div class="btn-group"><button type="submit" class="btn btn-primary">Create Task</button><a href="<?php echo APP_URL; ?>/modules/tasks/list.php" class="btn btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
