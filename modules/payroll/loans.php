<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager','finance_admin']);
$page_title = 'Employee Loans';
$company_id = get_company_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/payroll/loans.php'); }
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $emp_id = intval($_POST['employee_id'] ?? 0);
        $loan_type = sanitize_input($_POST['loan_type'] ?? 'personal');
        if (empty($loan_type)) $loan_type = 'personal';
        $amount = floatval($_POST['loan_amount'] ?? 0);
        $rate = floatval($_POST['interest_rate'] ?? 0);
        $tenure = intval($_POST['tenure_months'] ?? 12);
        $start_date = $_POST['start_date'] ?? date('Y-m-d');
        $remarks = sanitize_input($_POST['remarks'] ?? '');

        // Calculate EMI and total
        if ($rate > 0) {
            $monthly_rate = $rate / 12 / 100;
            $emi = $amount * $monthly_rate * pow(1 + $monthly_rate, $tenure) / (pow(1 + $monthly_rate, $tenure) - 1);
            $total = round($emi * $tenure, 2);
            $emi = round($emi, 2);
        } else {
            $emi = round($amount / $tenure, 2);
            $total = $amount;
        }
        $end_date = date('Y-m-d', strtotime($start_date . " +$tenure months"));

        if ($emp_id && $amount > 0) {
            $stmt = mysqli_prepare($conn, "INSERT INTO employee_loans (company_id, employee_id, loan_type, loan_amount, interest_rate, tenure_months, monthly_emi, total_repayable, balance_amount, start_date, end_date, remarks, status, created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,'pending',NOW())");
            mysqli_stmt_bind_param($stmt, "iisddidddsss", $company_id, $emp_id, $loan_type, $amount, $rate, $tenure, $emi, $total, $total, $start_date, $end_date, $remarks);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            audit_log($conn, 'create', 'loans', "Loan created for employee ID: $emp_id, Amount: $amount");
            flash('success', 'Loan created.');
        }
    } elseif ($action === 'approve') {
        $loan_id = intval($_POST['loan_id'] ?? 0);
        $approved_by = get_user_id();
        $stmt = mysqli_prepare($conn, "UPDATE employee_loans SET status='approved', approved_by=?, approved_at=NOW(), updated_at=NOW() WHERE id=? AND company_id=? AND status='pending'");
        mysqli_stmt_bind_param($stmt, "iii", $approved_by, $loan_id, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        audit_log($conn, 'update', 'loans', "Loan #$loan_id approved");
        $loan_data = db_query_one($conn, "SELECT employee_id FROM employee_loans WHERE id=?", [$loan_id], 'i');
        if ($loan_data) { notify_employee($conn, $loan_data['employee_id'], 'Loan Approved', 'Your loan application has been approved.', 'success', 'loans', $loan_id); }
        flash('success', 'Loan approved.');
    } elseif ($action === 'activate') {
        $loan_id = intval($_POST['loan_id'] ?? 0);
        $stmt = mysqli_prepare($conn, "UPDATE employee_loans SET status='active', updated_at=NOW() WHERE id=? AND company_id=? AND status='approved'");
        mysqli_stmt_bind_param($stmt, "ii", $loan_id, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        flash('success', 'Loan activated.');
    } elseif ($action === 'reject') {
        $loan_id = intval($_POST['loan_id'] ?? 0);
        $stmt = mysqli_prepare($conn, "UPDATE employee_loans SET status='rejected', updated_at=NOW() WHERE id=? AND company_id=? AND status='pending'");
        mysqli_stmt_bind_param($stmt, "ii", $loan_id, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        $loan_data = db_query_one($conn, "SELECT employee_id FROM employee_loans WHERE id=?", [$loan_id], 'i');
        if ($loan_data) { notify_employee($conn, $loan_data['employee_id'], 'Loan Rejected', 'Your loan application has been rejected.', 'danger', 'loans', $loan_id); }
        flash('success', 'Loan rejected.');
    } elseif ($action === 'repayment') {
        $loan_id = intval($_POST['loan_id'] ?? 0);
        $pay_amount = floatval($_POST['repay_amount'] ?? 0);
        $pay_date = $_POST['payment_date'] ?? date('Y-m-d');
        $pay_method = sanitize_input($_POST['payment_method'] ?? 'salary_deduction');
        if (empty($pay_method)) $pay_method = 'salary_deduction';
        $pay_remarks = sanitize_input($_POST['repay_remarks'] ?? '');

        $loan = db_query_one($conn, "SELECT * FROM employee_loans WHERE id=? AND company_id=?", [$loan_id, $company_id], 'ii');
        if ($loan && $pay_amount > 0) {
            $stmt = mysqli_prepare($conn, "INSERT INTO loan_repayments (company_id, loan_id, employee_id, amount, payment_date, payment_method, remarks, created_at) VALUES (?,?,?,?,?,?,?,NOW())");
            mysqli_stmt_bind_param($stmt, "iiidsss", $company_id, $loan_id, $loan['employee_id'], $pay_amount, $pay_date, $pay_method, $pay_remarks);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);

            $new_paid = $loan['amount_paid'] + $pay_amount;
            $new_balance = $loan['total_repayable'] - $new_paid;
            if ($new_balance < 0) $new_balance = 0;
            $new_status = $new_balance <= 0 ? 'completed' : $loan['status'];

            $stmt = mysqli_prepare($conn, "UPDATE employee_loans SET amount_paid=?, balance_amount=?, status=?, updated_at=NOW() WHERE id=?");
            mysqli_stmt_bind_param($stmt, "ddsi", $new_paid, $new_balance, $new_status, $loan_id);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            flash('success', 'Repayment recorded.');
        }
    }
    redirect(APP_URL . '/modules/payroll/loans.php');
}

$status_filter = $_GET['status'] ?? '';
$query = "SELECT el.*, CONCAT(e.first_name,' ',e.last_name) as emp_name, e.employee_code FROM employee_loans el JOIN employees e ON el.employee_id=e.id WHERE el.company_id=?";
$params = [$company_id]; $types = 'i';
if ($status_filter) { $query .= " AND el.status=?"; $params[] = $status_filter; $types .= 's'; }
$query .= " ORDER BY el.created_at DESC";
$loans = db_query($conn, $query, $params, $types);

$employees = db_query($conn, "SELECT id, first_name, last_name, employee_code FROM employees WHERE company_id=? AND is_active=1 ORDER BY first_name", [$company_id], 'i');

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>Employee Loans</h3><button class="btn btn-sm btn-primary" onclick="openModal('addLoanModal')">+ Add Loan</button></div>
    <div class="card-body">
        <form class="filter-bar" method="GET">
            <div class="form-group"><select name="status" class="form-control"><option value="">All Status</option><?php foreach(['pending','approved','active','completed','rejected','cancelled'] as $s): ?><option value="<?php echo $s; ?>" <?php echo $status_filter===$s?'selected':''; ?>><?php echo ucfirst($s); ?></option><?php endforeach; ?></select></div>
            <button type="submit" class="btn btn-outline btn-sm">Filter</button>
        </form>
        <div class="table-responsive"><table class="data-table">
            <thead><tr><th>Employee</th><th>Type</th><th>Amount</th><th>EMI</th><th>Tenure</th><th>Paid</th><th>Balance</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($loans as $l): ?>
            <tr>
                <td><?php echo sanitize_output($l['emp_name']); ?><br><small class="text-muted"><?php echo sanitize_output($l['employee_code']); ?></small></td>
                <td><?php echo ucfirst(str_replace('_',' ',$l['loan_type'])); ?></td>
                <td><?php echo format_currency($l['loan_amount']); ?></td>
                <td><?php echo format_currency($l['monthly_emi']); ?></td>
                <td><?php echo $l['tenure_months']; ?> mo</td>
                <td><?php echo format_currency($l['amount_paid']); ?></td>
                <td><strong><?php echo format_currency($l['balance_amount']); ?></strong></td>
                <td><span class="badge badge-<?php echo in_array($l['status'],['approved','active','completed'])?'success':($l['status']==='rejected'?'danger':'warning'); ?>"><?php echo ucfirst($l['status']); ?></span></td>
                <td>
                    <?php if ($l['status'] === 'pending'): ?>
                        <form method="POST" style="display:inline"><?php echo csrf_field(); ?><input type="hidden" name="action" value="approve"><input type="hidden" name="loan_id" value="<?php echo $l['id']; ?>"><button class="btn btn-sm btn-success">Approve</button></form>
                        <form method="POST" style="display:inline"><?php echo csrf_field(); ?><input type="hidden" name="action" value="reject"><input type="hidden" name="loan_id" value="<?php echo $l['id']; ?>"><button class="btn btn-sm btn-danger">Reject</button></form>
                    <?php elseif ($l['status'] === 'approved'): ?>
                        <form method="POST" style="display:inline"><?php echo csrf_field(); ?><input type="hidden" name="action" value="activate"><input type="hidden" name="loan_id" value="<?php echo $l['id']; ?>"><button class="btn btn-sm btn-primary">Activate</button></form>
                    <?php elseif ($l['status'] === 'active'): ?>
                        <button class="btn btn-sm btn-outline" onclick="recordRepayment(<?php echo $l['id']; ?>, <?php echo $l['monthly_emi']; ?>)">Repayment</button>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($loans)): ?><tr><td colspan="9" class="text-center text-muted">No loans found</td></tr><?php endif; ?>
            </tbody>
        </table></div>
    </div>
