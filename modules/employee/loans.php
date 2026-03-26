<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['employee']);
$page_title = 'My Loans';
$company_id = get_company_id();
$emp_id = get_employee_id();

$loans = db_query($conn, "SELECT * FROM employee_loans WHERE employee_id=? AND company_id=? ORDER BY created_at DESC", [$emp_id, $company_id], 'ii');

// Get repayments for active/completed loans
$repayments = [];
foreach ($loans as $l) {
    if (in_array($l['status'], ['active', 'completed'])) {
        $repayments[$l['id']] = db_query($conn, "SELECT * FROM loan_repayments WHERE loan_id=? ORDER BY payment_date DESC", [$l['id']], 'i');
    }
}

include __DIR__ . '/../../includes/header.php';
?>
<?php if (empty($loans)): ?>
<div class="card"><div class="card-body"><p class="text-muted text-center">No loan records found.</p></div></div>
<?php else: ?>

<?php foreach ($loans as $l): ?>
<div class="card mb-3">
    <div class="card-header">
        <h4><?php echo ucfirst(str_replace('_',' ',$l['loan_type'])); ?> Loan</h4>
        <span class="badge badge-<?php echo in_array($l['status'],['approved','active','completed'])?'success':($l['status']==='rejected'?'danger':'warning'); ?>"><?php echo ucfirst($l['status']); ?></span>
    </div>
    <div class="card-body">
        <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));">
            <div class="stat-card"><div class="stat-title">Loan Amount</div><div class="stat-value" style="font-size:1rem"><?php echo format_currency($l['loan_amount']); ?></div></div>
            <div class="stat-card"><div class="stat-title">Monthly EMI</div><div class="stat-value" style="font-size:1rem"><?php echo format_currency($l['monthly_emi']); ?></div></div>
            <div class="stat-card"><div class="stat-title">Tenure</div><div class="stat-value" style="font-size:1rem"><?php echo $l['tenure_months']; ?> months</div></div>
            <div class="stat-card success"><div class="stat-title">Paid</div><div class="stat-value" style="font-size:1rem"><?php echo format_currency($l['amount_paid']); ?></div></div>
            <div class="stat-card danger"><div class="stat-title">Balance</div><div class="stat-value" style="font-size:1rem"><?php echo format_currency($l['balance_amount']); ?></div></div>
        </div>

        <?php if ($l['total_repayable'] > 0): ?>
        <div class="mt-2">
            <div class="bar-label">Repayment Progress (<?php echo $l['total_repayable'] > 0 ? round(($l['amount_paid'] / $l['total_repayable']) * 100) : 0; ?>%)</div>
            <div class="progress-bar-container">
                <div class="progress-segment" style="width:<?php echo $l['total_repayable'] > 0 ? round(($l['amount_paid'] / $l['total_repayable']) * 100) : 0; ?>%;background:#10B981;"></div>
            </div>
        </div>
        <?php endif; ?>

        <div class="grid-2 mt-2" style="font-size:0.9rem">
            <div>
                <p><strong>Interest Rate:</strong> <?php echo $l['interest_rate']; ?>% p.a.</p>
                <p><strong>Start Date:</strong> <?php echo format_date($l['start_date']); ?></p>
            </div>
            <div>
                <p><strong>Total Repayable:</strong> <?php echo format_currency($l['total_repayable']); ?></p>
                <p><strong>End Date:</strong> <?php echo $l['end_date'] ? format_date($l['end_date']) : '-'; ?></p>
            </div>
        </div>

        <?php if (!empty($repayments[$l['id']])): ?>
        <h5 style="margin-top:16px;margin-bottom:8px;">Repayment History</h5>
        <table class="data-table"><thead><tr><th>Date</th><th>Amount</th><th>Method</th><th>Remarks</th></tr></thead><tbody>
        <?php foreach ($repayments[$l['id']] as $r): ?>
        <tr>
            <td><?php echo format_date($r['payment_date']); ?></td>
            <td><?php echo format_currency($r['amount']); ?></td>
            <td><?php echo ucfirst(str_replace('_',' ',$r['payment_method'])); ?></td>
            <td><?php echo sanitize_output($r['remarks'] ?? '-'); ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody></table>
        <?php endif; ?>
    </div>
</div>
<?php endforeach; ?>

<?php endif; ?>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
