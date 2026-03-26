<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['employee']);
$page_title = 'My Profile';
$company_id = get_company_id();
$emp_id = get_employee_id();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/employee/profile.php'); }

    $phone = sanitize_input($_POST['phone'] ?? '');
    $address = sanitize_input($_POST['address'] ?? '');
    $city = sanitize_input($_POST['city'] ?? '');
    $state = sanitize_input($_POST['state'] ?? '');
    $zip = sanitize_input($_POST['zip_code'] ?? '');
    $ec_name = sanitize_input($_POST['emergency_contact_name'] ?? '');
    $ec_phone = sanitize_input($_POST['emergency_contact_phone'] ?? '');
    $ec_rel = sanitize_input($_POST['emergency_contact_relation'] ?? '');
    $blood = sanitize_input($_POST['blood_group'] ?? '');
    $marital = sanitize_input($_POST['marital_status'] ?? '');

    // Handle profile image
    $img_update = '';
    $img_params = [];
    if (!empty($_FILES['profile_image']['name'])) {
        $upload = handle_file_upload($_FILES['profile_image'], UPLOAD_PATH . 'profiles/', ['jpg','jpeg','png'], MAX_FILE_SIZE);
        if ($upload['success']) {
            $img_update = ', profile_image=?';
            $img_params[] = $upload['filename'];
        }
    }

    $sql = "UPDATE employees SET phone=?, address=?, city=?, state=?, zip_code=?, emergency_contact_name=?, emergency_contact_phone=?, emergency_contact_relation=?, blood_group=?, marital_status=?, updated_at=NOW() $img_update WHERE id=? AND company_id=?";
    $params = [$phone, $address, $city, $state, $zip, $ec_name, $ec_phone, $ec_rel, $blood, $marital];
    $types = 'ssssssssss';
    if (!empty($img_params)) {
        $params = array_merge($params, $img_params);
        $types .= 's';
    }
    $params[] = $emp_id;
    $params[] = $company_id;
    $types .= 'ii';

    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        // Get employee name for notification
        $emp_data = db_query_one($conn, "SELECT first_name, last_name, employee_code FROM employees WHERE id=?", [$emp_id], 'i');
        $emp_name = $emp_data ? $emp_data['first_name'] . ' ' . $emp_data['last_name'] : 'An employee';

        // Notify HR and reporting manager
        notify_role($conn, ['company_admin', 'hr_manager'], 'Profile Updated', "$emp_name updated their profile information.", 'info', 'employees', $emp_id);
        notify_manager($conn, $emp_id, 'Profile Updated', "$emp_name updated their profile information.", 'info', 'employees', $emp_id);

        audit_log($conn, 'update', 'profile', "Employee updated own profile");
        flash('success', 'Profile updated successfully.');
    } else {
        flash('error', 'Failed to update profile.');
    }
    redirect(APP_URL . '/modules/employee/profile.php');
}

$e = db_query_one($conn, "SELECT e.*, d.name as dept_name, des.name as desig_name, CONCAT(m.first_name,' ',m.last_name) as manager_name FROM employees e LEFT JOIN departments d ON e.department_id=d.id LEFT JOIN designations des ON e.designation_id=des.id LEFT JOIN employees m ON e.reporting_manager_id=m.id WHERE e.id=? AND e.company_id=?", [$emp_id, $company_id], 'ii');

include __DIR__ . '/../../includes/header.php';
?>
<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex gap-2" style="align-items:center">
            <div class="avatar avatar-lg"><?php echo get_initials($e['first_name'].' '.$e['last_name']); ?></div>
            <div>
                <h2 style="margin:0"><?php echo sanitize_output($e['first_name'].' '.$e['last_name']); ?></h2>
                <p class="text-muted" style="margin:0"><?php echo sanitize_output($e['employee_code']); ?> | <?php echo sanitize_output($e['desig_name'] ?? ''); ?> | <?php echo sanitize_output($e['dept_name'] ?? ''); ?></p>
                <span class="badge badge-<?php echo $e['employment_status']==='active'?'success':'warning'; ?>"><?php echo ucfirst($e['employment_status']); ?></span>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">
        <h4>Employment Details</h4>
    </div>
    <div class="card-body">
        <div class="grid-2">
            <table class="data-table"><tbody>
            <tr><td><strong>Department</strong></td><td><?php echo sanitize_output($e['dept_name'] ?? '-'); ?></td></tr>
            <tr><td><strong>Designation</strong></td><td><?php echo sanitize_output($e['desig_name'] ?? '-'); ?></td></tr>
            <tr><td><strong>Manager</strong></td><td><?php echo sanitize_output($e['manager_name'] ?? '-'); ?></td></tr>
            </tbody></table>
            <table class="data-table"><tbody>
            <tr><td><strong>Joining Date</strong></td><td><?php echo format_date($e['date_of_joining']); ?></td></tr>
            <tr><td><strong>Type</strong></td><td><?php echo ucwords(str_replace('_',' ',$e['employment_type'])); ?></td></tr>
            <tr><td><strong>Email</strong></td><td><?php echo sanitize_output($e['email']); ?></td></tr>
            </tbody></table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h4>Edit Personal Information</h4></div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="form-row">
                <div class="form-col"><div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?php echo sanitize_output($e['phone']); ?>"></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">Blood Group</label><select name="blood_group" class="form-control"><?php $bgs = ['','A+','A-','B+','B-','AB+','AB-','O+','O-']; foreach($bgs as $bg): ?><option value="<?php echo $bg; ?>" <?php echo ($e['blood_group'] ?? '')===$bg?'selected':''; ?>><?php echo $bg ?: 'Select'; ?></option><?php endforeach; ?></select></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">Marital Status</label><select name="marital_status" class="form-control"><option value="">Select</option><?php foreach(['Single','Married','Divorced','Widowed'] as $ms): ?><option <?php echo ($e['marital_status'] ?? '')===$ms?'selected':''; ?>><?php echo $ms; ?></option><?php endforeach; ?></select></div></div>
            </div>

            <div class="form-group"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2"><?php echo sanitize_output($e['address']); ?></textarea></div>
            <div class="form-row">
                <div class="form-col"><div class="form-group"><label class="form-label">City</label><input type="text" name="city" class="form-control" value="<?php echo sanitize_output($e['city']); ?>"></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">State</label><input type="text" name="state" class="form-control" value="<?php echo sanitize_output($e['state']); ?>"></div></div>
                <div class="form-col"><div class="form-group"><label class="form-label">ZIP Code</label><input type="text" name="zip_code" class="form-control" value="<?php echo sanitize_output($e['zip_code']); ?>"></div></div>
            </div>

            <div class="form-section"><div class="form-section-title">Emergency Contact</div>
                <div class="form-row">
                    <div class="form-col"><div class="form-group"><label class="form-label">Contact Name</label><input type="text" name="emergency_contact_name" class="form-control" value="<?php echo sanitize_output($e['emergency_contact_name']); ?>"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Contact Phone</label><input type="text" name="emergency_contact_phone" class="form-control" value="<?php echo sanitize_output($e['emergency_contact_phone']); ?>"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Relation</label><input type="text" name="emergency_contact_relation" class="form-control" value="<?php echo sanitize_output($e['emergency_contact_relation']); ?>"></div></div>
                </div>
            </div>

            <div class="form-group"><label class="form-label">Profile Photo</label><input type="file" name="profile_image" class="form-control" accept="image/*"></div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Update Profile</button>
            </div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
