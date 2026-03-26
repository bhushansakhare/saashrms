<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['company_admin','hr_manager','department_manager']);
$company_id = get_company_id();

$id = intval($_GET['id'] ?? 0);
$e = db_query_one($conn, "SELECT e.*, d.name as dept_name, des.name as desig_name, CONCAT(m.first_name,' ',m.last_name) as manager_name FROM employees e LEFT JOIN departments d ON e.department_id=d.id LEFT JOIN designations des ON e.designation_id=des.id LEFT JOIN employees m ON e.reporting_manager_id=m.id WHERE e.id=? AND e.company_id=?", [$id, $company_id], 'ii');
if (!$e) { flash('error', 'Employee not found.'); redirect(APP_URL . '/modules/employees/list.php'); }
$page_title = $e['first_name'] . ' ' . $e['last_name'];

// Handle document upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_document'])) {
    if (verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $doc_type = sanitize_input($_POST['document_type'] ?? '');
        $doc_name = sanitize_input($_POST['document_name'] ?? '');
        if (!empty($_FILES['document_file']['name'])) {
            $upload = handle_file_upload($_FILES['document_file'], UPLOAD_PATH . 'documents/', ['pdf','jpg','jpeg','png','doc','docx'], MAX_FILE_SIZE);
            if ($upload['success']) {
                $file_size = $_FILES['document_file']['size'];
                $uploaded_by = get_user_id();
                $stmt = mysqli_prepare($conn, "INSERT INTO employee_documents (company_id, employee_id, document_type, document_name, file_path, file_size, uploaded_by, verification_status, created_at) VALUES (?,?,?,?,?,?,?,'pending',NOW())");
                mysqli_stmt_bind_param($stmt, "iisssii", $company_id, $id, $doc_type, $doc_name, $upload['filename'], $file_size, $uploaded_by);
                mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
                audit_log($conn, 'create', 'documents', "Uploaded document for employee ID: $id");
                flash('success', 'Document uploaded.');
            } else { flash('error', $upload['error']); }
        }
    }
    redirect(APP_URL . '/modules/employees/view.php?id=' . $id . '&tab=documents');
}

// Handle document verify
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify_document'])) {
    if (verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $doc_id = intval($_POST['doc_id'] ?? 0);
        $status = sanitize_input($_POST['verification_status'] ?? 'verified');
        $remarks = sanitize_input($_POST['remarks'] ?? '');
        $verified_by = get_user_id();
        $stmt = mysqli_prepare($conn, "UPDATE employee_documents SET verification_status=?, verified_by=?, remarks=?, updated_at=NOW() WHERE id=? AND company_id=?");
        mysqli_stmt_bind_param($stmt, "sisii", $status, $verified_by, $remarks, $doc_id, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        flash('success', 'Document status updated.');
    }
    redirect(APP_URL . '/modules/employees/view.php?id=' . $id . '&tab=documents');
}

