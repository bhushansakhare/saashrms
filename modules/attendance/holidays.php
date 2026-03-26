<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager']);
$page_title = 'Holidays';
$company_id = get_company_id();
$year = intval($_GET['year'] ?? date('Y'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/attendance/holidays.php'); }
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = sanitize_input($_POST['name'] ?? '');
        $hdate = $_POST['holiday_date'] ?? '';
        $type = $_POST['type'] ?? 'public';
        if (empty($type)) $type = 'public';
        if ($name && $hdate) {
            $stmt = mysqli_prepare($conn, "INSERT INTO holidays (company_id, name, holiday_date, type, created_at) VALUES (?,?,?,?,NOW())");
            mysqli_stmt_bind_param($stmt, "isss", $company_id, $name, $hdate, $type);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            flash('success', 'Holiday added.');
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        $stmt = mysqli_prepare($conn, "DELETE FROM holidays WHERE id=? AND company_id=?");
        mysqli_stmt_bind_param($stmt, "ii", $id, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        flash('success', 'Holiday deleted.');
    }
    redirect(APP_URL . '/modules/attendance/holidays.php?year=' . $year);
}

$holidays = db_query($conn, "SELECT * FROM holidays WHERE company_id=? AND YEAR(holiday_date)=? ORDER BY holiday_date", [$company_id, $year], 'ii');

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header">
        <h3>Holidays <?php echo $year; ?> (<?php echo count($holidays); ?>)</h3>
        <div class="btn-group">
            <a href="?year=<?php echo $year-1; ?>" class="btn btn-sm btn-outline">&laquo; <?php echo $year-1; ?></a>
            <a href="?year=<?php echo $year+1; ?>" class="btn btn-sm btn-outline"><?php echo $year+1; ?> &raquo;</a>
            <button class="btn btn-sm btn-primary" onclick="openModal('addHolidayModal')">+ Add Holiday</button>
        </div>
    </div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>Date</th><th>Day</th><th>Holiday</th><th>Type</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($holidays as $h): ?>
        <tr>
            <td><?php echo format_date($h['holiday_date']); ?></td>
            <td><?php echo date('l', strtotime($h['holiday_date'])); ?></td>
            <td><strong><?php echo sanitize_output($h['name']); ?></strong></td>
            <td><span class="badge badge-info"><?php echo ucfirst($h['type']); ?></span></td>
            <td>
                <form method="POST" style="display:inline" onsubmit="return confirm('Delete this holiday?')">
                    <?php echo csrf_field(); ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?php echo $h['id']; ?>">
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($holidays)): ?><tr><td colspan="5" class="text-center text-muted">No holidays for <?php echo $year; ?></td></tr><?php endif; ?>
        </tbody></table>
    </div>
</div>

<div class="modal-overlay" id="addHolidayModal">
    <div class="modal"><div class="modal-header"><h3>Add Holiday</h3><button class="modal-close" onclick="closeModal('addHolidayModal')">&times;</button></div>
    <form method="POST"><div class="modal-body"><?php echo csrf_field(); ?><input type="hidden" name="action" value="add">
        <div class="form-group"><label class="form-label">Holiday Name *</label><input type="text" name="name" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Date *</label><input type="date" name="holiday_date" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Type</label><select name="type" class="form-control"><option value="public">Public Holiday</option><option value="restricted">Restricted Holiday</option><option value="company">Company Holiday</option></select></div>
    </div><div class="modal-footer"><button type="submit" class="btn btn-primary">Add Holiday</button></div></form></div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
