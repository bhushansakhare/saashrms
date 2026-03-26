<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager','department_manager']);
$page_title = 'Task Reports';
$company_id = get_company_id();
$include_charts = true;

$stats = db_query_one($conn, "SELECT COUNT(*) as total, SUM(CASE WHEN status='completed' THEN 1 ELSE 0 END) as completed, SUM(CASE WHEN status='in_progress' THEN 1 ELSE 0 END) as in_progress, SUM(CASE WHEN status='pending' THEN 1 ELSE 0 END) as pending, SUM(CASE WHEN due_date < CURDATE() AND status NOT IN ('completed','cancelled') THEN 1 ELSE 0 END) as overdue FROM tasks WHERE company_id=?", [$company_id], 'i');

$by_priority = db_query($conn, "SELECT priority, COUNT(*) as c FROM tasks WHERE company_id=? GROUP BY priority ORDER BY FIELD(priority,'urgent','high','medium','low')", [$company_id], 'i');

$by_assignee = db_query($conn, "SELECT CONCAT(e.first_name,' ',e.last_name) as name, COUNT(t.id) as total, SUM(CASE WHEN t.status='completed' THEN 1 ELSE 0 END) as completed FROM tasks t JOIN employees e ON t.assigned_to=e.id WHERE t.company_id=? GROUP BY t.assigned_to ORDER BY total DESC LIMIT 10", [$company_id], 'i');

$by_status = db_query($conn, "SELECT status, COUNT(*) as c FROM tasks WHERE company_id=? GROUP BY status", [$company_id], 'i');

include __DIR__ . '/../../includes/header.php';
?>
<div class="stats-grid mb-3">
    <div class="stat-card"><div class="stat-title">Total Tasks</div><div class="stat-value"><?php echo $stats['total'] ?? 0; ?></div></div>
    <div class="stat-card success"><div class="stat-title">Completed</div><div class="stat-value"><?php echo $stats['completed'] ?? 0; ?></div></div>
    <div class="stat-card info"><div class="stat-title">In Progress</div><div class="stat-value"><?php echo $stats['in_progress'] ?? 0; ?></div></div>
    <div class="stat-card danger"><div class="stat-title">Overdue</div><div class="stat-value"><?php echo $stats['overdue'] ?? 0; ?></div></div>
</div>

<div class="grid-2">
    <div class="card"><div class="card-header"><h4>By Status</h4></div><div class="card-body"><canvas id="statusChart"></canvas></div></div>
    <div class="card"><div class="card-header"><h4>By Priority</h4></div><div class="card-body"><canvas id="priorityChart"></canvas></div></div>
</div>

<div class="card mt-3">
    <div class="card-header"><h4>Tasks by Assignee</h4></div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>Employee</th><th>Total</th><th>Completed</th><th>Rate</th></tr></thead><tbody>
        <?php foreach ($by_assignee as $a): $rate = $a['total'] > 0 ? round(($a['completed']/$a['total'])*100,1) : 0; ?>
        <tr><td><?php echo sanitize_output($a['name']); ?></td><td><?php echo $a['total']; ?></td><td><?php echo $a['completed']; ?></td><td><strong><?php echo $rate; ?>%</strong></td></tr>
        <?php endforeach; ?>
        </tbody></table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    HRMSCharts.createPieChart('statusChart', <?php echo json_encode(array_map(fn($s)=>ucfirst(str_replace('_',' ',$s['status'])), $by_status)); ?>, <?php echo json_encode(array_map('intval', array_column($by_status, 'c'))); ?>);
    HRMSCharts.createBarChart('priorityChart', <?php echo json_encode(array_map(fn($p)=>ucfirst($p['priority']), $by_priority)); ?>, <?php echo json_encode(array_map('intval', array_column($by_priority, 'c'))); ?>, 'Tasks');
});
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
