<?php
require_once __DIR__ . '/../../includes/init.php';
require_login(); require_role(['employee','company_admin','hr_manager','department_manager','finance_admin']);
$page_title = 'My Attendance';
$company_id = get_company_id();
$emp_id = get_employee_id();
$today = date('Y-m-d');

// For non-employee roles: look up employee_id from users table if not in session
if (!$emp_id) {
    $user_emp = db_query_one($conn, "SELECT id FROM employees WHERE user_id=? AND company_id=?", [get_user_id(), $company_id], 'ii');
    if ($user_emp) {
        $emp_id = $user_emp['id'];
    }
}
// Auto-create employee record from user data if still not found
if (!$emp_id) {
    $udata = db_query_one($conn, "SELECT * FROM users WHERE id=? AND company_id=?", [get_user_id(), $company_id], 'ii');
    if ($udata) {
        $emp_code = generate_employee_code($conn, $company_id);
        $stmt = mysqli_prepare($conn, "INSERT INTO employees (company_id, employee_code, first_name, last_name, email, phone, date_of_joining, employment_type, employment_status, is_active, user_id, created_at) VALUES (?,?,?,?,?,?,CURDATE(),'full_time','active',1,?,NOW())");
        $uid = get_user_id();
        mysqli_stmt_bind_param($stmt, "isssssi", $company_id, $emp_code, $udata['first_name'], $udata['last_name'], $udata['email'], $udata['phone'], $uid);
        mysqli_stmt_execute($stmt);
        $emp_id = mysqli_stmt_insert_id($stmt);
        mysqli_stmt_close($stmt);
        $stmt2 = mysqli_prepare($conn, "UPDATE users SET employee_id=? WHERE id=?");
        mysqli_stmt_bind_param($stmt2, "ii", $emp_id, $uid);
        mysqli_stmt_execute($stmt2); mysqli_stmt_close($stmt2);
    } else {
        flash('error', 'No employee record linked to your account. Please contact the administrator.');
        redirect(APP_URL . '/modules/company/dashboard.php');
    }
}

// Handle check-in / check-out
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { flash('error', 'Invalid token.'); redirect($_SERVER['PHP_SELF']); }
    $action = $_POST['action'] ?? '';
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $now_time = date('H:i:s');

    if ($action === 'checkin') {
        // Check if already checked in today
        $existing = db_query_one($conn, "SELECT id FROM attendance WHERE employee_id=? AND company_id=? AND attendance_date=?", [$emp_id, $company_id, $today], 'iis');
        if ($existing) {
            flash('error', 'You have already checked in today.');
        } else {
            // Determine if late based on shift
            $shift = db_query_one($conn, "SELECT s.start_time, s.grace_minutes FROM employees e INNER JOIN shifts s ON s.id=e.shift_id WHERE e.id=? AND e.company_id=? AND e.shift_id IS NOT NULL", [$emp_id, $company_id], 'ii');
            $status = 'present';
            if ($shift) {
                $shift_start = strtotime($shift['start_time']);
                $grace = intval($shift['grace_minutes']);
                $checkin_time = strtotime($now_time);
                if ($checkin_time > ($shift_start + $grace * 60)) {
                    $status = 'late';
                }
            }

            $stmt = mysqli_prepare($conn, "INSERT INTO attendance (company_id, employee_id, attendance_date, check_in, status, ip_address, marked_by, created_at) VALUES (?,?,?,?,?,?,?,NOW())");
            $marked_by = get_user_id();
            mysqli_stmt_bind_param($stmt, "iissssi", $company_id, $emp_id, $today, $now_time, $status, $ip, $marked_by);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            flash('success', 'Checked in at ' . date('h:i A') . '.');
            notify_manager($conn, $emp_id, 'Attendance Check-In', get_user_name() . ' checked in at ' . date('h:i A') . '.', 'info', 'attendance', null);
        }
    } elseif ($action === 'checkout') {
        $existing = db_query_one($conn, "SELECT id, check_in, check_out FROM attendance WHERE employee_id=? AND company_id=? AND attendance_date=?", [$emp_id, $company_id, $today], 'iis');
        if (!$existing) {
            flash('error', 'You have not checked in today.');
        } elseif ($existing['check_out']) {
            flash('error', 'You have already checked out today.');
        } else {
            // Calculate working hours
            $checkin_ts = strtotime($existing['check_in']);
            $checkout_ts = strtotime($now_time);
            $working_hours = round(($checkout_ts - $checkin_ts) / 3600, 2);
            if ($working_hours < 0) $working_hours = 0;

            // Calculate overtime (assuming 8hr workday)
            $overtime = max(0, $working_hours - 8);

            // Update status to half_day if less than 4 hours
            $update_status = '';
            if ($working_hours < 4) {
                $update_status = ", status='half_day'";
            }

            $stmt = mysqli_prepare($conn, "UPDATE attendance SET check_out=?, working_hours=?, overtime_hours=?, updated_at=NOW() $update_status WHERE id=?");
            mysqli_stmt_bind_param($stmt, "sddi", $now_time, $working_hours, $overtime, $existing['id']);
            mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            flash('success', 'Checked out at ' . date('h:i A') . '. Worked ' . $working_hours . ' hours.');
        }
    }
    redirect($_SERVER['PHP_SELF']);
}

