<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role('company_admin');
$page_title = 'Company Settings';
$company_id = get_company_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/company/settings.php'); }
    $tab = $_POST['tab'] ?? 'general';

    if ($tab === 'general') {
        $name = sanitize_input($_POST['name'] ?? '');
        $email = sanitize_input($_POST['email'] ?? '');
        $phone = sanitize_input($_POST['phone'] ?? '');
        $address = sanitize_input($_POST['address'] ?? '');
        $stmt = mysqli_prepare($conn, "UPDATE companies SET name=?, email=?, phone=?, address=?, updated_at=NOW() WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssssi", $name, $email, $phone, $address, $company_id);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
    } else {
        $setting_keys = [
            'working_hours' => ['work_start_time','work_end_time','weekly_off_days'],
            'leave' => ['default_casual_leaves','default_sick_leaves','default_earned_leaves','leave_approval_required','max_consecutive_leaves'],
            'payroll' => ['pf_enabled','pf_percentage','esi_enabled','esi_percentage','professional_tax_enabled','tds_enabled','overtime_rate_multiplier'],
            'attendance' => ['attendance_mode','late_mark_after_minutes','half_day_after_hours','auto_absent_marking'],
        ];
        if (isset($setting_keys[$tab])) {
            foreach ($setting_keys[$tab] as $key) {
                $val = sanitize_input($_POST[$key] ?? '');
                set_company_setting($conn, $company_id, $key, $val);
            }
        }
    }
    audit_log($conn, 'update', 'settings', "Updated $tab settings");
    flash('success', 'Settings updated successfully.');
    redirect(APP_URL . '/modules/company/settings.php?tab=' . $tab);
}

// Load company data
$company = db_query_one($conn, "SELECT * FROM companies WHERE id=?", [$company_id], 'i');
$active_tab = $_GET['tab'] ?? 'general';

// Load settings with defaults
$s = [];
$defaults = ['work_start_time'=>'09:00','work_end_time'=>'18:00','weekly_off_days'=>'Saturday,Sunday','default_casual_leaves'=>'12','default_sick_leaves'=>'12','default_earned_leaves'=>'15','leave_approval_required'=>'yes','max_consecutive_leaves'=>'5','pf_enabled'=>'yes','pf_percentage'=>'12','esi_enabled'=>'yes','esi_percentage'=>'0.75','professional_tax_enabled'=>'yes','tds_enabled'=>'yes','overtime_rate_multiplier'=>'1.5','attendance_mode'=>'manual','late_mark_after_minutes'=>'15','half_day_after_hours'=>'4','auto_absent_marking'=>'no'];
foreach ($defaults as $k => $d) { $s[$k] = get_company_setting($conn, $company_id, $k, $d); }

