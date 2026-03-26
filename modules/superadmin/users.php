<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role('super_admin');
$page_title = 'All Users';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/superadmin/users.php'); }
    $action = $_POST['action'] ?? '';
    $id = intval($_POST['id'] ?? 0);
    if ($action === 'toggle') {
        $stmt = mysqli_prepare($conn, "UPDATE users SET is_active=IF(is_active=1,0,1), updated_at=NOW() WHERE id=? AND role != 'super_admin'");
        mysqli_stmt_bind_param($stmt, "i", $id); mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        audit_log($conn, 'update', 'users', "Toggled user status ID: $id");
        flash('success', 'User status updated.');
    }
    if ($action === 'reset_password') {
        $new_pass = hash_password('Company@123');
        $stmt = mysqli_prepare($conn, "UPDATE users SET password=?, updated_at=NOW() WHERE id=? AND role != 'super_admin'");
        mysqli_stmt_bind_param($stmt, "si", $new_pass, $id); mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        audit_log($conn, 'update', 'users', "Reset password for user ID: $id");
        flash('success', 'Password reset to Company@123');
    }
    redirect(APP_URL . '/modules/superadmin/users.php');
}

$search = sanitize_input($_GET['search'] ?? '');
$role_filter = $_GET['role'] ?? '';
$company_filter = intval($_GET['company_id'] ?? 0);

$query = "SELECT u.*, c.name as company_name FROM users u LEFT JOIN companies c ON u.company_id=c.id WHERE u.role != 'super_admin'";
$params = []; $types = '';
if ($search) { $s = "%$search%"; $query .= " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ?)"; $params = array_merge($params, [$s,$s,$s]); $types .= 'sss'; }
if ($role_filter) { $query .= " AND u.role=?"; $params[] = $role_filter; $types .= 's'; }
if ($company_filter) { $query .= " AND u.company_id=?"; $params[] = $company_filter; $types .= 'i'; }
$query .= " ORDER BY u.created_at DESC";
$pagination = paginate($conn, $query, $params, $types, intval($_GET['page'] ?? 1));

$all_companies = db_query($conn, "SELECT id, name FROM companies ORDER BY name");

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>Platform Users</h3></div>
    <div class="card-body">
        <form class="filter-bar" method="GET">
            <div class="form-group"><input type="text" name="search" class="form-control" placeholder="Search..." value="<?php echo sanitize_output($search); ?>"></div>
            <div class="form-group"><select name="role" class="form-control"><option value="">All Roles</option><?php foreach(['company_admin','hr_manager','department_manager','finance_admin','employee'] as $r): ?><option value="<?php echo $r; ?>" <?php echo $role_filter===$r?'selected':''; ?>><?php echo ucwords(str_replace('_',' ',$r)); ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><select name="company_id" class="form-control"><option value="">All Companies</option><?php foreach($all_companies as $c): ?><option value="<?php echo $c['id']; ?>" <?php echo $company_filter==$c['id']?'selected':''; ?>><?php echo sanitize_output($c['name']); ?></option><?php endforeach; ?></select></div>
            <button type="submit" class="btn btn-outline btn-sm">Filter</button>
        </form>
        <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Company</th><th>Status</th><th>Last Login</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($pagination['data'] as $u): ?>
            <tr>
                <td><?php echo sanitize_output($u['first_name'].' '.$u['last_name']); ?></td>
                <td><?php echo sanitize_output($u['email']); ?></td>
                <td><span class="badge badge-primary"><?php echo ucwords(str_replace('_',' ',$u['role'])); ?></span></td>
                <td><?php echo sanitize_output($u['company_name'] ?? '-'); ?></td>
                <td><span class="badge badge-<?php echo $u['is_active']?'success':'danger'; ?>"><?php echo $u['is_active']?'Active':'Inactive'; ?></span></td>
                <td><?php echo $u['last_login'] ? format_datetime($u['last_login']) : 'Never'; ?></td>
                <td class="actions">
                    <form method="POST" style="display:inline"><?php echo csrf_field(); ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?php echo $u['id']; ?>"><button class="btn btn-sm btn-outline"><?php echo $u['is_active']?'Deactivate':'Activate'; ?></button></form>
                    <form method="POST" style="display:inline" onsubmit="return confirm('Reset password?')"><?php echo csrf_field(); ?><input type="hidden" name="action" value="reset_password"><input type="hidden" name="id" value="<?php echo $u['id']; ?>"><button class="btn btn-sm btn-warning">Reset Pass</button></form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php echo render_pagination($pagination, APP_URL . '/modules/superadmin/users.php?' . http_build_query(array_filter(['search'=>$search,'role'=>$role_filter,'company_id'=>$company_filter]))); ?>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
