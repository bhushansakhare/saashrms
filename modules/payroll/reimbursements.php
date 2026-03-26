<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager','finance_admin']);
$page_title = 'Reimbursements';
$company_id = get_company_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/payroll/reimbursements.php'); }
    $action = $_POST['action'] ?? '';
    $claim_id = intval($_POST['id'] ?? 0);

    if ($action === 'add_claim') {
        $emp_id = intval($_POST['employee_id'] ?? 0);
        $category = sanitize_input($_POST['category'] ?? 'other');
        if (empty($category)) $category = 'other';
        $amount = floatval($_POST['amount'] ?? 0);
        $claim_date = $_POST['claim_date'] ?? date('Y-m-d');
        $desc = sanitize_input($_POST['description'] ?? '');
        if ($emp_id && $amount > 0) {
            $stmt = mysqli_prepare($conn, "INSERT INTO reimbursement_claims (company_id, employee_id, category, amount, description, claim_date, status, created_at) VALUES (?,?,?,?,?,?,'pending',NOW())");
            mysqli_stmt_bind_param($stmt, "iisdss", $company_id, $emp_id, $category, $amount, $desc, $claim_date);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            flash('success', 'Claim added.');
        }
    } elseif (in_array($action, ['approved', 'rejected'])) {
        $remarks = sanitize_input($_POST['remarks'] ?? '');
        $approved_by = get_user_id();
        $approved_amount = floatval($_POST['approved_amount'] ?? 0);
        $approved_at = ($action === 'approved') ? date('Y-m-d H:i:s') : null;
        $stmt = mysqli_prepare($conn, "UPDATE reimbursement_claims SET status=?, approved_by=?, approved_amount=?, remarks=?, approved_at=?, updated_at=NOW() WHERE id=? AND company_id=?");
        mysqli_stmt_bind_param($stmt, "sidssii", $action, $approved_by, $approved_amount, $remarks, $approved_at, $claim_id, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        audit_log($conn, 'update', 'reimbursements', "Reimbursement #$claim_id $action");
        flash('success', 'Reimbursement ' . $action . '.');
    }
    redirect(APP_URL . '/modules/payroll/reimbursements.php');
}

$status_filter = $_GET['status'] ?? '';
$query = "SELECT rc.*, CONCAT(e.first_name,' ',e.last_name) as emp_name, e.employee_code FROM reimbursement_claims rc JOIN employees e ON rc.employee_id=e.id WHERE rc.company_id=?";
$params = [$company_id]; $types = 'i';
if ($status_filter) { $query .= " AND rc.status=?"; $params[] = $status_filter; $types .= 's'; }
$query .= " ORDER BY rc.claim_date DESC";
$pagination = paginate($conn, $query, $params, $types, intval($_GET['page'] ?? 1));
$employees = db_query($conn, "SELECT id, first_name, last_name, employee_code FROM employees WHERE company_id=? AND is_active=1 ORDER BY first_name", [$company_id], 'i');

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>Reimbursement Claims</h3><button class="btn btn-sm btn-primary" onclick="openModal('addClaimModal')">+ Add Claim</button></div>
    <div class="card-body">
        <form class="filter-bar" method="GET">
            <div class="form-group"><select name="status" class="form-control"><option value="">All Status</option><?php foreach(['pending','approved','rejected','paid'] as $s): ?><option value="<?php echo $s; ?>" <?php echo $status_filter===$s?'selected':''; ?>><?php echo ucfirst($s); ?></option><?php endforeach; ?></select></div>
            <button type="submit" class="btn btn-outline btn-sm">Filter</button>
        </form>
        <div class="table-responsive"><table class="data-table">
            <thead><tr><th>Employee</th><th>Category</th><th>Date</th><th>Amount</th><th>Approved</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($pagination['data'] as $r): ?>
            <tr>
                <td><?php echo sanitize_output($r['emp_name']); ?><br><small class="text-muted"><?php echo sanitize_output($r['employee_code']); ?></small></td>
                <td><?php echo sanitize_output($r['category'] ?? '-'); ?></td>
                <td><?php echo format_date($r['claim_date']); ?></td>
                <td><?php echo format_currency($r['amount']); ?></td>
                <td><?php echo $r['approved_amount'] ? format_currency($r['approved_amount']) : '-'; ?></td>
                <td><span class="badge badge-<?php echo $r['status']==='approved'||$r['status']==='paid'?'success':($r['status']==='rejected'?'danger':'warning'); ?>"><?php echo ucfirst($r['status']); ?></span></td>
                <td>
                    <?php if ($r['status'] === 'pending'): ?>
                    <button class="btn btn-sm btn-outline" onclick="reviewClaim(<?php echo $r['id']; ?>, <?php echo $r['amount']; ?>)">Review</button>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($pagination['data'])): ?><tr><td colspan="7" class="text-center text-muted">No claims found</td></tr><?php endif; ?>
            </tbody>
        </table></div>
        <?php echo render_pagination($pagination, APP_URL . '/modules/payroll/reimbursements.php?' . http_build_query(array_filter(['status'=>$status_filter]))); ?>
    </div>
