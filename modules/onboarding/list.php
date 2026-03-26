<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager']);
$page_title = 'Onboarding';
$company_id = get_company_id();

$employees = db_query($conn, "SELECT e.id, CONCAT(e.first_name,' ',e.last_name) as name, e.employee_code, e.date_of_joining, d.name as dept_name, (SELECT COUNT(*) FROM onboarding_tasks ot WHERE ot.employee_id=e.id) as total_tasks, (SELECT COUNT(*) FROM onboarding_tasks ot WHERE ot.employee_id=e.id AND ot.status='completed') as done_tasks FROM employees e LEFT JOIN departments d ON e.department_id=d.id WHERE e.company_id=? AND e.is_active=1 AND EXISTS (SELECT 1 FROM onboarding_tasks ot WHERE ot.employee_id=e.id) ORDER BY e.date_of_joining DESC", [$company_id], 'i');

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header">
        <h3>Onboarding</h3>
        <div class="btn-group">
            <a href="<?php echo APP_URL; ?>/modules/onboarding/templates.php" class="btn btn-sm btn-outline">Templates</a>
            <a href="<?php echo APP_URL; ?>/modules/onboarding/setup.php" class="btn btn-sm btn-primary">+ Setup Onboarding</a>
        </div>
    </div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>Employee</th><th>Code</th><th>Department</th><th>Joining Date</th><th>Progress</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($employees as $emp): $pct = $emp['total_tasks'] > 0 ? round(($emp['done_tasks']/$emp['total_tasks'])*100) : 0; ?>
        <tr>
            <td><strong><?php echo sanitize_output($emp['name']); ?></strong></td>
            <td><?php echo sanitize_output($emp['employee_code']); ?></td>
            <td><?php echo sanitize_output($emp['dept_name'] ?? '-'); ?></td>
            <td><?php echo format_date($emp['date_of_joining']); ?></td>
            <td>
                <div class="progress-bar" style="width:120px"><div class="progress-fill" style="width:<?php echo $pct; ?>%"></div></div>
                <small><?php echo $emp['done_tasks']; ?>/<?php echo $emp['total_tasks']; ?> (<?php echo $pct; ?>%)</small>
            </td>
            <td><a href="<?php echo APP_URL; ?>/modules/onboarding/setup.php?employee_id=<?php echo $emp['id']; ?>" class="btn btn-sm btn-outline">Manage</a></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($employees)): ?><tr><td colspan="6" class="text-center text-muted">No onboarding in progress</td></tr><?php endif; ?>
        </tbody></table>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