// Today's attendance status
$today_att = db_query_one($conn, "SELECT * FROM attendance WHERE employee_id=? AND company_id=? AND attendance_date=?", [$emp_id, $company_id, $today], 'iis');

// Monthly data
$month = intval($_GET['month'] ?? date('m'));
$year = intval($_GET['year'] ?? date('Y'));
$start_date = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-01";
$end_date = date('Y-m-t', strtotime($start_date));

$attendance = db_query($conn, "SELECT * FROM attendance WHERE employee_id=? AND company_id=? AND attendance_date BETWEEN ? AND ? ORDER BY attendance_date DESC", [$emp_id, $company_id, $start_date, $end_date], 'iiss');
$summary = db_query_one($conn, "SELECT COUNT(*) as total, SUM(CASE WHEN status='present' THEN 1 ELSE 0 END) as present, SUM(CASE WHEN status='absent' THEN 1 ELSE 0 END) as absent, SUM(CASE WHEN status='half_day' THEN 1 ELSE 0 END) as half_day, SUM(CASE WHEN status='late' THEN 1 ELSE 0 END) as late, SUM(working_hours) as total_hours FROM attendance WHERE employee_id=? AND company_id=? AND attendance_date BETWEEN ? AND ?", [$emp_id, $company_id, $start_date, $end_date], 'iiss');

include __DIR__ . '/../../includes/header.php';
?>

