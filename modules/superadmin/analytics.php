<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role('super_admin');
$page_title = 'Platform Analytics';
$include_charts = true;

// Companies by plan
$plan_data = db_query($conn, "SELECT subscription_plan, COUNT(*) as cnt FROM companies GROUP BY subscription_plan");
$plan_labels = []; $plan_values = [];
foreach ($plan_data as $p) { $plan_labels[] = ucfirst($p['subscription_plan']); $plan_values[] = (int)$p['cnt']; }

// Active vs Inactive
$active = db_query_one($conn, "SELECT COUNT(*) as c FROM companies WHERE is_active=1")['c'];
$inactive = db_query_one($conn, "SELECT COUNT(*) as c FROM companies WHERE is_active=0")['c'];

// New companies per month
$monthly = db_query($conn, "SELECT DATE_FORMAT(created_at,'%Y-%m') as m, COUNT(*) as c FROM companies WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH) GROUP BY m ORDER BY m");
$m_labels = []; $m_values = [];
foreach ($monthly as $row) { $m_labels[] = date('M', strtotime($row['m'].'-01')); $m_values[] = (int)$row['c']; }

// Top companies by employees
$top_companies = db_query($conn, "SELECT c.name, COUNT(e.id) as emp_count FROM companies c LEFT JOIN employees e ON e.company_id=c.id GROUP BY c.id ORDER BY emp_count DESC LIMIT 10");

include __DIR__ . '/../../includes/header.php';
?>
<div class="grid-2">
    <div class="card"><div class="card-header"><h3>Companies by Plan</h3></div><div class="card-body"><div class="chart-container"><canvas id="planChart"></canvas></div></div></div>
    <div class="card"><div class="card-header"><h3>Active vs Inactive</h3></div><div class="card-body"><div class="chart-container"><canvas id="statusChart"></canvas></div></div></div>
</div>
<div class="card"><div class="card-header"><h3>New Companies (Last 12 Months)</h3></div><div class="card-body"><div class="chart-container"><canvas id="monthlyChart"></canvas></div></div></div>
<div class="card">
    <div class="card-header"><h3>Top 10 Companies by Employees</h3></div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>#</th><th>Company</th><th>Employees</th></tr></thead><tbody>
        <?php foreach ($top_companies as $i => $c): ?>
        <tr><td><?php echo $i+1; ?></td><td><?php echo sanitize_output($c['name']); ?></td><td><strong><?php echo $c['emp_count']; ?></strong></td></tr>
        <?php endforeach; ?>
        </tbody></table>
    </div>
</div>
<?php
$page_js = "document.addEventListener('DOMContentLoaded', function() {
    HRMSCharts.createBarChart('planChart', ".json_encode($plan_labels).", ".json_encode($plan_values).");
    HRMSCharts.createPieChart('statusChart', ['Active','Inactive'], [$active, $inactive], ['#10B981','#EF4444']);
    HRMSCharts.createLineChart('monthlyChart', ".json_encode($m_labels).", ".json_encode($m_values).");
});";
include __DIR__ . '/../../includes/footer.php'; ?>
