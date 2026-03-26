<?php
if (!isset($page_title)) $page_title = 'Dashboard';
$current_uri = $_SERVER['REQUEST_URI'] ?? '';
$user_role = get_user_role();

function is_active_page($path) {
    global $current_uri;
    return strpos($current_uri, $path) !== false ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo generate_csrf_token(); ?>">
    <title><?php echo sanitize_output($page_title); ?> - <?php echo APP_NAME; ?></title>
    <link rel="icon" type="image/svg+xml" href="<?php echo APP_URL; ?>/assets/images/favicon.svg">
    <link rel="icon" type="image/x-icon" href="<?php echo APP_URL; ?>/assets/images/favicon.ico">
    <link rel="shortcut icon" href="<?php echo APP_URL; ?>/assets/images/favicon.ico" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/style.css">
</head>
<body>
<div class="app-container">
<?php if (is_logged_in()): ?>
<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <h2>HRMS</h2>
        <small>v<?php echo APP_VERSION; ?></small>
    </div>
    <nav class="nav-menu">
    <?php if ($user_role === 'super_admin'): ?>
        <a href="<?php echo APP_URL; ?>/modules/superadmin/dashboard.php" class="nav-item <?php echo is_active_page('/superadmin/dashboard'); ?>">
            <span class="nav-icon">&#9783;</span> Dashboard
        </a>
        <a href="<?php echo APP_URL; ?>/modules/superadmin/companies.php" class="nav-item <?php echo is_active_page('/superadmin/companies'); ?>">
            <span class="nav-icon">&#9960;</span> Companies
        </a>
        <a href="<?php echo APP_URL; ?>/modules/superadmin/users.php" class="nav-item <?php echo is_active_page('/superadmin/users'); ?>">
            <span class="nav-icon">&#9775;</span> All Users
        </a>
        <a href="<?php echo APP_URL; ?>/modules/superadmin/analytics.php" class="nav-item <?php echo is_active_page('/superadmin/analytics'); ?>">
            <span class="nav-icon">&#9672;</span> Analytics
        </a>
        <a href="<?php echo APP_URL; ?>/modules/superadmin/audit_logs.php" class="nav-item <?php echo is_active_page('/superadmin/audit'); ?>">
            <span class="nav-icon">&#9776;</span> Audit Logs
        </a>
        <a href="<?php echo APP_URL; ?>/modules/superadmin/system_logs.php" class="nav-item <?php echo is_active_page('/superadmin/system'); ?>">
            <span class="nav-icon">&#9881;</span> System Logs
        </a>
        <a href="<?php echo APP_URL; ?>/modules/superadmin/settings.php" class="nav-item <?php echo is_active_page('/superadmin/settings'); ?>">
            <span class="nav-icon">&#9881;</span> Settings
        </a>

    <?php elseif (in_array($user_role, ['company_admin', 'hr_manager', 'department_manager', 'finance_admin'])): ?>
        <a href="<?php echo APP_URL; ?>/modules/company/dashboard.php" class="nav-item <?php echo is_active_page('/company/dashboard'); ?>">
            <span class="nav-icon">&#9783;</span> Dashboard
        </a>

        <?php if (in_array($user_role, ['company_admin', 'hr_manager', 'department_manager'])): ?>
        <div class="nav-group">
            <div class="nav-group-title" onclick="toggleSubmenu(this)">
                <span><span class="nav-icon">&#9775;</span> Employees</span>
                <span class="arrow">&#9662;</span>
            </div>
            <div class="submenu">
                <a href="<?php echo APP_URL; ?>/modules/employees/list.php" class="nav-item <?php echo is_active_page('/employees/list'); ?>">All Employees</a>
                <?php if (in_array($user_role, ['company_admin', 'hr_manager'])): ?>
                <a href="<?php echo APP_URL; ?>/modules/employees/add.php" class="nav-item <?php echo is_active_page('/employees/add'); ?>">Add Employee</a>
                <a href="<?php echo APP_URL; ?>/modules/employees/departments.php" class="nav-item <?php echo is_active_page('/employees/departments'); ?>">Departments</a>
                <a href="<?php echo APP_URL; ?>/modules/employees/designations.php" class="nav-item <?php echo is_active_page('/employees/designations'); ?>">Designations</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if (in_array($user_role, ['company_admin', 'hr_manager', 'department_manager'])): ?>
        <div class="nav-group">
            <div class="nav-group-title" onclick="toggleSubmenu(this)">
                <span><span class="nav-icon">&#9200;</span> Attendance</span>
                <span class="arrow">&#9662;</span>
            </div>
            <div class="submenu">
                <a href="<?php echo APP_URL; ?>/modules/attendance/today.php" class="nav-item <?php echo is_active_page('/attendance/today'); ?>">Today's Attendance</a>
                <?php if (in_array($user_role, ['company_admin', 'hr_manager'])): ?>
                <a href="<?php echo APP_URL; ?>/modules/attendance/mark.php" class="nav-item <?php echo is_active_page('/attendance/mark'); ?>">Mark Attendance</a>
                <?php endif; ?>
                <a href="<?php echo APP_URL; ?>/modules/attendance/report.php" class="nav-item <?php echo is_active_page('/attendance/report'); ?>">Report</a>
                <?php if (in_array($user_role, ['company_admin', 'hr_manager'])): ?>
                <a href="<?php echo APP_URL; ?>/modules/attendance/shifts.php" class="nav-item <?php echo is_active_page('/attendance/shifts'); ?>">Shifts</a>
                <a href="<?php echo APP_URL; ?>/modules/attendance/holidays.php" class="nav-item <?php echo is_active_page('/attendance/holidays'); ?>">Holidays</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if (in_array($user_role, ['company_admin', 'hr_manager', 'department_manager'])): ?>
        <div class="nav-group">
            <div class="nav-group-title" onclick="toggleSubmenu(this)">
                <span><span class="nav-icon">&#9993;</span> Leave</span>
                <span class="arrow">&#9662;</span>
            </div>
            <div class="submenu">
                <a href="<?php echo APP_URL; ?>/modules/leave/requests.php" class="nav-item <?php echo is_active_page('/leave/requests'); ?>">Leave Requests</a>
                <?php if (in_array($user_role, ['company_admin', 'hr_manager'])): ?>
                <a href="<?php echo APP_URL; ?>/modules/leave/types.php" class="nav-item <?php echo is_active_page('/leave/types'); ?>">Leave Types</a>
                <a href="<?php echo APP_URL; ?>/modules/leave/balances.php" class="nav-item <?php echo is_active_page('/leave/balances'); ?>">Balances</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if (in_array($user_role, ['company_admin', 'finance_admin'])): ?>
        <div class="nav-group">
            <div class="nav-group-title" onclick="toggleSubmenu(this)">
                <span><span class="nav-icon">&#8377;</span> Payroll</span>
                <span class="arrow">&#9662;</span>
            </div>
            <div class="submenu">
                <a href="<?php echo APP_URL; ?>/modules/payroll/salary_structure.php" class="nav-item <?php echo is_active_page('/payroll/salary_structure'); ?>">Salary Structure</a>
                <a href="<?php echo APP_URL; ?>/modules/payroll/run.php" class="nav-item <?php echo is_active_page('/payroll/run'); ?>">Run Payroll</a>
                <a href="<?php echo APP_URL; ?>/modules/payroll/history.php" class="nav-item <?php echo is_active_page('/payroll/history'); ?>">History</a>
                <a href="<?php echo APP_URL; ?>/modules/payroll/components.php" class="nav-item <?php echo is_active_page('/payroll/components'); ?>">Components</a>
                <a href="<?php echo APP_URL; ?>/modules/payroll/reimbursements.php" class="nav-item <?php echo is_active_page('/payroll/reimbursements'); ?>">Reimbursements</a>
                <a href="<?php echo APP_URL; ?>/modules/payroll/loans.php" class="nav-item <?php echo is_active_page('/payroll/loans'); ?>">Employee Loans</a>
            </div>
        </div>
        <?php endif; ?>

        <?php if (in_array($user_role, ['company_admin', 'hr_manager', 'department_manager'])): ?>
        <div class="nav-group">
            <div class="nav-group-title" onclick="toggleSubmenu(this)">
                <span><span class="nav-icon">&#9733;</span> Performance</span>
                <span class="arrow">&#9662;</span>
            </div>
            <div class="submenu">
                <a href="<?php echo APP_URL; ?>/modules/performance/goals.php" class="nav-item <?php echo is_active_page('/performance/goals'); ?>">Goals</a>
                <?php if (in_array($user_role, ['company_admin', 'hr_manager'])): ?>
                <a href="<?php echo APP_URL; ?>/modules/performance/kpis.php" class="nav-item <?php echo is_active_page('/performance/kpis'); ?>">KPIs</a>
                <a href="<?php echo APP_URL; ?>/modules/performance/periods.php" class="nav-item <?php echo is_active_page('/performance/periods'); ?>">Review Periods</a>
                <?php endif; ?>
                <a href="<?php echo APP_URL; ?>/modules/performance/reviews.php" class="nav-item <?php echo is_active_page('/performance/reviews'); ?>">Reviews</a>
            </div>
        </div>

        <?php endif; ?>

        <?php if (in_array($user_role, ['company_admin', 'hr_manager', 'department_manager', 'finance_admin'])): ?>
        <a href="<?php echo APP_URL; ?>/modules/tasks/list.php" class="nav-item <?php echo is_active_page('/tasks/'); ?>">
            <span class="nav-icon">&#9744;</span> Tasks
        </a>
        <?php endif; ?>

        <?php if (in_array($user_role, ['company_admin', 'hr_manager'])): ?>
        <a href="<?php echo APP_URL; ?>/modules/policies/list.php" class="nav-item <?php echo is_active_page('/policies/'); ?>">
            <span class="nav-icon">&#128220;</span> HR Policies
        </a>
        <a href="<?php echo APP_URL; ?>/modules/onboarding/list.php" class="nav-item <?php echo is_active_page('/onboarding/'); ?>">
            <span class="nav-icon">&#9989;</span> Onboarding
        </a>
        <a href="<?php echo APP_URL; ?>/modules/exit/list.php" class="nav-item <?php echo is_active_page('/exit/'); ?>">
            <span class="nav-icon">&#10145;</span> Exit Management
        </a>
        <?php endif; ?>

        <?php if (in_array($user_role, ['company_admin', 'hr_manager', 'finance_admin'])): ?>
        <div class="nav-group">
            <div class="nav-group-title" onclick="toggleSubmenu(this)">
                <span><span class="nav-icon">&#9776;</span> Reports</span>
                <span class="arrow">&#9662;</span>
            </div>
            <div class="submenu">
                <a href="<?php echo APP_URL; ?>/modules/reports/employees.php" class="nav-item <?php echo is_active_page('/reports/employees'); ?>">Employees</a>
                <a href="<?php echo APP_URL; ?>/modules/reports/attendance.php" class="nav-item <?php echo is_active_page('/reports/attendance'); ?>">Attendance</a>
                <?php if (in_array($user_role, ['company_admin', 'finance_admin'])): ?>
                <a href="<?php echo APP_URL; ?>/modules/reports/payroll.php" class="nav-item <?php echo is_active_page('/reports/payroll'); ?>">Payroll</a>
                <?php endif; ?>
                <a href="<?php echo APP_URL; ?>/modules/reports/performance.php" class="nav-item <?php echo is_active_page('/reports/performance'); ?>">Performance</a>
            </div>
        </div>
        <?php endif; ?>

        <!-- Self-Service for Admin/Manager Roles -->
        <div class="nav-group">
            <div class="nav-group-title" onclick="toggleSubmenu(this)">
                <span><span class="nav-icon">&#9998;</span> Self Service</span>
                <span class="arrow">&#9662;</span>
            </div>
            <div class="submenu">
                <a href="<?php echo APP_URL; ?>/modules/employee/attendance.php" class="nav-item <?php echo is_active_page('/employee/attendance'); ?>">My Attendance</a>
                <a href="<?php echo APP_URL; ?>/modules/employee/leaves.php" class="nav-item <?php echo is_active_page('/employee/leaves'); ?>">My Leaves</a>
                <a href="<?php echo APP_URL; ?>/modules/employee/tasks.php" class="nav-item <?php echo is_active_page('/employee/tasks'); ?>">My Tasks</a>
                <a href="<?php echo APP_URL; ?>/modules/employee/policies.php" class="nav-item <?php echo is_active_page('/employee/policies'); ?>">Company Policies</a>
            </div>
        </div>

        <?php if ($user_role === 'company_admin'): ?>
        <a href="<?php echo APP_URL; ?>/modules/company/settings.php" class="nav-item <?php echo is_active_page('/company/settings'); ?>">
            <span class="nav-icon">&#9881;</span> Settings
        </a>
        <a href="<?php echo APP_URL; ?>/modules/company/audit_logs.php" class="nav-item <?php echo is_active_page('/company/audit_logs'); ?>">
            <span class="nav-icon">&#9776;</span> Audit Logs
        </a>
        <?php endif; ?>

    <?php elseif ($user_role === 'employee'): ?>
        <a href="<?php echo APP_URL; ?>/modules/employee/dashboard.php" class="nav-item <?php echo is_active_page('/employee/dashboard'); ?>">
            <span class="nav-icon">&#9783;</span> Dashboard
        </a>
        <a href="<?php echo APP_URL; ?>/modules/employee/profile.php" class="nav-item <?php echo is_active_page('/employee/profile'); ?>">
            <span class="nav-icon">&#9775;</span> My Profile
        </a>
        <a href="<?php echo APP_URL; ?>/modules/employee/attendance.php" class="nav-item <?php echo is_active_page('/employee/attendance'); ?>">
            <span class="nav-icon">&#9200;</span> My Attendance
        </a>
        <a href="<?php echo APP_URL; ?>/modules/employee/leaves.php" class="nav-item <?php echo is_active_page('/employee/leaves'); ?>">
            <span class="nav-icon">&#9993;</span> My Leaves
        </a>
        <a href="<?php echo APP_URL; ?>/modules/employee/payslips.php" class="nav-item <?php echo is_active_page('/employee/payslips'); ?>">
            <span class="nav-icon">&#8377;</span> My Payslips
        </a>
        <a href="<?php echo APP_URL; ?>/modules/employee/tasks.php" class="nav-item <?php echo is_active_page('/employee/tasks'); ?>">
            <span class="nav-icon">&#9744;</span> My Tasks
        </a>
        <a href="<?php echo APP_URL; ?>/modules/employee/performance.php" class="nav-item <?php echo is_active_page('/employee/performance'); ?>">
            <span class="nav-icon">&#9733;</span> My Performance
        </a>
        <a href="<?php echo APP_URL; ?>/modules/employee/documents.php" class="nav-item <?php echo is_active_page('/employee/documents'); ?>">
            <span class="nav-icon">&#9998;</span> My Documents
        </a>
        <a href="<?php echo APP_URL; ?>/modules/employee/reimbursements.php" class="nav-item <?php echo is_active_page('/employee/reimbursements'); ?>">
            <span class="nav-icon">&#8377;</span> Reimbursements
        </a>
        <a href="<?php echo APP_URL; ?>/modules/employee/loans.php" class="nav-item <?php echo is_active_page('/employee/loans'); ?>">
            <span class="nav-icon">&#128176;</span> My Loans
        </a>
        <a href="<?php echo APP_URL; ?>/modules/employee/tax_declarations.php" class="nav-item <?php echo is_active_page('/employee/tax_dec'); ?>">
            <span class="nav-icon">&#9783;</span> Tax Declarations
        </a>
        <a href="<?php echo APP_URL; ?>/modules/employee/policies.php" class="nav-item <?php echo is_active_page('/employee/policies'); ?>">
            <span class="nav-icon">&#128220;</span> Company Policies
        </a>
    <?php endif; ?>
    </nav>
</aside>

<!-- Main Content Area -->
<div class="main-wrapper">
    <!-- Topbar -->
    <header class="topbar">
        <div class="topbar-left">
            <button class="menu-toggle" id="menuToggle" onclick="toggleSidebar()">&#9776;</button>
            <div class="breadcrumb">
                <span><?php echo sanitize_output($page_title); ?></span>
            </div>
        </div>
        <div class="topbar-right">
            <div class="dropdown" id="notifDropdown">
                <button class="btn-icon notification-btn" onclick="toggleDropdown('notifDropdown')">
                    &#128276;
                    <span class="notification-badge" id="notifCount" style="display:none;">0</span>
                </button>
                <div class="dropdown-menu" id="notifMenu">
                    <div class="dropdown-header">Notifications</div>
                    <div id="notifList"><p class="text-muted p-3">No notifications</p></div>
                    <div class="dropdown-footer">
                        <a href="javascript:void(0)" onclick="markAllNotificationsRead()">Mark all read</a>
                    </div>
                </div>
            </div>
            <div class="dropdown" id="userDropdown">
                <button class="user-menu" onclick="toggleDropdown('userDropdown')">
                    <div class="avatar avatar-sm"><?php echo get_initials(get_user_name()); ?></div>
                    <span class="user-name"><?php echo sanitize_output(get_user_name()); ?></span>
                    <span class="arrow">&#9662;</span>
                </button>
                <div class="dropdown-menu">
                    <div class="dropdown-header"><?php echo sanitize_output($_SESSION['email'] ?? ''); ?><br><small><?php echo ucwords(str_replace('_', ' ', $user_role)); ?></small></div>
                    <?php if ($user_role === 'employee'): ?>
                    <a href="<?php echo APP_URL; ?>/modules/employee/profile.php" class="dropdown-item">My Profile</a>
                    <?php endif; ?>
                    <a href="<?php echo APP_URL; ?>/modules/employee/change_password.php" class="dropdown-item">Change Password</a>
                    <div class="dropdown-divider"></div>
                    <a href="<?php echo APP_URL; ?>/logout.php" class="dropdown-item text-danger">Logout</a>
                </div>
            </div>
        </div>
    </header>

    <main class="main-content">
        <?php echo display_flash(); ?>
<?php endif; ?>
