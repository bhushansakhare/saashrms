<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager']);
$company_id = get_company_id();

$id = intval($_GET['id'] ?? 0);
$exit = db_query_one($conn, "SELECT er.*, CONCAT(e.first_name,' ',e.last_name) as emp_name, e.employee_code, e.email, e.date_of_joining, d.name as dept_name, des.name as desig_name FROM exit_requests er JOIN employees e ON er.employee_id=e.id LEFT JOIN departments d ON e.department_id=d.id LEFT JOIN designations des ON e.designation_id=des.id WHERE er.id=? AND er.company_id=?", [$id, $company_id], 'ii');
if (!$exit) { flash('error', 'Exit request not found.'); redirect(APP_URL . '/modules/exit/list.php'); }
$page_title = 'Exit: ' . $exit['emp_name'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/exit/view.php?id=' . $id); }
    $action = $_POST['action'] ?? '';

    if ($action === 'update_clearance') {
        $clr_id = intval($_POST['clearance_id'] ?? 0);
        $status = $_POST['status'] ?? 'pending';
        if (empty($status)) $status = 'pending';
        $remarks = sanitize_input($_POST['remarks'] ?? '');
        $cleared_by = get_user_id();
        $cleared_at = ($status === 'cleared') ? date('Y-m-d H:i:s') : null;
        $stmt = mysqli_prepare($conn, "UPDATE exit_clearances SET status=?, cleared_by=?, cleared_at=?, remarks=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "sissi", $status, $cleared_by, $cleared_at, $remarks, $clr_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        flash('success', 'Clearance updated.');
    } elseif ($action === 'approve') {
        $stmt = mysqli_prepare($conn, "UPDATE exit_requests SET status='approved', approved_by=?, updated_at=NOW() WHERE id=? AND company_id=?");
        $approved_by = get_user_id();
        mysqli_stmt_bind_param($stmt, "iii", $approved_by, $id, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        flash('success', 'Exit approved.');
    } elseif ($action === 'complete') {
        $stmt = mysqli_prepare($conn, "UPDATE exit_requests SET status='completed', updated_at=NOW() WHERE id=? AND company_id=?");
        mysqli_stmt_bind_param($stmt, "ii", $id, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        $stmt = mysqli_prepare($conn, "UPDATE employees SET employment_status='terminated', is_active=0, updated_at=NOW() WHERE id=? AND company_id=?");
        mysqli_stmt_bind_param($stmt, "ii", $exit['employee_id'], $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        if ($exit['employee_id']) {
            $emp = db_query_one($conn, "SELECT user_id FROM employees WHERE id=?", [$exit['employee_id']], 'i');
            if ($emp && $emp['user_id']) {
                $stmt = mysqli_prepare($conn, "UPDATE users SET is_active=0 WHERE id=?");
                mysqli_stmt_bind_param($stmt, "i", $emp['user_id']); mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            }
        }
        audit_log($conn, 'update', 'exit', "Exit completed for employee ID: {$exit['employee_id']}");
        flash('success', 'Exit completed. Employee deactivated.');
    } elseif ($action === 'save_interview') {
        $feedback = sanitize_input($_POST['feedback'] ?? '');
        $reason = sanitize_input($_POST['exit_reason'] ?? '');
        $rating = intval($_POST['overall_experience'] ?? 3);
        $existing = db_query_one($conn, "SELECT id FROM exit_interviews WHERE exit_request_id=?", [$id], 'i');
        if ($existing) {
            $stmt = mysqli_prepare($conn, "UPDATE exit_interviews SET feedback=?, exit_reason=?, overall_experience=? WHERE exit_request_id=?");
            mysqli_stmt_bind_param($stmt, "ssii", $feedback, $reason, $rating, $id);
        } else {
            $conducted_by = get_user_id();
            $stmt = mysqli_prepare($conn, "INSERT INTO exit_interviews (exit_request_id, company_id, conducted_by, feedback, exit_reason, overall_experience, interview_date, created_at) VALUES (?,?,?,?,?,?,NOW(),NOW())");
            mysqli_stmt_bind_param($stmt, "iiissi", $id, $company_id, $conducted_by, $feedback, $reason, $rating);
        }
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        flash('success', 'Exit interview saved.');
    }
    redirect(APP_URL . '/modules/exit/view.php?id=' . $id);
}

$clearances = db_query($conn, "SELECT ec.*, CONCAT(u.first_name,' ',u.last_name) as cleared_name FROM exit_clearances ec LEFT JOIN users u ON ec.cleared_by=u.id WHERE ec.exit_request_id=? ORDER BY ec.department", [$id], 'i');
$interview = db_query_one($conn, "SELECT * FROM exit_interviews WHERE exit_request_id=?", [$id], 'i');
$all_cleared = !empty($clearances) && count(array_filter($clearances, fn($c) => $c['status'] !== 'cleared')) === 0;

include __DIR__ . '/../../includes/header.php';
?>
<div class="card mb-3">
    <div class="card-header">
        <h3>Exit: <?php echo sanitize_output($exit['emp_name']); ?></h3>
        <div class="btn-group">
            <?php if ($exit['status'] === 'pending'): ?>
            <form method="POST" style="display:inline"><?php echo csrf_field(); ?><input type="hidden" name="action" value="approve"><button class="btn btn-sm btn-success">Approve</button></form>
            <?php endif; ?>
            <?php if ($exit['status'] === 'approved' && $all_cleared): ?>
            <form method="POST" style="display:inline"><?php echo csrf_field(); ?><input type="hidden" name="action" value="complete"><button class="btn btn-sm btn-primary" onclick="return confirm('Complete exit and deactivate employee?')">Complete Exit</button></form>
            <?php endif; ?>
            <a href="<?php echo APP_URL; ?>/modules/exit/experience_letter.php?id=<?php echo $id; ?>" class="btn btn-sm btn-outline">Experience Letter</a>
        </div>
    </div>
    <div class="card-body">
        <div class="grid-2">
            <div>
                <p><strong>Employee:</strong> <?php echo sanitize_output($exit['emp_name'].' ('.$exit['employee_code'].')'); ?></p>
                <p><strong>Department:</strong> <?php echo sanitize_output($exit['dept_name'] ?? '-'); ?></p>
                <p><strong>Designation:</strong> <?php echo sanitize_output($exit['desig_name'] ?? '-'); ?></p>
                <p><strong>Joining Date:</strong> <?php echo format_date($exit['date_of_joining']); ?></p>
            </div>
            <div>
                <p><strong>Exit Type:</strong> <?php echo ucfirst($exit['exit_type']); ?></p>
                <p><strong>Resignation Date:</strong> <?php echo format_date($exit['resignation_date']); ?></p>
                <p><strong>Last Working Day:</strong> <?php echo format_date($exit['last_working_date']); ?></p>
                <p><strong>Status:</strong> <span class="badge badge-<?php echo $exit['status']==='completed'?'success':($exit['status']==='approved'?'info':'warning'); ?>"><?php echo ucfirst($exit['status']); ?></span></p>
            </div>
        </div>
        <?php if ($exit['reason']): ?><p><strong>Reason:</strong> <?php echo nl2br(sanitize_output($exit['reason'])); ?></p><?php endif; ?>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header"><h4>Clearance</h4></div>
        <div class="card-body">
            <table class="data-table"><thead><tr><th>Department</th><th>Status</th><th>Cleared By</th><th>Actions</th></tr></thead><tbody>
            <?php foreach ($clearances as $c): ?>
            <tr>
                <td><strong><?php echo sanitize_output($c['department']); ?></strong></td>
                <td><span class="badge badge-<?php echo $c['status']==='cleared'?'success':'warning'; ?>"><?php echo ucfirst($c['status']); ?></span></td>
                <td><?php echo sanitize_output($c['cleared_name'] ?? '-'); ?></td>
                <td>
                    <?php if ($c['status'] !== 'cleared'): ?>
                    <form method="POST" style="display:inline"><?php echo csrf_field(); ?><input type="hidden" name="action" value="update_clearance"><input type="hidden" name="clearance_id" value="<?php echo $c['id']; ?>"><input type="hidden" name="status" value="cleared"><button class="btn btn-sm btn-success">Clear</button></form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody></table>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h4>Exit Interview</h4></div>
        <div class="card-body">
            <form method="POST"><?php echo csrf_field(); ?><input type="hidden" name="action" value="save_interview">
                <div class="form-group"><label class="form-label">Exit Reason</label><textarea name="exit_reason" class="form-control" rows="2"><?php echo sanitize_output($interview['exit_reason'] ?? ''); ?></textarea></div>
                <div class="form-group"><label class="form-label">Feedback</label><textarea name="feedback" class="form-control" rows="3"><?php echo sanitize_output($interview['feedback'] ?? ''); ?></textarea></div>
                <div class="form-group"><label class="form-label">Overall Experience (1-5)</label><input type="number" name="overall_experience" class="form-control" min="1" max="5" value="<?php echo $interview['overall_experience'] ?? 3; ?>"></div>
                <button type="submit" class="btn btn-primary btn-sm">Save Interview</button>
            </form>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
