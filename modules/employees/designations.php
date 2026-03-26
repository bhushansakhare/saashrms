<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager']);
$page_title = 'Designations';
$company_id = get_company_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/employees/designations.php'); }

    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $name = sanitize_input($_POST['name'] ?? '');
        $dept_id = intval($_POST['department_id'] ?? 0) ?: null;
        $level = intval($_POST['level'] ?? 0) ?: null;
        $desc = sanitize_input($_POST['description'] ?? '');
        if ($name) {
            $stmt = mysqli_prepare($conn, "INSERT INTO designations (company_id, name, department_id, level, description, is_active, created_at) VALUES (?,?,?,?,?,1,NOW())");
            mysqli_stmt_bind_param($stmt, "isiis", $company_id, $name, $dept_id, $level, $desc);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            audit_log($conn, 'create', 'designations', "Created designation: $name");
            flash('success', 'Designation created.');
        }
    } elseif ($action === 'edit') {
        $desig_id = intval($_POST['id'] ?? 0);
        $name = sanitize_input($_POST['name'] ?? '');
        $dept_id = intval($_POST['department_id'] ?? 0) ?: null;
        $level = intval($_POST['level'] ?? 0) ?: null;
        $desc = sanitize_input($_POST['description'] ?? '');
        $active = intval($_POST['is_active'] ?? 1);
        if ($name && $desig_id) {
            $stmt = mysqli_prepare($conn, "UPDATE designations SET name=?, department_id=?, level=?, description=?, is_active=?, updated_at=NOW() WHERE id=? AND company_id=?");
            mysqli_stmt_bind_param($stmt, "siisiii", $name, $dept_id, $level, $desc, $active, $desig_id, $company_id);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            audit_log($conn, 'update', 'designations', "Updated designation ID: $desig_id");
            flash('success', 'Designation updated.');
        }
    } elseif ($action === 'delete') {
        $desig_id = intval($_POST['id'] ?? 0);
        $emp_count = db_query_one($conn, "SELECT COUNT(*) as c FROM employees WHERE designation_id=? AND company_id=?", [$desig_id, $company_id], 'ii')['c'];
        if ($emp_count > 0) {
            flash('error', "Cannot delete: $emp_count employees have this designation.");
        } else {
            $stmt = mysqli_prepare($conn, "DELETE FROM designations WHERE id=? AND company_id=?");
            mysqli_stmt_bind_param($stmt, "ii", $desig_id, $company_id);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            audit_log($conn, 'delete', 'designations', "Deleted designation ID: $desig_id");
            flash('success', 'Designation deleted.');
        }
    }
    redirect(APP_URL . '/modules/employees/designations.php');
}

$designations = db_query($conn, "SELECT des.*, d.name as dept_name, (SELECT COUNT(*) FROM employees WHERE designation_id=des.id AND company_id=des.company_id) as emp_count FROM designations des LEFT JOIN departments d ON des.department_id=d.id WHERE des.company_id=? ORDER BY des.name", [$company_id], 'i');
$departments = db_query($conn, "SELECT id, name FROM departments WHERE company_id=? AND is_active=1 ORDER BY name", [$company_id], 'i');

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header">
        <h3>Designations (<?php echo count($designations); ?>)</h3>
        <button class="btn btn-sm btn-primary" onclick="openModal('addDesigModal')">+ Add Designation</button>
    </div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>Name</th><th>Department</th><th>Level</th><th>Employees</th><th>Status</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($designations as $d): ?>
        <tr>
            <td><strong><?php echo sanitize_output($d['name']); ?></strong></td>
            <td><?php echo sanitize_output($d['dept_name'] ?? 'All'); ?></td>
            <td><?php echo $d['level'] ?? '-'; ?></td>
            <td><?php echo $d['emp_count']; ?></td>
            <td><span class="badge badge-<?php echo $d['is_active'] ? 'success' : 'danger'; ?>"><?php echo $d['is_active'] ? 'Active' : 'Inactive'; ?></span></td>
            <td class="actions">
                <button class="btn btn-sm btn-outline" onclick="editDesig(<?php echo htmlspecialchars(json_encode($d)); ?>)">Edit</button>
                <?php if ($d['emp_count'] == 0): ?>
                <form method="POST" style="display:inline" onsubmit="return confirm('Delete this designation?')">
                    <?php echo csrf_field(); ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($designations)): ?><tr><td colspan="6" class="text-center text-muted">No designations found</td></tr><?php endif; ?>
        </tbody></table>
    </div>
</div>

<div class="modal-overlay" id="addDesigModal">
    <div class="modal"><div class="modal-header"><h3>Add Designation</h3><button class="modal-close" onclick="closeModal('addDesigModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="add">
        <div class="form-group"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Department</label><select name="department_id" class="form-control"><option value="">All Departments</option><?php foreach($departments as $dept): ?><option value="<?php echo $dept['id']; ?>"><?php echo sanitize_output($dept['name']); ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label class="form-label">Level</label><input type="number" name="level" class="form-control" min="1" max="20" placeholder="e.g. 1=Entry, 10=Senior"></div>
        <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Create</button></div></form></div>
</div>

<div class="modal-overlay" id="editDesigModal">
    <div class="modal"><div class="modal-header"><h3>Edit Designation</h3><button class="modal-close" onclick="closeModal('editDesigModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="edit"><input type="hidden" name="id" id="edit_desig_id">
        <div class="form-group"><label class="form-label">Name *</label><input type="text" name="name" id="edit_desig_name" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Department</label><select name="department_id" id="edit_desig_dept" class="form-control"><option value="">All Departments</option><?php foreach($departments as $dept): ?><option value="<?php echo $dept['id']; ?>"><?php echo sanitize_output($dept['name']); ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label class="form-label">Level</label><input type="number" name="level" id="edit_desig_level" class="form-control" min="1" max="20"></div>
        <div class="form-group"><label class="form-label">Description</label><textarea name="description" id="edit_desig_desc" class="form-control" rows="2"></textarea></div>
        <div class="form-group"><label class="form-label">Status</label><select name="is_active" id="edit_desig_active" class="form-control"><option value="1">Active</option><option value="0">Inactive</option></select></div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Update</button></div></form></div>
</div>

<script>
function editDesig(d) {
    document.getElementById('edit_desig_id').value = d.id;
    document.getElementById('edit_desig_name').value = d.name;
    document.getElementById('edit_desig_dept').value = d.department_id || '';
    document.getElementById('edit_desig_level').value = d.level || '';
    document.getElementById('edit_desig_desc').value = d.description || '';
    document.getElementById('edit_desig_active').value = d.is_active;
    openModal('editDesigModal');
}
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
