<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager']);
$page_title = 'Edit Employee';
$company_id = get_company_id();

$id = intval($_GET['id'] ?? $_POST['id'] ?? 0);
$employee = db_query_one($conn, "SELECT * FROM employees WHERE id=? AND company_id=?", [$id, $company_id], 'ii');
if (!$employee) { flash('error', 'Employee not found.'); redirect(APP_URL . '/modules/employees/list.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/employees/edit.php?id=' . $id); }

    $first_name = sanitize_input($_POST['first_name'] ?? '');
    $last_name = sanitize_input($_POST['last_name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $gender = $_POST['gender'] ?? null; if (empty($gender)) $gender = null;
    $dob = $_POST['date_of_birth'] ?? null; if (empty($dob)) $dob = null;
    $marital = sanitize_input($_POST['marital_status'] ?? '');
    $blood = sanitize_input($_POST['blood_group'] ?? '');
    $address = sanitize_input($_POST['address'] ?? '');
    $city = sanitize_input($_POST['city'] ?? '');
    $state = sanitize_input($_POST['state'] ?? '');
    $country = sanitize_input($_POST['country'] ?? '');
    $zip = sanitize_input($_POST['zip_code'] ?? '');
    $dept_id = intval($_POST['department_id'] ?? 0) ?: null;
    $desig_id = intval($_POST['designation_id'] ?? 0) ?: null;
    $manager_id = intval($_POST['reporting_manager_id'] ?? 0) ?: null;
    $doj = $_POST['date_of_joining'] ?? $employee['date_of_joining'];
    $emp_type = $_POST['employment_type'] ?? $employee['employment_type'];
    $emp_status = $_POST['employment_status'] ?? $employee['employment_status'];
    $probation = $_POST['probation_end_date'] ?? null; if (empty($probation)) $probation = null;
    $pan = sanitize_input($_POST['pan_number'] ?? '');
    $aadhar = sanitize_input($_POST['aadhar_number'] ?? '');
    $bank = sanitize_input($_POST['bank_name'] ?? '');
    $account = sanitize_input($_POST['bank_account_number'] ?? '');
    $ifsc = sanitize_input($_POST['ifsc_code'] ?? '');
    $ec_name = sanitize_input($_POST['emergency_contact_name'] ?? '');
    $ec_phone = sanitize_input($_POST['emergency_contact_phone'] ?? '');
    $ec_rel = sanitize_input($_POST['emergency_contact_relation'] ?? '');

    $profile_img = $employee['profile_image'];
    if (!empty($_FILES['profile_image']['name'])) {
        $upload = handle_file_upload($_FILES['profile_image'], UPLOAD_PATH . 'profiles/', ['jpg','jpeg','png'], MAX_FILE_SIZE);
        if ($upload['success']) $profile_img = $upload['filename'];
    }

    $stmt = mysqli_prepare($conn, "UPDATE employees SET first_name=?, last_name=?, email=?, phone=?, gender=?, date_of_birth=?, marital_status=?, blood_group=?, address=?, city=?, state=?, country=?, zip_code=?, department_id=?, designation_id=?, reporting_manager_id=?, date_of_joining=?, employment_type=?, employment_status=?, probation_end_date=?, pan_number=?, aadhar_number=?, bank_name=?, bank_account_number=?, ifsc_code=?, emergency_contact_name=?, emergency_contact_phone=?, emergency_contact_relation=?, profile_image=?, updated_at=NOW() WHERE id=? AND company_id=?");
    mysqli_stmt_bind_param($stmt, "sssssssssssssiiisssssssssssssii", $first_name, $last_name, $email, $phone, $gender, $dob, $marital, $blood, $address, $city, $state, $country, $zip, $dept_id, $desig_id, $manager_id, $doj, $emp_type, $emp_status, $probation, $pan, $aadhar, $bank, $account, $ifsc, $ec_name, $ec_phone, $ec_rel, $profile_img, $id, $company_id);
    mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);

    // Update linked user
    if ($employee['user_id']) {
        $stmt = mysqli_prepare($conn, "UPDATE users SET first_name=?, last_name=?, email=?, phone=?, updated_at=NOW() WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssssi", $first_name, $last_name, $email, $phone, $employee['user_id']);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
    }

    audit_log($conn, 'update', 'employees', "Updated employee: $first_name $last_name (ID: $id)");
    flash('success', 'Employee updated successfully.');
    redirect(APP_URL . '/modules/employees/list.php');
}

