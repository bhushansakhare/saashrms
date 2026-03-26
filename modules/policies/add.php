<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin', 'hr_manager']);
$company_id = get_company_id();

$edit_id = intval($_GET['id'] ?? 0);
$policy = null;
if ($edit_id) {
    $policy = db_query_one($conn, "SELECT * FROM hr_policies WHERE id=? AND company_id=?", [$edit_id, $company_id], 'ii');
    if (!$policy) { flash('error', 'Policy not found.'); redirect(APP_URL . '/modules/policies/list.php'); }
}
$page_title = $policy ? 'Edit Policy' : 'Add Policy';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect($_SERVER['REQUEST_URI']); }

    $title = sanitize_input($_POST['title'] ?? '');
    $category = $_POST['category'] ?? 'general';
    $description = sanitize_input($_POST['description'] ?? '');
    $content = $_POST['content'] ?? '';
    $version = sanitize_input($_POST['version'] ?? '1.0');
    $effective_date = $_POST['effective_date'] ?? date('Y-m-d');
    $is_mandatory = isset($_POST['is_mandatory']) ? 1 : 0;
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if (empty($title) || empty($content) || empty($effective_date)) {
        flash('error', 'Title, content, and effective date are required.');
        redirect($_SERVER['REQUEST_URI']);
    }

    if ($policy) {
        $stmt = mysqli_prepare($conn, "UPDATE hr_policies SET title=?, category=?, description=?, content=?, version=?, effective_date=?, is_mandatory=?, is_active=? WHERE id=? AND company_id=?");
        mysqli_stmt_bind_param($stmt, "ssssssiiii", $title, $category, $description, $content, $version, $effective_date, $is_mandatory, $is_active, $edit_id, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        flash('success', 'Policy updated successfully.');
    } else {
        $created_by = get_user_id();
        $stmt = mysqli_prepare($conn, "INSERT INTO hr_policies (company_id, title, category, description, content, version, effective_date, is_mandatory, is_active, created_by, created_at) VALUES (?,?,?,?,?,?,?,?,?,?,NOW())");
        mysqli_stmt_bind_param($stmt, "issssssiii", $company_id, $title, $category, $description, $content, $version, $effective_date, $is_mandatory, $is_active, $created_by);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        flash('success', 'Policy created successfully.');
    }
    redirect(APP_URL . '/modules/policies/list.php');
}

$categories = ['general'=>'General','attendance'=>'Attendance','leave'=>'Leave','payroll'=>'Payroll','conduct'=>'Code of Conduct','safety'=>'Safety','benefits'=>'Benefits','other'=>'Other'];

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header">
        <h3><?php echo $page_title; ?></h3>
        <a href="<?php echo APP_URL; ?>/modules/policies/list.php" class="btn btn-sm btn-outline">Back to List</a>
    </div>
    <div class="card-body">
        <form method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label class="form-label">Policy Title *</label>
                        <input type="text" name="title" class="form-control" value="<?php echo sanitize_output($policy['title'] ?? ''); ?>" required placeholder="e.g. Employee Code of Conduct">
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group">
                        <label class="form-label">Category *</label>
                        <select name="category" class="form-control" required>
                            <?php foreach ($categories as $k => $v): ?>
                            <option value="<?php echo $k; ?>" <?php echo ($policy['category'] ?? 'general') === $k ? 'selected' : ''; ?>><?php echo $v; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Short Description</label>
                <input type="text" name="description" class="form-control" value="<?php echo sanitize_output($policy['description'] ?? ''); ?>" placeholder="Brief summary of the policy">
            </div>
            <div class="form-group">
                <label class="form-label">Policy Content *</label>
                <textarea name="content" class="form-control" rows="15" required placeholder="Enter the full policy text here..."><?php echo sanitize_output($policy['content'] ?? ''); ?></textarea>
            </div>
            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label class="form-label">Version</label>
                        <input type="text" name="version" class="form-control" value="<?php echo sanitize_output($policy['version'] ?? '1.0'); ?>" placeholder="1.0">
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group">
                        <label class="form-label">Effective Date *</label>
                        <input type="date" name="effective_date" class="form-control" value="<?php echo $policy['effective_date'] ?? date('Y-m-d'); ?>" required>
                    </div>
                </div>
            </div>
            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label class="form-check">
                            <input type="checkbox" name="is_mandatory" value="1" <?php echo ($policy['is_mandatory'] ?? 1) ? 'checked' : ''; ?>>
                            <span>Mandatory - Employees must acknowledge this policy</span>
                        </label>
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group">
                        <label class="form-check">
                            <input type="checkbox" name="is_active" value="1" <?php echo ($policy['is_active'] ?? 1) ? 'checked' : ''; ?>>
                            <span>Active - Visible to employees</span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="btn-group">
                <button type="submit" class="btn btn-primary"><?php echo $policy ? 'Update Policy' : 'Create Policy'; ?></button>
                <a href="<?php echo APP_URL; ?>/modules/policies/list.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
