<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['employee','company_admin','hr_manager','department_manager','finance_admin']);
$page_title = 'My Leaves';
$company_id = get_company_id();
$emp_id = get_employee_id();

// For non-employee roles: look up employee_id from users table if not in session
if (!$emp_id) {
    $user_emp = db_query_one($conn, "SELECT id FROM employees WHERE user_id=? AND company_id=?", [get_user_id(), $company_id], 'ii');
    if ($user_emp) {
        $emp_id = $user_emp['id'];
    }
}
// Auto-create employee record from user data if still not found
if (!$emp_id) {
    $udata = db_query_one($conn, "SELECT * FROM users WHERE id=? AND company_id=?", [get_user_id(), $company_id], 'ii');
    if ($udata) {
        $emp_code = generate_employee_code($conn, $company_id);
        $stmt = mysqli_prepare($conn, "INSERT INTO employees (company_id, employee_code, first_name, last_name, email, phone, date_of_joining, employment_type, employment_status, is_active, user_id, created_at) VALUES (?,?,?,?,?,?,CURDATE(),'full_time','active',1,?,NOW())");
        $uid = get_user_id();
        mysqli_stmt_bind_param($stmt, "isssssi", $company_id, $emp_code, $udata['first_name'], $udata['last_name'], $udata['email'], $udata['phone'], $uid);
        mysqli_stmt_execute($stmt);
        $emp_id = mysqli_stmt_insert_id($stmt);
        mysqli_stmt_close($stmt);
        $stmt2 = mysqli_prepare($conn, "UPDATE users SET employee_id=? WHERE id=?");
        mysqli_stmt_bind_param($stmt2, "ii", $emp_id, $uid);
        mysqli_stmt_execute($stmt2); mysqli_stmt_close($stmt2);
    } else {
        flash('error', 'No employee record linked to your account. Please contact the administrator.');
        redirect(APP_URL . '/modules/company/dashboard.php');
    }
}

