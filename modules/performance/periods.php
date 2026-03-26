<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager']);
$page_title = 'Review Periods';
$company_id = get_company_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/performance/periods.php'); }
    $action = $_POST['action'] ?? '';
    $name = sanitize_input($_POST['name'] ?? '');
    $start = $_POST['start_date'] ?? '';
    $end = $_POST['end_date'] ?? '';
    $type = $_POST['type'] ?? 'annual';
    if (empty($type)) $type = 'annual';
    $status = $_POST['status'] ?? 'upcoming';
    if (empty($status)) $status = 'upcoming';

    if ($action === 'add' && $name && $start && $end) {
        $stmt = mysqli_prepare($conn, "INSERT INTO review_periods (company_id, name, start_date, end_date, type, status, created_at) VALUES (?,?,?,?,?,?,NOW())");
        mysqli_stmt_bind_param($stmt, "isssss", $company_id, $name, $start, $end, $type, $status);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        flash('success', 'Review period created.');
    } elseif ($action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $stmt = mysqli_prepare($conn, "UPDATE review_periods SET name=?, start_date=?, end_date=?, type=?, status=?, updated_at=NOW() WHERE id=? AND company_id=?");
        mysqli_stmt_bind_param($stmt, "sssssii", $name, $start, $end, $type, $status, $id, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        flash('success', 'Review period updated.');
    }
    redirect(APP_URL . '/modules/performance/periods.php');
}

$periods = db_query($conn, "SELECT * FROM review_periods WHERE company_id=? ORDER BY start_date DESC", [$company_id], 'i');
include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>Review Periods</h3><button class="btn btn-sm btn-primary" onclick="openModal('addModal')">+ Add Period</button></div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>Name</th><th>Type</th><th>Start</th><th>End</th><th>Status</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($periods as $p): ?>
        <tr>
            <td><strong><?php echo sanitize_output($p['name']); ?></strong></td>
            <td><?php echo ucfirst($p['type']); ?></td>
            <td><?php echo format_date($p['start_date']); ?></td>
            <td><?php echo format_date($p['end_date']); ?></td>
            <td><span class="badge badge-<?php echo $p['status']==='active'?'success':($p['status']==='completed'?'info':'warning'); ?>"><?php echo ucfirst($p['status']); ?></span></td>
            <td><button class="btn btn-sm btn-outline" onclick="editPeriod(<?php echo htmlspecialchars(json_encode($p)); ?>)">Edit</button></td>
        </tr>
        <?php endforeach; ?>
        </tbody></table>
    </div>
</div>

<div class="modal-overlay" id="addModal">
    <div class="modal"><div class="modal-header"><h3>Add Period</h3><button class="modal-close" onclick="closeModal('addModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="add">
        <div class="form-group"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" required placeholder="e.g. Q1 2026 Review"></div>
        <div class="form-group"><label class="form-label">Type</label><select name="type" class="form-control"><option value="annual">Annual</option><option value="semi_annual">Semi-Annual</option><option value="quarterly">Quarterly</option><option value="monthly">Monthly</option></select></div>
        <div class="form-row">
            <div class="form-col"><div class="form-group"><label class="form-label">Start Date *</label><input type="date" name="start_date" class="form-control" required></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">End Date *</label><input type="date" name="end_date" class="form-control" required></div></div>
        </div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Create</button></div></form></div>
</div>

<div class="modal-overlay" id="editModal">
    <div class="modal"><div class="modal-header"><h3>Edit Period</h3><button class="modal-close" onclick="closeModal('editModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="edit"><input type="hidden" name="id" id="edit_id">
        <div class="form-group"><label class="form-label">Name *</label><input type="text" name="name" id="edit_name" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Type</label><select name="type" id="edit_type" class="form-control"><option value="annual">Annual</option><option value="semi_annual">Semi-Annual</option><option value="quarterly">Quarterly</option><option value="monthly">Monthly</option></select></div>
        <div class="form-row">
            <div class="form-col"><div class="form-group"><label class="form-label">Start</label><input type="date" name="start_date" id="edit_start" class="form-control"></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">End</label><input type="date" name="end_date" id="edit_end" class="form-control"></div></div>
        </div>
        <div class="form-group"><label class="form-label">Status</label><select name="status" id="edit_status" class="form-control"><option value="upcoming">Upcoming</option><option value="active">Active</option><option value="completed">Completed</option></select></div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Update</button></div></form></div>
</div>

<script>
function editPeriod(p) {
    document.getElementById('edit_id').value = p.id;
    document.getElementById('edit_name').value = p.name;
    document.getElementById('edit_type').value = p.type;
    document.getElementById('edit_start').value = p.start_date;
    document.getElementById('edit_end').value = p.end_date;
    document.getElementById('edit_status').value = p.status;
    openModal('editModal');
}
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
