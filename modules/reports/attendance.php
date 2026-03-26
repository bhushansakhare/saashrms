<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager']);
$page_title = 'Attendance Reports';
$company_id = get_company_id();
$include_charts = true;

$month = intval($_GET['month'] ?? date('m'));
$year = intval($_GET['year'] ?? date('Y'));
$start = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-01";
$end = date('Y-m-t', strtotime($start));

$summary = db_query_one($conn, "SELECT COUNT(DISTINCT employee_id) as emp_count, SUM(CASE WHEN status='present' THEN 1 ELSE 0 END) as present, SUM(CASE WHEN status='absent' THEN 1 ELSE 0 END) as absent, SUM(CASE WHEN status='late' THEN 1 ELSE 0 END) as late, SUM(CASE WHEN status='half_day' THEN 1 ELSE 0 END) as half_day, SUM(working_hours) as total_hours FROM attendance WHERE company_id=? AND attendance_date BETWEEN ? AND ?", [$company_id, $start, $end], 'iss');

$daily = db_query($conn, "SELECT attendance_date, SUM(CASE WHEN status='present' THEN 1 ELSE 0 END) as present, SUM(CASE WHEN status='absent' THEN 1 ELSE 0 END) as absent FROM attendance WHERE company_id=? AND attendance_date BETWEEN ? AND ? GROUP BY attendance_date ORDER BY attendance_date", [$company_id, $start, $end], 'iss');

$by_dept = db_query($conn, "SELECT d.name, COUNT(a.id) as total, SUM(CASE WHEN a.status='present' THEN 1 ELSE 0 END) as present FROM attendance a JOIN employees e ON a.employee_id=e.id JOIN departments d ON e.department_id=d.id WHERE a.company_id=? AND a.attendance_date BETWEEN ? AND ? GROUP BY d.id ORDER BY d.name", [$company_id, $start, $end], 'iss');

include __DIR__ . '/../../includes/header.php';
?>
<div class="card mb-3">
    <div class="card-body">
        <form class="filter-bar" method="GET">
            <div class="form-group"><select name="month" class="form-control"><?php foreach(get_months() as $k=>$v): ?><option value="<?php echo $k; ?>" <?php echo $month==$k?'selected':''; ?>><?php echo $v; ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><select name="year" class="form-control"><?php for($y=date('Y')-2;$y<=date('Y');$y++): ?><option value="<?php echo $y; ?>" <?php echo $year==$y?'selected':''; ?>><?php echo $y; ?></option><?php endfor; ?></select></div>
            <button type="submit" class="btn btn-outline btn-sm">View</button>
        </form>
    </div>
</div>

<div class="stats-grid mb-3">
    <div class="stat-card success"><div class="stat-title">Present Days</div><div class="stat-value"><?php echo $summary['present'] ?? 0; ?></div></div>
    <div class="stat-card danger"><div class="stat-title">Absent Days</div><div class="stat-value"><?php echo $summary['absent'] ?? 0; ?></div></div>
    <div class="stat-card warning"><div class="stat-title">Late</div><div class="stat-value"><?php echo $summary['late'] ?? 0; ?></div></div>
    <div class="stat-card info"><div class="stat-title">Total Hours</div><div class="stat-value"><?php echo round($summary['total_hours'] ?? 0); ?></div></div>
</div>

<div class="grid-2">
    <div class="card"><div class="card-header"><h4>Daily Trend</h4></div><div class="card-body"><canvas id="dailyChart"></canvas></div></div>
    <div class="card"><div class="card-header"><h4>By Department</h4></div><div class="card-body">
        <table class="data-table"><thead><tr><th>Department</th><th>Total</th><th>Present</th><th>Rate</th></tr></thead><tbody>
        <?php foreach ($by_dept as $d): $rate = $d['total'] > 0 ? round(($d['present']/$d['total'])*100,1) : 0; ?>
        <tr><td><?php echo sanitize_output($d['name']); ?></td><td><?php echo $d['total']; ?></td><td><?php echo $d['present']; ?></td><td><strong><?php echo $rate; ?>%</strong></td></tr>
        <?php endforeach; ?>
        </tbody></table>
    </div></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var dates = <?php echo json_encode(array_map(fn($d)=>date('d', strtotime($d['attendance_date'])), $daily)); ?>;
    var present = <?php echo json_encode(array_map('intval', array_column($daily, 'present'))); ?>;
    HRMSCharts.createLineChart('dailyChart', dates, present, 'Present');
});
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
