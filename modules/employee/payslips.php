<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['employee']);
$page_title = 'My Payslips';
$company_id = get_company_id();
$emp_id = get_employee_id();

$payslips = db_query($conn, "SELECT ps.*, pd.basic_salary, pd.gross_salary, pd.total_deductions, pd.net_salary FROM payslips ps JOIN payroll_details pd ON ps.payroll_detail_id=pd.id WHERE ps.employee_id=? AND ps.company_id=? ORDER BY ps.year DESC, ps.month DESC", [$emp_id, $company_id], 'ii');
$months = get_months();

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>My Payslips</h3></div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>Period</th><th>Slip #</th><th>Basic</th><th>Gross</th><th>Deductions</th><th>Net</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($payslips as $ps): ?>
        <tr>
            <td><strong><?php echo $months[$ps['month']] . ' ' . $ps['year']; ?></strong></td>
            <td><?php echo sanitize_output($ps['slip_number']); ?></td>
            <td><?php echo format_currency($ps['basic_salary']); ?></td>
            <td><?php echo format_currency($ps['gross_salary']); ?></td>
            <td><?php echo format_currency($ps['total_deductions']); ?></td>
            <td><strong><?php echo format_currency($ps['net_salary']); ?></strong></td>
            <td><a href="<?php echo APP_URL; ?>/modules/payroll/payslip.php?run_id=<?php echo $ps['payroll_run_id']; ?>&employee_id=<?php echo $emp_id; ?>" class="btn btn-sm btn-outline">View</a></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($payslips)): ?><tr><td colspan="7" class="text-center text-muted">No payslips available</td></tr><?php endif; ?>
        </tbody></table>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
