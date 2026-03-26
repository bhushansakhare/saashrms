<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/security.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

function api_auth($conn) {
    $token = null;
    $headers = getallheaders();
    if (isset($headers['Authorization'])) {
        $token = str_replace('Bearer ', '', $headers['Authorization']);
    }
    if (!$token) { json_response(['error' => 'Authentication required'], 401); }

    $user = db_query_one($conn, "SELECT u.*, c.is_active as company_active FROM users u JOIN companies c ON u.company_id=c.id WHERE u.api_token=? AND u.is_active=1", [$token], 's');
    if (!$user || !$user['company_active']) { json_response(['error' => 'Invalid token'], 401); }
    return $user;
}

// Only show API info when index.php is accessed directly
if (basename($_SERVER['SCRIPT_FILENAME']) === 'index.php') {
    json_response(['name' => 'HRMS API', 'version' => '1.0', 'endpoints' => ['/api/auth', '/api/employees', '/api/attendance', '/api/tasks', '/api/notifications']]);
}
