<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager','finance_admin']);
$page_title = 'Salary Structure';
$company_id = get_company_id();

$emp_id = intval($_GET['employee_id'] ?? $_POST['employee_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/payroll/salary_structure.php'); }

    $basic = floatval($_POST['basic_salary'] ?? 0);
    $eff_from = $_POST['effective_from'] ?? date('Y-m-d');
    $comp_amounts = $_POST['component'] ?? [];

    $gross = $basic; $deductions = 0;
    $components = db_query($conn, "SELECT * FROM salary_components WHERE company_id=? AND is_active=1", [$company_id], 'i');
    foreach ($components as $c) {
        $amt = floatval($comp_amounts[$c['id']] ?? 0);
        if ($c['type'] === 'earning') $gross += $amt;
        else $deductions += $amt;
    }
    $net = $gross - $deductions;
    $ctc = $gross;

    // Deactivate current
    $stmt = mysqli_prepare($conn, "UPDATE employee_salary SET is_current=0, updated_at=NOW() WHERE employee_id=? AND company_id=? AND is_current=1");
    mysqli_stmt_bind_param($stmt, "ii", $emp_id, $company_id);
    mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);

    // Insert new
    $stmt = mysqli_prepare($conn, "INSERT INTO employee_salary (company_id, employee_id, basic_salary, gross_salary, net_salary, ctc, effective_from, is_current, created_at) VALUES (?,?,?,?,?,?,?,1,NOW())");
    mysqli_stmt_bind_param($stmt, "iidddds", $company_id, $emp_id, $basic, $gross, $net, $ctc, $eff_from);
    mysqli_stmt_execute($stmt);
    $sal_id = mysqli_stmt_insert_id($stmt);
    mysqli_stmt_close($stmt);

    // Insert components
    foreach ($components as $c) {
        $amt = floatval($comp_amounts[$c['id']] ?? 0);
        if ($amt > 0) {
            $stmt = mysqli_prepare($conn, "INSERT INTO employee_salary_components (company_id, employee_salary_id, component_id, amount) VALUES (?,?,?,?)");
            mysqli_stmt_bind_param($stmt, "iiid", $company_id, $sal_id, $c['id'], $amt);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        }
    }

    audit_log($conn, 'create', 'payroll', "Set salary structure for employee ID: $emp_id. Basic: $basic, Gross: $gross, Net: $net");
    flash('success', 'Salary structure saved.');
    redirect(APP_URL . '/modules/employees/view.php?id=' . $emp_id . '&tab=salary');
}

$employee = null; $current_salary = null; $current_components = [];
if ($emp_id) {
    $employee = db_query_one($conn, "SELECT * FROM employees WHERE id=? AND company_id=?", [$emp_id, $company_id], 'ii');
    $current_salary = db_query_one($conn, "SELECT * FROM employee_salary WHERE employee_id=? AND company_id=? AND is_current=1", [$emp_id, $company_id], 'ii');
    if ($current_salary) {
        $cc = db_query($conn, "SELECT * FROM employee_salary_components WHERE employee_salary_id=?", [$current_salary['id']], 'i');
        foreach ($cc as $c) $current_components[$c['component_id']] = $c['amount'];
    }
}

$employees = db_query($conn, "SELECT id, first_name, last_name, employee_code FROM employees WHERE company_id=? AND is_active=1 ORDER BY first_name", [$company_id], 'i');
$components = db_query($conn, "SELECT * FROM salary_components WHERE company_id=? AND is_active=1 ORDER BY type, name", [$company_id], 'i');

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>Salary Structure<?php if ($employee) echo ' - ' . sanitize_output($employee['first_name'].' '.$employee['last_name']); ?></h3></div>
    <div class="card-body">
        <?php if (!$emp_id): ?>
        <form method="GET" class="filter-bar">
            <div class="form-group"><select name="employee_id" class="form-control" required><option value="">Select Employee</option><?php foreach($employees as $emp): ?><option value="<?php echo $emp['id']; ?>"><?php echo sanitize_output($emp['first_name'].' '.$emp['last_name'].' ('.$emp['employee_code'].')'); ?></option><?php endforeach; ?></select></div>
            <button type="submit" class="btn btn-primary btn-sm">Load</button>
        </form>
        <?php else: ?>
        <form method="POST">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="employee_id" value="<?php echo $emp_id; ?>">
            <div class="form-row">
                <div class="form-col"><div class="form-group"><label class="form-label">Basic Salary *</label><input type="number" name="basic_salary" class="form-control" step="0.01" required value="<?php echo $current_salary['basic_salary'] ?? ''; ?>"></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">Effective From *</label><input type="date" name="effective_from" class="form-control" required value="<?php echo $current_salary['effective_from'] ?? date('Y-m-d'); ?>"></div></div>
            </div>

            <?php $earnings = array_filter($components, fn($c) => $c['type'] === 'earning'); $deductions_list = array_filter($components, fn($c) => $c['type'] === 'deduction'); ?>

            <?php if (!empty($earnings)): ?>
            <div class="form-section"><div class="form-section-title">Earnings</div>
                <div class="form-row">
                <?php foreach ($earnings as $c): ?>
                    <div class="form-col"><div class="form-group"><label class="form-label"><?php echo sanitize_output($c['name']); ?><?php if ($c['calculation_type']==='percentage') echo ' ('.$c['percentage_of_basic'].'%)'; ?></label><input type="number" name="component[<?php echo $c['id']; ?>]" class="form-control" step="0.01" value="<?php echo $current_components[$c['id']] ?? '0'; ?>"></div></div>
                <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if (!empty($deductions_list)): ?>
            <div class="form-section"><div class="form-section-title">Deductions</div>
                <div class="form-row">
                <?php foreach ($deductions_list as $c): ?>
                    <div class="form-col"><div class="form-group"><label class="form-label"><?php echo sanitize_output($c['name']); ?></label><input type="number" name="component[<?php echo $c['id']; ?>]" class="form-control" step="0.01" value="<?php echo $current_components[$c['id']] ?? '0'; ?>"></div></div>
                <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($current_salary): ?>
            <div class="form-section"><div class="form-section-title">Current Summary</div>
                <div class="grid-2">
                    <div><p><strong>Basic:</strong> <?php echo format_currency($current_salary['basic_salary']); ?></p><p><strong>Gross:</strong> <?php echo format_currency($current_salary['gross_salary']); ?></p></div>
                    <div><p><strong>Net:</strong> <?php echo format_currency($current_salary['net_salary']); ?></p><p><strong>CTC:</strong> <?php echo format_currency($current_salary['ctc']); ?></p></div>
                </div>
            </div>
            <?php endif; ?>

            <div class="btn-group"><button type="submit" class="btn btn-primary">Save Salary Structure</button><a href="<?php echo APP_URL; ?>/modules/employees/view.php?id=<?php echo $emp_id; ?>&tab=salary" class="btn btn-secondary">Cancel</a></div>
        </form>
        <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
