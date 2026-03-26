<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager','finance_admin']);
$page_title = 'Payroll Reports';
$company_id = get_company_id();
$include_charts = true;

$year = intval($_GET['year'] ?? date('Y'));

$monthly = db_query($conn, "SELECT payroll_month, total_employees, total_gross, total_deductions, total_net FROM payroll_runs WHERE company_id=? AND payroll_year=? AND status='finalized' ORDER BY payroll_month", [$company_id, $year], 'ii');

$totals = db_query_one($conn, "SELECT SUM(total_gross) as gross, SUM(total_deductions) as deductions, SUM(total_net) as net, SUM(total_employees) as emp_months FROM payroll_runs WHERE company_id=? AND payroll_year=? AND status='finalized'", [$company_id, $year], 'ii');

$months = get_months();

include __DIR__ . '/../../includes/header.php';
?>
<div class="card mb-3">
    <div class="card-body">
        <form class="filter-bar" method="GET">
            <div class="form-group"><select name="year" class="form-control"><?php for($y=date('Y')-2;$y<=date('Y')+1;$y++): ?><option value="<?php echo $y; ?>" <?php echo $year==$y?'selected':''; ?>><?php echo $y; ?></option><?php endfor; ?></select></div>
            <button type="submit" class="btn btn-outline btn-sm">View</button>
        </form>
    </div>
</div>

<div class="stats-grid mb-3">
    <div class="stat-card"><div class="stat-title">Total Gross (<?php echo $year; ?>)</div><div class="stat-value"><?php echo format_currency($totals['gross'] ?? 0); ?></div></div>
    <div class="stat-card warning"><div class="stat-title">Total Deductions</div><div class="stat-value"><?php echo format_currency($totals['deductions'] ?? 0); ?></div></div>
    <div class="stat-card success"><div class="stat-title">Total Net</div><div class="stat-value"><?php echo format_currency($totals['net'] ?? 0); ?></div></div>
</div>

<div class="card mb-3"><div class="card-header"><h4>Monthly Payroll Trend</h4></div><div class="card-body"><canvas id="payrollChart"></canvas></div></div>

<div class="card">
    <div class="card-header"><h4>Monthly Breakdown</h4></div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>Month</th><th>Employees</th><th>Gross</th><th>Deductions</th><th>Net</th></tr></thead><tbody>
        <?php foreach ($monthly as $m): ?>
        <tr><td><strong><?php echo $months[$m['payroll_month']]; ?></strong></td><td><?php echo $m['total_employees']; ?></td><td><?php echo format_currency($m['total_gross']); ?></td><td><?php echo format_currency($m['total_deductions']); ?></td><td><strong><?php echo format_currency($m['total_net']); ?></strong></td></tr>
        <?php endforeach; ?>
        <?php if (empty($monthly)): ?><tr><td colspan="5" class="text-center text-muted">No payroll data for <?php echo $year; ?></td></tr><?php endif; ?>
        </tbody></table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var labels = <?php echo json_encode(array_map(fn($m) => $months[$m['payroll_month']], $monthly)); ?>;
    var data = <?php echo json_encode(array_map('floatval', array_column($monthly, 'total_net'))); ?>;
    HRMSCharts.createBarChart('payrollChart', labels, data, 'Net Salary');
});
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
