<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager','department_manager']);
$page_title = 'Attendance Report';
$company_id = get_company_id();

$month = intval($_GET['month'] ?? date('m'));
$year = intval($_GET['year'] ?? date('Y'));
$dept_filter = intval($_GET['department_id'] ?? 0);
$start_date = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-01";
$end_date = date('Y-m-t', strtotime($start_date));
$days_in_month = intval(date('t', strtotime($start_date)));

if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="attendance_' . $year . '_' . str_pad($month, 2, '0', STR_PAD_LEFT) . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Employee', 'Code', 'Department', 'Present', 'Absent', 'Half Day', 'Late', 'Leave', 'Working Days']);
    $query = "SELECT e.employee_code, CONCAT(e.first_name,' ',e.last_name) as name, d.name as dept_name, SUM(CASE WHEN a.status='present' THEN 1 ELSE 0 END) as present_days, SUM(CASE WHEN a.status='absent' THEN 1 ELSE 0 END) as absent_days, SUM(CASE WHEN a.status='half_day' THEN 1 ELSE 0 END) as half_days, SUM(CASE WHEN a.status='late' THEN 1 ELSE 0 END) as late_days, SUM(CASE WHEN a.status='on_leave' THEN 1 ELSE 0 END) as leave_days, COUNT(a.id) as total FROM employees e LEFT JOIN departments d ON e.department_id=d.id LEFT JOIN attendance a ON e.id=a.employee_id AND a.attendance_date BETWEEN ? AND ? WHERE e.company_id=? AND e.is_active=1 GROUP BY e.id ORDER BY e.first_name";
    $rows = db_query($conn, $query, [$start_date, $end_date, $company_id], 'ssi');
    foreach ($rows as $r) { fputcsv($out, [$r['name'], $r['employee_code'], $r['dept_name'], $r['present_days'], $r['absent_days'], $r['half_days'], $r['late_days'], $r['leave_days'], $r['total']]); }
    fclose($out); exit;
}

$query = "SELECT e.id, e.employee_code, CONCAT(e.first_name,' ',e.last_name) as name, d.name as dept_name, SUM(CASE WHEN a.status='present' THEN 1 ELSE 0 END) as present_days, SUM(CASE WHEN a.status='absent' THEN 1 ELSE 0 END) as absent_days, SUM(CASE WHEN a.status='half_day' THEN 1 ELSE 0 END) as half_days, SUM(CASE WHEN a.status='late' THEN 1 ELSE 0 END) as late_days, SUM(CASE WHEN a.status='on_leave' THEN 1 ELSE 0 END) as leave_days, SUM(a.working_hours) as total_hours, COUNT(a.id) as total FROM employees e LEFT JOIN departments d ON e.department_id=d.id LEFT JOIN attendance a ON e.id=a.employee_id AND a.attendance_date BETWEEN ? AND ? WHERE e.company_id=? AND e.is_active=1";
$params = [$start_date, $end_date, $company_id]; $types = 'ssi';
if ($dept_filter) { $query .= " AND e.department_id=?"; $params[] = $dept_filter; $types .= 'i'; }
$query .= " GROUP BY e.id ORDER BY e.first_name";
$report = db_query($conn, $query, $params, $types);
$departments = db_query($conn, "SELECT id, name FROM departments WHERE company_id=? AND is_active=1 ORDER BY name", [$company_id], 'i');

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header">
        <h3>Attendance Report - <?php echo date('F Y', strtotime($start_date)); ?></h3>
        <a href="?month=<?php echo $month; ?>&year=<?php echo $year; ?>&department_id=<?php echo $dept_filter; ?>&export=csv" class="btn btn-sm btn-outline">Export CSV</a>
    </div>
    <div class="card-body">
        <form class="filter-bar" method="GET">
            <div class="form-group"><select name="month" class="form-control"><?php foreach(get_months() as $k=>$v): ?><option value="<?php echo $k; ?>" <?php echo $month==$k?'selected':''; ?>><?php echo $v; ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><select name="year" class="form-control"><?php for($y=date('Y')-2;$y<=date('Y')+1;$y++): ?><option value="<?php echo $y; ?>" <?php echo $year==$y?'selected':''; ?>><?php echo $y; ?></option><?php endfor; ?></select></div>
            <div class="form-group"><select name="department_id" class="form-control"><option value="">All Departments</option><?php foreach($departments as $d): ?><option value="<?php echo $d['id']; ?>" <?php echo $dept_filter==$d['id']?'selected':''; ?>><?php echo sanitize_output($d['name']); ?></option><?php endforeach; ?></select></div>
            <button type="submit" class="btn btn-outline btn-sm">Filter</button>
        </form>
        <div class="table-responsive"><table class="data-table">
            <thead><tr><th>Employee</th><th>Code</th><th>Department</th><th>Present</th><th>Absent</th><th>Half Day</th><th>Late</th><th>Leave</th><th>Hours</th><th>%</th></tr></thead>
            <tbody>
            <?php foreach ($report as $r): $pct = $days_in_month > 0 ? round(($r['present_days'] + $r['half_days']*0.5 + $r['late_days']) / $days_in_month * 100, 1) : 0; ?>
            <tr>
                <td><?php echo sanitize_output($r['name']); ?></td>
                <td><?php echo sanitize_output($r['employee_code']); ?></td>
                <td><?php echo sanitize_output($r['dept_name'] ?? '-'); ?></td>
                <td><span class="badge badge-success"><?php echo $r['present_days']; ?></span></td>
                <td><span class="badge badge-danger"><?php echo $r['absent_days']; ?></span></td>
                <td><?php echo $r['half_days']; ?></td>
                <td><?php echo $r['late_days']; ?></td>
                <td><?php echo $r['leave_days']; ?></td>
                <td><?php echo round($r['total_hours'] ?? 0, 1); ?></td>
                <td><strong><?php echo $pct; ?>%</strong></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($report)): ?><tr><td colspan="10" class="text-center text-muted">No data found</td></tr><?php endif; ?>
            </tbody>
        </table></div>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
