<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager','department_manager']);
$page_title = 'Leave Requests';
$company_id = get_company_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/leave/requests.php'); }
    $action = $_POST['action'] ?? '';
    $req_id = intval($_POST['id'] ?? 0);

    if (in_array($action, ['approved', 'rejected'])) {
        $remarks = sanitize_input($_POST['remarks'] ?? '');
        $approved_by = get_user_id();
        $stmt = mysqli_prepare($conn, "UPDATE leave_requests SET status=?, approved_by=?, admin_remarks=?, updated_at=NOW() WHERE id=? AND company_id=?");
        mysqli_stmt_bind_param($stmt, "sisii", $action, $approved_by, $remarks, $req_id, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);

        if ($action === 'approved') {
            $lr = db_query_one($conn, "SELECT * FROM leave_requests WHERE id=?", [$req_id], 'i');
            if ($lr) {
                $stmt = mysqli_prepare($conn, "UPDATE leave_balances SET used_days = used_days + ?, balance_days = balance_days - ? WHERE employee_id=? AND leave_type_id=? AND company_id=? AND year=YEAR(?)");
                $days = $lr['total_days'];
                mysqli_stmt_bind_param($stmt, "ddiiss", $days, $days, $lr['employee_id'], $lr['leave_type_id'], $company_id, $lr['from_date']);
                mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            }
        }

        $lr = db_query_one($conn, "SELECT employee_id FROM leave_requests WHERE id=?", [$req_id], 'i');
        if ($lr) {
            $emp = db_query_one($conn, "SELECT user_id FROM employees WHERE id=?", [$lr['employee_id']], 'i');
            if ($emp && $emp['user_id']) {
                create_notification($conn, $emp['user_id'], 'Leave ' . ucfirst($action), "Your leave request has been $action.", $action === 'approved' ? 'success' : 'warning', 'leave', $req_id);
            }
            notify_employee($conn, $lr['employee_id'], 'Leave ' . ucfirst($action), 'Your leave request has been ' . $action . '.', $action === 'approved' ? 'success' : 'danger', 'leave', null);
        }

        audit_log($conn, 'update', 'leave', "Leave request #$req_id $action");
        flash('success', 'Leave request ' . $action . '.');
    }
    redirect(APP_URL . '/modules/leave/requests.php');
}

$status_filter = $_GET['status'] ?? '';
$query = "SELECT lr.*, lt.name as leave_type, CONCAT(e.first_name,' ',e.last_name) as emp_name, e.employee_code FROM leave_requests lr JOIN leave_types lt ON lr.leave_type_id=lt.id JOIN employees e ON lr.employee_id=e.id WHERE lr.company_id=?";
$params = [$company_id]; $types = 'i';
if ($status_filter) { $query .= " AND lr.status=?"; $params[] = $status_filter; $types .= 's'; }
$query .= " ORDER BY lr.applied_on DESC";
$pagination = paginate($conn, $query, $params, $types, intval($_GET['page'] ?? 1));

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>Leave Requests</h3></div>
    <div class="card-body">
        <form class="filter-bar" method="GET">
            <div class="form-group"><select name="status" class="form-control"><option value="">All Status</option><?php foreach(['pending','approved','rejected','cancelled'] as $s): ?><option value="<?php echo $s; ?>" <?php echo $status_filter===$s?'selected':''; ?>><?php echo ucfirst($s); ?></option><?php endforeach; ?></select></div>
            <button type="submit" class="btn btn-outline btn-sm">Filter</button>
        </form>
        <div class="table-responsive"><table class="data-table">
            <thead><tr><th>Employee</th><th>Type</th><th>From</th><th>To</th><th>Days</th><th>Reason</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($pagination['data'] as $lr): ?>
            <tr>
                <td><?php echo sanitize_output($lr['emp_name']); ?><br><small class="text-muted"><?php echo sanitize_output($lr['employee_code']); ?></small></td>
                <td><?php echo sanitize_output($lr['leave_type']); ?></td>
                <td><?php echo format_date($lr['from_date']); ?></td>
                <td><?php echo format_date($lr['to_date']); ?></td>
                <td><?php echo $lr['total_days']; ?></td>
                <td><?php echo sanitize_output(truncate_text($lr['reason'] ?? '', 50)); ?></td>
                <td><span class="badge badge-<?php echo $lr['status']==='approved'?'success':($lr['status']==='rejected'?'danger':'warning'); ?>"><?php echo ucfirst($lr['status']); ?></span></td>
                <td>
                    <?php if ($lr['status'] === 'pending'): ?>
                    <form method="POST" style="display:inline"><?php echo csrf_field(); ?><input type="hidden" name="id" value="<?php echo $lr['id']; ?>"><input type="hidden" name="action" value="approved"><button class="btn btn-sm btn-success">Approve</button></form>
                    <form method="POST" style="display:inline"><?php echo csrf_field(); ?><input type="hidden" name="id" value="<?php echo $lr['id']; ?>"><input type="hidden" name="action" value="rejected"><button class="btn btn-sm btn-danger">Reject</button></form>
                    <?php else: echo '-'; endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($pagination['data'])): ?><tr><td colspan="8" class="text-center text-muted">No leave requests found</td></tr><?php endif; ?>
            </tbody>
        </table></div>
        <?php echo render_pagination($pagination, APP_URL . '/modules/leave/requests.php?' . http_build_query(array_filter(['status'=>$status_filter]))); ?>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