<!-- Check-In / Check-Out Card -->
<div class="card mb-3">
    <div class="card-header"><h3>Today's Attendance - <?php echo date('l, d M Y'); ?></h3></div>
    <div class="card-body">
        <div class="attendance-checkin-panel">
            <?php if (!$today_att): ?>
                <!-- Not checked in yet -->
                <div class="checkin-status">
                    <div class="status-indicator status-absent"></div>
                    <div class="status-text">
                        <strong>Not Checked In</strong>
                        <span class="text-muted">You haven't checked in today.</span>
                    </div>
                </div>
                <form method="POST" style="display:inline">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="checkin">
                    <button type="submit" class="btn btn-success btn-lg" onclick="return confirm('Check in now at <?php echo date('h:i A'); ?>?')">
                        &#9205; Check In
                    </button>
                </form>

            <?php elseif ($today_att && !$today_att['check_out']): ?>
                <!-- Checked in, not checked out -->
                <div class="checkin-status">
                    <div class="status-indicator status-present"></div>
                    <div class="status-text">
                        <strong>Checked In</strong>
                        <span>Since <?php echo date('h:i A', strtotime($today_att['check_in'])); ?></span>
                    </div>
                </div>
                <div class="checkin-timer" id="workTimer" data-checkin="<?php echo $today_att['check_in']; ?>">
                    <span class="timer-label">Working Time:</span>
                    <span class="timer-value" id="timerDisplay">00:00:00</span>
                </div>
                <form method="POST" style="display:inline">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="checkout">
                    <button type="submit" class="btn btn-danger btn-lg" onclick="return confirm('Check out now at <?php echo date('h:i A'); ?>?')">
                        &#9209; Check Out
                    </button>
                </form>

            <?php else: ?>
                <!-- Fully done for the day -->
                <div class="checkin-status">
                    <div class="status-indicator status-done"></div>
                    <div class="status-text">
                        <strong>Day Complete</strong>
                        <span><?php echo date('h:i A', strtotime($today_att['check_in'])); ?> - <?php echo date('h:i A', strtotime($today_att['check_out'])); ?></span>
                    </div>
                </div>
                <div class="checkin-summary-row">
                    <div class="checkin-summary-item">
                        <span class="label">Working Hours</span>
                        <span class="value"><?php echo $today_att['working_hours']; ?> hrs</span>
                    </div>
                    <div class="checkin-summary-item">
                        <span class="label">Overtime</span>
                        <span class="value"><?php echo $today_att['overtime_hours'] ?? 0; ?> hrs</span>
                    </div>
                    <div class="checkin-summary-item">
                        <span class="label">Status</span>
                        <span class="badge badge-<?php echo $today_att['status']==='present'?'success':($today_att['status']==='late'?'warning':'info'); ?>"><?php echo ucfirst(str_replace('_',' ',$today_att['status'])); ?></span>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Monthly Summary with Graph -->
<?php
$present = intval($summary['present'] ?? 0);
$absent = intval($summary['absent'] ?? 0);
$half_day = intval($summary['half_day'] ?? 0);
$late = intval($summary['late'] ?? 0);
$total_days = $present + $absent + $half_day + $late;
$pct_present = $total_days > 0 ? round(($present / $total_days) * 100) : 0;
$pct_absent = $total_days > 0 ? round(($absent / $total_days) * 100) : 0;
$pct_half = $total_days > 0 ? round(($half_day / $total_days) * 100) : 0;
$pct_late = $total_days > 0 ? round(($late / $total_days) * 100) : 0;
?>
<div class="grid-2 mb-3">
    <div class="card">
        <div class="card-header"><h4>Monthly Summary</h4></div>
        <div class="card-body">
            <div class="attendance-chart">
                <div class="donut-chart-container">
                    <canvas id="attendanceDonut" width="200" height="200"></canvas>
                    <div class="donut-center">
                        <span class="donut-percent"><?php echo $pct_present; ?>%</span>
                        <span class="donut-label">Present</span>
                    </div>
                </div>
                <div class="chart-legend">
                    <div class="legend-item"><span class="legend-color" style="background:#10B981"></span> Present: <strong><?php echo $present; ?></strong></div>
                    <div class="legend-item"><span class="legend-color" style="background:#EF4444"></span> Absent: <strong><?php echo $absent; ?></strong></div>
                    <div class="legend-item"><span class="legend-color" style="background:#F59E0B"></span> Half Day: <strong><?php echo $half_day; ?></strong></div>
                    <div class="legend-item"><span class="legend-color" style="background:#3B82F6"></span> Late: <strong><?php echo $late; ?></strong></div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h4>Hours Breakdown</h4></div>
        <div class="card-body">
            <div class="stats-grid" style="grid-template-columns: 1fr 1fr;">
                <div class="stat-card success"><div class="stat-title">Present Days</div><div class="stat-value"><?php echo $present; ?></div></div>
                <div class="stat-card danger"><div class="stat-title">Absent Days</div><div class="stat-value"><?php echo $absent; ?></div></div>
                <div class="stat-card warning"><div class="stat-title">Half Days</div><div class="stat-value"><?php echo $half_day; ?></div></div>
                <div class="stat-card info"><div class="stat-title">Total Hours</div><div class="stat-value"><?php echo round($summary['total_hours'] ?? 0, 1); ?></div></div>
            </div>
            <div class="attendance-bar-chart mt-2">
                <div class="bar-label">Attendance Rate</div>
                <div class="progress-bar-container">
                    <div class="progress-segment" style="width:<?php echo $pct_present; ?>%;background:#10B981;" title="Present <?php echo $pct_present; ?>%"></div>
                    <div class="progress-segment" style="width:<?php echo $pct_late; ?>%;background:#3B82F6;" title="Late <?php echo $pct_late; ?>%"></div>
                    <div class="progress-segment" style="width:<?php echo $pct_half; ?>%;background:#F59E0B;" title="Half Day <?php echo $pct_half; ?>%"></div>
                    <div class="progress-segment" style="width:<?php echo $pct_absent; ?>%;background:#EF4444;" title="Absent <?php echo $pct_absent; ?>%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Monthly Attendance Table -->
