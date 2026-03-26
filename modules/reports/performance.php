<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager']);
$page_title = 'Performance Reports';
$company_id = get_company_id();
$include_charts = true;

$reviews = db_query($conn, "SELECT pr.overall_rating, CONCAT(e.first_name,' ',e.last_name) as emp_name, rp.name as period_name FROM performance_reviews pr JOIN employees e ON pr.employee_id=e.id LEFT JOIN review_periods rp ON pr.review_period_id=rp.id WHERE pr.company_id=? AND pr.status='completed' ORDER BY pr.overall_rating DESC", [$company_id], 'i');

$rating_dist = db_query($conn, "SELECT CASE WHEN overall_rating >= 4.5 THEN 'Outstanding' WHEN overall_rating >= 3.5 THEN 'Excellent' WHEN overall_rating >= 2.5 THEN 'Good' WHEN overall_rating >= 1.5 THEN 'Average' ELSE 'Below Average' END as bracket, COUNT(*) as c FROM performance_reviews WHERE company_id=? AND status='completed' GROUP BY bracket", [$company_id], 'i');

$avg = db_query_one($conn, "SELECT AVG(overall_rating) as avg_rating FROM performance_reviews WHERE company_id=? AND status='completed'", [$company_id], 'i');

$goal_stats = db_query_one($conn, "SELECT COUNT(*) as total, SUM(CASE WHEN status='completed' THEN 1 ELSE 0 END) as completed, SUM(CASE WHEN status='in_progress' THEN 1 ELSE 0 END) as in_progress FROM performance_goals WHERE company_id=?", [$company_id], 'i');

include __DIR__ . '/../../includes/header.php';
?>
<div class="stats-grid mb-3">
    <div class="stat-card"><div class="stat-title">Avg Rating</div><div class="stat-value"><?php echo round($avg['avg_rating'] ?? 0, 1); ?>/5</div></div>
    <div class="stat-card info"><div class="stat-title">Total Reviews</div><div class="stat-value"><?php echo count($reviews); ?></div></div>
    <div class="stat-card success"><div class="stat-title">Goals Completed</div><div class="stat-value"><?php echo $goal_stats['completed'] ?? 0; ?></div></div>
    <div class="stat-card warning"><div class="stat-title">Goals In Progress</div><div class="stat-value"><?php echo $goal_stats['in_progress'] ?? 0; ?></div></div>
</div>

<div class="grid-2">
    <div class="card"><div class="card-header"><h4>Rating Distribution</h4></div><div class="card-body"><canvas id="ratingChart"></canvas></div></div>
    <div class="card"><div class="card-header"><h4>Top Performers</h4></div><div class="card-body">
        <table class="data-table"><thead><tr><th>#</th><th>Employee</th><th>Period</th><th>Rating</th></tr></thead><tbody>
        <?php foreach (array_slice($reviews, 0, 10) as $i => $r): ?>
        <tr><td><?php echo $i+1; ?></td><td><?php echo sanitize_output($r['emp_name']); ?></td><td><?php echo sanitize_output($r['period_name'] ?? '-'); ?></td><td><strong><?php echo $r['overall_rating']; ?>/5</strong></td></tr>
        <?php endforeach; ?>
        </tbody></table>
    </div></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    HRMSCharts.createPieChart('ratingChart', <?php echo json_encode(array_column($rating_dist, 'bracket')); ?>, <?php echo json_encode(array_map('intval', array_column($rating_dist, 'c'))); ?>);
});
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