$tab = $_GET['tab'] ?? 'overview';
$documents = db_query($conn, "SELECT * FROM employee_documents WHERE employee_id=? AND company_id=? ORDER BY created_at DESC", [$id, $company_id], 'ii');
$attendance = db_query($conn, "SELECT * FROM attendance WHERE employee_id=? AND company_id=? ORDER BY attendance_date DESC LIMIT 30", [$id, $company_id], 'ii');
$leaves = db_query($conn, "SELECT lr.*, lt.name as leave_type FROM leave_requests lr JOIN leave_types lt ON lr.leave_type_id=lt.id WHERE lr.employee_id=? AND lr.company_id=? ORDER BY lr.applied_on DESC LIMIT 10", [$id, $company_id], 'ii');
$salary = db_query_one($conn, "SELECT * FROM employee_salary WHERE employee_id=? AND company_id=? AND is_current=1", [$id, $company_id], 'ii');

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
            <div style="margin-left:auto"><a href="<?php echo APP_URL; ?>/modules/employees/edit.php?id=<?php echo $id; ?>" class="btn btn-primary btn-sm">Edit</a></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="tab-nav">
        <a class="tab-item <?php echo $tab==='overview'?'active':''; ?>" href="?id=<?php echo $id; ?>&tab=overview">Overview</a>
        <a class="tab-item <?php echo $tab==='documents'?'active':''; ?>" href="?id=<?php echo $id; ?>&tab=documents">Documents</a>
        <a class="tab-item <?php echo $tab==='attendance'?'active':''; ?>" href="?id=<?php echo $id; ?>&tab=attendance">Attendance</a>
        <a class="tab-item <?php echo $tab==='leave'?'active':''; ?>" href="?id=<?php echo $id; ?>&tab=leave">Leave</a>
        <a class="tab-item <?php echo $tab==='salary'?'active':''; ?>" href="?id=<?php echo $id; ?>&tab=salary">Salary</a>
    </div>
    <div class="card-body">
    <?php if ($tab === 'overview'): ?>
        <div class="grid-2">
            <div>
                <h4 class="mb-2">Personal Information</h4>
                <table class="data-table"><tbody>
                <tr><td><strong>Email</strong></td><td><?php echo sanitize_output($e['email']); ?></td></tr>
                <tr><td><strong>Phone</strong></td><td><?php echo sanitize_output($e['phone'] ?? '-'); ?></td></tr>
                <tr><td><strong>Gender</strong></td><td><?php echo ucfirst($e['gender'] ?? '-'); ?></td></tr>
                <tr><td><strong>DOB</strong></td><td><?php echo format_date($e['date_of_birth']); ?></td></tr>
                <tr><td><strong>Marital Status</strong></td><td><?php echo sanitize_output($e['marital_status'] ?? '-'); ?></td></tr>
                <tr><td><strong>Blood Group</strong></td><td><?php echo sanitize_output($e['blood_group'] ?? '-'); ?></td></tr>
                <tr><td><strong>Address</strong></td><td><?php echo sanitize_output(($e['address'] ?? '').', '.($e['city'] ?? '').', '.($e['state'] ?? '')); ?></td></tr>
                </tbody></table>
            </div>
            <div>
                <h4 class="mb-2">Employment Details</h4>
                <table class="data-table"><tbody>
                <tr><td><strong>Department</strong></td><td><?php echo sanitize_output($e['dept_name'] ?? '-'); ?></td></tr>
                <tr><td><strong>Designation</strong></td><td><?php echo sanitize_output($e['desig_name'] ?? '-'); ?></td></tr>
                <tr><td><strong>Manager</strong></td><td><?php echo sanitize_output($e['manager_name'] ?? '-'); ?></td></tr>
                <tr><td><strong>Joining Date</strong></td><td><?php echo format_date($e['date_of_joining']); ?></td></tr>
                <tr><td><strong>Type</strong></td><td><?php echo ucwords(str_replace('_',' ',$e['employment_type'])); ?></td></tr>
                <tr><td><strong>Bank</strong></td><td><?php echo sanitize_output(($e['bank_name'] ?? '-').' / '.($e['bank_account_number'] ?? '')); ?></td></tr>
                <tr><td><strong>Emergency</strong></td><td><?php echo sanitize_output(($e['emergency_contact_name'] ?? '-').' ('.$e['emergency_contact_phone'].')'); ?></td></tr>
                </tbody></table>
            </div>
        </div>

    <?php elseif ($tab === 'documents'): ?>
        <h4 class="mb-2">Upload Document</h4>
        <form method="POST" enctype="multipart/form-data" class="mb-3">
            <?php echo csrf_field(); ?><input type="hidden" name="upload_document" value="1">
            <div class="form-row">
                <div class="form-col"><select name="document_type" class="form-control" required><option value="">Type</option><option value="resume">Resume</option><option value="id_proof">ID Proof</option><option value="address_proof">Address Proof</option><option value="education">Education</option><option value="experience">Experience</option><option value="pan_card">PAN Card</option><option value="aadhar">Aadhar</option><option value="other">Other</option></select></div>
                <div class="form-col"><input type="text" name="document_name" class="form-control" placeholder="Document name" required></div>
                <div class="form-col"><input type="file" name="document_file" class="form-control" required></div>
                <div class="form-col"><button type="submit" class="btn btn-primary">Upload</button></div>
            </div>
        </form>
        <table class="data-table"><thead><tr><th>Type</th><th>Name</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($documents as $doc): ?>
        <tr><td><span class="badge badge-info"><?php echo ucfirst(str_replace('_',' ',$doc['document_type'])); ?></span></td><td><?php echo sanitize_output($doc['document_name']); ?></td>
        <td><span class="badge badge-<?php echo $doc['verification_status']==='verified'?'success':($doc['verification_status']==='rejected'?'danger':'warning'); ?>"><?php echo ucfirst($doc['verification_status']); ?></span></td>
        <td><?php echo format_date($doc['created_at']); ?></td>
        <td><form method="POST" style="display:inline"><?php echo csrf_field(); ?><input type="hidden" name="verify_document" value="1"><input type="hidden" name="doc_id" value="<?php echo $doc['id']; ?>"><select name="verification_status" class="form-control" style="width:auto;display:inline"><option value="verified">Verify</option><option value="rejected">Reject</option></select><button class="btn btn-sm btn-outline">Update</button></form></td></tr>
        <?php endforeach; ?>
        </tbody></table>

    <?php elseif ($tab === 'attendance'): ?>
        <table class="data-table"><thead><tr><th>Date</th><th>Check In</th><th>Check Out</th><th>Hours</th><th>Status</th></tr></thead><tbody>
        <?php foreach ($attendance as $a): ?>
        <tr><td><?php echo format_date($a['attendance_date']); ?></td><td><?php echo $a['check_in'] ?? '-'; ?></td><td><?php echo $a['check_out'] ?? '-'; ?></td><td><?php echo $a['working_hours']; ?></td><td><span class="badge badge-<?php echo $a['status']==='present'?'success':($a['status']==='absent'?'danger':'warning'); ?>"><?php echo ucfirst($a['status']); ?></span></td></tr>
        <?php endforeach; ?>
        </tbody></table>

    <?php elseif ($tab === 'leave'): ?>
        <table class="data-table"><thead><tr><th>Type</th><th>From</th><th>To</th><th>Days</th><th>Status</th></tr></thead><tbody>
        <?php foreach ($leaves as $l): ?>
        <tr><td><?php echo sanitize_output($l['leave_type']); ?></td><td><?php echo format_date($l['from_date']); ?></td><td><?php echo format_date($l['to_date']); ?></td><td><?php echo $l['total_days']; ?></td><td><span class="badge badge-<?php echo $l['status']==='approved'?'success':($l['status']==='rejected'?'danger':'warning'); ?>"><?php echo ucfirst($l['status']); ?></span></td></tr>
        <?php endforeach; ?>
        </tbody></table>

    <?php elseif ($tab === 'salary'): ?>
        <?php if ($salary): ?>
        <div class="grid-2">
            <div><p><strong>Basic Salary:</strong> <?php echo format_currency($salary['basic_salary']); ?></p><p><strong>Gross Salary:</strong> <?php echo format_currency($salary['gross_salary']); ?></p></div>
            <div><p><strong>Net Salary:</strong> <?php echo format_currency($salary['net_salary']); ?></p><p><strong>CTC:</strong> <?php echo format_currency($salary['ctc']); ?></p><p><strong>Effective From:</strong> <?php echo format_date($salary['effective_from']); ?></p></div>
        </div>
        <?php else: ?><p class="text-muted">No salary structure set. <a href="<?php echo APP_URL; ?>/modules/payroll/salary_structure.php?employee_id=<?php echo $id; ?>">Set Salary</a></p><?php endif; ?>
    <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
