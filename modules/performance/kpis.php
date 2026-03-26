<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager']);
$page_title = 'KPIs';
$company_id = get_company_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/performance/kpis.php'); }
    $action = $_POST['action'] ?? '';

    if ($action === 'add_master') {
        $name = sanitize_input($_POST['name'] ?? '');
        $desc = sanitize_input($_POST['description'] ?? '');
        $unit = sanitize_input($_POST['unit'] ?? '');
        $target = floatval($_POST['target_value'] ?? 0);
        if ($name) {
            $stmt = mysqli_prepare($conn, "INSERT INTO kpi_master (company_id, name, description, unit, target_value, is_active, created_at) VALUES (?,?,?,?,?,1,NOW())");
            mysqli_stmt_bind_param($stmt, "isssd", $company_id, $name, $desc, $unit, $target);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            flash('success', 'KPI created.');
        }
    } elseif ($action === 'assign') {
        $kpi_id = intval($_POST['kpi_id'] ?? 0);
        $emp_id = intval($_POST['employee_id'] ?? 0);
        $target = floatval($_POST['target_value'] ?? 0);
        $period_id = intval($_POST['review_period_id'] ?? 0) ?: null;
        if ($kpi_id && $emp_id) {
            $stmt = mysqli_prepare($conn, "INSERT INTO employee_kpis (company_id, employee_id, kpi_id, review_period_id, target_value, created_at) VALUES (?,?,?,?,?,NOW())");
            mysqli_stmt_bind_param($stmt, "iiiid", $company_id, $emp_id, $kpi_id, $period_id, $target);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            flash('success', 'KPI assigned.');
        }
    } elseif ($action === 'update_kpi') {
        $ekpi_id = intval($_POST['ekpi_id'] ?? 0);
        $actual = floatval($_POST['actual_value'] ?? 0);
        $score = floatval($_POST['score'] ?? 0);
        $stmt = mysqli_prepare($conn, "UPDATE employee_kpis SET actual_value=?, score=?, updated_at=NOW() WHERE id=? AND company_id=?");
        mysqli_stmt_bind_param($stmt, "ddii", $actual, $score, $ekpi_id, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        flash('success', 'KPI score updated.');
    }
    redirect(APP_URL . '/modules/performance/kpis.php');
}

$kpi_master = db_query($conn, "SELECT * FROM kpi_master WHERE company_id=? ORDER BY name", [$company_id], 'i');
$emp_kpis = db_query($conn, "SELECT ek.*, km.name as kpi_name, km.unit, CONCAT(e.first_name,' ',e.last_name) as emp_name FROM employee_kpis ek JOIN kpi_master km ON ek.kpi_id=km.id JOIN employees e ON ek.employee_id=e.id WHERE ek.company_id=? ORDER BY ek.created_at DESC", [$company_id], 'i');
$employees = db_query($conn, "SELECT id, first_name, last_name FROM employees WHERE company_id=? AND is_active=1 ORDER BY first_name", [$company_id], 'i');
$periods = db_query($conn, "SELECT id, name FROM review_periods WHERE company_id=? ORDER BY start_date DESC", [$company_id], 'i');

