<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['employee']);
$page_title = 'My Documents';
$company_id = get_company_id();
$emp_id = get_employee_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_document'])) {
    if (verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $doc_type = sanitize_input($_POST['document_type'] ?? '');
        $doc_name = sanitize_input($_POST['document_name'] ?? '');
        if (!empty($_FILES['document_file']['name'])) {
            $upload = handle_file_upload($_FILES['document_file'], UPLOAD_PATH . 'documents/', ['pdf','jpg','jpeg','png','doc','docx'], MAX_FILE_SIZE);
            if ($upload['success']) {
                $file_size = $_FILES['document_file']['size'];
                $user_id = get_user_id();
                $stmt = mysqli_prepare($conn, "INSERT INTO employee_documents (company_id, employee_id, document_type, document_name, file_path, file_size, uploaded_by, verification_status, created_at) VALUES (?,?,?,?,?,?,?,'pending',NOW())");
                mysqli_stmt_bind_param($stmt, "iisssii", $company_id, $emp_id, $doc_type, $doc_name, $upload['filename'], $file_size, $user_id);
                mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
                flash('success', 'Document uploaded.');
            } else { flash('error', $upload['error']); }
        }
    }
    redirect(APP_URL . '/modules/employee/documents.php');
}

$documents = db_query($conn, "SELECT * FROM employee_documents WHERE employee_id=? AND company_id=? ORDER BY created_at DESC", [$emp_id, $company_id], 'ii');
include __DIR__ . '/../../includes/header.php';
?>
<div class="card mb-3">
    <div class="card-header"><h3>Upload Document</h3></div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data"><?php echo csrf_field(); ?><input type="hidden" name="upload_document" value="1">
            <div class="form-row">
                <div class="form-col"><select name="document_type" class="form-control" required><option value="">Type</option><option value="resume">Resume</option><option value="id_proof">ID Proof</option><option value="address_proof">Address Proof</option><option value="education">Education</option><option value="experience">Experience</option><option value="other">Other</option></select></div>
                <div class="form-col"><input type="text" name="document_name" class="form-control" placeholder="Document name" required></div>
                <div class="form-col"><input type="file" name="document_file" class="form-control" required></div>
                <div class="form-col"><button type="submit" class="btn btn-primary">Upload</button></div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3>My Documents</h3></div>
    <div class="card-body">
        <table class="data-table"><thead><tr><th>Type</th><th>Name</th><th>Status</th><th>Date</th><th>Remarks</th></tr></thead><tbody>
        <?php foreach ($documents as $doc): ?>
        <tr>
            <td><span class="badge badge-info"><?php echo ucfirst(str_replace('_',' ',$doc['document_type'])); ?></span></td>
            <td><?php echo sanitize_output($doc['document_name']); ?></td>
            <td><span class="badge badge-<?php echo $doc['verification_status']==='verified'?'success':($doc['verification_status']==='rejected'?'danger':'warning'); ?>"><?php echo ucfirst($doc['verification_status']); ?></span></td>
            <td><?php echo format_date($doc['created_at']); ?></td>
            <td><?php echo sanitize_output($doc['remarks'] ?? '-'); ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($documents)): ?><tr><td colspan="5" class="text-center text-muted">No documents</td></tr><?php endif; ?>
        </tbody></table>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
