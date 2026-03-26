<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager','department_manager','finance_admin']);
$page_title = 'Edit Task';
$company_id = get_company_id();

$id = intval($_GET['id'] ?? $_POST['id'] ?? 0);
$task = db_query_one($conn, "SELECT * FROM tasks WHERE id=? AND company_id=?", [$id, $company_id], 'ii');
if (!$task) { flash('error', 'Task not found.'); redirect(APP_URL . '/modules/tasks/list.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/tasks/edit.php?id=' . $id); }

    $title = sanitize_input($_POST['title'] ?? '');
    $desc = sanitize_input($_POST['description'] ?? '');
    $assigned_to = intval($_POST['assigned_to'] ?? 0) ?: null;
    $priority = $_POST['priority'] ?? 'medium';
    if (empty($priority)) $priority = 'medium';
    $status = $_POST['status'] ?? 'pending';
    if (empty($status)) $status = 'pending';
    $progress = intval($_POST['progress'] ?? 0);
    $due = $_POST['due_date'] ?? null; if (empty($due)) $due = null;
    $start_date = $_POST['start_date'] ?? null; if (empty($start_date)) $start_date = null;
    $is_recurring = !empty($_POST['is_recurring']) ? 1 : 0;
    $recurrence_pattern = sanitize_input($_POST['recurrence_pattern'] ?? '');
    if (empty($recurrence_pattern) || !$is_recurring) $recurrence_pattern = null;
    $completed_at = ($status === 'completed' && $task['status'] !== 'completed') ? date('Y-m-d H:i:s') : ($task['completed_at'] ?? null);

    $stmt = mysqli_prepare($conn, "UPDATE tasks SET title=?, description=?, assigned_to=?, priority=?, status=?, progress=?, start_date=?, due_date=?, is_recurring=?, recurrence_pattern=?, completed_at=?, updated_at=NOW() WHERE id=? AND company_id=?");
    mysqli_stmt_bind_param($stmt, "ssississisisii", $title, $desc, $assigned_to, $priority, $status, $progress, $start_date, $due, $is_recurring, $recurrence_pattern, $completed_at, $id, $company_id);
    mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);

    audit_log($conn, 'update', 'tasks', "Updated task: $title (ID: $id)");
    if ($status !== $task['status'] && $task['created_by']) {
        create_notification($conn, $task['created_by'], 'Task Status Updated', "Task \"$title\" status changed to " . ucfirst(str_replace('_', ' ', $status)) . ".", $status === 'completed' ? 'success' : 'info', 'tasks', $id);
    }
    if ($status !== $task['status'] && $task['assigned_to']) {
        notify_employee($conn, $task['assigned_to'], 'Task Status Updated', "Task \"$title\" status changed to " . ucfirst(str_replace('_', ' ', $status)) . ".", $status === 'completed' ? 'success' : 'info', 'tasks', $id);
    }
    flash('success', 'Task updated.');
    redirect(APP_URL . '/modules/tasks/view.php?id=' . $id);
}

$employees = db_query($conn, "SELECT id, first_name, last_name FROM employees WHERE company_id=? AND is_active=1 ORDER BY first_name", [$company_id], 'i');
include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>Edit Task</h3></div>
    <div class="card-body">
        <form method="POST">
            <?php echo csrf_field(); ?><input type="hidden" name="id" value="<?php echo $id; ?>">
            <div class="form-group"><label class="form-label">Title *</label><input type="text" name="title" class="form-control" required value="<?php echo sanitize_output($task['title']); ?>"></div>
            <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"><?php echo sanitize_output($task['description']); ?></textarea></div>
            <div class="form-row">
                <div class="form-col"><div class="form-group"><label class="form-label">Assign To</label><select name="assigned_to" class="form-control"><option value="">Unassigned</option><?php foreach($employees as $emp): ?><option value="<?php echo $emp['id']; ?>" <?php echo $task['assigned_to']==$emp['id']?'selected':''; ?>><?php echo sanitize_output($emp['first_name'].' '.$emp['last_name']); ?></option><?php endforeach; ?></select></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">Priority</label><select name="priority" class="form-control"><?php foreach(['low','medium','high','urgent'] as $p): ?><option value="<?php echo $p; ?>" <?php echo $task['priority']===$p?'selected':''; ?>><?php echo ucfirst($p); ?></option><?php endforeach; ?></select></div></div>
            </div>
            <div class="form-row">
                <div class="form-col"><div class="form-group"><label class="form-label">Start Date</label><input type="date" name="start_date" class="form-control" value="<?php echo $task['start_date']; ?>"></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">Due Date</label><input type="date" name="due_date" class="form-control" value="<?php echo $task['due_date']; ?>"></div></div>
            </div>
            <div class="form-row">
                <div class="form-col"><div class="form-group"><label class="form-label">Status</label><select name="status" class="form-control"><?php foreach(['pending','in_progress','completed','on_hold','cancelled'] as $s): ?><option value="<?php echo $s; ?>" <?php echo $task['status']===$s?'selected':''; ?>><?php echo ucfirst(str_replace('_',' ',$s)); ?></option><?php endforeach; ?></select></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">Progress %</label><input type="number" name="progress" class="form-control" min="0" max="100" value="<?php echo $task['progress']; ?>"></div></div>
            </div>
            <div class="form-row">
                <div class="form-col"><div class="form-group"><label class="form-label">Recurring Task</label><div class="form-check"><input type="checkbox" name="is_recurring" value="1" id="isRecurring" <?php echo ($task['is_recurring'] ?? 0) ? 'checked' : ''; ?> onchange="document.getElementById('recurrenceField').style.display=this.checked?'block':'none'"> <label for="isRecurring">This is a recurring task</label></div></div></div>
                <div class="form-col"><div class="form-group" id="recurrenceField" style="display:<?php echo ($task['is_recurring'] ?? 0) ? 'block' : 'none'; ?>"><label class="form-label">Recurrence Type</label><select name="recurrence_pattern" class="form-control"><option value="">Select</option><?php foreach(['daily','weekly','monthly','quarterly','yearly'] as $rp): ?><option value="<?php echo $rp; ?>" <?php echo ($task['recurrence_pattern'] ?? '')===$rp?'selected':''; ?>><?php echo ucfirst($rp); ?></option><?php endforeach; ?></select></div></div>
            </div>
            <div class="btn-group"><button type="submit" class="btn btn-primary">Update Task</button><a href="<?php echo APP_URL; ?>/modules/tasks/view.php?id=<?php echo $id; ?>" class="btn btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