include __DIR__ . '/../../includes/header.php';
?>
<div class="card mb-3">
    <div class="card-header"><h3>KPI Master</h3><button class="btn btn-sm btn-primary" onclick="openModal('addKpiModal')">+ Add KPI</button></div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>KPI</th><th>Unit</th><th>Target</th><th>Status</th></tr></thead><tbody>
        <?php foreach ($kpi_master as $k): ?>
        <tr><td><strong><?php echo sanitize_output($k['name']); ?></strong><br><small class="text-muted"><?php echo sanitize_output($k['description'] ?? ''); ?></small></td><td><?php echo sanitize_output($k['unit'] ?? '-'); ?></td><td><?php echo $k['target_value']; ?></td><td><span class="badge badge-<?php echo $k['is_active']?'success':'danger'; ?>"><?php echo $k['is_active']?'Active':'Inactive'; ?></span></td></tr>
        <?php endforeach; ?>
        </tbody></table>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3>Employee KPIs</h3><button class="btn btn-sm btn-primary" onclick="openModal('assignModal')">Assign KPI</button></div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>Employee</th><th>KPI</th><th>Target</th><th>Actual</th><th>Score</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($emp_kpis as $ek): ?>
        <tr>
            <td><?php echo sanitize_output($ek['emp_name']); ?></td>
            <td><?php echo sanitize_output($ek['kpi_name']); ?></td>
            <td><?php echo $ek['target_value']; ?> <?php echo sanitize_output($ek['unit'] ?? ''); ?></td>
            <td><?php echo $ek['actual_value'] ?? '-'; ?></td>
            <td><?php echo $ek['score'] ?? '-'; ?></td>
            <td><button class="btn btn-sm btn-outline" onclick="updateEkpi(<?php echo $ek['id']; ?>, <?php echo $ek['actual_value'] ?? 0; ?>, <?php echo $ek['score'] ?? 0; ?>)">Update</button></td>
        </tr>
        <?php endforeach; ?>
        </tbody></table>
    </div>
</div>

<div class="modal-overlay" id="addKpiModal">
    <div class="modal"><div class="modal-header"><h3>Add KPI</h3><button class="modal-close" onclick="closeModal('addKpiModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="add_master">
        <div class="form-group"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
        <div class="form-row">
            <div class="form-col"><div class="form-group"><label class="form-label">Unit</label><input type="text" name="unit" class="form-control" placeholder="e.g. %, units, hrs"></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Default Target</label><input type="number" name="target_value" class="form-control" step="0.01" value="0"></div></div>
        </div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Create</button></div></form></div>
</div>

<div class="modal-overlay" id="assignModal">
    <div class="modal"><div class="modal-header"><h3>Assign KPI</h3><button class="modal-close" onclick="closeModal('assignModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="assign">
        <div class="form-group"><label class="form-label">Employee *</label><select name="employee_id" class="form-control" required><option value="">Select</option><?php foreach($employees as $emp): ?><option value="<?php echo $emp['id']; ?>"><?php echo sanitize_output($emp['first_name'].' '.$emp['last_name']); ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label class="form-label">KPI *</label><select name="kpi_id" class="form-control" required><option value="">Select</option><?php foreach($kpi_master as $k): ?><option value="<?php echo $k['id']; ?>"><?php echo sanitize_output($k['name']); ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label class="form-label">Review Period</label><select name="review_period_id" class="form-control"><option value="">Select</option><?php foreach($periods as $p): ?><option value="<?php echo $p['id']; ?>"><?php echo sanitize_output($p['name']); ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label class="form-label">Target</label><input type="number" name="target_value" class="form-control" step="0.01"></div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Assign</button></div></form></div>
</div>

<div class="modal-overlay" id="updateEkpiModal">
    <div class="modal"><div class="modal-header"><h3>Update KPI</h3><button class="modal-close" onclick="closeModal('updateEkpiModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="update_kpi"><input type="hidden" name="ekpi_id" id="upd_ekpi_id">
        <div class="form-group"><label class="form-label">Actual Value</label><input type="number" name="actual_value" id="upd_actual" class="form-control" step="0.01"></div>
        <div class="form-group"><label class="form-label">Score (0-10)</label><input type="number" name="score" id="upd_ekpi_score" class="form-control" min="0" max="10" step="0.5"></div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Update</button></div></form></div>
</div>

<script>
function updateEkpi(id, actual, score) {
    document.getElementById('upd_ekpi_id').value = id;
    document.getElementById('upd_actual').value = actual;
    document.getElementById('upd_ekpi_score').value = score;
    openModal('updateEkpiModal');
}
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
