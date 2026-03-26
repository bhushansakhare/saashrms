<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'saashrms');
define('DB_CHARSET', 'utf8mb4');

// Application configuration
define('APP_NAME', 'HRMS SaaS Platform');
define('APP_URL', 'http://localhost/saashrms');
define('APP_VERSION', '1.0.0');
define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('LOG_PATH', __DIR__ . '/../logs/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

// Session configuration
define('SESSION_LIFETIME', 3600); // 1 hour
define('SESSION_NAME', 'HRMS_SESSION');

// Pagination
define('RECORDS_PER_PAGE', 15);

// Timezone
define('APP_TIMEZONE', 'Asia/Kolkata');

// Connect to database
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (!$conn) {
    error_log("Database connection failed: " . mysqli_connect_error());
    die("System error. Please try again later.");
}
mysqli_set_charset($conn, DB_CHARSET);
mysqli_query($conn, "SET sql_mode = 'STRICT_TRANS_TABLES,NO_ZERO_DATE,NO_ZERO_IN_DATE,ERROR_FOR_DIVISION_BY_ZERO'");
