<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['employee', 'company_admin', 'hr_manager', 'department_manager', 'finance_admin']);
$page_title = 'Company Policies';
$company_id = get_company_id();
$emp_id = get_employee_id();

// For non-employee roles: look up employee_id
if (!$emp_id) {
    $user_emp = db_query_one($conn, "SELECT id FROM employees WHERE user_id=? AND company_id=?", [get_user_id(), $company_id], 'ii');
    if ($user_emp) { $emp_id = $user_emp['id']; }
}

// Handle acknowledgement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf_token($_POST['csrf_token'] ?? '')) {
    $policy_id = intval($_POST['policy_id'] ?? 0);
    if ($policy_id && $emp_id) {
        // Verify policy exists and is active
        $pol = db_query_one($conn, "SELECT id FROM hr_policies WHERE id=? AND company_id=? AND is_active=1", [$policy_id, $company_id], 'ii');
        if ($pol) {
            $ip = $_SERVER['REMOTE_ADDR'] ?? '';
            $stmt = mysqli_prepare($conn, "INSERT IGNORE INTO hr_policy_acknowledgements (policy_id, employee_id, company_id, acknowledged_at, ip_address) VALUES (?,?,?,NOW(),?)");
            mysqli_stmt_bind_param($stmt, "iiis", $policy_id, $emp_id, $company_id, $ip);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            flash('success', 'Policy acknowledged successfully.');
        }
    }
    redirect(APP_URL . '/modules/employee/policies.php');
}

// View single policy
$view_id = intval($_GET['id'] ?? 0);
if ($view_id) {
    $policy = db_query_one($conn, "SELECT * FROM hr_policies WHERE id=? AND company_id=? AND is_active=1", [$view_id, $company_id], 'ii');
    if (!$policy) { flash('error', 'Policy not found.'); redirect(APP_URL . '/modules/employee/policies.php'); }

    $ack = null;
    if ($emp_id) {
        $ack = db_query_one($conn, "SELECT * FROM hr_policy_acknowledgements WHERE policy_id=? AND employee_id=?", [$view_id, $emp_id], 'ii');
    }
    $categories = ['general'=>'General','attendance'=>'Attendance','leave'=>'Leave','payroll'=>'Payroll','conduct'=>'Code of Conduct','safety'=>'Safety','benefits'=>'Benefits','other'=>'Other'];

    include __DIR__ . '/../../includes/header.php';
    ?>
    <div class="card">
        <div class="card-header">
            <h3><?php echo sanitize_output($policy['title']); ?></h3>
            <a href="<?php echo APP_URL; ?>/modules/employee/policies.php" class="btn btn-sm btn-outline">Back to Policies</a>
        </div>
        <div class="card-body">
            <div class="stats-grid mb-3" style="grid-template-columns:repeat(3,1fr)">
                <div class="stat-card">
                    <div class="stat-title">Category</div>
                    <div class="stat-value" style="font-size:.95rem"><?php echo $categories[$policy['category']] ?? ucfirst($policy['category']); ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Version</div>
                    <div class="stat-value" style="font-size:.95rem">v<?php echo sanitize_output($policy['version']); ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Effective Date</div>
                    <div class="stat-value" style="font-size:.95rem"><?php echo format_date($policy['effective_date']); ?></div>
                </div>
            </div>

            <?php if ($policy['description']): ?>
            <p class="text-muted mb-3"><em><?php echo sanitize_output($policy['description']); ?></em></p>
            <?php endif; ?>

            <div style="background:var(--gray-50);border-radius:8px;padding:24px;white-space:pre-wrap;line-height:1.8;font-size:.9rem;border:1px solid var(--gray-200);margin-bottom:24px"><?php echo sanitize_output($policy['content']); ?></div>

            <?php if ($ack): ?>
                <div class="alert alert-success">
                    <strong>You acknowledged this policy on <?php echo format_datetime($ack['acknowledged_at']); ?></strong>
                </div>
            <?php elseif ($emp_id): ?>
                <div style="background:#FEF3C7;border:1px solid #F59E0B;border-radius:8px;padding:20px;text-align:center">
                    <p style="margin-bottom:12px;font-weight:600;color:#92400E">
                        <?php echo $policy['is_mandatory'] ? 'This policy requires your acknowledgement.' : 'You have not yet acknowledged this policy.'; ?>
                    </p>
                    <form method="POST" onsubmit="return confirm('I confirm that I have read and understood this policy.')">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="policy_id" value="<?php echo $policy['id']; ?>">
                        <button type="submit" class="btn btn-success">I Have Read & Acknowledge This Policy</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php
    include __DIR__ . '/../../includes/footer.php';
    exit;
}

// List all active policies
$policies = db_query($conn, "SELECT p.*,
    (SELECT COUNT(*) FROM hr_policy_acknowledgements a WHERE a.policy_id=p.id AND a.employee_id=?) as is_acknowledged
    FROM hr_policies p
    WHERE p.company_id=? AND p.is_active=1
    ORDER BY p.is_mandatory DESC, p.effective_date DESC", [$emp_id ?: 0, $company_id], 'ii');

$pending_count = 0;
$acknowledged_count = 0;
foreach ($policies as $p) {
    if ($p['is_acknowledged']) { $acknowledged_count++; } else { $pending_count++; }
}

$categories = ['general'=>'General','attendance'=>'Attendance','leave'=>'Leave','payroll'=>'Payroll','conduct'=>'Code of Conduct','safety'=>'Safety','benefits'=>'Benefits','other'=>'Other'];

include __DIR__ . '/../../includes/header.php';
?>
<div class="stats-grid mb-3" style="grid-template-columns:repeat(3,1fr)">
    <div class="stat-card">
        <div class="stat-title">Total Policies</div>
        <div class="stat-value"><?php echo count($policies); ?></div>
    </div>
    <div class="stat-card success">
        <div class="stat-title">Acknowledged</div>
        <div class="stat-value"><?php echo $acknowledged_count; ?></div>
    </div>
    <div class="stat-card <?php echo $pending_count > 0 ? 'danger' : ''; ?>">
        <div class="stat-title">Pending</div>
        <div class="stat-value"><?php echo $pending_count; ?></div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3>Company Policies</h3></div>
    <div class="card-body">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Policy</th>
                    <th>Category</th>
                    <th>Effective Date</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($policies as $p): ?>
            <tr>
                <td>
                    <strong><?php echo sanitize_output($p['title']); ?></strong>
                    <?php if ($p['description']): ?><br><small class="text-muted"><?php echo sanitize_output(truncate_text($p['description'], 80)); ?></small><?php endif; ?>
                </td>
                <td><span class="badge badge-info"><?php echo $categories[$p['category']] ?? ucfirst($p['category']); ?></span></td>
                <td><?php echo format_date($p['effective_date']); ?></td>
                <td><?php echo $p['is_mandatory'] ? '<span class="badge badge-warning">Mandatory</span>' : '<span class="badge badge-secondary">Optional</span>'; ?></td>
                <td>
                    <?php if ($p['is_acknowledged']): ?>
                        <span class="badge badge-success">Acknowledged</span>
                    <?php else: ?>
                        <span class="badge badge-danger">Pending</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="<?php echo APP_URL; ?>/modules/employee/policies.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-<?php echo $p['is_acknowledged'] ? 'outline' : 'primary'; ?>">
                        <?php echo $p['is_acknowledged'] ? 'View' : 'Read & Acknowledge'; ?>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($policies)): ?>
            <tr><td colspan="6" class="text-center text-muted">No company policies published yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
