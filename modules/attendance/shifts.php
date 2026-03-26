<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager']);
$page_title = 'Shifts';
$company_id = get_company_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/attendance/shifts.php'); }
    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'edit') {
        $name = sanitize_input($_POST['name'] ?? '');
        $start = $_POST['start_time'] ?? '09:00:00';
        $end = $_POST['end_time'] ?? '18:00:00';
        $grace = intval($_POST['grace_minutes'] ?? 15);
        $break_dur = intval($_POST['break_duration'] ?? 60);
        $night = intval(!empty($_POST['is_night_shift']) ? 1 : 0);
        $active = intval($_POST['is_active'] ?? 1);

        if ($action === 'add') {
            $stmt = mysqli_prepare($conn, "INSERT INTO shifts (company_id, name, start_time, end_time, grace_minutes, break_duration, is_night_shift, is_active, created_at) VALUES (?,?,?,?,?,?,?,?,NOW())");
            mysqli_stmt_bind_param($stmt, "isssiiii", $company_id, $name, $start, $end, $grace, $break_dur, $night, $active);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            flash('success', 'Shift created.');
        } else {
            $id = intval($_POST['id'] ?? 0);
            $stmt = mysqli_prepare($conn, "UPDATE shifts SET name=?, start_time=?, end_time=?, grace_minutes=?, break_duration=?, is_night_shift=?, is_active=? WHERE id=? AND company_id=?");
            mysqli_stmt_bind_param($stmt, "sssiiiiii", $name, $start, $end, $grace, $break_dur, $night, $active, $id, $company_id);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            flash('success', 'Shift updated.');
        }
    } elseif ($action === 'assign') {
        $shift_id = intval($_POST['shift_id'] ?? 0);
        $emp_ids = $_POST['employee_ids'] ?? [];
        $eff_from = $_POST['effective_from'] ?? date('Y-m-d');
        foreach ($emp_ids as $eid) {
            $eid = intval($eid);
            $stmt = mysqli_prepare($conn, "UPDATE employee_shifts SET effective_to=? WHERE employee_id=? AND company_id=? AND effective_to IS NULL");
            $yesterday = date('Y-m-d', strtotime($eff_from . ' -1 day'));
            mysqli_stmt_bind_param($stmt, "sii", $yesterday, $eid, $company_id);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);

            $stmt = mysqli_prepare($conn, "INSERT INTO employee_shifts (company_id, employee_id, shift_id, effective_from, created_at) VALUES (?,?,?,?,NOW())");
            mysqli_stmt_bind_param($stmt, "iiis", $company_id, $eid, $shift_id, $eff_from);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        }
        flash('success', count($emp_ids) . ' employees assigned to shift.');
    }
    redirect(APP_URL . '/modules/attendance/shifts.php');
}

$shifts = db_query($conn, "SELECT s.*, (SELECT COUNT(*) FROM employee_shifts es WHERE es.shift_id=s.id AND es.effective_to IS NULL) as emp_count FROM shifts s WHERE s.company_id=? ORDER BY s.name", [$company_id], 'i');
$employees = db_query($conn, "SELECT id, first_name, last_name, employee_code FROM employees WHERE company_id=? AND is_active=1 ORDER BY first_name", [$company_id], 'i');

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header">
        <h3>Shifts (<?php echo count($shifts); ?>)</h3>
        <div class="btn-group">
            <button class="btn btn-sm btn-outline" onclick="openModal('assignShiftModal')">Assign Shift</button>
            <button class="btn btn-sm btn-primary" onclick="openModal('addShiftModal')">+ Add New Shift</button>
        </div>
    </div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>Name</th><th>Start</th><th>End</th><th>Grace (min)</th><th>Break (min)</th><th>Night Shift</th><th>Employees</th><th>Status</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($shifts as $s): ?>
        <tr>
            <td><strong><?php echo sanitize_output($s['name']); ?></strong></td>
            <td><?php echo date('h:i A', strtotime($s['start_time'])); ?></td>
            <td><?php echo date('h:i A', strtotime($s['end_time'])); ?></td>
            <td><?php echo $s['grace_minutes']; ?></td>
            <td><?php echo $s['break_duration'] ?? 60; ?></td>
            <td><?php echo !empty($s['is_night_shift']) ? '<span class="badge badge-info">Yes</span>' : 'No'; ?></td>
            <td><?php echo $s['emp_count']; ?></td>
            <td><span class="badge badge-<?php echo $s['is_active']?'success':'danger'; ?>"><?php echo $s['is_active']?'Active':'Inactive'; ?></span></td>
            <td><button class="btn btn-sm btn-outline" onclick="editShift(<?php echo htmlspecialchars(json_encode($s)); ?>)">Edit</button></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($shifts)): ?><tr><td colspan="9" class="text-center text-muted">No shifts found</td></tr><?php endif; ?>
        </tbody></table>
    </div>