// Auto-initialize leave balances for current year if missing
$current_year = (int)date('Y');
$has_balances = db_query_one($conn, "SELECT COUNT(*) as c FROM leave_balances WHERE employee_id=? AND company_id=? AND year=?", [$emp_id, $company_id, $current_year], 'iii');
if (!$has_balances || $has_balances['c'] == 0) {
    $leave_types_init = db_query($conn, "SELECT id, days_per_year FROM leave_types WHERE company_id=? AND is_active=1", [$company_id], 'i');
    foreach ($leave_types_init as $lt) {
        $stmt = mysqli_prepare($conn, "INSERT IGNORE INTO leave_balances (employee_id, leave_type_id, company_id, year, total_days, balance_days, used_days, carried_forward, created_at) VALUES (?,?,?,?,?,?,0,0,NOW())");
        mysqli_stmt_bind_param($stmt, "iiiiii", $emp_id, $lt['id'], $company_id, $current_year, $lt['days_per_year'], $lt['days_per_year']);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect($_SERVER['PHP_SELF']); }
    $action = $_POST['action'] ?? '';

    if ($action === 'apply') {
        $lt_id = intval($_POST['leave_type_id'] ?? 0);
        $from = $_POST['from_date'] ?? '';
        $to = $_POST['to_date'] ?? '';
        $reason = sanitize_input($_POST['reason'] ?? '');
        if ($lt_id && $from && $to) {
            $days = (strtotime($to) - strtotime($from)) / 86400 + 1;
            $bal = db_query_one($conn, "SELECT balance_days FROM leave_balances WHERE employee_id=? AND leave_type_id=? AND company_id=? AND year=YEAR(?)", [$emp_id, $lt_id, $company_id, $from], 'iiis');
            if ($bal && $bal['balance_days'] >= $days) {
                $stmt = mysqli_prepare($conn, "INSERT INTO leave_requests (company_id, employee_id, leave_type_id, from_date, to_date, total_days, reason, status, applied_on, created_at) VALUES (?,?,?,?,?,?,?,'pending',NOW(),NOW())");
                mysqli_stmt_bind_param($stmt, "iiissds", $company_id, $emp_id, $lt_id, $from, $to, $days, $reason);
                mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
                flash('success', 'Leave request submitted.');
                notify_role($conn, ['company_admin', 'hr_manager'], 'Leave Request', get_user_name() . ' has applied for leave.', 'info', 'leave', null);
                notify_manager($conn, $emp_id, 'Leave Request', get_user_name() . ' has applied for leave.', 'info', 'leave', null);
            } else {
                flash('error', 'Insufficient leave balance.');
            }
        }
    } elseif ($action === 'cancel') {
        $lr_id = intval($_POST['leave_id'] ?? 0);
        $stmt = mysqli_prepare($conn, "UPDATE leave_requests SET status='cancelled', updated_at=NOW() WHERE id=? AND employee_id=? AND company_id=? AND status='pending'");
        mysqli_stmt_bind_param($stmt, "iii", $lr_id, $emp_id, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        flash('success', 'Leave cancelled.');
    }
    redirect($_SERVER['PHP_SELF']);
}

$leave_types = db_query($conn, "SELECT id, name FROM leave_types WHERE company_id=? AND is_active=1 ORDER BY name", [$company_id], 'i');
$balances = db_query($conn, "SELECT lb.*, lt.name as leave_type FROM leave_balances lb JOIN leave_types lt ON lb.leave_type_id=lt.id WHERE lb.employee_id=? AND lb.company_id=? AND lb.year=? ORDER BY lt.name", [$emp_id, $company_id, date('Y')], 'iii');
$requests = db_query($conn, "SELECT lr.*, lt.name as leave_type FROM leave_requests lr JOIN leave_types lt ON lr.leave_type_id=lt.id WHERE lr.employee_id=? AND lr.company_id=? ORDER BY lr.applied_on DESC", [$emp_id, $company_id], 'ii');

include __DIR__ . '/../../includes/header.php';
?>
<div class="stats-grid mb-3">
    <?php foreach ($balances as $b): ?>
    <div class="stat-card"><div class="stat-title"><?php echo sanitize_output($b['leave_type']); ?></div><div class="stat-value"><?php echo $b['balance_days']; ?><small>/<?php echo $b['total_days']; ?></small></div></div>
    <?php endforeach; ?>
</div>

<div class="card mb-3">
    <div class="card-header"><h3>Apply Leave</h3></div>
    <div class="card-body">
        <form method="POST"><?php echo csrf_field(); ?><input type="hidden" name="action" value="apply">
            <div class="form-row">
                <div class="form-col"><div class="form-group"><label class="form-label">Leave Type *</label><select name="leave_type_id" class="form-control" required><option value="">Select</option><?php foreach($leave_types as $lt): ?><option value="<?php echo $lt['id']; ?>"><?php echo sanitize_output($lt['name']); ?></option><?php endforeach; ?></select></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">From *</label><input type="date" name="from_date" class="form-control" required></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">To *</label><input type="date" name="to_date" class="form-control" required></div></div>
            </div>
            <div class="form-group"><label class="form-label">Reason</label><textarea name="reason" class="form-control" rows="2"></textarea></div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3>My Leave Requests</h3></div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>Type</th><th>From</th><th>To</th><th>Days</th><th>Status</th><th>Applied</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($requests as $r): ?>
        <tr>
            <td><?php echo sanitize_output($r['leave_type']); ?></td>
            <td><?php echo format_date($r['from_date']); ?></td>
            <td><?php echo format_date($r['to_date']); ?></td>
            <td><?php echo $r['total_days']; ?></td>
            <td><span class="badge badge-<?php echo $r['status']==='approved'?'success':($r['status']==='rejected'?'danger':'warning'); ?>"><?php echo ucfirst($r['status']); ?></span></td>
            <td><?php echo format_date($r['applied_on']); ?></td>
            <td><?php if ($r['status'] === 'pending'): ?><form method="POST" style="display:inline"><?php echo csrf_field(); ?><input type="hidden" name="action" value="cancel"><input type="hidden" name="leave_id" value="<?php echo $r['id']; ?>"><button class="btn btn-sm btn-danger">Cancel</button></form><?php endif; ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody></table>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
