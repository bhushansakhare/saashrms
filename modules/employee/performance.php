<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['employee']);
$page_title = 'My Performance';
$company_id = get_company_id();
$emp_id = get_employee_id();

$reviews = db_query($conn, "SELECT pr.*, rp.name as period_name, CONCAT(u.first_name,' ',u.last_name) as reviewer_name FROM performance_reviews pr LEFT JOIN review_periods rp ON pr.review_period_id=rp.id LEFT JOIN users u ON pr.reviewer_id=u.id WHERE pr.employee_id=? AND pr.company_id=? AND pr.status IN ('submitted','completed') ORDER BY pr.created_at DESC", [$emp_id, $company_id], 'ii');
$goals = db_query($conn, "SELECT * FROM performance_goals WHERE employee_id=? AND company_id=? ORDER BY created_at DESC", [$emp_id, $company_id], 'ii');
$kpis = db_query($conn, "SELECT ek.*, km.name, km.unit FROM employee_kpis ek JOIN kpi_master km ON ek.kpi_id=km.id WHERE ek.employee_id=? AND ek.company_id=?", [$emp_id, $company_id], 'ii');

include __DIR__ . '/../../includes/header.php';
?>
<div class="card mb-3">
    <div class="card-header"><h3>My Goals</h3></div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>Goal</th><th>Target</th><th>Weight</th><th>Due</th><th>Status</th><th>Score</th></tr></thead><tbody>
        <?php foreach ($goals as $g): ?>
        <tr><td><strong><?php echo sanitize_output($g['title']); ?></strong></td><td><?php echo sanitize_output($g['target_value'] ?? '-'); ?></td><td><?php echo $g['weightage']; ?>%</td><td><?php echo $g['due_date'] ? format_date($g['due_date']) : '-'; ?></td><td><span class="badge badge-<?php echo $g['status']==='completed'?'success':'warning'; ?>"><?php echo ucfirst(str_replace('_',' ',$g['status'])); ?></span></td><td><?php echo $g['self_score'] ?? '-'; ?></td></tr>
        <?php endforeach; ?>
        <?php if (empty($goals)): ?><tr><td colspan="6" class="text-muted text-center">No goals</td></tr><?php endif; ?>
        </tbody></table>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header"><h4>KPIs</h4></div>
        <div class="card-body">
            <table class="data-table"><thead><tr><th>KPI</th><th>Target</th><th>Actual</th><th>Score</th></tr></thead><tbody>
            <?php foreach ($kpis as $k): ?>
            <tr><td><?php echo sanitize_output($k['name']); ?></td><td><?php echo $k['target_value']; ?> <?php echo sanitize_output($k['unit'] ?? ''); ?></td><td><?php echo $k['actual_value'] ?? '-'; ?></td><td><?php echo $k['score'] ?? '-'; ?></td></tr>
            <?php endforeach; ?>
            </tbody></table>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h4>Reviews</h4></div>
        <div class="card-body">
            <?php foreach ($reviews as $r): ?>
            <div style="border-bottom:1px solid #eee;padding:10px 0">
                <p><strong><?php echo sanitize_output($r['period_name'] ?? 'Review'); ?></strong> - Rating: <strong><?php echo $r['overall_rating']; ?>/5</strong></p>
                <p class="text-muted">By: <?php echo sanitize_output($r['reviewer_name'] ?? '-'); ?> | <?php echo format_date($r['created_at']); ?></p>
                <?php if ($r['strengths']): ?><p><strong>Strengths:</strong> <?php echo sanitize_output($r['strengths']); ?></p><?php endif; ?>
                <?php if ($r['improvements']): ?><p><strong>Areas to improve:</strong> <?php echo sanitize_output($r['improvements']); ?></p><?php endif; ?>
            </div>
            <?php endforeach; ?>
            <?php if (empty($reviews)): ?><p class="text-muted">No reviews yet.</p><?php endif; ?>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