$departments = db_query($conn, "SELECT id, name FROM departments WHERE company_id=? AND is_active=1 ORDER BY name", [$company_id], 'i');
$designations = db_query($conn, "SELECT id, name FROM designations WHERE company_id=? AND is_active=1 ORDER BY name", [$company_id], 'i');
$managers = db_query($conn, "SELECT id, first_name, last_name, employee_code FROM employees WHERE company_id=? AND is_active=1 AND id!=? ORDER BY first_name", [$company_id, $id], 'ii');
$e = $employee;

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>Edit Employee: <?php echo sanitize_output($e['first_name'].' '.$e['last_name']); ?></h3></div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?><input type="hidden" name="id" value="<?php echo $id; ?>">
            <div class="form-section"><div class="form-section-title">Personal Information</div>
                <div class="form-row">
                    <div class="form-col"><div class="form-group"><label class="form-label">First Name *</label><input type="text" name="first_name" class="form-control" required value="<?php echo sanitize_output($e['first_name']); ?>"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Last Name *</label><input type="text" name="last_name" class="form-control" required value="<?php echo sanitize_output($e['last_name']); ?>"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" required value="<?php echo sanitize_output($e['email']); ?>"></div></div>
                </div>
                <div class="form-row">
                    <div class="form-col"><div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?php echo sanitize_output($e['phone']); ?>"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Gender</label><select name="gender" class="form-control"><option value="">Select</option><option value="male" <?php echo $e['gender']==='male'?'selected':''; ?>>Male</option><option value="female" <?php echo $e['gender']==='female'?'selected':''; ?>>Female</option><option value="other" <?php echo $e['gender']==='other'?'selected':''; ?>>Other</option></select></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Date of Birth</label><input type="date" name="date_of_birth" class="form-control" value="<?php echo $e['date_of_birth']; ?>"></div></div>
                </div>
                <div class="form-row">
                    <div class="form-col"><div class="form-group"><label class="form-label">Marital Status</label><select name="marital_status" class="form-control"><option value="">Select</option><?php foreach(['Single','Married','Divorced','Widowed'] as $ms): ?><option <?php echo $e['marital_status']===$ms?'selected':''; ?>><?php echo $ms; ?></option><?php endforeach; ?></select></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Blood Group</label><select name="blood_group" class="form-control"><?php $bgs = ['','A+','A-','B+','B-','AB+','AB-','O+','O-']; foreach($bgs as $bg): ?><option value="<?php echo $bg; ?>" <?php echo $e['blood_group']===$bg?'selected':''; ?>><?php echo $bg ?: 'Select'; ?></option><?php endforeach; ?></select></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Profile Image</label><input type="file" name="profile_image" class="form-control" accept="image/*"></div></div>
                </div>
            </div>
            <div class="form-section"><div class="form-section-title">Address</div>
                <div class="form-group"><textarea name="address" class="form-control" rows="2"><?php echo sanitize_output($e['address']); ?></textarea></div>
                <div class="form-row">
                    <div class="form-col"><div class="form-group"><label class="form-label">City</label><input type="text" name="city" class="form-control" value="<?php echo sanitize_output($e['city']); ?>"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">State</label><input type="text" name="state" class="form-control" value="<?php echo sanitize_output($e['state']); ?>"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Country</label><input type="text" name="country" class="form-control" value="<?php echo sanitize_output($e['country']); ?>"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">ZIP</label><input type="text" name="zip_code" class="form-control" value="<?php echo sanitize_output($e['zip_code']); ?>"></div></div>
                </div>
            </div>
            <div class="form-section"><div class="form-section-title">Employment</div>
                <div class="form-row">
                    <div class="form-col"><div class="form-group"><label class="form-label">Department</label><select name="department_id" class="form-control"><option value="">Select</option><?php foreach($departments as $d): ?><option value="<?php echo $d['id']; ?>" <?php echo $e['department_id']==$d['id']?'selected':''; ?>><?php echo sanitize_output($d['name']); ?></option><?php endforeach; ?></select></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Designation</label><select name="designation_id" class="form-control"><option value="">Select</option><?php foreach($designations as $d): ?><option value="<?php echo $d['id']; ?>" <?php echo $e['designation_id']==$d['id']?'selected':''; ?>><?php echo sanitize_output($d['name']); ?></option><?php endforeach; ?></select></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Manager</label><select name="reporting_manager_id" class="form-control"><option value="">Select</option><?php foreach($managers as $m): ?><option value="<?php echo $m['id']; ?>" <?php echo $e['reporting_manager_id']==$m['id']?'selected':''; ?>><?php echo sanitize_output($m['first_name'].' '.$m['last_name']); ?></option><?php endforeach; ?></select></div></div>
                </div>
                <div class="form-row">
                    <div class="form-col"><div class="form-group"><label class="form-label">Joining Date</label><input type="date" name="date_of_joining" class="form-control" value="<?php echo $e['date_of_joining']; ?>"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Type</label><select name="employment_type" class="form-control"><?php foreach(['full_time'=>'Full Time','part_time'=>'Part Time','contract'=>'Contract','intern'=>'Intern'] as $k=>$v): ?><option value="<?php echo $k; ?>" <?php echo $e['employment_type']===$k?'selected':''; ?>><?php echo $v; ?></option><?php endforeach; ?></select></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Status</label><select name="employment_status" class="form-control"><?php foreach(['active','on_notice','terminated','absconding','retired'] as $st): ?><option value="<?php echo $st; ?>" <?php echo $e['employment_status']===$st?'selected':''; ?>><?php echo ucfirst($st); ?></option><?php endforeach; ?></select></div></div>
                </div>
            </div>
            <div class="form-section"><div class="form-section-title">Bank & Identity</div>
                <div class="form-row">
                    <div class="form-col"><div class="form-group"><label class="form-label">PAN</label><input type="text" name="pan_number" class="form-control" value="<?php echo sanitize_output($e['pan_number']); ?>"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Aadhar</label><input type="text" name="aadhar_number" class="form-control" value="<?php echo sanitize_output($e['aadhar_number']); ?>"></div></div>
                </div>
                <div class="form-row">
                    <div class="form-col"><div class="form-group"><label class="form-label">Bank</label><input type="text" name="bank_name" class="form-control" value="<?php echo sanitize_output($e['bank_name']); ?>"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Account No.</label><input type="text" name="bank_account_number" class="form-control" value="<?php echo sanitize_output($e['bank_account_number']); ?>"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">IFSC</label><input type="text" name="ifsc_code" class="form-control" value="<?php echo sanitize_output($e['ifsc_code']); ?>"></div></div>
                </div>
            </div>
            <div class="form-section"><div class="form-section-title">Emergency Contact</div>
                <div class="form-row">
                    <div class="form-col"><div class="form-group"><label class="form-label">Name</label><input type="text" name="emergency_contact_name" class="form-control" value="<?php echo sanitize_output($e['emergency_contact_name']); ?>"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Phone</label><input type="text" name="emergency_contact_phone" class="form-control" value="<?php echo sanitize_output($e['emergency_contact_phone']); ?>"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Relation</label><input type="text" name="emergency_contact_relation" class="form-control" value="<?php echo sanitize_output($e['emergency_contact_relation']); ?>"></div></div>
                </div>
            </div>
            <div class="btn-group"><button type="submit" class="btn btn-primary">Update Employee</button><a href="<?php echo APP_URL; ?>/modules/employees/list.php" class="btn btn-secondary">Cancel</a></div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