</div>

<!-- Add Loan Modal -->
<div class="modal-overlay" id="addLoanModal">
    <div class="modal"><div class="modal-header"><h3>Add Employee Loan</h3><button class="modal-close" onclick="closeModal('addLoanModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="add">
        <div class="form-group"><label class="form-label">Employee *</label><select name="employee_id" class="form-control" required><option value="">Select Employee</option><?php foreach($employees as $emp): ?><option value="<?php echo $emp['id']; ?>"><?php echo sanitize_output($emp['first_name'].' '.$emp['last_name'].' ('.$emp['employee_code'].')'); ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label class="form-label">Loan Type *</label><select name="loan_type" class="form-control" required><option value="">Select Type</option><option value="personal">Personal</option><option value="salary_advance">Salary Advance</option><option value="emergency">Emergency</option><option value="housing">Housing</option><option value="education">Education</option><option value="vehicle">Vehicle</option><option value="other">Other</option></select></div>
        <div class="form-row">
            <div class="form-col"><div class="form-group"><label class="form-label">Loan Amount *</label><input type="number" name="loan_amount" class="form-control" step="0.01" required></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Interest Rate (% per annum)</label><input type="number" name="interest_rate" class="form-control" step="0.01" value="0"></div></div>
        </div>
        <div class="form-row">
            <div class="form-col"><div class="form-group"><label class="form-label">Tenure (Months) *</label><input type="number" name="tenure_months" class="form-control" required value="12"></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Start Date *</label><input type="date" name="start_date" class="form-control" required value="<?php echo date('Y-m-d'); ?>"></div></div>
        </div>
        <div class="form-group"><label class="form-label">Remarks</label><textarea name="remarks" class="form-control" rows="2"></textarea></div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Create Loan</button></div></form></div>
</div>

<!-- Repayment Modal -->
<div class="modal-overlay" id="repayModal">
    <div class="modal"><div class="modal-header"><h3>Record Repayment</h3><button class="modal-close" onclick="closeModal('repayModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="repayment"><input type="hidden" name="loan_id" id="repay_loan_id">
        <div class="form-row">
            <div class="form-col"><div class="form-group"><label class="form-label">Amount *</label><input type="number" name="repay_amount" id="repay_amount" class="form-control" step="0.01" required></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Payment Date *</label><input type="date" name="payment_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required></div></div>
        </div>
        <div class="form-group"><label class="form-label">Payment Method</label><select name="payment_method" class="form-control"><option value="salary_deduction">Salary Deduction</option><option value="manual">Manual Payment</option><option value="bank_transfer">Bank Transfer</option></select></div>
        <div class="form-group"><label class="form-label">Remarks</label><textarea name="repay_remarks" class="form-control" rows="2"></textarea></div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Record Payment</button></div></form></div>
</div>

<script>
function recordRepayment(loanId, emi) {
    document.getElementById('repay_loan_id').value = loanId;
    document.getElementById('repay_amount').value = emi;
    openModal('repayModal');
}
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
