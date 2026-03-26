<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager']);
$page_title = 'Leave Balances';
$company_id = get_company_id();
$year = intval($_GET['year'] ?? date('Y'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/leave/balances.php'); }
    $action = $_POST['action'] ?? '';

    if ($action === 'initialize') {
        $init_year = intval($_POST['year'] ?? date('Y'));
        $leave_types = db_query($conn, "SELECT * FROM leave_types WHERE company_id=? AND is_active=1", [$company_id], 'i');
        $employees = db_query($conn, "SELECT id FROM employees WHERE company_id=? AND is_active=1 AND employment_status='active'", [$company_id], 'i');
        $count = 0;
        foreach ($employees as $emp) {
            foreach ($leave_types as $lt) {
                $existing = db_query_one($conn, "SELECT id FROM leave_balances WHERE employee_id=? AND leave_type_id=? AND company_id=? AND year=?", [$emp['id'], $lt['id'], $company_id, $init_year], 'iiii');
                if (!$existing) {
                    $carry = 0;
                    if ($lt['carry_forward']) {
                        $prev = db_query_one($conn, "SELECT balance_days FROM leave_balances WHERE employee_id=? AND leave_type_id=? AND company_id=? AND year=?", [$emp['id'], $lt['id'], $company_id, $init_year-1], 'iiii');
                        if ($prev) $carry = min($prev['balance_days'], $lt['max_carry_days']);
                    }
                    $total = $lt['days_per_year'] + $carry;
                    $stmt = mysqli_prepare($conn, "INSERT INTO leave_balances (company_id, employee_id, leave_type_id, year, total_days, used_days, balance_days, carried_forward, created_at) VALUES (?,?,?,?,?,0,?,?,NOW())");
                    mysqli_stmt_bind_param($stmt, "iiiiidi", $company_id, $emp['id'], $lt['id'], $init_year, $total, $total, $carry);
                    mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
                    $count++;
                }
            }
        }
        flash('success', "$count leave balance records initialized for $init_year.");
    } elseif ($action === 'adjust') {
        $bal_id = intval($_POST['balance_id'] ?? 0);
        $adj = floatval($_POST['adjustment'] ?? 0);
        $reason = sanitize_input($_POST['reason'] ?? '');
        if ($bal_id && $adj != 0) {
            $stmt = mysqli_prepare($conn, "UPDATE leave_balances SET total_days = total_days + ?, balance_days = balance_days + ?, updated_at=NOW() WHERE id=? AND company_id=?");
            mysqli_stmt_bind_param($stmt, "ddii", $adj, $adj, $bal_id, $company_id);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            audit_log($conn, 'update', 'leave', "Adjusted leave balance #$bal_id by $adj days. Reason: $reason");
            flash('success', 'Leave balance adjusted.');
        }
    }
    redirect(APP_URL . '/modules/leave/balances.php?year=' . $year);
}

$balances = db_query($conn, "SELECT lb.*, lt.name as leave_type, CONCAT(e.first_name,' ',e.last_name) as emp_name, e.employee_code FROM leave_balances lb JOIN leave_types lt ON lb.leave_type_id=lt.id JOIN employees e ON lb.employee_id=e.id WHERE lb.company_id=? AND lb.year=? ORDER BY e.first_name, lt.name", [$company_id, $year], 'ii');

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header">
        <h3>Leave Balances - <?php echo $year; ?></h3>
        <div class="btn-group">
            <a href="?year=<?php echo $year-1; ?>" class="btn btn-sm btn-outline">&laquo; <?php echo $year-1; ?></a>
            <a href="?year=<?php echo $year+1; ?>" class="btn btn-sm btn-outline"><?php echo $year+1; ?> &raquo;</a>
            <form method="POST" style="display:inline"><?php echo csrf_field(); ?><input type="hidden" name="action" value="initialize"><input type="hidden" name="year" value="<?php echo $year; ?>"><button class="btn btn-sm btn-primary" onclick="return confirm('Initialize leave balances for <?php echo $year; ?>?')">Initialize <?php echo $year; ?></button></form>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive"><table class="data-table searchable-table">
            <thead><tr><th>Employee</th><th>Leave Type</th><th>Total</th><th>Used</th><th>Balance</th><th>Carried</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($balances as $b): ?>
            <tr>
                <td><?php echo sanitize_output($b['emp_name']); ?><br><small class="text-muted"><?php echo sanitize_output($b['employee_code']); ?></small></td>
                <td><?php echo sanitize_output($b['leave_type']); ?></td>
                <td><?php echo $b['total_days']; ?></td>
                <td><?php echo $b['used_days']; ?></td>
                <td><strong><?php echo $b['balance_days']; ?></strong></td>
                <td><?php echo $b['carried_forward']; ?></td>
                <td><button class="btn btn-sm btn-outline" onclick="adjustBalance(<?php echo $b['id']; ?>,'<?php echo sanitize_output($b['emp_name']); ?>','<?php echo sanitize_output($b['leave_type']); ?>')">Adjust</button></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($balances)): ?><tr><td colspan="7" class="text-center text-muted">No balances found. Click "Initialize" to set up.</td></tr><?php endif; ?>
            </tbody>
        </table></div>
    </div>
</div>

<div class="modal-overlay" id="adjustModal">
    <div class="modal"><div class="modal-header"><h3>Adjust Balance</h3><button class="modal-close" onclick="closeModal('adjustModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="adjust"><input type="hidden" name="balance_id" id="adj_bal_id">
        <p id="adj_info"></p>
        <div class="form-group"><label class="form-label">Adjustment (+ to add, - to deduct)</label><input type="number" name="adjustment" class="form-control" step="0.5" required></div>
        <div class="form-group"><label class="form-label">Reason</label><input type="text" name="reason" class="form-control" required></div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Apply</button></div></form></div>
</div>

<script>
function adjustBalance(id, emp, type) {
    document.getElementById('adj_bal_id').value = id;
    document.getElementById('adj_info').textContent = emp + ' - ' + type;
    openModal('adjustModal');
}
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