<div class="card">
    <div class="card-header"><h3>Attendance - <?php echo date('F Y', strtotime($start_date)); ?></h3></div>
    <div class="card-body">
        <form class="filter-bar" method="GET">
            <div class="form-group"><select name="month" class="form-control"><?php foreach(get_months() as $k=>$v): ?><option value="<?php echo $k; ?>" <?php echo $month==$k?'selected':''; ?>><?php echo $v; ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><select name="year" class="form-control"><?php for($y=date('Y')-2;$y<=date('Y');$y++): ?><option value="<?php echo $y; ?>" <?php echo $year==$y?'selected':''; ?>><?php echo $y; ?></option><?php endfor; ?></select></div>
            <button type="submit" class="btn btn-outline btn-sm">View</button>
        </form>
        <table class="data-table"><thead><tr><th>Date</th><th>Day</th><th>Check In</th><th>Check Out</th><th>Hours</th><th>Status</th></tr></thead><tbody>
        <?php foreach ($attendance as $a): ?>
        <tr>
            <td><?php echo format_date($a['attendance_date']); ?></td>
            <td><?php echo date('l', strtotime($a['attendance_date'])); ?></td>
            <td><?php echo $a['check_in'] ? date('h:i A', strtotime($a['check_in'])) : '-'; ?></td>
            <td><?php echo $a['check_out'] ? date('h:i A', strtotime($a['check_out'])) : '-'; ?></td>
            <td><?php echo $a['working_hours'] ?? '-'; ?></td>
            <td><span class="badge badge-<?php echo $a['status']==='present'?'success':($a['status']==='absent'?'danger':'warning'); ?>"><?php echo ucfirst(str_replace('_',' ',$a['status'])); ?></span></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($attendance)): ?><tr><td colspan="6" class="text-center text-muted">No records</td></tr><?php endif; ?>
        </tbody></table>
    </div>
</div>

<script>
// Donut Chart
(function() {
    var canvas = document.getElementById('attendanceDonut');
    if (!canvas) return;
    var ctx = canvas.getContext('2d');
    var data = [<?php echo $present; ?>, <?php echo $absent; ?>, <?php echo $half_day; ?>, <?php echo $late; ?>];
    var colors = ['#10B981', '#EF4444', '#F59E0B', '#3B82F6'];
    var total = data.reduce(function(a,b){return a+b;}, 0);
    if (total === 0) { data = [1]; colors = ['#E5E7EB']; total = 1; }
    var cx = 100, cy = 100, r = 80, ir = 55;
    var startAngle = -Math.PI / 2;
    for (var i = 0; i < data.length; i++) {
        var slice = (data[i] / total) * 2 * Math.PI;
        ctx.beginPath();
        ctx.arc(cx, cy, r, startAngle, startAngle + slice);
        ctx.arc(cx, cy, ir, startAngle + slice, startAngle, true);
        ctx.closePath();
        ctx.fillStyle = colors[i];
        ctx.fill();
        startAngle += slice;
    }
})();

// Live timer for checked-in state
(function() {
    var timerEl = document.getElementById('timerDisplay');
    var timerWrap = document.getElementById('workTimer');
    if (!timerWrap || !timerEl) return;
    var checkin = timerWrap.getAttribute('data-checkin');
    if (!checkin) return;

    // Parse check-in time (HH:MM:SS)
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
