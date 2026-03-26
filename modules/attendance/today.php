<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager','department_manager']);
$page_title = "Today's Attendance";
$company_id = get_company_id();
$user_role = get_user_role();
$today = date('Y-m-d');

$view_date = $_GET['date'] ?? $today;

// Department filter
$dept_filter = intval($_GET['department_id'] ?? 0);

// For department_manager, restrict to their department
$manager_dept_id = 0;
if ($user_role === 'department_manager') {
    $emp_id = get_employee_id();
    $mgr = db_query_one($conn, "SELECT department_id FROM employees WHERE id=? AND company_id=?", [$emp_id, $company_id], 'ii');
    if ($mgr) $manager_dept_id = $mgr['department_id'];
    $dept_filter = $manager_dept_id; // force to own department
}

// Get all active employees (filtered by department if applicable)
$emp_query = "SELECT e.id, e.employee_code, CONCAT(e.first_name,' ',e.last_name) as name, d.name as dept_name, des.name as desig_name FROM employees e LEFT JOIN departments d ON e.department_id=d.id LEFT JOIN designations des ON e.designation_id=des.id WHERE e.company_id=? AND e.is_active=1";
$params = [$company_id]; $types = 'i';
if ($dept_filter) { $emp_query .= " AND e.department_id=?"; $params[] = $dept_filter; $types .= 'i'; }
$emp_query .= " ORDER BY e.first_name";
$employees = db_query($conn, $emp_query, $params, $types);

// Get attendance records for view_date
$att_records = [];
$att_rows = db_query($conn, "SELECT * FROM attendance WHERE company_id=? AND attendance_date=?", [$company_id, $view_date], 'is');
foreach ($att_rows as $a) {
    $att_records[$a['employee_id']] = $a;
}

// Stats
$total_employees = count($employees);
$checked_in = 0; $checked_out = 0; $not_checked_in = 0; $late_count = 0;
foreach ($employees as $emp) {
    if (isset($att_records[$emp['id']])) {
        $rec = $att_records[$emp['id']];
        $checked_in++;
        if ($rec['check_out']) $checked_out++;
        if ($rec['status'] === 'late') $late_count++;
    } else {
        $not_checked_in++;
    }
}

$departments = db_query($conn, "SELECT id, name FROM departments WHERE company_id=? AND is_active=1 ORDER BY name", [$company_id], 'i');

include __DIR__ . '/../../includes/header.php';
?>
<div class="stats-grid mb-3">
    <div class="stat-card"><div class="stat-title">Total Employees</div><div class="stat-value"><?php echo $total_employees; ?></div></div>
    <div class="stat-card success"><div class="stat-title">Checked In</div><div class="stat-value"><?php echo $checked_in; ?></div></div>
    <div class="stat-card info"><div class="stat-title">Checked Out</div><div class="stat-value"><?php echo $checked_out; ?></div></div>
    <div class="stat-card danger"><div class="stat-title">Not Checked In</div><div class="stat-value"><?php echo $not_checked_in; ?></div></div>
    <div class="stat-card warning"><div class="stat-title">Late</div><div class="stat-value"><?php echo $late_count; ?></div></div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Attendance - <?php echo ($view_date === $today) ? 'Today (' . date('d M Y') . ')' : format_date($view_date); ?></h3>
    </div>
    <div class="card-body">
        <form class="filter-bar" method="GET">
            <div class="form-group"><input type="date" name="date" class="form-control" value="<?php echo $view_date; ?>"></div>
            <?php if ($user_role !== 'department_manager'): ?>
            <div class="form-group"><select name="department_id" class="form-control"><option value="">All Departments</option><?php foreach($departments as $d): ?><option value="<?php echo $d['id']; ?>" <?php echo $dept_filter==$d['id']?'selected':''; ?>><?php echo sanitize_output($d['name']); ?></option><?php endforeach; ?></select></div>
            <?php endif; ?>
            <button type="submit" class="btn btn-outline btn-sm">Filter</button>
        </form>

        <div class="table-responsive"><table class="data-table">
            <thead><tr><th>Employee</th><th>Code</th><th>Department</th><th>Check In</th><th>Check Out</th><th>Hours</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($employees as $emp):
                $att = $att_records[$emp['id']] ?? null;
            ?>
            <tr>
                <td><?php echo sanitize_output($emp['name']); ?></td>
                <td><?php echo sanitize_output($emp['employee_code']); ?></td>
                <td><?php echo sanitize_output($emp['dept_name'] ?? '-'); ?></td>
                <td>
                    <?php if ($att && $att['check_in']): ?>
                        <span class="text-success"><?php echo date('h:i A', strtotime($att['check_in'])); ?></span>
                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($att && $att['check_out']): ?>
                        <span><?php echo date('h:i A', strtotime($att['check_out'])); ?></span>
                    <?php elseif ($att && $att['check_in']): ?>
                        <span class="badge badge-info">Working</span>
                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
                <td><?php echo $att ? ($att['working_hours'] ?? '-') : '-'; ?></td>
                <td>
                    <?php if ($att): ?>
                        <span class="badge badge-<?php echo $att['status']==='present'?'success':($att['status']==='late'?'warning':($att['status']==='absent'?'danger':'info')); ?>"><?php echo ucfirst(str_replace('_',' ',$att['status'])); ?></span>
                    <?php else: ?>
                        <span class="badge badge-danger">Not Checked In</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($employees)): ?><tr><td colspan="7" class="text-center text-muted">No employees found</td></tr><?php endif; ?>
            </tbody>
        </table></div>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
