<?php
/**
 * Bootstrap file - include at top of every page
 */

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);ini_set('log_errors', 1);

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Start session with secure settings
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_strict_mode', 1);
    ini_set('session.cookie_samesite', 'Strict');
    session_name('HRMS_SESSION');
    session_start();
}

// Include core files
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/session.php';

// Custom error handler
set_error_handler(function ($severity, $message, $file, $line) {
    global $conn;
    if (!(error_reporting() & $severity)) {
        return false;
    }
    $level = 'error';
    if ($severity === E_WARNING || $severity === E_USER_WARNING) {
        $level = 'warning';
    } elseif ($severity === E_NOTICE || $severity === E_USER_NOTICE) {
        $level = 'info';
    }
    system_log($conn, $level, $message, $file, $line);
    return true;
});

// Custom exception handler
set_exception_handler(function ($exception) {
    global $conn;
    system_log($conn, 'critical', $exception->getMessage(), $exception->getFile(), $exception->getLine(), $exception->getTraceAsString());
    if (ini_get('display_errors')) {
        echo "Error: " . $exception->getMessage();
    } else {
        echo "An unexpected error occurred. Please try again later.";
    }
});