</div>

<div class="modal-overlay" id="addClaimModal">
    <div class="modal"><div class="modal-header"><h3>Add Reimbursement Claim</h3><button class="modal-close" onclick="closeModal('addClaimModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="add_claim">
        <div class="form-group"><label class="form-label">Employee *</label><select name="employee_id" class="form-control" required><option value="">Select Employee</option><?php foreach($employees as $emp): ?><option value="<?php echo $emp['id']; ?>"><?php echo sanitize_output($emp['first_name'].' '.$emp['last_name'].' ('.$emp['employee_code'].')'); ?></option><?php endforeach; ?></select></div>
        <div class="form-row">
            <div class="form-col"><div class="form-group"><label class="form-label">Category *</label><select name="category" class="form-control" required><option value="">Select Category</option><option value="travel">Travel</option><option value="food">Food</option><option value="medical">Medical</option><option value="equipment">Equipment</option><option value="other">Other</option></select></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Amount *</label><input type="number" name="amount" class="form-control" step="0.01" required></div></div>
        </div>
        <div class="form-group"><label class="form-label">Claim Date *</label><input type="date" name="claim_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required></div>
        <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2" placeholder="Describe the expense..."></textarea></div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Submit Claim</button></div></form></div>
</div>

<div class="modal-overlay" id="reviewModal">
    <div class="modal"><div class="modal-header"><h3>Review Claim</h3><button class="modal-close" onclick="closeModal('reviewModal')">&times;</button></div>
    <form method="POST" id="reviewForm"><div class="modal-body"><?php echo csrf_field(); ?>
        <input type="hidden" name="id" id="review_id">
        <input type="hidden" name="action" id="review_action">
        <div class="form-group"><label class="form-label">Approved Amount</label><input type="number" name="approved_amount" id="review_amount" class="form-control" step="0.01"></div>
        <div class="form-group"><label class="form-label">Remarks</label><textarea name="remarks" class="form-control" rows="2"></textarea></div>
        <div class="form-group"><label class="form-label">Decision</label>
            <div class="btn-group">
                <button type="button" class="btn btn-success" onclick="submitReview('approved')">Approve</button>
                <button type="button" class="btn btn-danger" onclick="submitReview('rejected')">Reject</button>
            </div>
        </div>
    </div></form></div>
</div>

<script>
function reviewClaim(id, amount) {
    document.getElementById('review_id').value = id;
    document.getElementById('review_amount').value = amount;
    document.getElementById('review_action').value = '';
    openModal('reviewModal');
}
function submitReview(action) {
    document.getElementById('review_action').value = action;
    document.getElementById('reviewForm').submit();
}
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
