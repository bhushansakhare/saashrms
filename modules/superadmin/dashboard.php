<?php
require_once __DIR__ . '/../../includes/init.php';
require_login();
require_role('super_admin');
$page_title = 'Platform Dashboard';
$include_charts = true;

// Stats
$total_companies = db_query_one($conn, "SELECT COUNT(*) as c FROM companies")['c'];
$active_companies = db_query_one($conn, "SELECT COUNT(*) as c FROM companies WHERE is_active=1")['c'];
$total_employees = db_query_one($conn, "SELECT COUNT(*) as c FROM employees")['c'];
$total_users = db_query_one($conn, "SELECT COUNT(*) as c FROM users WHERE role != 'super_admin'")['c'];

// Recent companies
$recent_companies = db_query($conn, "SELECT c.*, (SELECT COUNT(*) FROM employees e WHERE e.company_id=c.id) as emp_count FROM companies c ORDER BY c.created_at DESC LIMIT 10");

// Recent activity
$recent_activity = db_query($conn, "SELECT a.*, u.first_name, u.last_name, co.name as company_name FROM audit_logs a LEFT JOIN users u ON a.user_id=u.id LEFT JOIN companies co ON a.company_id=co.id ORDER BY a.created_at DESC LIMIT 15");

// Companies per month (last 12)
$monthly_data = db_query($conn, "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as cnt FROM companies WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH) GROUP BY month ORDER BY month");
$chart_labels = []; $chart_values = [];
foreach ($monthly_data as $m) { $chart_labels[] = date('M Y', strtotime($m['month'].'-01')); $chart_values[] = (int)$m['cnt']; }

include __DIR__ . '/../../includes/header.php';
?>
<div class="stats-grid">
    <div class="stat-card"><div class="stat-title">Total Companies</div><div class="stat-value"><?php echo $total_companies; ?></div></div>
    <div class="stat-card success"><div class="stat-title">Active Companies</div><div class="stat-value"><?php echo $active_companies; ?></div></div>
    <div class="stat-card info"><div class="stat-title">Total Employees</div><div class="stat-value"><?php echo format_number($total_employees); ?></div></div>
    <div class="stat-card warning"><div class="stat-title">Total Users</div><div class="stat-value"><?php echo format_number($total_users); ?></div></div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header"><h3>Company Growth</h3></div>
        <div class="card-body"><div class="chart-container"><canvas id="growthChart"></canvas></div></div>
    </div>
    <div class="card">
        <div class="card-header"><h3>Quick Actions</h3></div>
        <div class="card-body">
            <a href="<?php echo APP_URL; ?>/modules/superadmin/companies.php?action=add" class="btn btn-primary mb-2 w-100">Add New Company</a>
            <a href="<?php echo APP_URL; ?>/modules/superadmin/companies.php" class="btn btn-outline mb-2 w-100">View All Companies</a>
            <a href="<?php echo APP_URL; ?>/modules/superadmin/audit_logs.php" class="btn btn-outline mb-2 w-100">View Audit Logs</a>
        </div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header"><h3>Recent Companies</h3></div>
        <div class="card-body">
            <table class="data-table">
                <thead><tr><th>Company</th><th>Email</th><th>Employees</th><th>Plan</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($recent_companies as $c): ?>
                <tr>
                    <td><?php echo sanitize_output($c['name']); ?></td>
                    <td><?php echo sanitize_output($c['email']); ?></td>
                    <td><?php echo $c['emp_count']; ?></td>
                    <td><span class="badge badge-info"><?php echo ucfirst($c['subscription_plan']); ?></span></td>
                    <td><span class="badge badge-<?php echo $c['is_active'] ? 'success' : 'danger'; ?>"><?php echo $c['is_active'] ? 'Active' : 'Inactive'; ?></span></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($recent_companies)): ?><tr><td colspan="5" class="text-center text-muted">No companies yet</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3>Recent Activity</h3></div>
        <div class="card-body">
            <div class="timeline">
            <?php foreach ($recent_activity as $a): ?>
                <div class="timeline-item">
                    <div class="time"><?php echo get_time_ago($a['created_at']); ?></div>
                    <div class="content"><strong><?php echo sanitize_output(($a['first_name'] ?? '').' '.($a['last_name'] ?? '')); ?></strong> <?php echo sanitize_output($a['description']); ?></div>
                </div>
            <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php
$page_js = "
document.addEventListener('DOMContentLoaded', function() {
    HRMSCharts.createBarChart('growthChart', " . json_encode($chart_labels) . ", " . json_encode($chart_values) . ");
});";
include __DIR__ . '/../../includes/footer.php';
?>
