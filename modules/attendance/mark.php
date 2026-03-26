<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager','department_manager']);
$page_title = 'Mark Attendance';
$company_id = get_company_id();

$date = $_GET['date'] ?? date('Y-m-d');
$dept_filter = intval($_GET['department_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/attendance/mark.php'); }
    $att_date = $_POST['attendance_date'] ?? date('Y-m-d');
    $entries = $_POST['attendance'] ?? [];

    foreach ($entries as $emp_id => $data) {
        $emp_id = intval($emp_id);
        $status = $data['status'] ?? 'present';
        $check_in = !empty($data['check_in']) ? $data['check_in'] : null;
        $check_out = !empty($data['check_out']) ? $data['check_out'] : null;
        $hours = 0;
        if ($check_in && $check_out) {
            $diff = strtotime($check_out) - strtotime($check_in);
            $hours = round($diff / 3600, 2);
        }
        $remarks = sanitize_input($data['remarks'] ?? '');

        $existing = db_query_one($conn, "SELECT id FROM attendance WHERE employee_id=? AND company_id=? AND attendance_date=?", [$emp_id, $company_id, $att_date], 'iis');

        if ($existing) {
            $stmt = mysqli_prepare($conn, "UPDATE attendance SET status=?, check_in=?, check_out=?, working_hours=?, remarks=?, updated_at=NOW() WHERE id=?");
            mysqli_stmt_bind_param($stmt, "sssdsi", $status, $check_in, $check_out, $hours, $remarks, $existing['id']);
        } else {
            $marked_by = get_user_id();
            $stmt = mysqli_prepare($conn, "INSERT INTO attendance (company_id, employee_id, attendance_date, status, check_in, check_out, working_hours, remarks, marked_by, created_at) VALUES (?,?,?,?,?,?,?,?,?,NOW())");
            mysqli_stmt_bind_param($stmt, "iissssdsi", $company_id, $emp_id, $att_date, $status, $check_in, $check_out, $hours, $remarks, $marked_by);
        }
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
    }
    audit_log($conn, 'create', 'attendance', "Marked attendance for date: $att_date");
    flash('success', 'Attendance saved successfully.');
    redirect(APP_URL . '/modules/attendance/mark.php?date=' . $att_date);
}

$query = "SELECT e.id, e.employee_code, e.first_name, e.last_name, e.department_id, d.name as dept_name, a.status, a.check_in, a.check_out, a.working_hours, a.remarks FROM employees e LEFT JOIN departments d ON e.department_id=d.id LEFT JOIN attendance a ON e.id=a.employee_id AND a.attendance_date=? AND a.company_id=? WHERE e.company_id=? AND e.is_active=1 AND e.employment_status='active'";
$params = [$date, $company_id, $company_id]; $types = 'sii';
if ($dept_filter) { $query .= " AND e.department_id=?"; $params[] = $dept_filter; $types .= 'i'; }
$query .= " ORDER BY e.first_name";
$employees = db_query($conn, $query, $params, $types);
$departments = db_query($conn, "SELECT id, name FROM departments WHERE company_id=? AND is_active=1 ORDER BY name", [$company_id], 'i');

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>Mark Attendance - <?php echo format_date($date); ?></h3></div>
    <div class="card-body">
        <form class="filter-bar" method="GET">
            <div class="form-group"><input type="date" name="date" class="form-control" value="<?php echo $date; ?>"></div>
            <div class="form-group"><select name="department_id" class="form-control"><option value="">All Departments</option><?php foreach($departments as $d): ?><option value="<?php echo $d['id']; ?>" <?php echo $dept_filter==$d['id']?'selected':''; ?>><?php echo sanitize_output($d['name']); ?></option><?php endforeach; ?></select></div>
            <button type="submit" class="btn btn-outline btn-sm">Filter</button>
        </form>
        <form method="POST">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="attendance_date" value="<?php echo $date; ?>">
            <table class="data-table"><thead><tr><th>Code</th><th>Employee</th><th>Department</th><th>Status</th><th>Check In</th><th>Check Out</th><th>Remarks</th></tr></thead><tbody>
            <?php foreach ($employees as $emp): ?>
            <tr>
                <td><?php echo sanitize_output($emp['employee_code']); ?></td>
                <td><?php echo sanitize_output($emp['first_name'].' '.$emp['last_name']); ?></td>
                <td><?php echo sanitize_output($emp['dept_name'] ?? '-'); ?></td>
                <td><select name="attendance[<?php echo $emp['id']; ?>][status]" class="form-control">
                    <?php foreach(['present','absent','half_day','late','on_leave','weekend','holiday'] as $s): ?>
                    <option value="<?php echo $s; ?>" <?php echo ($emp['status'] ?? '')===$s?'selected':''; ?>><?php echo ucfirst(str_replace('_',' ',$s)); ?></option>
                    <?php endforeach; ?>
                </select></td>
                <td><input type="time" name="attendance[<?php echo $emp['id']; ?>][check_in]" class="form-control" value="<?php echo $emp['check_in'] ?? '09:00'; ?>"></td>
                <td><input type="time" name="attendance[<?php echo $emp['id']; ?>][check_out]" class="form-control" value="<?php echo $emp['check_out'] ?? '18:00'; ?>"></td>
                <td><input type="text" name="attendance[<?php echo $emp['id']; ?>][remarks]" class="form-control" value="<?php echo sanitize_output($emp['remarks'] ?? ''); ?>" placeholder="Optional"></td>
            </tr>
            <?php endforeach; ?>
            </tbody></table>
            <div class="btn-group mt-2"><button type="submit" class="btn btn-primary">Save Attendance</button></div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
