<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager','department_manager']);
$page_title = 'Performance Goals';
$company_id = get_company_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/performance/goals.php'); }
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $emp_id = intval($_POST['employee_id'] ?? 0);
        $period_id = intval($_POST['review_period_id'] ?? 0) ?: null;
        $title = sanitize_input($_POST['title'] ?? '');
        $desc = sanitize_input($_POST['description'] ?? '');
        $target = sanitize_input($_POST['target_value'] ?? '');
        $weight = floatval($_POST['weightage'] ?? 0);
        $due = $_POST['due_date'] ?? null; if (empty($due)) $due = null;

        if ($title && $emp_id) {
            $stmt = mysqli_prepare($conn, "INSERT INTO performance_goals (company_id, employee_id, review_period_id, title, description, target_value, weightage, due_date, status, created_at) VALUES (?,?,?,?,?,?,?,?,'pending',NOW())");
            mysqli_stmt_bind_param($stmt, "iiisssds", $company_id, $emp_id, $period_id, $title, $desc, $target, $weight, $due);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            flash('success', 'Goal created.');
        }
    } elseif ($action === 'update_status') {
        $goal_id = intval($_POST['goal_id'] ?? 0);
        $status = $_POST['status'] ?? 'pending';
        if (empty($status)) $status = 'pending';
        $achievement = sanitize_input($_POST['achievement_value'] ?? '');
        $score = floatval($_POST['self_score'] ?? 0);
        $stmt = mysqli_prepare($conn, "UPDATE performance_goals SET status=?, achievement_value=?, self_score=?, updated_at=NOW() WHERE id=? AND company_id=?");
        mysqli_stmt_bind_param($stmt, "ssdii", $status, $achievement, $score, $goal_id, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        flash('success', 'Goal updated.');
    }
    redirect(APP_URL . '/modules/performance/goals.php');
}

$emp_filter = intval($_GET['employee_id'] ?? 0);
$query = "SELECT pg.*, CONCAT(e.first_name,' ',e.last_name) as emp_name, e.employee_code FROM performance_goals pg JOIN employees e ON pg.employee_id=e.id WHERE pg.company_id=?";
$params = [$company_id]; $types = 'i';
if ($emp_filter) { $query .= " AND pg.employee_id=?"; $params[] = $emp_filter; $types .= 'i'; }
$query .= " ORDER BY pg.created_at DESC";
$goals = db_query($conn, $query, $params, $types);
$employees = db_query($conn, "SELECT id, first_name, last_name, employee_code FROM employees WHERE company_id=? AND is_active=1 ORDER BY first_name", [$company_id], 'i');
$periods = db_query($conn, "SELECT * FROM review_periods WHERE company_id=? ORDER BY start_date DESC", [$company_id], 'i');
$kpis = db_query($conn, "SELECT id, name FROM kpi_master WHERE company_id=? AND is_active=1 ORDER BY name", [$company_id], 'i');

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>Performance Goals</h3><button class="btn btn-sm btn-primary" onclick="openModal('addModal')">+ Add Goal</button></div>
    <div class="card-body">
        <form class="filter-bar" method="GET">
            <div class="form-group"><select name="employee_id" class="form-control"><option value="">All Employees</option><?php foreach($employees as $emp): ?><option value="<?php echo $emp['id']; ?>" <?php echo $emp_filter==$emp['id']?'selected':''; ?>><?php echo sanitize_output($emp['first_name'].' '.$emp['last_name']); ?></option><?php endforeach; ?></select></div>
            <button type="submit" class="btn btn-outline btn-sm">Filter</button>
        </form>
        <table class="data-table"><thead><tr><th>Employee</th><th>Goal</th><th>Target</th><th>Weight</th><th>Due</th><th>Status</th><th>Score</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($goals as $g): ?>
        <tr>
            <td><?php echo sanitize_output($g['emp_name']); ?></td>
            <td><strong><?php echo sanitize_output($g['title']); ?></strong><?php if ($g['description']): ?><br><small class="text-muted"><?php echo sanitize_output(truncate_text($g['description'], 60)); ?></small><?php endif; ?></td>
            <td><?php echo sanitize_output($g['target_value'] ?? '-'); ?></td>
            <td><?php echo $g['weightage']; ?>%</td>
            <td><?php echo $g['due_date'] ? format_date($g['due_date']) : '-'; ?></td>
            <td><span class="badge badge-<?php echo $g['status']==='completed'?'success':($g['status']==='in_progress'?'info':'warning'); ?>"><?php echo ucfirst(str_replace('_',' ',$g['status'])); ?></span></td>
            <td><?php echo $g['self_score'] ?? '-'; ?></td>
            <td><button class="btn btn-sm btn-outline" onclick="updateGoal(<?php echo htmlspecialchars(json_encode($g)); ?>)">Update</button></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($goals)): ?><tr><td colspan="8" class="text-center text-muted">No goals found</td></tr><?php endif; ?>
        </tbody></table>
    </div>
