<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager','department_manager','finance_admin']);
$page_title = 'Tasks';
$company_id = get_company_id();

$status_filter = $_GET['status'] ?? '';
$priority_filter = $_GET['priority'] ?? '';
$search = sanitize_input($_GET['search'] ?? '');

$query = "SELECT t.*, CONCAT(a.first_name,' ',a.last_name) as assignee_name, CONCAT(c.first_name,' ',c.last_name) as creator_name FROM tasks t LEFT JOIN employees a ON t.assigned_to=a.id LEFT JOIN users c ON t.created_by=c.id WHERE t.company_id=?";
$params = [$company_id]; $types = 'i';
if ($status_filter) { $query .= " AND t.status=?"; $params[] = $status_filter; $types .= 's'; }
if ($priority_filter) { $query .= " AND t.priority=?"; $params[] = $priority_filter; $types .= 's'; }
if ($search) { $s = "%$search%"; $query .= " AND (t.title LIKE ? OR t.description LIKE ?)"; $params[] = $s; $params[] = $s; $types .= 'ss'; }
$query .= " ORDER BY FIELD(t.priority,'urgent','high','medium','low'), t.due_date ASC";
$pagination = paginate($conn, $query, $params, $types, intval($_GET['page'] ?? 1));

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header">
        <h3>Tasks (<?php echo $pagination['total']; ?>)</h3>
        <a href="<?php echo APP_URL; ?>/modules/tasks/add.php" class="btn btn-sm btn-primary">+ New Task</a>
    </div>
    <div class="card-body">
        <form class="filter-bar" method="GET">
            <div class="form-group"><input type="text" name="search" class="form-control" placeholder="Search..." value="<?php echo sanitize_output($search); ?>"></div>
            <div class="form-group"><select name="status" class="form-control"><option value="">All Status</option><?php foreach(['pending','in_progress','completed','on_hold','cancelled'] as $s): ?><option value="<?php echo $s; ?>" <?php echo $status_filter===$s?'selected':''; ?>><?php echo ucfirst(str_replace('_',' ',$s)); ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><select name="priority" class="form-control"><option value="">All Priority</option><?php foreach(['low','medium','high','urgent'] as $p): ?><option value="<?php echo $p; ?>" <?php echo $priority_filter===$p?'selected':''; ?>><?php echo ucfirst($p); ?></option><?php endforeach; ?></select></div>
            <button type="submit" class="btn btn-outline btn-sm">Filter</button>
        </form>
        <div class="table-responsive"><table class="data-table">
            <thead><tr><th>Task</th><th>Assignee</th><th>Priority</th><th>Due Date</th><th>Status</th><th>Progress</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($pagination['data'] as $t): ?>
            <tr>
                <td><strong><?php echo sanitize_output($t['title']); ?></strong><?php if ($t['description']): ?><br><small class="text-muted"><?php echo sanitize_output(truncate_text($t['description'], 60)); ?></small><?php endif; ?></td>
                <td><?php echo sanitize_output($t['assignee_name'] ?? 'Unassigned'); ?></td>
                <td><span class="badge badge-<?php echo $t['priority']==='urgent'||$t['priority']==='high'?'danger':($t['priority']==='medium'?'warning':'info'); ?>"><?php echo ucfirst($t['priority']); ?></span></td>
                <td><?php echo $t['due_date'] ? format_date($t['due_date']) : '-'; ?></td>
                <td><span class="badge badge-<?php echo $t['status']==='completed'?'success':($t['status']==='in_progress'?'info':($t['status']==='on_hold'?'warning':'secondary')); ?>"><?php echo ucfirst(str_replace('_',' ',$t['status'])); ?></span></td>
                <td><div class="progress-bar" style="width:80px"><div class="progress-fill" style="width:<?php echo $t['progress'] ?? 0; ?>%"></div></div><small><?php echo $t['progress'] ?? 0; ?>%</small></td>
                <td class="actions">
                    <a href="<?php echo APP_URL; ?>/modules/tasks/view.php?id=<?php echo $t['id']; ?>" class="btn btn-sm btn-outline">View</a>
                    <a href="<?php echo APP_URL; ?>/modules/tasks/edit.php?id=<?php echo $t['id']; ?>" class="btn btn-sm btn-outline">Edit</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($pagination['data'])): ?><tr><td colspan="7" class="text-center text-muted">No tasks found</td></tr><?php endif; ?>
            </tbody>
        </table></div>
        <?php echo render_pagination($pagination, APP_URL . '/modules/tasks/list.php?' . http_build_query(array_filter(['search'=>$search,'status'=>$status_filter,'priority'=>$priority_filter]))); ?>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
