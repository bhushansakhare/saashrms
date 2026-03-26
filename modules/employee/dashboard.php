<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['employee']);
$page_title = 'My Dashboard';
$company_id = get_company_id();
$emp_id = get_employee_id();
$today = date('Y-m-d');

$employee = db_query_one($conn, "SELECT e.*, d.name as dept_name, des.name as desig_name FROM employees e LEFT JOIN departments d ON e.department_id=d.id LEFT JOIN designations des ON e.designation_id=des.id WHERE e.id=? AND e.company_id=?", [$emp_id, $company_id], 'ii');

// Today's attendance
$today_att = db_query_one($conn, "SELECT * FROM attendance WHERE employee_id=? AND company_id=? AND attendance_date=?", [$emp_id, $company_id, $today], 'iis');

// Handle quick check-in/check-out from dashboard
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect(APP_URL . '/modules/employee/dashboard.php'); }
    $action = $_POST['action'] ?? '';
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $now_time = date('H:i:s');

    if ($action === 'checkin' && !$today_att) {
        $shift = db_query_one($conn, "SELECT s.start_time, s.grace_minutes FROM shifts s JOIN employees e ON e.shift_id=s.id WHERE e.id=? AND e.company_id=?", [$emp_id, $company_id], 'ii');
        $status = 'present';
        if ($shift) {
            $shift_start = strtotime($shift['start_time']);
            $grace = intval($shift['grace_minutes']);
            if (strtotime($now_time) > ($shift_start + $grace * 60)) {
                $status = 'late';
            }
        }
        $stmt = mysqli_prepare($conn, "INSERT INTO attendance (company_id, employee_id, attendance_date, check_in, status, ip_address, marked_by, created_at) VALUES (?,?,?,?,?,?,?,NOW())");
        $marked_by = get_user_id();
        mysqli_stmt_bind_param($stmt, "iissssi", $company_id, $emp_id, $today, $now_time, $status, $ip, $marked_by);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        flash('success', 'Checked in at ' . date('h:i A') . '.');
    } elseif ($action === 'checkout' && $today_att && !$today_att['check_out']) {
        $working_hours = round((strtotime($now_time) - strtotime($today_att['check_in'])) / 3600, 2);
        if ($working_hours < 0) $working_hours = 0;
        $overtime = max(0, $working_hours - 8);
        $update_status = '';
        if ($working_hours < 4) $update_status = ", status='half_day'";
        $stmt = mysqli_prepare($conn, "UPDATE attendance SET check_out=?, working_hours=?, overtime_hours=?, updated_at=NOW() $update_status WHERE id=?");
        mysqli_stmt_bind_param($stmt, "sddi", $now_time, $working_hours, $overtime, $today_att['id']);
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        flash('success', 'Checked out at ' . date('h:i A') . '.');
    }
    redirect(APP_URL . '/modules/employee/dashboard.php');
}

$month = date('m'); $year = date('Y');
$att_stats = db_query_one($conn, "SELECT COUNT(*) as total, SUM(CASE WHEN status='present' THEN 1 ELSE 0 END) as present, SUM(CASE WHEN status='absent' THEN 1 ELSE 0 END) as absent, SUM(CASE WHEN status='late' THEN 1 ELSE 0 END) as late FROM attendance WHERE employee_id=? AND company_id=? AND MONTH(attendance_date)=? AND YEAR(attendance_date)=?", [$emp_id, $company_id, $month, $year], 'iiii');

$leave_bal = db_query($conn, "SELECT lb.*, lt.name as leave_type FROM leave_balances lb JOIN leave_types lt ON lb.leave_type_id=lt.id WHERE lb.employee_id=? AND lb.company_id=? AND lb.year=?", [$emp_id, $company_id, $year], 'iii');

$pending_tasks = db_query_one($conn, "SELECT COUNT(*) as c FROM tasks WHERE assigned_to=? AND company_id=? AND status IN ('pending','in_progress')", [$emp_id, $company_id], 'ii')['c'];

$recent_leaves = db_query($conn, "SELECT lr.*, lt.name as leave_type FROM leave_requests lr JOIN leave_types lt ON lr.leave_type_id=lt.id WHERE lr.employee_id=? AND lr.company_id=? ORDER BY lr.applied_on DESC LIMIT 5", [$emp_id, $company_id], 'ii');

// Re-fetch today's attendance after potential POST
$today_att = db_query_one($conn, "SELECT * FROM attendance WHERE employee_id=? AND company_id=? AND attendance_date=?", [$emp_id, $company_id, $today], 'iis');

include __DIR__ . '/../../includes/header.php';
?>