</div>

<div class="modal-overlay" id="addModal">
    <div class="modal"><div class="modal-header"><h3>Add Goal</h3><button class="modal-close" onclick="closeModal('addModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="add">
        <div class="form-group"><label class="form-label">Employee *</label><select name="employee_id" class="form-control" required><option value="">Select Employee</option><?php foreach($employees as $emp): ?><option value="<?php echo $emp['id']; ?>"><?php echo sanitize_output($emp['first_name'].' '.$emp['last_name']); ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label class="form-label">Goal Title *</label><input type="text" name="title" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Linked KPI</label><select name="kpi_id" class="form-control"><option value="">None</option><?php foreach($kpis as $k): ?><option value="<?php echo $k['id']; ?>"><?php echo sanitize_output($k['name']); ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
        <div class="form-row">
            <div class="form-col"><div class="form-group"><label class="form-label">Target Value *</label><input type="text" name="target_value" class="form-control" placeholder="e.g. 100 units" required></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Weight (%) *</label><input type="number" name="weightage" class="form-control" step="0.01" value="0" required></div></div>
        </div>
        <div class="form-row">
            <div class="form-col"><div class="form-group"><label class="form-label">Start Date *</label><input type="date" name="start_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">End Date *</label><input type="date" name="due_date" class="form-control" required></div></div>
        </div>
        <div class="form-group"><label class="form-label">Review Period *</label><select name="review_period_id" class="form-control"><option value="">Select Period</option><?php foreach($periods as $p): ?><option value="<?php echo $p['id']; ?>"><?php echo sanitize_output($p['name']); ?></option><?php endforeach; ?></select></div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Create</button></div></form></div>
</div>

<div class="modal-overlay" id="updateModal">
    <div class="modal"><div class="modal-header"><h3>Update Goal</h3><button class="modal-close" onclick="closeModal('updateModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="update_status"><input type="hidden" name="goal_id" id="upd_id">
        <div class="form-group"><label class="form-label">Status</label><select name="status" id="upd_status" class="form-control"><option value="pending">Pending</option><option value="in_progress">In Progress</option><option value="completed">Completed</option><option value="cancelled">Cancelled</option></select></div>
        <div class="form-group"><label class="form-label">Achievement</label><input type="text" name="achievement_value" id="upd_achieve" class="form-control"></div>
        <div class="form-group"><label class="form-label">Self Score (0-10)</label><input type="number" name="self_score" id="upd_score" class="form-control" min="0" max="10" step="0.5"></div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Update</button></div></form></div>
</div>

<script>
function updateGoal(g) {
    document.getElementById('upd_id').value = g.id;
    document.getElementById('upd_status').value = g.status;
    document.getElementById('upd_achieve').value = g.achievement_value || '';
    document.getElementById('upd_score').value = g.self_score || '';
    openModal('updateModal');
}
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
