<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager','finance_admin','employee','department_manager']);
$company_id = get_company_id();
$user_role = get_user_role();

$run_id = intval($_GET['run_id'] ?? 0);
$emp_id = intval($_GET['employee_id'] ?? 0);

// Employees can only view their own payslip
if ($user_role === 'employee' || $user_role === 'department_manager') {
    $own_emp_id = get_employee_id();
    if (!$own_emp_id) {
        $own_emp = db_query_one($conn, "SELECT id FROM employees WHERE user_id=? AND company_id=?", [get_user_id(), $company_id], 'ii');
        $own_emp_id = $own_emp ? $own_emp['id'] : 0;
    }
    if ($emp_id && $emp_id !== $own_emp_id) {
        flash('error', 'You do not have permission to view this payslip.');
        redirect(APP_URL . '/modules/employee/payslips.php');
    }
}

if ($emp_id && $run_id) {
    $page_title = 'Payslip';
    $detail = db_query_one($conn, "SELECT pd.*, CONCAT(e.first_name,' ',e.last_name) as emp_name, e.employee_code, e.email, e.date_of_joining, d.name as dept_name, des.name as desig_name, e.bank_name, e.bank_account_number FROM payroll_details pd JOIN employees e ON pd.employee_id=e.id LEFT JOIN departments d ON e.department_id=d.id LEFT JOIN designations des ON e.designation_id=des.id WHERE pd.payroll_run_id=? AND pd.employee_id=? AND e.company_id=?", [$run_id, $emp_id, $company_id], 'iii');
    $run = db_query_one($conn, "SELECT * FROM payroll_runs WHERE id=? AND company_id=?", [$run_id, $company_id], 'ii');
    $company = db_query_one($conn, "SELECT * FROM companies WHERE id=?", [$company_id], 'i');
    $comp_details = db_query($conn, "SELECT pcd.*, sc.name, sc.type FROM payroll_component_details pcd JOIN salary_components sc ON pcd.component_id=sc.id WHERE pcd.payroll_detail_id=?", [$detail['id']], 'i');
    $months = get_months();

    include __DIR__ . '/../../includes/header.php';
    ?>
    <div class="card payslip-card">
        <div class="card-header"><h3>Payslip</h3><button class="btn btn-sm btn-outline" onclick="window.print()">Print</button></div>
        <div class="card-body" id="payslip-content">
            <div class="payslip-header" style="text-align:center;border-bottom:2px solid #333;padding-bottom:10px;margin-bottom:15px">
                <h2><?php echo sanitize_output($company['name']); ?></h2>
                <p>Payslip for <?php echo $months[$run['payroll_month']] . ' ' . $run['payroll_year']; ?></p>
            </div>
            <div class="grid-2 mb-3">
                <div>
                    <p><strong>Employee:</strong> <?php echo sanitize_output($detail['emp_name']); ?></p>
                    <p><strong>Code:</strong> <?php echo sanitize_output($detail['employee_code']); ?></p>
                    <p><strong>Department:</strong> <?php echo sanitize_output($detail['dept_name'] ?? '-'); ?></p>
                    <p><strong>Designation:</strong> <?php echo sanitize_output($detail['desig_name'] ?? '-'); ?></p>
                </div>
                <div>
                    <p><strong>DOJ:</strong> <?php echo format_date($detail['date_of_joining']); ?></p>
                    <p><strong>Bank:</strong> <?php echo sanitize_output($detail['bank_name'] ?? '-'); ?></p>
                    <p><strong>Account:</strong> <?php echo sanitize_output($detail['bank_account_number'] ?? '-'); ?></p>
                    <p><strong>Working Days:</strong> <?php echo $detail['working_days']; ?> / Present: <?php echo $detail['present_days']; ?></p>
                </div>
            </div>
            <div class="grid-2">
                <div>
                    <h4>Earnings</h4>
                    <table class="data-table"><tbody>
                    <tr><td>Basic Salary</td><td style="text-align:right"><?php echo format_currency($detail['basic_salary']); ?></td></tr>
                    <?php foreach ($comp_details as $cd): if ($cd['type']==='earning'): ?>
                    <tr><td><?php echo sanitize_output($cd['name']); ?></td><td style="text-align:right"><?php echo format_currency($cd['amount']); ?></td></tr>
                    <?php endif; endforeach; ?>
                    <tr style="font-weight:bold;border-top:2px solid #333"><td>Total Earnings</td><td style="text-align:right"><?php echo format_currency($detail['gross_salary']); ?></td></tr>
                    </tbody></table>
                </div>
                <div>
                    <h4>Deductions</h4>
                    <table class="data-table"><tbody>
                    <?php $has_deductions = false; foreach ($comp_details as $cd): if ($cd['type']==='deduction'): $has_deductions = true; ?>
                    <tr><td><?php echo sanitize_output($cd['name']); ?></td><td style="text-align:right"><?php echo format_currency($cd['amount']); ?></td></tr>
                    <?php endif; endforeach; if (!$has_deductions): ?><tr><td colspan="2" class="text-muted">No deductions</td></tr><?php endif; ?>
                    <tr style="font-weight:bold;border-top:2px solid #333"><td>Total Deductions</td><td style="text-align:right"><?php echo format_currency($detail['total_deductions']); ?></td></tr>
                    </tbody></table>
                </div>
            </div>
            <div style="margin-top:20px;padding:15px;background:#f0f9ff;border-radius:8px;text-align:center">
                <h3>Net Salary: <?php echo format_currency($detail['net_salary']); ?></h3>
                <p class="text-muted"><?php echo ucfirst(number_to_words(intval($detail['net_salary']))) . ' Rupees Only'; ?></p>
            </div>
        </div>
    </div>
    <?php
    include __DIR__ . '/../../includes/footer.php';
} else {
    // Only admins can view full payroll run details
    if ($user_role === 'employee' || $user_role === 'department_manager') {
        flash('error', 'You do not have permission to access this page.');
        redirect(APP_URL . '/modules/employee/payslips.php');
    }
    $page_title = 'Payroll Details';
    $run = db_query_one($conn, "SELECT * FROM payroll_runs WHERE id=? AND company_id=?", [$run_id, $company_id], 'ii');
    if (!$run) { flash('error', 'Payroll run not found.'); redirect(APP_URL . '/modules/payroll/history.php'); }
    $details = db_query($conn, "SELECT pd.*, CONCAT(e.first_name,' ',e.last_name) as emp_name, e.employee_code, d.name as dept_name FROM payroll_details pd JOIN employees e ON pd.employee_id=e.id LEFT JOIN departments d ON e.department_id=d.id WHERE pd.payroll_run_id=? ORDER BY e.first_name", [$run_id], 'i');
    $months = get_months();

    include __DIR__ . '/../../includes/header.php';
    ?>
    <div class="card">
        <div class="card-header"><h3>Payroll: <?php echo $months[$run['payroll_month']] . ' ' . $run['payroll_year']; ?></h3><span class="badge badge-<?php echo $run['status']==='finalized'?'success':'warning'; ?>"><?php echo ucfirst($run['status']); ?></span></div>
        <div class="card-body">
            <div class="stats-grid mb-3">
                <div class="stat-card"><div class="stat-title">Employees</div><div class="stat-value"><?php echo $run['total_employees']; ?></div></div>
                <div class="stat-card success"><div class="stat-title">Gross</div><div class="stat-value"><?php echo format_currency($run['total_gross']); ?></div></div>
                <div class="stat-card warning"><div class="stat-title">Deductions</div><div class="stat-value"><?php echo format_currency($run['total_deductions']); ?></div></div>
                <div class="stat-card info"><div class="stat-title">Net</div><div class="stat-value"><?php echo format_currency($run['total_net']); ?></div></div>
            </div>
            <table class="data-table"><thead><tr><th>Employee</th><th>Code</th><th>Department</th><th>Basic</th><th>Gross</th><th>Deductions</th><th>Net</th><th>Payslip</th></tr></thead><tbody>
            <?php foreach ($details as $d): ?>
            <tr>
                <td><?php echo sanitize_output($d['emp_name']); ?></td>
                <td><?php echo sanitize_output($d['employee_code']); ?></td>
                <td><?php echo sanitize_output($d['dept_name'] ?? '-'); ?></td>
                <td><?php echo format_currency($d['basic_salary']); ?></td>
                <td><?php echo format_currency($d['gross_salary']); ?></td>
                <td><?php echo format_currency($d['total_deductions']); ?></td>
                <td><strong><?php echo format_currency($d['net_salary']); ?></strong></td>
                <td><a href="?run_id=<?php echo $run_id; ?>&employee_id=<?php echo $d['employee_id']; ?>" class="btn btn-sm btn-outline">View</a></td>
            </tr>
            <?php endforeach; ?>
            </tbody></table>
        </div>
    </div>
    <?php include __DIR__ . '/../../includes/footer.php';
}
?>
