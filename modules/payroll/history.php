<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager','finance_admin']);
$page_title = 'Payroll History';
$company_id = get_company_id();

$runs = db_query($conn, "SELECT pr.*, CONCAT(u.first_name,' ',u.last_name) as processed_name FROM payroll_runs pr LEFT JOIN users u ON pr.processed_by=u.id WHERE pr.company_id=? ORDER BY pr.payroll_year DESC, pr.payroll_month DESC", [$company_id], 'i');
$months = get_months();

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header">
        <h3>Payroll History</h3>
        <a href="<?php echo APP_URL; ?>/modules/payroll/run.php" class="btn btn-sm btn-primary">Run Payroll</a>
    </div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>Period</th><th>Employees</th><th>Gross</th><th>Deductions</th><th>Net</th><th>Status</th><th>Processed By</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($runs as $r): ?>
        <tr>
            <td><strong><?php echo $months[$r['payroll_month']] . ' ' . $r['payroll_year']; ?></strong></td>
            <td><?php echo $r['total_employees']; ?></td>
            <td><?php echo format_currency($r['total_gross']); ?></td>
            <td><?php echo format_currency($r['total_deductions']); ?></td>
            <td><strong><?php echo format_currency($r['total_net']); ?></strong></td>
            <td><span class="badge badge-<?php echo $r['status']==='finalized'?'success':($r['status']==='draft'?'warning':'info'); ?>"><?php echo ucfirst($r['status']); ?></span></td>
            <td><?php echo sanitize_output($r['processed_name'] ?? '-'); ?></td>
            <td class="actions">
                <a href="<?php echo APP_URL; ?>/modules/payroll/payslip.php?run_id=<?php echo $r['id']; ?>" class="btn btn-sm btn-outline">View</a>
                <?php if ($r['status'] === 'draft'): ?>
                <form method="POST" action="<?php echo APP_URL; ?>/modules/payroll/run.php" style="display:inline">
                    <?php echo csrf_field(); ?><input type="hidden" name="action" value="finalize"><input type="hidden" name="run_id" value="<?php echo $r['id']; ?>">
                    <button class="btn btn-sm btn-success" onclick="return confirm('Finalize this payroll? This will generate payslips.')">Finalize</button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($runs)): ?><tr><td colspan="8" class="text-center text-muted">No payroll runs yet</td></tr><?php endif; ?>
        </tbody></table>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
