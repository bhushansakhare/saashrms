<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager','department_manager']);
$page_title = 'Performance Reviews';
$company_id = get_company_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/performance/reviews.php'); }
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $emp_id = intval($_POST['employee_id'] ?? 0);
        $period_id = intval($_POST['review_period_id'] ?? 0) ?: null;
        $reviewer = get_user_id();
        $rating = floatval($_POST['overall_rating'] ?? 0);
        $strengths = sanitize_input($_POST['strengths'] ?? '');
        $improvements = sanitize_input($_POST['improvements'] ?? '');
        $comments = sanitize_input($_POST['reviewer_comments'] ?? '');
        $status = $_POST['status'] ?? 'draft';
        if (empty($status)) $status = 'draft';

        $stmt = mysqli_prepare($conn, "INSERT INTO performance_reviews (company_id, employee_id, review_period_id, reviewer_id, overall_rating, strengths, improvements, reviewer_comments, status, created_at) VALUES (?,?,?,?,?,?,?,?,?,NOW())");
        mysqli_stmt_bind_param($stmt, "iiiidssss", $company_id, $emp_id, $period_id, $reviewer, $rating, $strengths, $improvements, $comments, $status);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        audit_log($conn, 'create', 'performance', "Created review for employee ID: $emp_id");
        flash('success', 'Review created.');
    } elseif ($action === 'update') {
        $rev_id = intval($_POST['review_id'] ?? 0);
        $rating = floatval($_POST['overall_rating'] ?? 0);
        $strengths = sanitize_input($_POST['strengths'] ?? '');
        $improvements = sanitize_input($_POST['improvements'] ?? '');
        $comments = sanitize_input($_POST['reviewer_comments'] ?? '');
        $status = $_POST['status'] ?? 'draft';
        if (empty($status)) $status = 'draft';
        $stmt = mysqli_prepare($conn, "UPDATE performance_reviews SET overall_rating=?, strengths=?, improvements=?, reviewer_comments=?, status=?, updated_at=NOW() WHERE id=? AND company_id=?");
        mysqli_stmt_bind_param($stmt, "dssssii", $rating, $strengths, $improvements, $comments, $status, $rev_id, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        flash('success', 'Review updated.');
    }
    redirect(APP_URL . '/modules/performance/reviews.php');
}

$reviews = db_query($conn, "SELECT pr.*, CONCAT(e.first_name,' ',e.last_name) as emp_name, e.employee_code, CONCAT(u.first_name,' ',u.last_name) as reviewer_name, rp.name as period_name FROM performance_reviews pr JOIN employees e ON pr.employee_id=e.id LEFT JOIN users u ON pr.reviewer_id=u.id LEFT JOIN review_periods rp ON pr.review_period_id=rp.id WHERE pr.company_id=? ORDER BY pr.created_at DESC", [$company_id], 'i');
$employees = db_query($conn, "SELECT id, first_name, last_name FROM employees WHERE company_id=? AND is_active=1 ORDER BY first_name", [$company_id], 'i');
$periods = db_query($conn, "SELECT id, name FROM review_periods WHERE company_id=? ORDER BY start_date DESC", [$company_id], 'i');

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>Performance Reviews</h3><button class="btn btn-sm btn-primary" onclick="openModal('addModal')">+ New Review</button></div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>Employee</th><th>Period</th><th>Rating</th><th>Reviewer</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($reviews as $r): ?>
        <tr>
            <td><?php echo sanitize_output($r['emp_name']); ?><br><small class="text-muted"><?php echo sanitize_output($r['employee_code']); ?></small></td>
            <td><?php echo sanitize_output($r['period_name'] ?? '-'); ?></td>
            <td>
                <strong><?php echo $r['overall_rating']; ?>/5</strong>
                <div class="progress-bar" style="width:100px"><div class="progress-fill" style="width:<?php echo ($r['overall_rating']/5)*100; ?>%"></div></div>
            </td>
            <td><?php echo sanitize_output($r['reviewer_name'] ?? '-'); ?></td>
            <td><span class="badge badge-<?php echo $r['status']==='completed'?'success':($r['status']==='submitted'?'info':'warning'); ?>"><?php echo ucfirst($r['status']); ?></span></td>
            <td><?php echo format_date($r['created_at']); ?></td>
            <td><button class="btn btn-sm btn-outline" onclick="viewReview(<?php echo htmlspecialchars(json_encode($r)); ?>)">View/Edit</button></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($reviews)): ?><tr><td colspan="7" class="text-center text-muted">No reviews found</td></tr><?php endif; ?>
        </tbody></table>
    </div>
