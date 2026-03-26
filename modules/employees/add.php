<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager']);
$page_title = 'Add Employee';
$company_id = get_company_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/employees/add.php'); }

    $first_name = sanitize_input($_POST['first_name'] ?? '');
    $last_name = sanitize_input($_POST['last_name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $gender = $_POST['gender'] ?? null; if (empty($gender)) $gender = null;
    $dob = $_POST['date_of_birth'] ?? null; if (empty($dob)) $dob = null;
    $marital = sanitize_input($_POST['marital_status'] ?? '');
    $blood = sanitize_input($_POST['blood_group'] ?? '');
    $nationality = sanitize_input($_POST['nationality'] ?? 'Indian');
    $address = sanitize_input($_POST['address'] ?? '');
    $city = sanitize_input($_POST['city'] ?? '');
    $state = sanitize_input($_POST['state'] ?? '');
    $country = sanitize_input($_POST['country'] ?? 'India');
    $zip = sanitize_input($_POST['zip_code'] ?? '');
    $emp_code = sanitize_input($_POST['employee_code'] ?? '') ?: generate_employee_code($conn, $company_id);
    $dept_id = intval($_POST['department_id'] ?? 0) ?: null;
    $desig_id = intval($_POST['designation_id'] ?? 0) ?: null;
    $manager_id = intval($_POST['reporting_manager_id'] ?? 0) ?: null;
    $doj = $_POST['date_of_joining'] ?? date('Y-m-d');
    $emp_type = $_POST['employment_type'] ?? 'full_time';
    $probation = $_POST['probation_end_date'] ?? null; if (empty($probation)) $probation = null;
    $pan = sanitize_input($_POST['pan_number'] ?? '');
    $aadhar = sanitize_input($_POST['aadhar_number'] ?? '');
    $bank = sanitize_input($_POST['bank_name'] ?? '');
    $account = sanitize_input($_POST['bank_account_number'] ?? '');
    $ifsc = sanitize_input($_POST['ifsc_code'] ?? '');
    $ec_name = sanitize_input($_POST['emergency_contact_name'] ?? '');
    $ec_phone = sanitize_input($_POST['emergency_contact_phone'] ?? '');
    $ec_rel = sanitize_input($_POST['emergency_contact_relation'] ?? '');

    if (empty($first_name) || empty($last_name) || empty($email) || empty($doj)) {
        flash('error', 'Please fill all required fields.'); redirect(APP_URL . '/modules/employees/add.php');
    }

    // Check email unique
    $existing = db_query_one($conn, "SELECT id FROM employees WHERE company_id=? AND email=?", [$company_id, $email], 'is');
    if ($existing) { flash('error', 'An employee with this email already exists.'); redirect(APP_URL . '/modules/employees/add.php'); }

    // Handle profile image
    $profile_img = '';
    if (!empty($_FILES['profile_image']['name'])) {
        $upload = handle_file_upload($_FILES['profile_image'], UPLOAD_PATH . 'profiles/', ['jpg','jpeg','png'], MAX_FILE_SIZE);
        if ($upload['success']) $profile_img = $upload['filename'];
    }

    $emp_status = 'active';
    $stmt = mysqli_prepare($conn, "INSERT INTO employees (company_id, employee_code, first_name, last_name, email, phone, gender, date_of_birth, marital_status, blood_group, nationality, address, city, state, country, zip_code, department_id, designation_id, reporting_manager_id, date_of_joining, employment_type, employment_status, probation_end_date, pan_number, aadhar_number, bank_name, bank_account_number, ifsc_code, emergency_contact_name, emergency_contact_phone, emergency_contact_relation, profile_image, is_active, created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,1,NOW())");
    mysqli_stmt_bind_param($stmt, "isssssssssssssssiiisssssssssssss", $company_id, $emp_code, $first_name, $last_name, $email, $phone, $gender, $dob, $marital, $blood, $nationality, $address, $city, $state, $country, $zip, $dept_id, $desig_id, $manager_id, $doj, $emp_type, $emp_status, $probation, $pan, $aadhar, $bank, $account, $ifsc, $ec_name, $ec_phone, $ec_rel, $profile_img);
    if (!mysqli_stmt_execute($stmt)) {
        $err = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        if (strpos($err, 'uk_company_email') !== false || strpos($err, 'Duplicate') !== false) {
            flash('error', 'An employee with this email or employee code already exists.');
        } else {
            flash('error', 'Failed to create employee: ' . $err);
        }
        redirect(APP_URL . '/modules/employees/add.php');
    }
    $emp_id = mysqli_stmt_insert_id($stmt);
    mysqli_stmt_close($stmt);

    // Create user account if requested
    if (!empty($_POST['create_login'])) {
        $role = sanitize_input($_POST['user_role'] ?? 'employee');
        $pass = hash_password('Company@123');
        // Check if user with this email already exists
        $existing_user = db_query_one($conn, "SELECT id FROM users WHERE email=?", [$email], 's');
        if ($existing_user) {
            // Link existing user to this employee
            $user_id = $existing_user['id'];
            $stmt = mysqli_prepare($conn, "UPDATE users SET employee_id=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "ii", $emp_id, $user_id);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO users (company_id, employee_id, first_name, last_name, email, password, phone, role, is_active, created_at) VALUES (?,?,?,?,?,?,?,?,1,NOW())");
            mysqli_stmt_bind_param($stmt, "iissssss", $company_id, $emp_id, $first_name, $last_name, $email, $pass, $phone, $role);
            if (mysqli_stmt_execute($stmt)) {
                $user_id = mysqli_stmt_insert_id($stmt);
            } else {
                $user_id = 0;
            }
            mysqli_stmt_close($stmt);
        }
        if ($user_id) {
            $stmt = mysqli_prepare($conn, "UPDATE employees SET user_id=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "ii", $user_id, $emp_id);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        }
    }

    audit_log($conn, 'create', 'employees', "Created employee: $first_name $last_name ($emp_code)");
    notify_role($conn, ['company_admin', 'hr_manager'], 'New Employee', "New employee $first_name $last_name ($emp_code) has been added.", 'info', 'employees', $emp_id);
    flash('success', "Employee $first_name $last_name created successfully.");
    redirect(APP_URL . '/modules/employees/list.php');
}

$next_code = generate_employee_code($conn, $company_id);
$departments = db_query($conn, "SELECT id, name FROM departments WHERE company_id=? AND is_active=1 ORDER BY name", [$company_id], 'i');
$designations = db_query($conn, "SELECT id, name FROM designations WHERE company_id=? AND is_active=1 ORDER BY name", [$company_id], 'i');
$managers = db_query($conn, "SELECT id, first_name, last_name, employee_code FROM employees WHERE company_id=? AND is_active=1 ORDER BY first_name", [$company_id], 'i');

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>Add New Employee</h3></div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            <div class="form-section"><div class="form-section-title">Personal Information</div>
                <div class="form-row">
                    <div class="form-col"><div class="form-group"><label class="form-label">First Name <span class="required">*</span></label><input type="text" name="first_name" class="form-control" required></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Last Name <span class="required">*</span></label><input type="text" name="last_name" class="form-control" required></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Email <span class="required">*</span></label><input type="email" name="email" class="form-control" required></div></div>
                </div>
                <div class="form-row">
                    <div class="form-col"><div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Gender</label><select name="gender" class="form-control"><option value="">Select</option><option value="male">Male</option><option value="female">Female</option><option value="other">Other</option></select></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Date of Birth</label><input type="date" name="date_of_birth" class="form-control"></div></div>
                </div>
                <div class="form-row">
                    <div class="form-col"><div class="form-group"><label class="form-label">Marital Status</label><select name="marital_status" class="form-control"><option value="">Select</option><option>Single</option><option>Married</option><option>Divorced</option><option>Widowed</option></select></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Blood Group</label><select name="blood_group" class="form-control"><option value="">Select</option><option value="A+">A+</option><option value="A-">A-</option><option value="B+">B+</option><option value="B-">B-</option><option value="AB+">AB+</option><option value="AB-">AB-</option><option value="O+">O+</option><option value="O-">O-</option></select></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Profile Image</label><input type="file" name="profile_image" class="form-control" accept="image/*"></div></div>
                </div>
            </div>

            <div class="form-section"><div class="form-section-title">Address</div>
                <div class="form-group"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2"></textarea></div>
                <div class="form-row">
                    <div class="form-col"><div class="form-group"><label class="form-label">City</label><input type="text" name="city" class="form-control"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">State</label><input type="text" name="state" class="form-control"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Country</label><input type="text" name="country" class="form-control" value="India"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">ZIP</label><input type="text" name="zip_code" class="form-control"></div></div>
                </div>
            </div>

            <div class="form-section"><div class="form-section-title">Employment Details</div>
                <div class="form-row">
                    <div class="form-col"><div class="form-group"><label class="form-label">Employee Code</label><input type="text" name="employee_code" class="form-control" value="<?php echo $next_code; ?>"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Department <span class="required">*</span></label><select name="department_id" class="form-control" required><option value="">Select</option><?php foreach($departments as $d): ?><option value="<?php echo $d['id']; ?>"><?php echo sanitize_output($d['name']); ?></option><?php endforeach; ?></select></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Designation</label><select name="designation_id" class="form-control"><option value="">Select</option><?php foreach($designations as $d): ?><option value="<?php echo $d['id']; ?>"><?php echo sanitize_output($d['name']); ?></option><?php endforeach; ?></select></div></div>
                </div>
                <div class="form-row">
                    <div class="form-col"><div class="form-group"><label class="form-label">Reporting Manager</label><select name="reporting_manager_id" class="form-control"><option value="">Select</option><?php foreach($managers as $m): ?><option value="<?php echo $m['id']; ?>"><?php echo sanitize_output($m['first_name'].' '.$m['last_name'].' ('.$m['employee_code'].')'); ?></option><?php endforeach; ?></select></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Date of Joining <span class="required">*</span></label><input type="date" name="date_of_joining" class="form-control" required value="<?php echo date('Y-m-d'); ?>"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Employment Type</label><select name="employment_type" class="form-control"><option value="full_time">Full Time</option><option value="part_time">Part Time</option><option value="contract">Contract</option><option value="intern">Intern</option></select></div></div>
                </div>
                <div class="form-group"><label class="form-label">Probation End Date</label><input type="date" name="probation_end_date" class="form-control"></div>
            </div>

            <div class="form-section"><div class="form-section-title">Identity & Bank Details</div>
                <div class="form-row">
                    <div class="form-col"><div class="form-group"><label class="form-label">PAN Number</label><input type="text" name="pan_number" class="form-control"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Aadhar Number</label><input type="text" name="aadhar_number" class="form-control"></div></div>
                </div>
                <div class="form-row">
                    <div class="form-col"><div class="form-group"><label class="form-label">Bank Name</label><input type="text" name="bank_name" class="form-control"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Account Number</label><input type="text" name="bank_account_number" class="form-control"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">IFSC Code</label><input type="text" name="ifsc_code" class="form-control"></div></div>
                </div>
            </div>

            <div class="form-section"><div class="form-section-title">Emergency Contact</div>
                <div class="form-row">
                    <div class="form-col"><div class="form-group"><label class="form-label">Contact Name</label><input type="text" name="emergency_contact_name" class="form-control"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Contact Phone</label><input type="text" name="emergency_contact_phone" class="form-control"></div></div>
                    <div class="form-col"><div class="form-group"><label class="form-label">Relation</label><input type="text" name="emergency_contact_relation" class="form-control"></div></div>
                </div>
            </div>

            <div class="form-section"><div class="form-section-title">Login Account</div>
                <div class="form-check mb-2"><input type="checkbox" name="create_login" value="1" id="createLogin" checked> <label for="createLogin">Create login account for this employee</label></div>
                <div class="form-group"><label class="form-label">Role</label><select name="user_role" class="form-control"><option value="employee">Employee</option><option value="hr_manager">HR Manager</option><option value="department_manager">Department Manager</option><option value="finance_admin">Finance Admin</option></select></div>
                <p class="form-text">Default password: Company@123</p>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Create Employee</button>
                <a href="<?php echo APP_URL; ?>/modules/employees/list.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
