<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager']);
$page_title = 'Initiate Exit';
$company_id = get_company_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/exit/initiate.php'); }

    $emp_id = intval($_POST['employee_id'] ?? 0);
    $resign_date = $_POST['resignation_date'] ?? date('Y-m-d');
    $last_day = $_POST['last_working_day'] ?? '';
    $reason = sanitize_input($_POST['reason'] ?? '');
    $exit_type = $_POST['exit_type'] ?? 'resignation';
    if (empty($exit_type)) $exit_type = 'resignation';
    $notice_period = intval($_POST['notice_period'] ?? 30);

    if (empty($last_day)) $last_day = date('Y-m-d', strtotime($resign_date . " +{$notice_period} days"));

    if ($emp_id) {
        $stmt = mysqli_prepare($conn, "INSERT INTO exit_requests (company_id, employee_id, exit_type, resignation_date, last_working_date, reason, notice_period_days, status, created_at) VALUES (?,?,?,?,?,?,?,'pending',NOW())");
        mysqli_stmt_bind_param($stmt, "iissssi", $company_id, $emp_id, $exit_type, $resign_date, $last_day, $reason, $notice_period);
        mysqli_stmt_execute($stmt);
        $exit_id = mysqli_stmt_insert_id($stmt);
        mysqli_stmt_close($stmt);

        // Update employee status
        $stmt = mysqli_prepare($conn, "UPDATE employees SET employment_status='on_notice', updated_at=NOW() WHERE id=? AND company_id=?");
        mysqli_stmt_bind_param($stmt, "ii", $emp_id, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);

        // Create clearance records
        $departments_clear = ['HR', 'IT', 'Finance', 'Admin'];
        foreach ($departments_clear as $dept) {
            $stmt = mysqli_prepare($conn, "INSERT INTO exit_clearances (exit_request_id, company_id, department, status, created_at) VALUES (?,?,?,'pending',NOW())");
            mysqli_stmt_bind_param($stmt, "iis", $exit_id, $company_id, $dept);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        }

        audit_log($conn, 'create', 'exit', "Initiated exit for employee ID: $emp_id");
        flash('success', 'Exit process initiated.');
        redirect(APP_URL . '/modules/exit/view.php?id=' . $exit_id);
    }
}

$employees = db_query($conn, "SELECT id, first_name, last_name, employee_code FROM employees WHERE company_id=? AND is_active=1 AND employment_status='active' ORDER BY first_name", [$company_id], 'i');
include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>Initiate Exit</h3></div>
    <div class="card-body">
        <form method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-row">
                <div class="form-col"><div class="form-group"><label class="form-label">Employee *</label><select name="employee_id" class="form-control" required><option value="">Select</option><?php foreach($employees as $emp): ?><option value="<?php echo $emp['id']; ?>"><?php echo sanitize_output($emp['first_name'].' '.$emp['last_name'].' ('.$emp['employee_code'].')'); ?></option><?php endforeach; ?></select></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">Exit Type</label><select name="exit_type" class="form-control"><option value="resignation">Resignation</option><option value="termination">Termination</option><option value="retirement">Retirement</option><option value="absconding">Absconding</option></select></div></div>
            </div>
            <div class="form-row">
                <div class="form-col"><div class="form-group"><label class="form-label">Resignation Date</label><input type="date" name="resignation_date" class="form-control" value="<?php echo date('Y-m-d'); ?>"></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">Notice Period (days)</label><input type="number" name="notice_period" class="form-control" value="30"></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">Last Working Day</label><input type="date" name="last_working_day" class="form-control" value="<?php echo date('Y-m-d', strtotime('+30 days')); ?>"></div></div>
            </div>
            <div class="form-group"><label class="form-label">Reason</label><textarea name="reason" class="form-control" rows="3"></textarea></div>
            <div class="btn-group"><button type="submit" class="btn btn-primary">Initiate Exit</button><a href="<?php echo APP_URL; ?>/modules/exit/list.php" class="btn btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
