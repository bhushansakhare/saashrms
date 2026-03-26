<?php
require_once __DIR__ . '/../../includes/init.php';
require_login();
require_role('super_admin');
$page_title = 'Company Management';

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        flash('error', 'Invalid security token.');
        redirect(APP_URL . '/modules/superadmin/companies.php');
    }
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $name = sanitize_input($_POST['name'] ?? '');
        $email = sanitize_input($_POST['email'] ?? '');
        $phone = sanitize_input($_POST['phone'] ?? '');
        $address = sanitize_input($_POST['address'] ?? '');
        $city = sanitize_input($_POST['city'] ?? '');
        $state = sanitize_input($_POST['state'] ?? '');
        $country = sanitize_input($_POST['country'] ?? '');
        $zip_code = sanitize_input($_POST['zip_code'] ?? '');
        $website = sanitize_input($_POST['website'] ?? '');
        $industry = sanitize_input($_POST['industry'] ?? '');
        $company_size = sanitize_input($_POST['company_size'] ?? '');
        $plan = sanitize_input($_POST['subscription_plan'] ?? 'free');
        $slug = strtolower(preg_replace('/[^a-zA-Z0-9]/', '-', $name));

        if (empty($name) || empty($email)) {
            flash('error', 'Company name and email are required.');
            redirect(APP_URL . '/modules/superadmin/companies.php?action=add');
        }

        // Check email unique
        $existing = db_query_one($conn, "SELECT id FROM companies WHERE email=?", [$email], 's');
        if ($existing) {
            flash('error', 'A company with this email already exists.');
            redirect(APP_URL . '/modules/superadmin/companies.php?action=add');
        }

        // Handle logo upload
        $logo_path = '';
        if (!empty($_FILES['logo']['name'])) {
            $upload = handle_file_upload($_FILES['logo'], UPLOAD_PATH . 'logos/', ['jpg','jpeg','png','gif'], MAX_FILE_SIZE);
            if ($upload['success']) $logo_path = $upload['filename'];
        }

        $stmt = mysqli_prepare($conn, "INSERT INTO companies (name, slug, email, phone, address, city, state, country, zip_code, logo, website, industry, company_size, subscription_plan, is_active, created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,1,NOW())");
        mysqli_stmt_bind_param($stmt, "ssssssssssssss", $name, $slug, $email, $phone, $address, $city, $state, $country, $zip_code, $logo_path, $website, $industry, $company_size, $plan);
        mysqli_stmt_execute($stmt);
        $company_id = mysqli_stmt_insert_id($stmt);
        mysqli_stmt_close($stmt);

        // Create company admin user
        $admin_pass = hash_password('Company@123');
        $fname = 'Company';
        $lname = 'Admin';
        $admin_role = 'company_admin';
        $stmt = mysqli_prepare($conn, "INSERT INTO users (company_id, first_name, last_name, email, password, role, is_active, created_at) VALUES (?,?,?,?,?,?,1,NOW())");
        mysqli_stmt_bind_param($stmt, "isssss", $company_id, $fname, $lname, $email, $admin_pass, $admin_role);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        audit_log($conn, 'create', 'companies', "Created company: $name (ID: $company_id)");
        flash('success', "Company '$name' created successfully. Admin login: $email / Company@123");
        redirect(APP_URL . '/modules/superadmin/companies.php');
    }

    if ($action === 'update') {
        $id = intval($_POST['id'] ?? 0);
        $name = sanitize_input($_POST['name'] ?? '');
        $email = sanitize_input($_POST['email'] ?? '');
        $phone = sanitize_input($_POST['phone'] ?? '');
        $address = sanitize_input($_POST['address'] ?? '');
        $city = sanitize_input($_POST['city'] ?? '');
        $state = sanitize_input($_POST['state'] ?? '');
        $country = sanitize_input($_POST['country'] ?? '');
        $zip_code = sanitize_input($_POST['zip_code'] ?? '');
        $website = sanitize_input($_POST['website'] ?? '');
        $industry = sanitize_input($_POST['industry'] ?? '');
        $company_size = sanitize_input($_POST['company_size'] ?? '');
        $plan = sanitize_input($_POST['subscription_plan'] ?? 'free');

        $stmt = mysqli_prepare($conn, "UPDATE companies SET name=?, email=?, phone=?, address=?, city=?, state=?, country=?, zip_code=?, website=?, industry=?, company_size=?, subscription_plan=?, updated_at=NOW() WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssssssssssssi", $name, $email, $phone, $address, $city, $state, $country, $zip_code, $website, $industry, $company_size, $plan, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        audit_log($conn, 'update', 'companies', "Updated company ID: $id");
        flash('success', 'Company updated successfully.');
        redirect(APP_URL . '/modules/superadmin/companies.php');
    }

    if ($action === 'toggle') {
        $id = intval($_POST['id'] ?? 0);
        $stmt = mysqli_prepare($conn, "UPDATE companies SET is_active = IF(is_active=1,0,1), updated_at=NOW() WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        audit_log($conn, 'update', 'companies', "Toggled company status ID: $id");
        flash('success', 'Company status updated.');
        redirect(APP_URL . '/modules/superadmin/companies.php');
    }
}

// GET - List or Form
$action = $_GET['action'] ?? 'list';
$search = sanitize_input($_GET['search'] ?? '');
$status_filter = $_GET['status'] ?? '';
$plan_filter = $_GET['plan'] ?? '';

if ($action === 'list' || $action === '') {
    $query = "SELECT c.*, (SELECT COUNT(*) FROM employees e WHERE e.company_id=c.id) as emp_count FROM companies c WHERE 1=1";
    $params = []; $types = '';

    if ($search) { $query .= " AND (c.name LIKE ? OR c.email LIKE ?)"; $s = "%$search%"; $params[] = $s; $params[] = $s; $types .= 'ss'; }
    if ($status_filter !== '') { $query .= " AND c.is_active=?"; $params[] = intval($status_filter); $types .= 'i'; }
    if ($plan_filter) { $query .= " AND c.subscription_plan=?"; $params[] = $plan_filter; $types .= 's'; }

    $query .= " ORDER BY c.created_at DESC";
    $page = intval($_GET['page'] ?? 1);
    $pagination = paginate($conn, $query, $params, $types, $page);
    $companies = $pagination['data'];
}

// Edit form data
$edit_company = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $edit_company = db_query_one($conn, "SELECT * FROM companies WHERE id=?", [intval($_GET['id'])], 'i');
}