</div>

<div class="modal-overlay" id="addShiftModal">
    <div class="modal"><div class="modal-header"><h3>Add Shift</h3><button class="modal-close" onclick="closeModal('addShiftModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="add">
        <div class="form-group"><label class="form-label">Shift Name *</label><input type="text" name="name" class="form-control" required></div>
        <div class="form-row">
            <div class="form-col"><div class="form-group"><label class="form-label">Start Time *</label><input type="time" name="start_time" class="form-control" value="09:00" required></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">End Time *</label><input type="time" name="end_time" class="form-control" value="18:00" required></div></div>
        </div>
        <div class="form-row">
            <div class="form-col"><div class="form-group"><label class="form-label">Grace Period (minutes)</label><input type="number" name="grace_minutes" class="form-control" value="15"></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Break Duration (minutes)</label><input type="number" name="break_duration" class="form-control" value="60"></div></div>
        </div>
        <div class="form-check mb-2"><input type="checkbox" name="is_night_shift" value="1" id="addNightShift"> <label for="addNightShift">Night Shift</label></div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Create</button></div></form></div>
</div>

<div class="modal-overlay" id="editShiftModal">
    <div class="modal"><div class="modal-header"><h3>Edit Shift</h3><button class="modal-close" onclick="closeModal('editShiftModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="edit"><input type="hidden" name="id" id="edit_shift_id">
        <div class="form-group"><label class="form-label">Shift Name *</label><input type="text" name="name" id="edit_shift_name" class="form-control" required></div>
        <div class="form-row">
            <div class="form-col"><div class="form-group"><label class="form-label">Start Time *</label><input type="time" name="start_time" id="edit_shift_start" class="form-control" required></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">End Time *</label><input type="time" name="end_time" id="edit_shift_end" class="form-control" required></div></div>
        </div>
        <div class="form-row">
            <div class="form-col"><div class="form-group"><label class="form-label">Grace Period (minutes)</label><input type="number" name="grace_minutes" id="edit_shift_grace" class="form-control"></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Break Duration (minutes)</label><input type="number" name="break_duration" id="edit_shift_break" class="form-control"></div></div>
        </div>
        <div class="form-check mb-2"><input type="checkbox" name="is_night_shift" value="1" id="edit_night_shift"> <label for="edit_night_shift">Night Shift</label></div>
        <div class="form-group"><label class="form-label">Status</label><select name="is_active" id="edit_shift_active" class="form-control"><option value="1">Active</option><option value="0">Inactive</option></select></div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Update</button></div></form></div>
</div>

<div class="modal-overlay" id="assignShiftModal">
    <div class="modal"><div class="modal-header"><h3>Assign Shift</h3><button class="modal-close" onclick="closeModal('assignShiftModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="assign">
        <div class="form-group"><label class="form-label">Shift *</label><select name="shift_id" class="form-control" required><option value="">Select</option><?php foreach($shifts as $s): ?><option value="<?php echo $s['id']; ?>"><?php echo sanitize_output($s['name']); ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label class="form-label">Effective From</label><input type="date" name="effective_from" class="form-control" value="<?php echo date('Y-m-d'); ?>"></div>
        <div class="form-group"><label class="form-label">Employees *</label><select name="employee_ids[]" class="form-control" multiple size="8" required><?php foreach($employees as $emp): ?><option value="<?php echo $emp['id']; ?>"><?php echo sanitize_output($emp['first_name'].' '.$emp['last_name'].' ('.$emp['employee_code'].')'); ?></option><?php endforeach; ?></select><small class="form-text">Hold Ctrl to select multiple</small></div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Assign</button></div></form></div>
</div>

<script>
function editShift(s) {
    document.getElementById('edit_shift_id').value = s.id;
    document.getElementById('edit_shift_name').value = s.name;
    document.getElementById('edit_shift_start').value = s.start_time;
    document.getElementById('edit_shift_end').value = s.end_time;
    document.getElementById('edit_shift_grace').value = s.grace_minutes;
    document.getElementById('edit_shift_break').value = s.break_duration || 60;
    document.getElementById('edit_night_shift').checked = s.is_night_shift == 1;
    document.getElementById('edit_shift_active').value = s.is_active;
    openModal('editShiftModal');
}
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
