<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager']);
$page_title = 'Exit Management';
$company_id = get_company_id();

$exits = db_query($conn, "SELECT er.*, CONCAT(e.first_name,' ',e.last_name) as emp_name, e.employee_code, d.name as dept_name FROM exit_requests er JOIN employees e ON er.employee_id=e.id LEFT JOIN departments d ON e.department_id=d.id WHERE er.company_id=? ORDER BY er.created_at DESC", [$company_id], 'i');

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header">
        <h3>Exit Requests</h3>
        <a href="<?php echo APP_URL; ?>/modules/exit/initiate.php" class="btn btn-sm btn-primary">+ Initiate Exit</a>
    </div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>Employee</th><th>Department</th><th>Resignation Date</th><th>Last Working Day</th><th>Reason</th><th>Status</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($exits as $ex): ?>
        <tr>
            <td><?php echo sanitize_output($ex['emp_name']); ?><br><small class="text-muted"><?php echo sanitize_output($ex['employee_code']); ?></small></td>
            <td><?php echo sanitize_output($ex['dept_name'] ?? '-'); ?></td>
            <td><?php echo format_date($ex['resignation_date']); ?></td>
            <td><?php echo format_date($ex['last_working_date']); ?></td>
            <td><?php echo sanitize_output(truncate_text($ex['reason'] ?? '', 40)); ?></td>
            <td><span class="badge badge-<?php echo $ex['status']==='completed'?'success':($ex['status']==='approved'?'info':'warning'); ?>"><?php echo ucfirst($ex['status']); ?></span></td>
            <td><a href="<?php echo APP_URL; ?>/modules/exit/view.php?id=<?php echo $ex['id']; ?>" class="btn btn-sm btn-outline">View</a></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($exits)): ?><tr><td colspan="7" class="text-center text-muted">No exit requests</td></tr><?php endif; ?>
        </tbody></table>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
