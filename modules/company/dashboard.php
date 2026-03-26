<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager','department_manager','finance_admin']);
$page_title = 'Company Dashboard';
$include_charts = true;
$company_id = get_company_id();

// Stats
$total_emp = db_query_one($conn, "SELECT COUNT(*) as c FROM employees WHERE company_id=? AND is_active=1", [$company_id], 'i')['c'];
$present_today = db_query_one($conn, "SELECT COUNT(*) as c FROM attendance WHERE company_id=? AND attendance_date=CURDATE() AND status IN ('present','late')", [$company_id], 'i')['c'];
$pending_leaves = db_query_one($conn, "SELECT COUNT(*) as c FROM leave_requests WHERE company_id=? AND status='pending'", [$company_id], 'i')['c'];
$open_tasks = db_query_one($conn, "SELECT COUNT(*) as c FROM tasks WHERE company_id=? AND status IN ('pending','in_progress')", [$company_id], 'i')['c'];
$departments = db_query_one($conn, "SELECT COUNT(*) as c FROM departments WHERE company_id=? AND is_active=1", [$company_id], 'i')['c'];
$new_joiners = db_query_one($conn, "SELECT COUNT(*) as c FROM employees WHERE company_id=? AND MONTH(date_of_joining)=MONTH(NOW()) AND YEAR(date_of_joining)=YEAR(NOW())", [$company_id], 'i')['c'];

// Department employee distribution
$dept_data = db_query($conn, "SELECT d.name, COUNT(e.id) as cnt FROM departments d LEFT JOIN employees e ON e.department_id=d.id AND e.is_active=1 WHERE d.company_id=? AND d.is_active=1 GROUP BY d.id ORDER BY cnt DESC LIMIT 10", [$company_id], 'i');
$dept_labels = []; $dept_values = [];
foreach ($dept_data as $d) { $dept_labels[] = $d['name']; $dept_values[] = (int)$d['cnt']; }

// Leave status
$leave_stats = db_query($conn, "SELECT status, COUNT(*) as cnt FROM leave_requests WHERE company_id=? AND YEAR(applied_on)=YEAR(NOW()) GROUP BY status", [$company_id], 'i');
$leave_labels = []; $leave_values = [];
foreach ($leave_stats as $l) { $leave_labels[] = ucfirst($l['status']); $leave_values[] = (int)$l['cnt']; }

// Recent employees
$recent_emp = db_query($conn, "SELECT e.*, d.name as dept_name, des.name as desig_name FROM employees e LEFT JOIN departments d ON e.department_id=d.id LEFT JOIN designations des ON e.designation_id=des.id WHERE e.company_id=? AND e.is_active=1 ORDER BY e.date_of_joining DESC LIMIT 5", [$company_id], 'i');

// Pending leaves
$pending_leave_list = db_query($conn, "SELECT lr.*, e.first_name, e.last_name, lt.name as leave_type FROM leave_requests lr JOIN employees e ON lr.employee_id=e.id JOIN leave_types lt ON lr.leave_type_id=lt.id WHERE lr.company_id=? AND lr.status='pending' ORDER BY lr.applied_on DESC LIMIT 5", [$company_id], 'i');

// Recent tasks
$recent_tasks = db_query($conn, "SELECT t.*, e.first_name, e.last_name FROM tasks t LEFT JOIN employees e ON t.assigned_to=e.id WHERE t.company_id=? ORDER BY t.created_at DESC LIMIT 5", [$company_id], 'i');

include __DIR__ . '/../../includes/header.php';
?>
<div class="stats-grid">
    <div class="stat-card"><div class="stat-title">Total Employees</div><div class="stat-value"><?php echo $total_emp; ?></div></div>
    <div class="stat-card success"><div class="stat-title">Present Today</div><div class="stat-value"><?php echo $present_today; ?></div></div>
    <div class="stat-card warning"><div class="stat-title">Pending Leaves</div><div class="stat-value"><?php echo $pending_leaves; ?></div></div>
    <div class="stat-card info"><div class="stat-title">Open Tasks</div><div class="stat-value"><?php echo $open_tasks; ?></div></div>
</div>
<div class="stats-grid">
    <div class="stat-card secondary"><div class="stat-title">Departments</div><div class="stat-value"><?php echo $departments; ?></div></div>
    <div class="stat-card"><div class="stat-title">New Joiners</div><div class="stat-value"><?php echo $new_joiners; ?></div></div>
    <div class="stat-card success"><div class="stat-title">Attendance %</div><div class="stat-value"><?php echo $total_emp > 0 ? round(($present_today/$total_emp)*100) : 0; ?>%</div></div>
    <div class="stat-card info"><div class="stat-title">Quick Actions</div><div class="stat-value" style="font-size:0.85rem"><a href="<?php echo APP_URL; ?>/modules/employees/add.php" class="btn btn-sm btn-primary">+ Employee</a></div></div>
</div>

<div class="grid-2">
    <div class="card"><div class="card-header"><h3>Department Distribution</h3></div><div class="card-body"><div class="chart-container"><canvas id="deptChart"></canvas></div></div></div>
    <div class="card"><div class="card-header"><h3>Leave Status</h3></div><div class="card-body"><div class="chart-container"><canvas id="leaveChart"></canvas></div></div></div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header"><h3>Recent Employees</h3><a href="<?php echo APP_URL; ?>/modules/employees/list.php" class="btn btn-sm btn-outline">View All</a></div>
        <div class="card-body">
            <table class="data-table"><thead><tr><th>Name</th><th>Department</th><th>Joined</th></tr></thead><tbody>
            <?php foreach ($recent_emp as $e): ?>
            <tr><td><?php echo sanitize_output($e['first_name'].' '.$e['last_name']); ?></td><td><?php echo sanitize_output($e['dept_name'] ?? '-'); ?></td><td><?php echo format_date($e['date_of_joining']); ?></td></tr>
            <?php endforeach; ?>
            </tbody></table>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3>Pending Leave Requests</h3><a href="<?php echo APP_URL; ?>/modules/leave/requests.php" class="btn btn-sm btn-outline">View All</a></div>
        <div class="card-body">
            <table class="data-table"><thead><tr><th>Employee</th><th>Type</th><th>Dates</th><th>Days</th></tr></thead><tbody>
            <?php foreach ($pending_leave_list as $l): ?>
            <tr><td><?php echo sanitize_output($l['first_name'].' '.$l['last_name']); ?></td><td><?php echo sanitize_output($l['leave_type']); ?></td><td><?php echo format_date($l['from_date'],'d M'); ?> - <?php echo format_date($l['to_date'],'d M'); ?></td><td><?php echo $l['total_days']; ?></td></tr>
            <?php endforeach; ?>
            </tbody></table>
        </div>
    </div>
</div>

<?php
$page_js = "document.addEventListener('DOMContentLoaded', function() {
    HRMSCharts.createBarChart('deptChart', ".json_encode($dept_labels).", ".json_encode($dept_values).");
    HRMSCharts.createPieChart('leaveChart', ".json_encode($leave_labels).", ".json_encode($leave_values).");
});";
include __DIR__ . '/../../includes/footer.php'; ?>
