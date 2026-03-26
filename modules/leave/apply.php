<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager','department_manager']);
$page_title = 'Apply Leave (Admin)';
$company_id = get_company_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/leave/apply.php'); }

    $emp_id = intval($_POST['employee_id'] ?? 0);
    $lt_id = intval($_POST['leave_type_id'] ?? 0);
    $from = $_POST['from_date'] ?? '';
    $to = $_POST['to_date'] ?? '';
    $reason = sanitize_input($_POST['reason'] ?? '');
    $status = $_POST['status'] ?? 'pending';
    if (empty($status)) $status = 'pending';

    if ($emp_id && $lt_id && $from && $to) {
        $days = (strtotime($to) - strtotime($from)) / 86400 + 1;
        $approved_by = ($status !== 'pending') ? get_user_id() : null;

        $stmt = mysqli_prepare($conn, "INSERT INTO leave_requests (company_id, employee_id, leave_type_id, from_date, to_date, total_days, reason, status, approved_by, applied_on, created_at) VALUES (?,?,?,?,?,?,?,?,?,NOW(),NOW())");
        mysqli_stmt_bind_param($stmt, "iiissdsii", $company_id, $emp_id, $lt_id, $from, $to, $days, $reason, $status, $approved_by);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);

        if ($status === 'approved') {
            $stmt = mysqli_prepare($conn, "UPDATE leave_balances SET used_days = used_days + ?, balance_days = balance_days - ? WHERE employee_id=? AND leave_type_id=? AND company_id=? AND year=YEAR(?)");
            mysqli_stmt_bind_param($stmt, "ddiiss", $days, $days, $emp_id, $lt_id, $company_id, $from);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        }

        audit_log($conn, 'create', 'leave', "Admin applied leave for employee ID: $emp_id");
        flash('success', 'Leave request created.');
    } else {
        flash('error', 'Please fill all required fields.');
    }
    redirect(APP_URL . '/modules/leave/requests.php');
}

$employees = db_query($conn, "SELECT id, first_name, last_name, employee_code FROM employees WHERE company_id=? AND is_active=1 ORDER BY first_name", [$company_id], 'i');
$leave_types = db_query($conn, "SELECT id, name FROM leave_types WHERE company_id=? AND is_active=1 ORDER BY name", [$company_id], 'i');

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>Apply Leave (On Behalf)</h3></div>
    <div class="card-body">
        <form method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-row">
                <div class="form-col"><div class="form-group"><label class="form-label">Employee *</label><select name="employee_id" class="form-control" required><option value="">Select</option><?php foreach($employees as $emp): ?><option value="<?php echo $emp['id']; ?>"><?php echo sanitize_output($emp['first_name'].' '.$emp['last_name'].' ('.$emp['employee_code'].')'); ?></option><?php endforeach; ?></select></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">Leave Type *</label><select name="leave_type_id" class="form-control" required><option value="">Select</option><?php foreach($leave_types as $lt): ?><option value="<?php echo $lt['id']; ?>"><?php echo sanitize_output($lt['name']); ?></option><?php endforeach; ?></select></div></div>
            </div>
            <div class="form-row">
                <div class="form-col"><div class="form-group"><label class="form-label">From Date *</label><input type="date" name="from_date" class="form-control" required></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">To Date *</label><input type="date" name="to_date" class="form-control" required></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">Status</label><select name="status" class="form-control"><option value="pending">Pending</option><option value="approved">Approved</option></select></div></div>
            </div>
            <div class="form-group"><label class="form-label">Reason</label><textarea name="reason" class="form-control" rows="2"></textarea></div>
            <div class="btn-group"><button type="submit" class="btn btn-primary">Submit</button><a href="<?php echo APP_URL; ?>/modules/leave/requests.php" class="btn btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
