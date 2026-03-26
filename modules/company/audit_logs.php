<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role('company_admin');
$page_title = 'Audit Logs';
$company_id = get_company_id();

$search = sanitize_input($_GET['search'] ?? '');
$module_filter = $_GET['module'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';

if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv'); header('Content-Disposition: attachment; filename="audit_logs_'.date('Y-m-d').'.csv"');
    $out = fopen('php://output', 'w'); fputcsv($out, ['Date','User','Action','Module','Description','IP']);
    $rows = db_query($conn, "SELECT a.*, u.first_name, u.last_name FROM audit_logs a LEFT JOIN users u ON a.user_id=u.id WHERE a.company_id=? ORDER BY a.created_at DESC", [$company_id], 'i');
    foreach ($rows as $r) { fputcsv($out, [$r['created_at'], $r['first_name'].' '.$r['last_name'], $r['action_type'], $r['module'], $r['description'], $r['ip_address']]); }
    fclose($out); exit;
}

$query = "SELECT a.*, u.first_name, u.last_name FROM audit_logs a LEFT JOIN users u ON a.user_id=u.id WHERE a.company_id=?";
$params = [$company_id]; $types = 'i';
if ($search) { $s = "%$search%"; $query .= " AND a.description LIKE ?"; $params[] = $s; $types .= 's'; }
if ($module_filter) { $query .= " AND a.module=?"; $params[] = $module_filter; $types .= 's'; }
if ($date_from) { $query .= " AND DATE(a.created_at)>=?"; $params[] = $date_from; $types .= 's'; }
if ($date_to) { $query .= " AND DATE(a.created_at)<=?"; $params[] = $date_to; $types .= 's'; }
$query .= " ORDER BY a.created_at DESC";
$pagination = paginate($conn, $query, $params, $types, intval($_GET['page'] ?? 1));

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>Company Audit Logs</h3><a href="?export=csv" class="btn btn-sm btn-outline">Export CSV</a></div>
    <div class="card-body">
        <form class="filter-bar" method="GET">
            <div class="form-group"><input type="text" name="search" class="form-control" placeholder="Search..." value="<?php echo sanitize_output($search); ?>"></div>
            <div class="form-group"><input type="date" name="date_from" class="form-control" value="<?php echo $date_from; ?>"></div>
            <div class="form-group"><input type="date" name="date_to" class="form-control" value="<?php echo $date_to; ?>"></div>
            <button type="submit" class="btn btn-outline btn-sm">Filter</button>
        </form>
        <div class="table-responsive"><table class="data-table">
            <thead><tr><th>Date</th><th>User</th><th>Action</th><th>Module</th><th>Description</th><th>IP</th></tr></thead>
            <tbody>
            <?php foreach ($pagination['data'] as $log): ?>
            <tr><td><?php echo format_datetime($log['created_at']); ?></td><td><?php echo sanitize_output(($log['first_name']??'').' '.($log['last_name']??'')); ?></td><td><span class="badge badge-secondary"><?php echo sanitize_output($log['action_type']); ?></span></td><td><?php echo sanitize_output($log['module']); ?></td><td><?php echo sanitize_output(truncate_text($log['description'] ?? '', 80)); ?></td><td><small><?php echo $log['ip_address']; ?></small></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php echo render_pagination($pagination, APP_URL . '/modules/company/audit_logs.php?' . http_build_query(array_filter(['search'=>$search,'date_from'=>$date_from,'date_to'=>$date_to]))); ?>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