</div>

<div class="modal-overlay" id="addModal">
    <div class="modal"><div class="modal-header"><h3>New Review</h3><button class="modal-close" onclick="closeModal('addModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="create">
        <div class="form-row">
            <div class="form-col"><div class="form-group"><label class="form-label">Employee *</label><select name="employee_id" class="form-control" required><option value="">Select Employee</option><?php foreach($employees as $emp): ?><option value="<?php echo $emp['id']; ?>"><?php echo sanitize_output($emp['first_name'].' '.$emp['last_name']); ?></option><?php endforeach; ?></select></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Review Period *</label><select name="review_period_id" class="form-control"><option value="">Select Period</option><?php foreach($periods as $p): ?><option value="<?php echo $p['id']; ?>"><?php echo sanitize_output($p['name']); ?></option><?php endforeach; ?></select></div></div>
        </div>
        <div class="form-row">
            <div class="form-col"><div class="form-group"><label class="form-label">Review Type *</label><select name="review_type" class="form-control"><option value="annual">Annual</option><option value="probation">Probation</option><option value="mid_year">Mid-Year</option><option value="project">Project-Based</option><option value="360">360 Degree</option></select></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Review Date *</label><input type="date" name="review_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required></div></div>
        </div>
        <div class="form-group"><label class="form-label">Overall Rating (1-5) *</label><input type="number" name="overall_rating" class="form-control" min="0" max="5" step="0.5" required></div>
        <div class="form-group"><label class="form-label">Strengths</label><textarea name="strengths" class="form-control" rows="2"></textarea></div>
        <div class="form-group"><label class="form-label">Areas for Improvement</label><textarea name="improvements" class="form-control" rows="2"></textarea></div>
        <div class="form-group"><label class="form-label">Comments</label><textarea name="reviewer_comments" class="form-control" rows="2"></textarea></div>
        <div class="form-group"><label class="form-label">Status</label><select name="status" class="form-control"><option value="draft">Draft</option><option value="submitted">Submitted</option><option value="completed">Completed</option></select></div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Create</button></div></form></div>
</div>

<div class="modal-overlay" id="viewModal">
    <div class="modal"><div class="modal-header"><h3>Edit Review</h3><button class="modal-close" onclick="closeModal('viewModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="update"><input type="hidden" name="review_id" id="view_id">
        <div class="form-group"><label class="form-label">Rating (1-5)</label><input type="number" name="overall_rating" id="view_rating" class="form-control" min="0" max="5" step="0.5"></div>
        <div class="form-group"><label class="form-label">Strengths</label><textarea name="strengths" id="view_strengths" class="form-control" rows="2"></textarea></div>
        <div class="form-group"><label class="form-label">Improvements</label><textarea name="improvements" id="view_improvements" class="form-control" rows="2"></textarea></div>
        <div class="form-group"><label class="form-label">Comments</label><textarea name="reviewer_comments" id="view_comments" class="form-control" rows="2"></textarea></div>
        <div class="form-group"><label class="form-label">Status</label><select name="status" id="view_status" class="form-control"><option value="draft">Draft</option><option value="submitted">Submitted</option><option value="completed">Completed</option></select></div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Update</button></div></form></div>
</div>

<script>
function viewReview(r) {
    document.getElementById('view_id').value = r.id;
    document.getElementById('view_rating').value = r.overall_rating;
    document.getElementById('view_strengths').value = r.strengths || '';
    document.getElementById('view_improvements').value = r.improvements || '';
    document.getElementById('view_comments').value = r.reviewer_comments || '';
    document.getElementById('view_status').value = r.status;
    openModal('viewModal');
}
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
