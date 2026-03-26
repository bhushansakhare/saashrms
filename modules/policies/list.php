<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin', 'hr_manager']);
$page_title = 'HR Policies';
$company_id = get_company_id();

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf_token($_POST['csrf_token'] ?? '')) {
    $action = $_POST['action'] ?? '';
    $policy_id = intval($_POST['policy_id'] ?? 0);

    if ($action === 'toggle' && $policy_id) {
        $stmt = mysqli_prepare($conn, "UPDATE hr_policies SET is_active = NOT is_active, updated_at=NOW() WHERE id=? AND company_id=?");
        mysqli_stmt_bind_param($stmt, "ii", $policy_id, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        flash('success', 'Policy status updated.');
    } elseif ($action === 'delete' && $policy_id) {
        $stmt = mysqli_prepare($conn, "DELETE FROM hr_policy_acknowledgements WHERE policy_id=? AND company_id=?");
        mysqli_stmt_bind_param($stmt, "ii", $policy_id, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        $stmt = mysqli_prepare($conn, "DELETE FROM hr_policies WHERE id=? AND company_id=?");
        mysqli_stmt_bind_param($stmt, "ii", $policy_id, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        flash('success', 'Policy deleted.');
    }
    redirect(APP_URL . '/modules/policies/list.php');
}

$category_filter = $_GET['category'] ?? '';
$query = "SELECT p.*, CONCAT(u.first_name,' ',u.last_name) as created_by_name,
          (SELECT COUNT(*) FROM hr_policy_acknowledgements a WHERE a.policy_id=p.id) as ack_count,
          (SELECT COUNT(*) FROM employees e WHERE e.company_id=p.company_id AND e.is_active=1) as total_employees
          FROM hr_policies p
          LEFT JOIN users u ON p.created_by=u.id
          WHERE p.company_id=?";
$params = [$company_id]; $types = 'i';
if ($category_filter) { $query .= " AND p.category=?"; $params[] = $category_filter; $types .= 's'; }
$query .= " ORDER BY p.is_active DESC, p.effective_date DESC";
$policies = db_query($conn, $query, $params, $types);

$categories = ['general'=>'General','attendance'=>'Attendance','leave'=>'Leave','payroll'=>'Payroll','conduct'=>'Code of Conduct','safety'=>'Safety','benefits'=>'Benefits','other'=>'Other'];

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header">
        <h3>HR Policies</h3>
        <a href="<?php echo APP_URL; ?>/modules/policies/add.php" class="btn btn-sm btn-primary">+ Add Policy</a>
    </div>
    <div class="card-body">
        <form class="filter-bar" method="GET">
            <div class="form-group">
                <select name="category" class="form-control">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $k => $v): ?>
                    <option value="<?php echo $k; ?>" <?php echo $category_filter === $k ? 'selected' : ''; ?>><?php echo $v; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-outline btn-sm">Filter</button>
        </form>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Policy</th>
                    <th>Category</th>
                    <th>Version</th>
                    <th>Effective Date</th>
                    <th>Mandatory</th>
                    <th>Acknowledged</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($policies as $p): ?>
            <tr>
                <td>
                    <strong><?php echo sanitize_output($p['title']); ?></strong>
                    <?php if ($p['description']): ?><br><small class="text-muted"><?php echo sanitize_output(truncate_text($p['description'], 60)); ?></small><?php endif; ?>
                </td>
                <td><span class="badge badge-info"><?php echo $categories[$p['category']] ?? ucfirst($p['category']); ?></span></td>
                <td>v<?php echo sanitize_output($p['version']); ?></td>
                <td><?php echo format_date($p['effective_date']); ?></td>
                <td><?php echo $p['is_mandatory'] ? '<span class="badge badge-warning">Required</span>' : '<span class="badge badge-secondary">Optional</span>'; ?></td>
                <td>
                    <span class="badge badge-<?php echo ($p['ack_count'] >= $p['total_employees']) ? 'success' : 'warning'; ?>">
                        <?php echo $p['ack_count']; ?>/<?php echo $p['total_employees']; ?>
                    </span>
                </td>
                <td>
                    <span class="badge badge-<?php echo $p['is_active'] ? 'success' : 'danger'; ?>">
                        <?php echo $p['is_active'] ? 'Active' : 'Inactive'; ?>
                    </span>
                </td>
                <td>
                    <a href="<?php echo APP_URL; ?>/modules/policies/view.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline">View</a>
                    <a href="<?php echo APP_URL; ?>/modules/policies/add.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline">Edit</a>
                    <form method="POST" style="display:inline">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="toggle">
                        <input type="hidden" name="policy_id" value="<?php echo $p['id']; ?>">
                        <button class="btn btn-sm btn-<?php echo $p['is_active'] ? 'warning' : 'success'; ?>"><?php echo $p['is_active'] ? 'Deactivate' : 'Activate'; ?></button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($policies)): ?>
            <tr><td colspan="8" class="text-center text-muted">No policies found. Click "+ Add Policy" to create one.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
