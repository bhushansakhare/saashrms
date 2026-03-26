<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager']);
$company_id = get_company_id();

$id = intval($_GET['id'] ?? 0);
$exit = db_query_one($conn, "SELECT er.*, CONCAT(e.first_name,' ',e.last_name) as emp_name, e.employee_code, e.date_of_joining, d.name as dept_name, des.name as desig_name FROM exit_requests er JOIN employees e ON er.employee_id=e.id LEFT JOIN departments d ON e.department_id=d.id LEFT JOIN designations des ON e.designation_id=des.id WHERE er.id=? AND er.company_id=?", [$id, $company_id], 'ii');
if (!$exit) { flash('error', 'Not found.'); redirect(APP_URL . '/modules/exit/list.php'); }

$company = db_query_one($conn, "SELECT * FROM companies WHERE id=?", [$company_id], 'i');
$page_title = 'Experience Letter';

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>Experience Letter</h3><button class="btn btn-sm btn-outline" onclick="window.print()">Print</button></div>
    <div class="card-body" id="letter-content" style="max-width:800px;margin:0 auto;padding:40px;font-family:serif;line-height:1.8">
        <div style="text-align:center;margin-bottom:30px">
            <h2 style="margin:0"><?php echo sanitize_output($company['name']); ?></h2>
            <p style="margin:0"><?php echo sanitize_output($company['address'] ?? ''); ?>, <?php echo sanitize_output(($company['city'] ?? '').' '.($company['state'] ?? '')); ?></p>
        </div>

        <p style="text-align:right">Date: <?php echo date('F d, Y'); ?></p>

        <h3 style="text-align:center;text-decoration:underline;margin:30px 0">EXPERIENCE CERTIFICATE</h3>

        <p>To Whom It May Concern,</p>

        <p>This is to certify that <strong><?php echo sanitize_output($exit['emp_name']); ?></strong> (Employee Code: <?php echo sanitize_output($exit['employee_code']); ?>)
        was employed with <strong><?php echo sanitize_output($company['name']); ?></strong> from
        <strong><?php echo format_date($exit['date_of_joining']); ?></strong> to
        <strong><?php echo format_date($exit['last_working_day']); ?></strong>.</p>

        <p>During this period, <?php echo sanitize_output($exit['emp_name']); ?> held the position of
        <strong><?php echo sanitize_output($exit['desig_name'] ?? 'Employee'); ?></strong> in the
        <strong><?php echo sanitize_output($exit['dept_name'] ?? 'General'); ?></strong> department.</p>

        <p>During the tenure with our organization, we found <?php echo sanitize_output($exit['emp_name']); ?> to be sincere, hardworking, and dedicated.
        The conduct and character were found to be good throughout the employment period.</p>

        <p>We wish all the best in future endeavors.</p>

        <div style="margin-top:60px">
            <p>For <strong><?php echo sanitize_output($company['name']); ?></strong></p>
            <br><br>
            <p>_________________________</p>
            <p>Authorized Signatory</p>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