include __DIR__ . '/../../includes/header.php';
?>

<?php if ($action === 'add' || $action === 'edit'): ?>
<div class="card">
    <div class="card-header"><h3><?php echo $edit_company ? 'Edit Company' : 'Add New Company'; ?></h3></div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="<?php echo $edit_company ? 'update' : 'create'; ?>">
            <?php if ($edit_company): ?><input type="hidden" name="id" value="<?php echo $edit_company['id']; ?>"><?php endif; ?>
            <div class="form-row">
                <div class="form-col"><div class="form-group"><label class="form-label">Company Name <span class="required">*</span></label><input type="text" name="name" class="form-control" required value="<?php echo sanitize_output($edit_company['name'] ?? ''); ?>"></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">Email <span class="required">*</span></label><input type="email" name="email" class="form-control" required value="<?php echo sanitize_output($edit_company['email'] ?? ''); ?>"></div></div>
            </div>
            <div class="form-row">
                <div class="form-col"><div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?php echo sanitize_output($edit_company['phone'] ?? ''); ?>"></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">Website</label><input type="text" name="website" class="form-control" value="<?php echo sanitize_output($edit_company['website'] ?? ''); ?>"></div></div>
            </div>
            <div class="form-group"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2"><?php echo sanitize_output($edit_company['address'] ?? ''); ?></textarea></div>
            <div class="form-row">
                <div class="form-col"><div class="form-group"><label class="form-label">City</label><input type="text" name="city" class="form-control" value="<?php echo sanitize_output($edit_company['city'] ?? ''); ?>"></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">State</label><input type="text" name="state" class="form-control" value="<?php echo sanitize_output($edit_company['state'] ?? ''); ?>"></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">Country</label><input type="text" name="country" class="form-control" value="<?php echo sanitize_output($edit_company['country'] ?? 'India'); ?>"></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">ZIP Code</label><input type="text" name="zip_code" class="form-control" value="<?php echo sanitize_output($edit_company['zip_code'] ?? ''); ?>"></div></div>
            </div>
            <div class="form-row">
                <div class="form-col"><div class="form-group"><label class="form-label">Industry</label><input type="text" name="industry" class="form-control" value="<?php echo sanitize_output($edit_company['industry'] ?? ''); ?>"></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">Company Size</label>
                    <select name="company_size" class="form-control"><option value="">Select</option>
                    <?php foreach (['1-10','11-50','51-200','201-500','500+'] as $s): ?><option value="<?php echo $s; ?>" <?php echo ($edit_company['company_size'] ?? '') === $s ? 'selected' : ''; ?>><?php echo $s; ?></option><?php endforeach; ?></select></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">Subscription Plan</label>
                    <select name="subscription_plan" class="form-control">
                    <?php foreach (['free','basic','professional','enterprise'] as $p): ?><option value="<?php echo $p; ?>" <?php echo ($edit_company['subscription_plan'] ?? 'free') === $p ? 'selected' : ''; ?>><?php echo ucfirst($p); ?></option><?php endforeach; ?></select></div></div>
            </div>
            <?php if (!$edit_company): ?>
            <div class="form-group"><label class="form-label">Logo</label><input type="file" name="logo" class="form-control" accept="image/*"></div>
            <?php endif; ?>
            <div class="btn-group">
                <button type="submit" class="btn btn-primary"><?php echo $edit_company ? 'Update Company' : 'Create Company'; ?></button>
                <a href="<?php echo APP_URL; ?>/modules/superadmin/companies.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php else: ?>
