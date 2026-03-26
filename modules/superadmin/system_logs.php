<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role('super_admin');
$page_title = 'System Logs';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf_token($_POST['csrf_token'] ?? '')) {
    $action = $_POST['action'] ?? '';
    if ($action === 'clear_old') {
        $stmt = mysqli_prepare($conn, "DELETE FROM system_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)");
        mysqli_stmt_execute($stmt); $deleted = mysqli_stmt_affected_rows($stmt); mysqli_stmt_close($stmt);
        flash('success', "Cleared $deleted log entries older than 30 days.");
    } elseif ($action === 'clear_all') {
        $stmt = mysqli_prepare($conn, "DELETE FROM system_logs");
        mysqli_stmt_execute($stmt); $deleted = mysqli_stmt_affected_rows($stmt); mysqli_stmt_close($stmt);
        flash('success', "Cleared all $deleted log entries.");
    }
    redirect(APP_URL . '/modules/superadmin/system_logs.php');
}

$level_filter = $_GET['level'] ?? '';
$query = "SELECT * FROM system_logs WHERE 1=1";
$params = []; $types = '';
if ($level_filter) { $query .= " AND level=?"; $params[] = $level_filter; $types .= 's'; }
$query .= " ORDER BY created_at DESC";
$pagination = paginate($conn, $query, $params, $types, intval($_GET['page'] ?? 1));

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header">
        <h3>System Logs</h3>
        <div style="display:inline-flex;gap:8px">
            <form method="POST" style="display:inline" onsubmit="return confirm('Clear logs older than 30 days?')"><?php echo csrf_field(); ?><input type="hidden" name="action" value="clear_old"><button class="btn btn-sm btn-warning">Clear Old (30d)</button></form>
            <form method="POST" style="display:inline" onsubmit="return confirm('Clear ALL system logs? This cannot be undone.')"><?php echo csrf_field(); ?><input type="hidden" name="action" value="clear_all"><button class="btn btn-sm btn-danger">Clear All</button></form>
        </div>
    </div>
    <div class="card-body">
        <form class="filter-bar" method="GET">
            <div class="form-group"><select name="level" class="form-control"><option value="">All Levels</option><?php foreach(['info','warning','error','critical'] as $l): ?><option value="<?php echo $l; ?>" <?php echo $level_filter===$l?'selected':''; ?>><?php echo ucfirst($l); ?></option><?php endforeach; ?></select></div>
            <button type="submit" class="btn btn-outline btn-sm">Filter</button>
        </form>
        <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Date</th><th>Level</th><th>Message</th><th>File</th><th>Line</th></tr></thead>
            <tbody>
            <?php $level_colors = ['info'=>'info','warning'=>'warning','error'=>'danger','critical'=>'danger']; ?>
            <?php foreach ($pagination['data'] as $log): ?>
            <tr>
                <td><?php echo format_datetime($log['created_at']); ?></td>
                <td><span class="badge badge-<?php echo $level_colors[$log['level']] ?? 'secondary'; ?>"><?php echo strtoupper($log['level']); ?></span></td>
                <td><?php echo sanitize_output(truncate_text($log['message'] ?? '', 120)); ?></td>
                <td><small><?php echo sanitize_output($log['file'] ?? ''); ?></small></td>
                <td><?php echo $log['line']; ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php echo render_pagination($pagination, APP_URL . '/modules/superadmin/system_logs.php?' . http_build_query(array_filter(['level'=>$level_filter]))); ?>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