include __DIR__ . '/../../includes/header.php';
?>
<div class="card">
    <div class="card-header"><h3>Company Settings</h3></div>
    <div class="card-body">
        <div class="tab-nav">
            <div class="tab-item <?php echo $active_tab==='general'?'active':''; ?>" onclick="location.href='?tab=general'">General</div>
            <div class="tab-item <?php echo $active_tab==='working_hours'?'active':''; ?>" onclick="location.href='?tab=working_hours'">Working Hours</div>
            <div class="tab-item <?php echo $active_tab==='leave'?'active':''; ?>" onclick="location.href='?tab=leave'">Leave Policy</div>
            <div class="tab-item <?php echo $active_tab==='payroll'?'active':''; ?>" onclick="location.href='?tab=payroll'">Payroll</div>
            <div class="tab-item <?php echo $active_tab==='attendance'?'active':''; ?>" onclick="location.href='?tab=attendance'">Attendance</div>
        </div>

        <?php if ($active_tab === 'general'): ?>
        <form method="POST"><?php echo csrf_field(); ?><input type="hidden" name="tab" value="general">
            <div class="form-row"><div class="form-col"><div class="form-group"><label class="form-label">Company Name</label><input type="text" name="name" class="form-control" value="<?php echo sanitize_output($company['name']); ?>"></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?php echo sanitize_output($company['email']); ?>"></div></div></div>
            <div class="form-row"><div class="form-col"><div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?php echo sanitize_output($company['phone']); ?>"></div></div></div>
            <div class="form-group"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="3"><?php echo sanitize_output($company['address']); ?></textarea></div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>

        <?php elseif ($active_tab === 'working_hours'): ?>
        <form method="POST"><?php echo csrf_field(); ?><input type="hidden" name="tab" value="working_hours">
            <div class="form-row"><div class="form-col"><div class="form-group"><label class="form-label">Work Start Time</label><input type="time" name="work_start_time" class="form-control" value="<?php echo $s['work_start_time']; ?>"></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Work End Time</label><input type="time" name="work_end_time" class="form-control" value="<?php echo $s['work_end_time']; ?>"></div></div></div>
            <div class="form-group"><label class="form-label">Weekly Off Days (comma-separated)</label><input type="text" name="weekly_off_days" class="form-control" value="<?php echo sanitize_output($s['weekly_off_days']); ?>"></div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>

        <?php elseif ($active_tab === 'leave'): ?>
        <form method="POST"><?php echo csrf_field(); ?><input type="hidden" name="tab" value="leave">
            <div class="form-row"><div class="form-col"><div class="form-group"><label class="form-label">Default Casual Leaves</label><input type="number" name="default_casual_leaves" class="form-control" value="<?php echo $s['default_casual_leaves']; ?>"></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Default Sick Leaves</label><input type="number" name="default_sick_leaves" class="form-control" value="<?php echo $s['default_sick_leaves']; ?>"></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Default Earned Leaves</label><input type="number" name="default_earned_leaves" class="form-control" value="<?php echo $s['default_earned_leaves']; ?>"></div></div></div>
            <div class="form-row"><div class="form-col"><div class="form-group"><label class="form-label">Leave Approval Required</label><select name="leave_approval_required" class="form-control"><option value="yes" <?php echo $s['leave_approval_required']==='yes'?'selected':''; ?>>Yes</option><option value="no" <?php echo $s['leave_approval_required']==='no'?'selected':''; ?>>No</option></select></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Max Consecutive Leaves</label><input type="number" name="max_consecutive_leaves" class="form-control" value="<?php echo $s['max_consecutive_leaves']; ?>"></div></div></div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>

        <?php elseif ($active_tab === 'payroll'): ?>
        <form method="POST"><?php echo csrf_field(); ?><input type="hidden" name="tab" value="payroll">
            <div class="form-row"><div class="form-col"><div class="form-group"><label class="form-label">PF Enabled</label><select name="pf_enabled" class="form-control"><option value="yes" <?php echo $s['pf_enabled']==='yes'?'selected':''; ?>>Yes</option><option value="no" <?php echo $s['pf_enabled']==='no'?'selected':''; ?>>No</option></select></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">PF % (of Basic)</label><input type="number" step="0.01" name="pf_percentage" class="form-control" value="<?php echo $s['pf_percentage']; ?>"></div></div></div>
            <div class="form-row"><div class="form-col"><div class="form-group"><label class="form-label">ESI Enabled</label><select name="esi_enabled" class="form-control"><option value="yes" <?php echo $s['esi_enabled']==='yes'?'selected':''; ?>>Yes</option><option value="no" <?php echo $s['esi_enabled']==='no'?'selected':''; ?>>No</option></select></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">ESI % (of Gross)</label><input type="number" step="0.01" name="esi_percentage" class="form-control" value="<?php echo $s['esi_percentage']; ?>"></div></div></div>
            <div class="form-row"><div class="form-col"><div class="form-group"><label class="form-label">Professional Tax</label><select name="professional_tax_enabled" class="form-control"><option value="yes" <?php echo $s['professional_tax_enabled']==='yes'?'selected':''; ?>>Yes</option><option value="no" <?php echo $s['professional_tax_enabled']==='no'?'selected':''; ?>>No</option></select></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">TDS Enabled</label><select name="tds_enabled" class="form-control"><option value="yes" <?php echo $s['tds_enabled']==='yes'?'selected':''; ?>>Yes</option><option value="no" <?php echo $s['tds_enabled']==='no'?'selected':''; ?>>No</option></select></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Overtime Rate Multiplier</label><input type="number" step="0.1" name="overtime_rate_multiplier" class="form-control" value="<?php echo $s['overtime_rate_multiplier']; ?>"></div></div></div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>

        <?php elseif ($active_tab === 'attendance'): ?>
        <form method="POST"><?php echo csrf_field(); ?><input type="hidden" name="tab" value="attendance">
            <div class="form-row"><div class="form-col"><div class="form-group"><label class="form-label">Attendance Mode</label><select name="attendance_mode" class="form-control"><option value="manual" <?php echo $s['attendance_mode']==='manual'?'selected':''; ?>>Manual</option><option value="biometric" <?php echo $s['attendance_mode']==='biometric'?'selected':''; ?>>Biometric</option><option value="both" <?php echo $s['attendance_mode']==='both'?'selected':''; ?>>Both</option></select></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Late Mark After (minutes)</label><input type="number" name="late_mark_after_minutes" class="form-control" value="<?php echo $s['late_mark_after_minutes']; ?>"></div></div></div>
            <div class="form-row"><div class="form-col"><div class="form-group"><label class="form-label">Half Day After (hours)</label><input type="number" name="half_day_after_hours" class="form-control" value="<?php echo $s['half_day_after_hours']; ?>"></div></div>
            <div class="form-col"><div class="form-group"><label class="form-label">Auto Absent Marking</label><select name="auto_absent_marking" class="form-control"><option value="yes" <?php echo $s['auto_absent_marking']==='yes'?'selected':''; ?>>Yes</option><option value="no" <?php echo $s['auto_absent_marking']==='no'?'selected':''; ?>>No</option></select></div></div></div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
        <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
