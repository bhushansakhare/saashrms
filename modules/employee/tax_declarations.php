<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['employee']);
$page_title = 'Tax Declarations';
$company_id = get_company_id();
$emp_id = get_employee_id();
$fy = get_financial_year();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $section = sanitize_input($_POST['section'] ?? '');
        $desc = sanitize_input($_POST['description'] ?? '');
        $declared = floatval($_POST['declared_amount'] ?? 0);

        if ($section && $declared > 0) {
            $existing = db_query_one($conn, "SELECT id FROM tax_declarations WHERE employee_id=? AND company_id=? AND financial_year=? AND section=?", [$emp_id, $company_id, $fy, $section], 'iiss');
            if ($existing) {
                $stmt = mysqli_prepare($conn, "UPDATE tax_declarations SET declared_amount=?, description=?, updated_at=NOW() WHERE id=?");
                mysqli_stmt_bind_param($stmt, "dsi", $declared, $desc, $existing['id']);
            } else {
                $stmt = mysqli_prepare($conn, "INSERT INTO tax_declarations (company_id, employee_id, financial_year, section, description, declared_amount, status, created_at) VALUES (?,?,?,?,?,?,'pending',NOW())");
                mysqli_stmt_bind_param($stmt, "iisssd", $company_id, $emp_id, $fy, $section, $desc, $declared);
            }
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            flash('success', 'Declaration saved.');
        }
    }
    redirect(APP_URL . '/modules/employee/tax_declarations.php');
}

$declarations = db_query($conn, "SELECT * FROM tax_declarations WHERE employee_id=? AND company_id=? AND financial_year=? ORDER BY section", [$emp_id, $company_id, $fy], 'iis');
$total_declared = array_sum(array_column($declarations, 'declared_amount'));
$total_verified = array_sum(array_column(array_filter($declarations, fn($d)=>$d['status']==='verified'), 'verified_amount'));

include __DIR__ . '/../../includes/header.php';
?>
<div class="stats-grid mb-3">
    <div class="stat-card"><div class="stat-title">Financial Year</div><div class="stat-value"><?php echo $fy; ?></div></div>
    <div class="stat-card info"><div class="stat-title">Total Declared</div><div class="stat-value"><?php echo format_currency($total_declared); ?></div></div>
    <div class="stat-card success"><div class="stat-title">Verified</div><div class="stat-value"><?php echo format_currency($total_verified); ?></div></div>
</div>

<div class="card mb-3">
    <div class="card-header"><h3>Add Declaration</h3></div>
    <div class="card-body">
        <form method="POST"><?php echo csrf_field(); ?>
            <div class="form-row">
                <div class="form-col"><div class="form-group"><label class="form-label">Section *</label><select name="section" class="form-control" required><option value="">Select</option><option value="80C">80C (PPF, LIC, ELSS)</option><option value="80D">80D (Medical Insurance)</option><option value="80E">80E (Education Loan)</option><option value="80G">80G (Donations)</option><option value="80TTA">80TTA (Savings Interest)</option><option value="24b">24(b) (Home Loan Interest)</option><option value="HRA">HRA Exemption</option></select></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">Amount *</label><input type="number" name="declared_amount" class="form-control" step="0.01" required></div></div>
            </div>
            <div class="form-group"><label class="form-label">Description</label><input type="text" name="description" class="form-control" placeholder="e.g. LIC Policy, PPF"></div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3>Declarations (<?php echo $fy; ?>)</h3></div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>Section</th><th>Description</th><th>Declared</th><th>Verified</th><th>Status</th></tr></thead><tbody>
        <?php foreach ($declarations as $d): ?>
        <tr>
            <td><strong><?php echo sanitize_output($d['section']); ?></strong></td>
            <td><?php echo sanitize_output($d['description'] ?? '-'); ?></td>
            <td><?php echo format_currency($d['declared_amount']); ?></td>
            <td><?php echo $d['verified_amount'] ? format_currency($d['verified_amount']) : '-'; ?></td>
            <td><span class="badge badge-<?php echo $d['status']==='verified'?'success':($d['status']==='rejected'?'danger':'warning'); ?>"><?php echo ucfirst($d['status']); ?></span></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($declarations)): ?><tr><td colspan="5" class="text-center text-muted">No declarations</td></tr><?php endif; ?>
        </tbody></table>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
