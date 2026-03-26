<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager','finance_admin']);
$page_title = 'Salary Components';
$company_id = get_company_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/payroll/components.php'); }
    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'edit') {
        $name = sanitize_input($_POST['name'] ?? '');
        $type = $_POST['type'] ?? 'earning';
        if (empty($type)) $type = 'earning';
        $calc = $_POST['calculation_type'] ?? 'fixed';
        if (empty($calc)) $calc = 'fixed';
        $pct = floatval($_POST['percentage_of_basic'] ?? 0);
        $taxable = intval($_POST['is_taxable'] ?? 1);
        $active = intval($_POST['is_active'] ?? 1);

        if ($action === 'add' && $name) {
            $stmt = mysqli_prepare($conn, "INSERT INTO salary_components (company_id, name, type, calculation_type, percentage_of_basic, is_taxable, is_active, created_at) VALUES (?,?,?,?,?,?,?,NOW())");
            mysqli_stmt_bind_param($stmt, "isssdii", $company_id, $name, $type, $calc, $pct, $taxable, $active);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            flash('success', 'Component created.');
        } else {
            $id = intval($_POST['id'] ?? 0);
            $stmt = mysqli_prepare($conn, "UPDATE salary_components SET name=?, type=?, calculation_type=?, percentage_of_basic=?, is_taxable=?, is_active=? WHERE id=? AND company_id=?");
            mysqli_stmt_bind_param($stmt, "sssdiiii", $name, $type, $calc, $pct, $taxable, $active, $id, $company_id);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            flash('success', 'Component updated.');
        }
    }
    redirect(APP_URL . '/modules/payroll/components.php');
}

$components = db_query($conn, "SELECT * FROM salary_components WHERE company_id=? ORDER BY type, name", [$company_id], 'i');
include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>Salary Components</h3><button class="btn btn-sm btn-primary" onclick="openModal('addModal')">+ Add Component</button></div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>Name</th><th>Type</th><th>Calculation</th><th>% of Basic</th><th>Taxable</th><th>Status</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($components as $c): ?>
        <tr>
            <td><strong><?php echo sanitize_output($c['name']); ?></strong></td>
            <td><span class="badge badge-<?php echo $c['type']==='earning'?'success':'danger'; ?>"><?php echo ucfirst($c['type']); ?></span></td>
            <td><?php echo ucfirst($c['calculation_type']); ?></td>
            <td><?php echo ($c['percentage_of_basic'] !== null && $c['percentage_of_basic'] > 0) ? $c['percentage_of_basic'].'%' : '-'; ?></td>
            <td><?php echo $c['is_taxable'] ? 'Yes' : 'No'; ?></td>
            <td><span class="badge badge-<?php echo $c['is_active']?'success':'danger'; ?>"><?php echo $c['is_active']?'Active':'Inactive'; ?></span></td>
            <td><button class="btn btn-sm btn-outline" onclick="editComp(<?php echo htmlspecialchars(json_encode($c)); ?>)">Edit</button></td>
        </tr>
        <?php endforeach; ?>
        </tbody></table>
    </div>
</div>

<div class="modal-overlay" id="addModal">
    <div class="modal"><div class="modal-header"><h3>Add Component</h3><button class="modal-close" onclick="closeModal('addModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="add">
        <div class="form-group"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" required></div>
        <div class="form-row">
            <div class="form-col"><div class="form-group"><label class="form-label">Type</label><select name="type" class="form-control"><option value="earning">Earning</option><option value="deduction">Deduction</option></select></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Calculation</label><select name="calculation_type" class="form-control"><option value="fixed">Fixed</option><option value="percentage">% of Basic</option></select></div></div>
        </div>
        <div class="form-group"><label class="form-label">Percentage of Basic</label><input type="number" name="percentage_of_basic" class="form-control" step="0.01" value="0"></div>
        <div class="form-group"><label class="form-label">Taxable</label><select name="is_taxable" class="form-control"><option value="1">Yes</option><option value="0">No</option></select></div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Create</button></div></form></div>
</div>

<div class="modal-overlay" id="editModal">
    <div class="modal"><div class="modal-header"><h3>Edit Component</h3><button class="modal-close" onclick="closeModal('editModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="edit"><input type="hidden" name="id" id="edit_id">
        <div class="form-group"><label class="form-label">Name *</label><input type="text" name="name" id="edit_name" class="form-control" required></div>
        <div class="form-row">
            <div class="form-col"><div class="form-group"><label class="form-label">Type</label><select name="type" id="edit_type" class="form-control"><option value="earning">Earning</option><option value="deduction">Deduction</option></select></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Calculation</label><select name="calculation_type" id="edit_calc" class="form-control"><option value="fixed">Fixed</option><option value="percentage">% of Basic</option></select></div></div>
        </div>
        <div class="form-group"><label class="form-label">Percentage of Basic</label><input type="number" name="percentage_of_basic" id="edit_pct" class="form-control" step="0.01"></div>
        <div class="form-row">
            <div class="form-col"><div class="form-group"><label class="form-label">Taxable</label><select name="is_taxable" id="edit_tax" class="form-control"><option value="1">Yes</option><option value="0">No</option></select></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Status</label><select name="is_active" id="edit_active" class="form-control"><option value="1">Active</option><option value="0">Inactive</option></select></div></div>
        </div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Update</button></div></form></div>
</div>

<script>
function editComp(c) {
    document.getElementById('edit_id').value = c.id;
    document.getElementById('edit_name').value = c.name;
    document.getElementById('edit_type').value = c.type;
    document.getElementById('edit_calc').value = c.calculation_type;
    document.getElementById('edit_pct').value = c.percentage_of_basic;
    document.getElementById('edit_tax').value = c.is_taxable;
    document.getElementById('edit_active').value = c.is_active;
    openModal('editModal');
}
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
