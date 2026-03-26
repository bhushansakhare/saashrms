<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin', 'hr_manager']);
$page_title = 'Policy Details';
$company_id = get_company_id();

$id = intval($_GET['id'] ?? 0);
if (!$id) { flash('error', 'Invalid policy.'); redirect(APP_URL . '/modules/policies/list.php'); }

$policy = db_query_one($conn, "SELECT p.*, CONCAT(u.first_name,' ',u.last_name) as created_by_name FROM hr_policies p LEFT JOIN users u ON p.created_by=u.id WHERE p.id=? AND p.company_id=?", [$id, $company_id], 'ii');
if (!$policy) { flash('error', 'Policy not found.'); redirect(APP_URL . '/modules/policies/list.php'); }

// Get acknowledgements
$acknowledgements = db_query($conn, "SELECT a.*, CONCAT(e.first_name,' ',e.last_name) as emp_name, e.employee_code, d.name as dept_name FROM hr_policy_acknowledgements a JOIN employees e ON a.employee_id=e.id LEFT JOIN departments d ON e.department_id=d.id WHERE a.policy_id=? AND a.company_id=? ORDER BY a.acknowledged_at DESC", [$id, $company_id], 'ii');

// Get employees who haven't acknowledged
$pending = db_query($conn, "SELECT e.id, CONCAT(e.first_name,' ',e.last_name) as emp_name, e.employee_code, d.name as dept_name FROM employees e LEFT JOIN departments d ON e.department_id=d.id WHERE e.company_id=? AND e.is_active=1 AND e.id NOT IN (SELECT employee_id FROM hr_policy_acknowledgements WHERE policy_id=?) ORDER BY e.first_name", [$company_id, $id], 'ii');

$categories = ['general'=>'General','attendance'=>'Attendance','leave'=>'Leave','payroll'=>'Payroll','conduct'=>'Code of Conduct','safety'=>'Safety','benefits'=>'Benefits','other'=>'Other'];

include __DIR__ . '/../../includes/header.php';
?>
<div class="card mb-3">
    <div class="card-header">
        <h3><?php echo sanitize_output($policy['title']); ?></h3>
        <div>
            <a href="<?php echo APP_URL; ?>/modules/policies/add.php?id=<?php echo $id; ?>" class="btn btn-sm btn-outline">Edit</a>
            <a href="<?php echo APP_URL; ?>/modules/policies/list.php" class="btn btn-sm btn-outline">Back</a>
        </div>
    </div>
    <div class="card-body">
        <div class="stats-grid mb-3">
            <div class="stat-card">
                <div class="stat-title">Category</div>
                <div class="stat-value" style="font-size:1rem"><?php echo $categories[$policy['category']] ?? ucfirst($policy['category']); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Version</div>
                <div class="stat-value" style="font-size:1rem">v<?php echo sanitize_output($policy['version']); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Effective Date</div>
                <div class="stat-value" style="font-size:1rem"><?php echo format_date($policy['effective_date']); ?></div>
            </div>
            <div class="stat-card <?php echo $policy['is_active'] ? 'success' : 'danger'; ?>">
                <div class="stat-title">Status</div>
                <div class="stat-value" style="font-size:1rem"><?php echo $policy['is_active'] ? 'Active' : 'Inactive'; ?></div>
            </div>
        </div>

        <?php if ($policy['description']): ?>
        <p class="text-muted mb-3"><?php echo sanitize_output($policy['description']); ?></p>
        <?php endif; ?>

        <div style="background:var(--gray-50);border-radius:8px;padding:20px;white-space:pre-wrap;line-height:1.8;font-size:.9rem;border:1px solid var(--gray-200)"><?php echo sanitize_output($policy['content']); ?></div>

        <div class="text-muted mt-2" style="font-size:.8rem">
            Created by <?php echo sanitize_output($policy['created_by_name'] ?? 'System'); ?> on <?php echo format_datetime($policy['created_at']); ?>
            <?php if ($policy['is_mandatory']): ?> | <strong>Mandatory acknowledgement required</strong><?php endif; ?>
        </div>
    </div>
</div>

<!-- Acknowledgement Status -->
<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h3>Acknowledged (<?php echo count($acknowledgements); ?>)</h3>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead><tr><th>Employee</th><th>Code</th><th>Department</th><th>Acknowledged On</th></tr></thead>
                <tbody>
                <?php foreach ($acknowledgements as $a): ?>
                <tr>
                    <td><?php echo sanitize_output($a['emp_name']); ?></td>
                    <td><?php echo sanitize_output($a['employee_code']); ?></td>
                    <td><?php echo sanitize_output($a['dept_name'] ?? '-'); ?></td>
                    <td><span class="badge badge-success"><?php echo format_datetime($a['acknowledged_at']); ?></span></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($acknowledgements)): ?>
                <tr><td colspan="4" class="text-center text-muted">No acknowledgements yet</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Pending (<?php echo count($pending); ?>)</h3>
        </div>
        <div class="card-body">
            <table class="data-table">
                <thead><tr><th>Employee</th><th>Code</th><th>Department</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($pending as $pe): ?>
                <tr>
                    <td><?php echo sanitize_output($pe['emp_name']); ?></td>
                    <td><?php echo sanitize_output($pe['employee_code']); ?></td>
                    <td><?php echo sanitize_output($pe['dept_name'] ?? '-'); ?></td>
                    <td><span class="badge badge-danger">Not Acknowledged</span></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($pending)): ?>
                <tr><td colspan="4" class="text-center text-muted">All employees have acknowledged</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
