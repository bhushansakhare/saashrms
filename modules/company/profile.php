<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager']);
$page_title = 'Company Profile';
$company_id = get_company_id();

$company = db_query_one($conn, "SELECT * FROM companies WHERE id=?", [$company_id], 'i');
$emp_count = db_query_one($conn, "SELECT COUNT(*) as c FROM employees WHERE company_id=? AND is_active=1", [$company_id], 'i')['c'];
$dept_count = db_query_one($conn, "SELECT COUNT(*) as c FROM departments WHERE company_id=? AND is_active=1", [$company_id], 'i')['c'];
$user_count = db_query_one($conn, "SELECT COUNT(*) as c FROM users WHERE company_id=?", [$company_id], 'i')['c'];

include __DIR__ . '/../../includes/header.php';
?>
<div class="stats-grid">
    <div class="stat-card"><div class="stat-title">Employees</div><div class="stat-value"><?php echo $emp_count; ?></div></div>
    <div class="stat-card success"><div class="stat-title">Departments</div><div class="stat-value"><?php echo $dept_count; ?></div></div>
    <div class="stat-card info"><div class="stat-title">Users</div><div class="stat-value"><?php echo $user_count; ?></div></div>
    <div class="stat-card warning"><div class="stat-title">Plan</div><div class="stat-value"><?php echo ucfirst($company['subscription_plan']); ?></div></div>
</div>
<div class="card">
    <div class="card-header"><h3>Company Details</h3></div>
    <div class="card-body">
        <div class="grid-2">
            <div><p><strong>Company Name:</strong> <?php echo sanitize_output($company['name']); ?></p><p><strong>Email:</strong> <?php echo sanitize_output($company['email']); ?></p><p><strong>Phone:</strong> <?php echo sanitize_output($company['phone'] ?? '-'); ?></p><p><strong>Website:</strong> <?php echo sanitize_output($company['website'] ?? '-'); ?></p></div>
            <div><p><strong>Industry:</strong> <?php echo sanitize_output($company['industry'] ?? '-'); ?></p><p><strong>Size:</strong> <?php echo sanitize_output($company['company_size'] ?? '-'); ?></p><p><strong>Address:</strong> <?php echo sanitize_output($company['address'] ?? '-'); ?></p><p><strong>City/State:</strong> <?php echo sanitize_output(($company['city'] ?? '').' '.($company['state'] ?? '')); ?></p></div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
