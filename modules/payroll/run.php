<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','finance_admin']);
$page_title = 'Run Payroll';
$company_id = get_company_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/payroll/run.php'); }
    $action = $_POST['action'] ?? '';

    if ($action === 'run') {
        $p_month = intval($_POST['payroll_month'] ?? date('m'));
        $p_year = intval($_POST['payroll_year'] ?? date('Y'));

        $existing = db_query_one($conn, "SELECT id FROM payroll_runs WHERE company_id=? AND payroll_month=? AND payroll_year=?", [$company_id, $p_month, $p_year], 'iii');
        if ($existing) { flash('error', 'Payroll already exists for this period.'); redirect(APP_URL . '/modules/payroll/run.php'); }

        $employees = db_query($conn, "SELECT e.id, es.id as sal_id, es.basic_salary, es.gross_salary, es.net_salary FROM employees e JOIN employee_salary es ON e.id=es.employee_id AND es.is_current=1 WHERE e.company_id=? AND e.is_active=1 AND e.employment_status='active'", [$company_id], 'i');

        if (empty($employees)) { flash('error', 'No employees with salary structure found.'); redirect(APP_URL . '/modules/payroll/run.php'); }

        $total_basic = $total_gross = $total_net = $total_deductions = 0;
        foreach ($employees as $emp) {
            $total_basic += $emp['basic_salary'];
            $total_gross += $emp['gross_salary'];
            $total_net += $emp['net_salary'];
            $total_deductions += ($emp['gross_salary'] - $emp['net_salary']);
        }
        $emp_count = count($employees);
        $processed_by = get_user_id();

        $stmt = mysqli_prepare($conn, "INSERT INTO payroll_runs (company_id, payroll_month, payroll_year, total_employees, total_basic, total_gross, total_deductions, total_net, status, processed_by, created_at) VALUES (?,?,?,?,?,?,?,?,'draft',?,NOW())");
        mysqli_stmt_bind_param($stmt, "iiiiddddi", $company_id, $p_month, $p_year, $emp_count, $total_basic, $total_gross, $total_deductions, $total_net, $processed_by);
        mysqli_stmt_execute($stmt);
        $run_id = mysqli_stmt_insert_id($stmt);
        mysqli_stmt_close($stmt);

        foreach ($employees as $emp) {
            $deductions = $emp['gross_salary'] - $emp['net_salary'];
            $stmt = mysqli_prepare($conn, "INSERT INTO payroll_details (company_id, payroll_run_id, employee_id, basic_salary, gross_salary, total_deductions, net_salary, working_days, present_days, created_at) VALUES (?,?,?,?,?,?,?,26,26,NOW())");
            mysqli_stmt_bind_param($stmt, "iiidddd", $company_id, $run_id, $emp['id'], $emp['basic_salary'], $emp['gross_salary'], $deductions, $emp['net_salary']);
            mysqli_stmt_execute($stmt);
            $detail_id = mysqli_stmt_insert_id($stmt);
            mysqli_stmt_close($stmt);

            $sal_comps = db_query($conn, "SELECT esc.*, sc.name, sc.type FROM employee_salary_components esc JOIN salary_components sc ON esc.component_id=sc.id WHERE esc.employee_salary_id=?", [$emp['sal_id']], 'i');
            foreach ($sal_comps as $sc) {
                $stmt = mysqli_prepare($conn, "INSERT INTO payroll_component_details (payroll_detail_id, component_id, component_name, component_type, amount) VALUES (?,?,?,?,?)");
                mysqli_stmt_bind_param($stmt, "iissd", $detail_id, $sc['component_id'], $sc['name'], $sc['type'], $sc['amount']);
                mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            }
        }

        audit_log($conn, 'create', 'payroll', "Payroll run created for $p_month/$p_year. Employees: $emp_count, Net: $total_net");
        notify_role($conn, ['company_admin', 'finance_admin'], 'Payroll Processed', "Payroll for $p_month/$p_year processed for $emp_count employees.", 'success', 'payroll', $run_id);
        flash('success', "Payroll processed for $emp_count employees.");
        redirect(APP_URL . '/modules/payroll/history.php');
    } elseif ($action === 'finalize') {
        $run_id = intval($_POST['run_id'] ?? 0);
        $stmt = mysqli_prepare($conn, "UPDATE payroll_runs SET status='finalized', updated_at=NOW() WHERE id=? AND company_id=? AND status='draft'");
        mysqli_stmt_bind_param($stmt, "ii", $run_id, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);

        $details = db_query($conn, "SELECT pd.*, CONCAT(e.first_name,' ',e.last_name) as emp_name FROM payroll_details pd JOIN employees e ON pd.employee_id=e.id WHERE pd.payroll_run_id=?", [$run_id], 'i');
        $run = db_query_one($conn, "SELECT * FROM payroll_runs WHERE id=?", [$run_id], 'i');
        foreach ($details as $d) {
            $month_str = str_pad($run['payroll_month'], 2, '0', STR_PAD_LEFT);
            $slip_no = 'PS-' . $run['payroll_year'] . $month_str . '-' . $d['employee_id'];
            $stmt = mysqli_prepare($conn, "INSERT INTO payslips (company_id, employee_id, payroll_run_id, payroll_detail_id, slip_number, month, year, generated_at) VALUES (?,?,?,?,?,?,?,NOW())");
            mysqli_stmt_bind_param($stmt, "iiiisii", $company_id, $d['employee_id'], $run_id, $d['id'], $slip_no, $run['payroll_month'], $run['payroll_year']);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        }

        audit_log($conn, 'update', 'payroll', "Payroll run #$run_id finalized");
        flash('success', 'Payroll finalized and payslips generated.');
        redirect(APP_URL . '/modules/payroll/history.php');
    }
}

$emp_count = db_query_one($conn, "SELECT COUNT(*) as c FROM employees e JOIN employee_salary es ON e.id=es.employee_id AND es.is_current=1 WHERE e.company_id=? AND e.is_active=1 AND e.employment_status='active'", [$company_id], 'i')['c'];

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>Run Payroll</h3></div>
    <div class="card-body">
        <div class="stats-grid mb-3">
            <div class="stat-card"><div class="stat-title">Eligible Employees</div><div class="stat-value"><?php echo $emp_count; ?></div></div>
        </div>
        <form method="POST">
            <?php echo csrf_field(); ?><input type="hidden" name="action" value="run">
            <div class="form-row">
                <div class="form-col"><div class="form-group"><label class="form-label">Month</label><select name="payroll_month" class="form-control"><?php foreach(get_months() as $k=>$v): ?><option value="<?php echo $k; ?>" <?php echo $k==date('m')?'selected':''; ?>><?php echo $v; ?></option><?php endforeach; ?></select></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">Year</label><select name="payroll_year" class="form-control"><?php for($y=date('Y')-1;$y<=date('Y')+1;$y++): ?><option value="<?php echo $y; ?>" <?php echo $y==date('Y')?'selected':''; ?>><?php echo $y; ?></option><?php endfor; ?></select></div></div>
            </div>
            <div class="btn-group"><button type="submit" class="btn btn-primary" onclick="return confirm('Process payroll for all eligible employees?')">Process Payroll</button></div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
