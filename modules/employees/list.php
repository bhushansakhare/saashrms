<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager','department_manager']);
$page_title = 'Employees';
$company_id = get_company_id();

$search = sanitize_input($_GET['search'] ?? '');
$dept_filter = intval($_GET['department_id'] ?? 0);
$status_filter = $_GET['status'] ?? '';
$type_filter = $_GET['type'] ?? '';

// CSV Export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="employees_'.date('Y-m-d').'.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Code','Name','Email','Phone','Department','Designation','Joining Date','Type','Status']);
    $rows = db_query($conn, "SELECT e.*, d.name as dept_name, des.name as desig_name FROM employees e LEFT JOIN departments d ON e.department_id=d.id LEFT JOIN designations des ON e.designation_id=des.id WHERE e.company_id=? ORDER BY e.first_name", [$company_id], 'i');
    foreach ($rows as $r) { fputcsv($out, [$r['employee_code'], $r['first_name'].' '.$r['last_name'], $r['email'], $r['phone'], $r['dept_name'], $r['desig_name'], $r['date_of_joining'], $r['employment_type'], $r['employment_status']]); }
    fclose($out); exit;
}

$query = "SELECT e.*, d.name as dept_name, des.name as desig_name FROM employees e LEFT JOIN departments d ON e.department_id=d.id LEFT JOIN designations des ON e.designation_id=des.id WHERE e.company_id=?";
$params = [$company_id]; $types = 'i';
if ($search) { $s = "%$search%"; $query .= " AND (e.first_name LIKE ? OR e.last_name LIKE ? OR e.email LIKE ? OR e.employee_code LIKE ?)"; $params = array_merge($params, [$s,$s,$s,$s]); $types .= 'ssss'; }
if ($dept_filter) { $query .= " AND e.department_id=?"; $params[] = $dept_filter; $types .= 'i'; }
if ($status_filter) { $query .= " AND e.employment_status=?"; $params[] = $status_filter; $types .= 's'; }
if ($type_filter) { $query .= " AND e.employment_type=?"; $params[] = $type_filter; $types .= 's'; }
$query .= " ORDER BY e.first_name";
$pagination = paginate($conn, $query, $params, $types, intval($_GET['page'] ?? 1));

$departments = db_query($conn, "SELECT id, name FROM departments WHERE company_id=? AND is_active=1 ORDER BY name", [$company_id], 'i');

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header">
        <h3>Employees (<?php echo $pagination['total']; ?>)</h3>
        <div class="btn-group">
            <a href="?export=csv" class="btn btn-sm btn-outline">Export CSV</a>
            <a href="<?php echo APP_URL; ?>/modules/employees/add.php" class="btn btn-sm btn-primary">+ Add Employee</a>
        </div>
    </div>
    <div class="card-body">
        <form class="filter-bar" method="GET">
            <div class="form-group"><input type="text" name="search" class="form-control" placeholder="Search name, email, code..." value="<?php echo sanitize_output($search); ?>"></div>
            <div class="form-group"><select name="department_id" class="form-control"><option value="">All Departments</option><?php foreach($departments as $d): ?><option value="<?php echo $d['id']; ?>" <?php echo $dept_filter==$d['id']?'selected':''; ?>><?php echo sanitize_output($d['name']); ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><select name="status" class="form-control"><option value="">All Status</option><?php foreach(['active','on_notice','terminated'] as $st): ?><option value="<?php echo $st; ?>" <?php echo $status_filter===$st?'selected':''; ?>><?php echo ucfirst($st); ?></option><?php endforeach; ?></select></div>
            <button type="submit" class="btn btn-outline btn-sm">Filter</button>
        </form>
        <div class="table-responsive"><table class="data-table searchable-table">
            <thead><tr><th>Code</th><th>Name</th><th>Email</th><th>Department</th><th>Designation</th><th>Joined</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($pagination['data'] as $e): ?>
            <tr>
                <td><?php echo sanitize_output($e['employee_code']); ?></td>
                <td><div class="d-flex gap-1" style="align-items:center"><div class="avatar avatar-sm"><?php echo get_initials($e['first_name'].' '.$e['last_name']); ?></div><?php echo sanitize_output($e['first_name'].' '.$e['last_name']); ?></div></td>
                <td><?php echo sanitize_output($e['email']); ?></td>
                <td><?php echo sanitize_output($e['dept_name'] ?? '-'); ?></td>
                <td><?php echo sanitize_output($e['desig_name'] ?? '-'); ?></td>
                <td><?php echo format_date($e['date_of_joining']); ?></td>
                <td><span class="badge badge-<?php echo $e['employment_status']==='active'?'success':($e['employment_status']==='on_notice'?'warning':'danger'); ?>"><?php echo ucfirst($e['employment_status']); ?></span></td>
                <td class="actions">
                    <a href="<?php echo APP_URL; ?>/modules/employees/view.php?id=<?php echo $e['id']; ?>" class="btn btn-sm btn-outline">View</a>
                    <a href="<?php echo APP_URL; ?>/modules/employees/edit.php?id=<?php echo $e['id']; ?>" class="btn btn-sm btn-outline">Edit</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($pagination['data'])): ?><tr><td colspan="8" class="text-center text-muted">No employees found</td></tr><?php endif; ?>
            </tbody>
        </table></div>
        <?php echo render_pagination($pagination, APP_URL . '/modules/employees/list.php?' . http_build_query(array_filter(['search'=>$search,'department_id'=>$dept_filter,'status'=>$status_filter,'type'=>$type_filter]))); ?>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