<!-- Check-In/Check-Out Widget -->
<div class="card mb-3">
    <div class="card-body">
        <div class="attendance-checkin-panel compact">
            <?php if (!$today_att): ?>
                <div class="checkin-status">
                    <div class="status-indicator status-absent"></div>
                    <div class="status-text">
                        <strong>Not Checked In</strong>
                        <span class="text-muted"><?php echo date('l, d M Y'); ?></span>
                    </div>
                </div>
                <form method="POST" style="display:inline">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="checkin">
                    <button type="submit" class="btn btn-success" onclick="return confirm('Check in now?')">&#9205; Check In</button>
                </form>
            <?php elseif (!$today_att['check_out']): ?>
                <div class="checkin-status">
                    <div class="status-indicator status-present"></div>
                    <div class="status-text">
                        <strong>Working</strong>
                        <span>Since <?php echo date('h:i A', strtotime($today_att['check_in'])); ?></span>
                    </div>
                </div>
                <div class="checkin-timer" id="workTimer" data-checkin="<?php echo $today_att['check_in']; ?>">
                    <span class="timer-value" id="timerDisplay">00:00:00</span>
                </div>
                <form method="POST" style="display:inline">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="checkout">
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Check out now?')">&#9209; Check Out</button>
                </form>
            <?php else: ?>
                <div class="checkin-status">
                    <div class="status-indicator status-done"></div>
                    <div class="status-text">
                        <strong>Day Complete</strong>
                        <span><?php echo date('h:i A', strtotime($today_att['check_in'])); ?> - <?php echo date('h:i A', strtotime($today_att['check_out'])); ?> (<?php echo $today_att['working_hours']; ?> hrs)</span>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card"><div class="stat-title">Present This Month</div><div class="stat-value"><?php echo $att_stats['present'] ?? 0; ?></div></div>
    <div class="stat-card warning"><div class="stat-title">Absent</div><div class="stat-value"><?php echo $att_stats['absent'] ?? 0; ?></div></div>
    <div class="stat-card info"><div class="stat-title">Late</div><div class="stat-value"><?php echo $att_stats['late'] ?? 0; ?></div></div>
    <div class="stat-card success"><div class="stat-title">Pending Tasks</div><div class="stat-value"><?php echo $pending_tasks; ?></div></div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header"><h4>Leave Balances (<?php echo $year; ?>)</h4></div>
        <div class="card-body">
            <table class="data-table"><thead><tr><th>Type</th><th>Total</th><th>Used</th><th>Balance</th></tr></thead><tbody>
            <?php foreach ($leave_bal as $lb): ?>
            <tr><td><?php echo sanitize_output($lb['leave_type']); ?></td><td><?php echo $lb['total_days']; ?></td><td><?php echo $lb['used_days']; ?></td><td><strong><?php echo $lb['balance_days']; ?></strong></td></tr>
            <?php endforeach; ?>
            <?php if (empty($leave_bal)): ?><tr><td colspan="4" class="text-muted text-center">No leave balances</td></tr><?php endif; ?>
            </tbody></table>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h4>Recent Leave Requests</h4></div>
        <div class="card-body">
            <table class="data-table"><thead><tr><th>Type</th><th>From</th><th>To</th><th>Status</th></tr></thead><tbody>
            <?php foreach ($recent_leaves as $l): ?>
            <tr><td><?php echo sanitize_output($l['leave_type']); ?></td><td><?php echo format_date($l['from_date']); ?></td><td><?php echo format_date($l['to_date']); ?></td><td><span class="badge badge-<?php echo $l['status']==='approved'?'success':($l['status']==='rejected'?'danger':'warning'); ?>"><?php echo ucfirst($l['status']); ?></span></td></tr>
            <?php endforeach; ?>
            </tbody></table>
        </div>
    </div>
</div>

<script>
(function() {
    var timerEl = document.getElementById('timerDisplay');
    var timerWrap = document.getElementById('workTimer');
    if (!timerWrap || !timerEl) return;
    var checkin = timerWrap.getAttribute('data-checkin');
    if (!checkin) return;
    var parts = checkin.split(':');
    var now = new Date();
    var checkinDate = new Date(now.getFullYear(), now.getMonth(), now.getDate(),
        parseInt(parts[0]), parseInt(parts[1]), parseInt(parts[2] || 0));
    function updateTimer() {
        var diff = Math.floor((new Date() - checkinDate) / 1000);
        if (diff < 0) diff = 0;
        var h = Math.floor(diff / 3600);
        var m = Math.floor((diff % 3600) / 60);
        var s = diff % 60;
        timerEl.textContent = String(h).padStart(2,'0') + ':' + String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0');
    }
    updateTimer();
    setInterval(updateTimer, 1000);
})();
</script>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
