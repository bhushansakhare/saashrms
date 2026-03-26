<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager']);
$page_title = 'Leave Types';
$company_id = get_company_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/leave/types.php'); }
    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'edit') {
        $name = sanitize_input($_POST['name'] ?? '');
        $days = intval($_POST['days_per_year'] ?? 0);
        $carry = intval($_POST['carry_forward'] ?? 0);
        $max_carry = intval($_POST['max_carry_days'] ?? 0);
        $paid = intval($_POST['is_paid'] ?? 1);
        $active = intval($_POST['is_active'] ?? 1);

        if ($action === 'add' && $name) {
            $code = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $name), 0, 5));
            $stmt = mysqli_prepare($conn, "INSERT INTO leave_types (company_id, name, code, days_per_year, carry_forward, max_carry_days, is_paid, is_active, created_at) VALUES (?,?,?,?,?,?,?,?,NOW())");
            mysqli_stmt_bind_param($stmt, "issiiiii", $company_id, $name, $code, $days, $carry, $max_carry, $paid, $active);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            flash('success', 'Leave type created.');
        } elseif ($action === 'edit') {
            $id = intval($_POST['id'] ?? 0);
            $stmt = mysqli_prepare($conn, "UPDATE leave_types SET name=?, days_per_year=?, carry_forward=?, max_carry_days=?, is_paid=?, is_active=? WHERE id=? AND company_id=?");
            mysqli_stmt_bind_param($stmt, "siiiiiii", $name, $days, $carry, $max_carry, $paid, $active, $id, $company_id);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            flash('success', 'Leave type updated.');
        }
    }
    redirect(APP_URL . '/modules/leave/types.php');
}

$types = db_query($conn, "SELECT * FROM leave_types WHERE company_id=? ORDER BY name", [$company_id], 'i');
include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>Leave Types</h3><button class="btn btn-sm btn-primary" onclick="openModal('addModal')">+ Add Leave Type</button></div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>Name</th><th>Days/Year</th><th>Carry Forward</th><th>Max Carry</th><th>Paid</th><th>Status</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($types as $t): ?>
        <tr>
            <td><strong><?php echo sanitize_output($t['name']); ?></strong></td>
            <td><?php echo $t['days_per_year']; ?></td>
            <td><?php echo $t['carry_forward'] ? 'Yes' : 'No'; ?></td>
            <td><?php echo $t['max_carry_days']; ?></td>
            <td><span class="badge badge-<?php echo $t['is_paid']?'success':'warning'; ?>"><?php echo $t['is_paid']?'Paid':'Unpaid'; ?></span></td>
            <td><span class="badge badge-<?php echo $t['is_active']?'success':'danger'; ?>"><?php echo $t['is_active']?'Active':'Inactive'; ?></span></td>
            <td><button class="btn btn-sm btn-outline" onclick="editType(<?php echo htmlspecialchars(json_encode($t)); ?>)">Edit</button></td>
        </tr>
        <?php endforeach; ?>
        </tbody></table>
    </div>
</div>

<div class="modal-overlay" id="addModal">
    <div class="modal"><div class="modal-header"><h3>Add Leave Type</h3><button class="modal-close" onclick="closeModal('addModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="add">
        <div class="form-group"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Days Per Year *</label><input type="number" name="days_per_year" class="form-control" required value="12"></div>
        <div class="form-row">
            <div class="form-col"><div class="form-group"><label class="form-label">Carry Forward</label><select name="carry_forward" class="form-control"><option value="0">No</option><option value="1">Yes</option></select></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Max Carry Days</label><input type="number" name="max_carry_days" class="form-control" value="0"></div></div>
        </div>
        <div class="form-group"><label class="form-label">Paid</label><select name="is_paid" class="form-control"><option value="1">Paid</option><option value="0">Unpaid</option></select></div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Create</button></div></form></div>
</div>

<div class="modal-overlay" id="editModal">
    <div class="modal"><div class="modal-header"><h3>Edit Leave Type</h3><button class="modal-close" onclick="closeModal('editModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="edit"><input type="hidden" name="id" id="edit_id">
        <div class="form-group"><label class="form-label">Name *</label><input type="text" name="name" id="edit_name" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Days Per Year</label><input type="number" name="days_per_year" id="edit_days" class="form-control"></div>
        <div class="form-row">
            <div class="form-col"><div class="form-group"><label class="form-label">Carry Forward</label><select name="carry_forward" id="edit_carry" class="form-control"><option value="0">No</option><option value="1">Yes</option></select></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Max Carry Days</label><input type="number" name="max_carry_days" id="edit_max_carry" class="form-control"></div></div>
        </div>
        <div class="form-group"><label class="form-label">Paid</label><select name="is_paid" id="edit_paid" class="form-control"><option value="1">Paid</option><option value="0">Unpaid</option></select></div>
        <div class="form-group"><label class="form-label">Status</label><select name="is_active" id="edit_active" class="form-control"><option value="1">Active</option><option value="0">Inactive</option></select></div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Update</button></div></form></div>
</div>

<script>
function editType(t) {
    document.getElementById('edit_id').value = t.id;
    document.getElementById('edit_name').value = t.name;
    document.getElementById('edit_days').value = t.days_per_year;
    document.getElementById('edit_carry').value = t.carry_forward;
    document.getElementById('edit_max_carry').value = t.max_carry_days;
    document.getElementById('edit_paid').value = t.is_paid;
    document.getElementById('edit_active').value = t.is_active;
    openModal('editModal');
}
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
