<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['employee']);
$page_title = 'My Reimbursements';
$company_id = get_company_id();
$emp_id = get_employee_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $category = sanitize_input($_POST['category'] ?? '');
        $amount = floatval($_POST['amount'] ?? 0);
        $desc = sanitize_input($_POST['description'] ?? '');
        $claim_date = $_POST['claim_date'] ?? date('Y-m-d');

        $receipt = '';
        if (!empty($_FILES['receipt']['name'])) {
            $upload = handle_file_upload($_FILES['receipt'], UPLOAD_PATH . 'receipts/', ['pdf','jpg','jpeg','png'], MAX_FILE_SIZE);
            if ($upload['success']) $receipt = $upload['filename'];
        }

        if ($amount > 0 && $category) {
            $stmt = mysqli_prepare($conn, "INSERT INTO reimbursement_claims (company_id, employee_id, category, amount, description, receipt_path, claim_date, status, created_at) VALUES (?,?,?,?,?,?,?,'pending',NOW())");
            mysqli_stmt_bind_param($stmt, "iisdsss", $company_id, $emp_id, $category, $amount, $desc, $receipt, $claim_date);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            flash('success', 'Claim submitted.');
        }
    }
    redirect(APP_URL . '/modules/employee/reimbursements.php');
}

$claims = db_query($conn, "SELECT * FROM reimbursement_claims WHERE employee_id=? AND company_id=? ORDER BY claim_date DESC", [$emp_id, $company_id], 'ii');
include __DIR__ . '/../../includes/header.php';
?>
<div class="card mb-3">
    <div class="card-header"><h3>Submit Claim</h3></div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data"><?php echo csrf_field(); ?>
            <div class="form-row">
                <div class="form-col"><div class="form-group"><label class="form-label">Category *</label><select name="category" class="form-control" required><option value="">Select</option><option value="travel">Travel</option><option value="food">Food</option><option value="medical">Medical</option><option value="telephone">Telephone</option><option value="other">Other</option></select></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">Amount *</label><input type="number" name="amount" class="form-control" step="0.01" required></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">Date</label><input type="date" name="claim_date" class="form-control" value="<?php echo date('Y-m-d'); ?>"></div></div>
            </div>
            <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
            <div class="form-group"><label class="form-label">Receipt</label><input type="file" name="receipt" class="form-control"></div>
            <button type="submit" class="btn btn-primary">Submit Claim</button>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-header"><h3>My Claims</h3></div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>Date</th><th>Category</th><th>Amount</th><th>Approved</th><th>Status</th><th>Remarks</th></tr></thead><tbody>
        <?php foreach ($claims as $c): ?>
        <tr>
            <td><?php echo format_date($c['claim_date']); ?></td>
            <td><?php echo ucfirst($c['category']); ?></td>
            <td><?php echo format_currency($c['amount']); ?></td>
            <td><?php echo $c['approved_amount'] ? format_currency($c['approved_amount']) : '-'; ?></td>
            <td><span class="badge badge-<?php echo $c['status']==='approved'||$c['status']==='paid'?'success':($c['status']==='rejected'?'danger':'warning'); ?>"><?php echo ucfirst($c['status']); ?></span></td>
            <td><?php echo sanitize_output($c['remarks'] ?? '-'); ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody></table>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
