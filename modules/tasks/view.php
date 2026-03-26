<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager','department_manager','finance_admin','employee']);
$company_id = get_company_id();

$id = intval($_GET['id'] ?? 0);
$task = db_query_one($conn, "SELECT t.*, CONCAT(a.first_name,' ',a.last_name) as assignee_name, CONCAT(cu.first_name,' ',cu.last_name) as creator_name FROM tasks t LEFT JOIN employees a ON t.assigned_to=a.id LEFT JOIN users cu ON t.created_by=cu.id WHERE t.id=? AND t.company_id=?", [$id, $company_id], 'ii');
if (!$task) { flash('error', 'Task not found.'); redirect(APP_URL . '/modules/tasks/list.php'); }
$page_title = $task['title'];

// Handle comment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_comment'])) {
    if (verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $comment = sanitize_input($_POST['comment'] ?? '');
        if ($comment) {
            $user_id = get_user_id();
            $stmt = mysqli_prepare($conn, "INSERT INTO task_comments (task_id, user_id, comment, created_at) VALUES (?,?,?,NOW())");
            mysqli_stmt_bind_param($stmt, "iis", $id, $user_id, $comment);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            flash('success', 'Comment added.');
        }
    }
    redirect(APP_URL . '/modules/tasks/view.php?id=' . $id);
}

// Handle time log
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_time'])) {
    if (verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $hours = floatval($_POST['hours'] ?? 0);
        $log_date = $_POST['log_date'] ?? date('Y-m-d');
        $desc = sanitize_input($_POST['time_description'] ?? '');
        $emp_id = get_employee_id();
        if ($hours > 0 && $emp_id) {
            $stmt = mysqli_prepare($conn, "INSERT INTO task_time_logs (company_id, task_id, employee_id, log_date, hours, description, created_at) VALUES (?,?,?,?,?,?,NOW())");
            mysqli_stmt_bind_param($stmt, "iiisds", $company_id, $id, $emp_id, $log_date, $hours, $desc);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            flash('success', 'Time logged.');
        }
    }
    redirect(APP_URL . '/modules/tasks/view.php?id=' . $id);
}

$comments = db_query($conn, "SELECT tc.*, CONCAT(u.first_name,' ',u.last_name) as user_name FROM task_comments tc JOIN users u ON tc.user_id=u.id WHERE tc.task_id=? ORDER BY tc.created_at DESC", [$id], 'i');
$time_logs = db_query($conn, "SELECT tl.*, CONCAT(e.first_name,' ',e.last_name) as emp_name FROM task_time_logs tl JOIN employees e ON tl.employee_id=e.id WHERE tl.task_id=? ORDER BY tl.log_date DESC", [$id], 'i');
$total_hours = array_sum(array_column($time_logs, 'hours'));

include __DIR__ . '/../../includes/header.php';
?>
<div class="card mb-3">
    <div class="card-header">
        <h3><?php echo sanitize_output($task['title']); ?></h3>
        <div class="btn-group">
            <a href="<?php echo APP_URL; ?>/modules/tasks/edit.php?id=<?php echo $id; ?>" class="btn btn-sm btn-primary">Edit</a>
            <a href="<?php echo APP_URL; ?>/modules/tasks/list.php" class="btn btn-sm btn-outline">Back</a>
        </div>
    </div>
    <div class="card-body">
        <div class="grid-2">
            <div>
                <p><strong>Status:</strong> <span class="badge badge-<?php echo $task['status']==='completed'?'success':($task['status']==='in_progress'?'info':'warning'); ?>"><?php echo ucfirst(str_replace('_',' ',$task['status'])); ?></span></p>
                <p><strong>Priority:</strong> <span class="badge badge-<?php echo $task['priority']==='urgent'||$task['priority']==='high'?'danger':($task['priority']==='medium'?'warning':'info'); ?>"><?php echo ucfirst($task['priority']); ?></span></p>
                <p><strong>Assigned To:</strong> <?php echo sanitize_output($task['assignee_name'] ?? 'Unassigned'); ?></p>
                <p><strong>Created By:</strong> <?php echo sanitize_output($task['creator_name'] ?? '-'); ?></p>
            </div>
            <div>
                <p><strong>Due Date:</strong> <?php echo $task['due_date'] ? format_date($task['due_date']) : '-'; ?></p>
                <p><strong>Progress:</strong> <?php echo $task['progress']; ?>%</p>
                <div class="progress-bar" style="width:200px"><div class="progress-fill" style="width:<?php echo $task['progress']; ?>%"></div></div>
                <p><strong>Total Hours:</strong> <?php echo round($total_hours, 1); ?> hrs</p>
                <p><strong>Created:</strong> <?php echo format_datetime($task['created_at']); ?></p>
            </div>
        </div>
        <?php if ($task['description']): ?><div class="mt-2"><strong>Description:</strong><p><?php echo nl2br(sanitize_output($task['description'])); ?></p></div><?php endif; ?>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header"><h4>Comments (<?php echo count($comments); ?>)</h4></div>
        <div class="card-body">
            <form method="POST" class="mb-2"><?php echo csrf_field(); ?><input type="hidden" name="add_comment" value="1">
                <div class="form-group"><textarea name="comment" class="form-control" rows="2" placeholder="Add a comment..." required></textarea></div>
                <button type="submit" class="btn btn-sm btn-primary">Post</button>
            </form>
            <div class="timeline">
            <?php foreach ($comments as $c): ?>
                <div class="timeline-item">
                    <div class="timeline-content">
                        <strong><?php echo sanitize_output($c['user_name']); ?></strong> <small class="text-muted"><?php echo get_time_ago($c['created_at']); ?></small>
                        <p><?php echo nl2br(sanitize_output($c['comment'])); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (empty($comments)): ?><p class="text-muted">No comments yet.</p><?php endif; ?>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h4>Time Logs (<?php echo round($total_hours, 1); ?> hrs)</h4></div>
        <div class="card-body">
            <form method="POST" class="mb-2"><?php echo csrf_field(); ?><input type="hidden" name="add_time" value="1">
                <div class="form-row">
                    <div class="form-col"><input type="number" name="hours" class="form-control" step="0.25" min="0.25" placeholder="Hours" required></div>
                    <div class="form-col"><input type="date" name="log_date" class="form-control" value="<?php echo date('Y-m-d'); ?>"></div>
                </div>
                <div class="form-group mt-1"><input type="text" name="time_description" class="form-control" placeholder="What did you work on?"></div>
                <button type="submit" class="btn btn-sm btn-primary">Log Time</button>
            </form>
            <table class="data-table"><thead><tr><th>Date</th><th>Hours</th><th>By</th><th>Note</th></tr></thead><tbody>
            <?php foreach ($time_logs as $tl): ?>
            <tr><td><?php echo format_date($tl['log_date']); ?></td><td><?php echo $tl['hours']; ?></td><td><?php echo sanitize_output($tl['emp_name']); ?></td><td><?php echo sanitize_output($tl['description'] ?? '-'); ?></td></tr>
            <?php endforeach; ?>
            </tbody></table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
