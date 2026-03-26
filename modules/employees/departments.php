<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager']);
$page_title = 'Departments';
$company_id = get_company_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/employees/departments.php'); }

    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $name = sanitize_input($_POST['name'] ?? '');
        $code = sanitize_input($_POST['code'] ?? '');
        $head_id = intval($_POST['department_head_id'] ?? 0) ?: null;
        $desc = sanitize_input($_POST['description'] ?? '');
        if ($name) {
            $stmt = mysqli_prepare($conn, "INSERT INTO departments (company_id, name, code, department_head_id, description, is_active, created_at) VALUES (?,?,?,?,?,1,NOW())");
            mysqli_stmt_bind_param($stmt, "issis", $company_id, $name, $code, $head_id, $desc);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            audit_log($conn, 'create', 'departments', "Created department: $name");
            flash('success', 'Department created.');
        }
    } elseif ($action === 'edit') {
        $dept_id = intval($_POST['id'] ?? 0);
        $name = sanitize_input($_POST['name'] ?? '');
        $code = sanitize_input($_POST['code'] ?? '');
        $head_id = intval($_POST['department_head_id'] ?? 0) ?: null;
        $desc = sanitize_input($_POST['description'] ?? '');
        $active = intval($_POST['is_active'] ?? 1);
        if ($name && $dept_id) {
            $stmt = mysqli_prepare($conn, "UPDATE departments SET name=?, code=?, department_head_id=?, description=?, is_active=?, updated_at=NOW() WHERE id=? AND company_id=?");
            mysqli_stmt_bind_param($stmt, "ssissii", $name, $code, $head_id, $desc, $active, $dept_id, $company_id);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            audit_log($conn, 'update', 'departments', "Updated department ID: $dept_id");
            flash('success', 'Department updated.');
        }
    } elseif ($action === 'delete') {
        $dept_id = intval($_POST['id'] ?? 0);
        $emp_count = db_query_one($conn, "SELECT COUNT(*) as c FROM employees WHERE department_id=? AND company_id=?", [$dept_id, $company_id], 'ii')['c'];
        if ($emp_count > 0) {
            flash('error', "Cannot delete: $emp_count employees are assigned to this department.");
        } else {
            $stmt = mysqli_prepare($conn, "DELETE FROM departments WHERE id=? AND company_id=?");
            mysqli_stmt_bind_param($stmt, "ii", $dept_id, $company_id);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            audit_log($conn, 'delete', 'departments', "Deleted department ID: $dept_id");
            flash('success', 'Department deleted.');
        }
    }
    redirect(APP_URL . '/modules/employees/departments.php');
}

$departments = db_query($conn, "SELECT d.*, CONCAT(e.first_name,' ',e.last_name) as head_name, (SELECT COUNT(*) FROM employees WHERE department_id=d.id AND company_id=d.company_id) as emp_count FROM departments d LEFT JOIN employees e ON d.department_head_id=e.id WHERE d.company_id=? ORDER BY d.name", [$company_id], 'i');
$employees = db_query($conn, "SELECT id, first_name, last_name FROM employees WHERE company_id=? AND is_active=1 ORDER BY first_name", [$company_id], 'i');

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header">
        <h3>Departments (<?php echo count($departments); ?>)</h3>
        <button class="btn btn-sm btn-primary" onclick="openModal('addDeptModal')">+ Add Department</button>
    </div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>Name</th><th>Code</th><th>Head</th><th>Employees</th><th>Status</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($departments as $d): ?>
        <tr>
            <td><strong><?php echo sanitize_output($d['name']); ?></strong><?php if ($d['description']): ?><br><small class="text-muted"><?php echo sanitize_output($d['description']); ?></small><?php endif; ?></td>
            <td><?php echo sanitize_output($d['code'] ?? '-'); ?></td>
            <td><?php echo sanitize_output($d['head_name'] ?? '-'); ?></td>
            <td><?php echo $d['emp_count']; ?></td>
            <td><span class="badge badge-<?php echo $d['is_active'] ? 'success' : 'danger'; ?>"><?php echo $d['is_active'] ? 'Active' : 'Inactive'; ?></span></td>
            <td class="actions">
                <button class="btn btn-sm btn-outline" onclick="editDept(<?php echo htmlspecialchars(json_encode($d)); ?>)">Edit</button>
                <?php if ($d['emp_count'] == 0): ?>
                <form method="POST" style="display:inline" onsubmit="return confirm('Delete this department?')">
                    <?php echo csrf_field(); ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($departments)): ?><tr><td colspan="6" class="text-center text-muted">No departments found</td></tr><?php endif; ?>
        </tbody></table>
    </div>
</div>

<div class="modal-overlay" id="addDeptModal">
    <div class="modal"><div class="modal-header"><h3>Add Department</h3><button class="modal-close" onclick="closeModal('addDeptModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="add">
        <div class="form-row">
            <div class="form-col"><div class="form-group"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" required></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Department Code *</label><input type="text" name="code" class="form-control" placeholder="e.g. ENG, HR, FIN" required></div></div>
        </div>
        <div class="form-group"><label class="form-label">Department Head</label><select name="department_head_id" class="form-control"><option value="">Select</option><?php foreach($employees as $emp): ?><option value="<?php echo $emp['id']; ?>"><?php echo sanitize_output($emp['first_name'].' '.$emp['last_name']); ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Create</button></div></form></div>
</div>

<div class="modal-overlay" id="editDeptModal">
    <div class="modal"><div class="modal-header"><h3>Edit Department</h3><button class="modal-close" onclick="closeModal('editDeptModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="edit"><input type="hidden" name="id" id="edit_dept_id">
        <div class="form-row">
            <div class="form-col"><div class="form-group"><label class="form-label">Name *</label><input type="text" name="name" id="edit_dept_name" class="form-control" required></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Department Code *</label><input type="text" name="code" id="edit_dept_code" class="form-control" required></div></div>
        </div>
        <div class="form-group"><label class="form-label">Department Head</label><select name="department_head_id" id="edit_dept_head" class="form-control"><option value="">Select</option><?php foreach($employees as $emp): ?><option value="<?php echo $emp['id']; ?>"><?php echo sanitize_output($emp['first_name'].' '.$emp['last_name']); ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label class="form-label">Description</label><textarea name="description" id="edit_dept_desc" class="form-control" rows="2"></textarea></div>
        <div class="form-group"><label class="form-label">Status</label><select name="is_active" id="edit_dept_active" class="form-control"><option value="1">Active</option><option value="0">Inactive</option></select></div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Update</button></div></form></div>
</div>

<script>
function editDept(d) {
    document.getElementById('edit_dept_id').value = d.id;
    document.getElementById('edit_dept_name').value = d.name;
    document.getElementById('edit_dept_code').value = d.code || '';
    document.getElementById('edit_dept_head').value = d.department_head_id || '';
    document.getElementById('edit_dept_desc').value = d.description || '';
    document.getElementById('edit_dept_active').value = d.is_active;
    openModal('editDeptModal');
}
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