<div class="card">
    <div class="card-header">
        <h3>Companies</h3>
        <a href="?action=add" class="btn btn-primary btn-sm">+ Add Company</a>
    </div>
    <div class="card-body">
        <form class="filter-bar" method="GET">
            <div class="form-group"><input type="text" name="search" class="form-control" placeholder="Search..." value="<?php echo sanitize_output($search); ?>"></div>
            <div class="form-group"><select name="status" class="form-control"><option value="">All Status</option><option value="1" <?php echo $status_filter==='1'?'selected':''; ?>>Active</option><option value="0" <?php echo $status_filter==='0'?'selected':''; ?>>Inactive</option></select></div>
            <div class="form-group"><select name="plan" class="form-control"><option value="">All Plans</option><?php foreach(['free','basic','professional','enterprise'] as $p): ?><option value="<?php echo $p; ?>" <?php echo $plan_filter===$p?'selected':''; ?>><?php echo ucfirst($p); ?></option><?php endforeach; ?></select></div>
            <button type="submit" class="btn btn-outline btn-sm">Filter</button>
        </form>
        <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Company</th><th>Email</th><th>Employees</th><th>Plan</th><th>Status</th><th>Created</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($companies as $c): ?>
            <tr>
                <td><strong><?php echo sanitize_output($c['name']); ?></strong></td>
                <td><?php echo sanitize_output($c['email']); ?></td>
                <td><?php echo $c['emp_count']; ?></td>
                <td><span class="badge badge-info"><?php echo ucfirst($c['subscription_plan']); ?></span></td>
                <td><span class="badge badge-<?php echo $c['is_active'] ? 'success' : 'danger'; ?>"><?php echo $c['is_active'] ? 'Active' : 'Inactive'; ?></span></td>
                <td><?php echo format_date($c['created_at']); ?></td>
                <td class="actions">
                    <a href="?action=edit&id=<?php echo $c['id']; ?>" class="btn btn-sm btn-outline">Edit</a>
                    <form method="POST" style="display:inline"><?php echo csrf_field(); ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?php echo $c['id']; ?>"><button class="btn btn-sm <?php echo $c['is_active'] ? 'btn-warning' : 'btn-success'; ?>"><?php echo $c['is_active'] ? 'Deactivate' : 'Activate'; ?></button></form>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($companies)): ?><tr><td colspan="7" class="text-center text-muted">No companies found</td></tr><?php endif; ?>
            </tbody>
        </table>
        </div>
        <?php echo render_pagination($pagination, APP_URL . '/modules/superadmin/companies.php?' . http_build_query(array_filter(['search'=>$search,'status'=>$status_filter,'plan'=>$plan_filter]))); ?>
    </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
