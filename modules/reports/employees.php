<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager']);
$page_title = 'Employee Reports';
$company_id = get_company_id();
$include_charts = true;

$total = db_query_one($conn, "SELECT COUNT(*) as c FROM employees WHERE company_id=?", [$company_id], 'i')['c'];
$active = db_query_one($conn, "SELECT COUNT(*) as c FROM employees WHERE company_id=? AND employment_status='active'", [$company_id], 'i')['c'];
$by_dept = db_query($conn, "SELECT d.name, COUNT(e.id) as c FROM departments d LEFT JOIN employees e ON d.id=e.department_id AND e.company_id=d.company_id WHERE d.company_id=? AND d.is_active=1 GROUP BY d.id ORDER BY c DESC", [$company_id], 'i');
$by_type = db_query($conn, "SELECT employment_type, COUNT(*) as c FROM employees WHERE company_id=? AND is_active=1 GROUP BY employment_type", [$company_id], 'i');
$by_gender = db_query($conn, "SELECT COALESCE(gender,'Unknown') as gender, COUNT(*) as c FROM employees WHERE company_id=? AND is_active=1 GROUP BY gender", [$company_id], 'i');
$recent_joins = db_query($conn, "SELECT CONCAT(first_name,' ',last_name) as name, employee_code, date_of_joining FROM employees WHERE company_id=? AND is_active=1 ORDER BY date_of_joining DESC LIMIT 10", [$company_id], 'i');

include __DIR__ . '/../../includes/header.php';
?>
<div class="stats-grid mb-3">
    <div class="stat-card"><div class="stat-title">Total Employees</div><div class="stat-value"><?php echo $total; ?></div></div>
    <div class="stat-card success"><div class="stat-title">Active</div><div class="stat-value"><?php echo $active; ?></div></div>
    <div class="stat-card warning"><div class="stat-title">Inactive</div><div class="stat-value"><?php echo $total - $active; ?></div></div>
</div>

<div class="grid-2">
    <div class="card"><div class="card-header"><h4>By Department</h4></div><div class="card-body"><canvas id="deptChart"></canvas></div></div>
    <div class="card"><div class="card-header"><h4>By Gender</h4></div><div class="card-body"><canvas id="genderChart"></canvas></div></div>
</div>

<div class="grid-2 mt-3">
    <div class="card"><div class="card-header"><h4>By Type</h4></div><div class="card-body">
        <table class="data-table"><tbody>
        <?php foreach ($by_type as $t): ?><tr><td><?php echo ucwords(str_replace('_',' ',$t['employment_type'])); ?></td><td><strong><?php echo $t['c']; ?></strong></td></tr><?php endforeach; ?>
        </tbody></table>
    </div></div>
    <div class="card"><div class="card-header"><h4>Recent Joins</h4></div><div class="card-body">
        <table class="data-table"><thead><tr><th>Name</th><th>Code</th><th>Date</th></tr></thead><tbody>
        <?php foreach ($recent_joins as $r): ?><tr><td><?php echo sanitize_output($r['name']); ?></td><td><?php echo sanitize_output($r['employee_code']); ?></td><td><?php echo format_date($r['date_of_joining']); ?></td></tr><?php endforeach; ?>
        </tbody></table>
    </div></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    HRMSCharts.createBarChart('deptChart', <?php echo json_encode(array_column($by_dept, 'name')); ?>, <?php echo json_encode(array_map('intval', array_column($by_dept, 'c'))); ?>, 'Employees');
    HRMSCharts.createPieChart('genderChart', <?php echo json_encode(array_column($by_gender, 'gender')); ?>, <?php echo json_encode(array_map('intval', array_column($by_gender, 'c'))); ?>);
});
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
