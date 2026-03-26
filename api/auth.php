<?php
require_once __DIR__ . '/index.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { json_response(['error' => 'Method not allowed'], 405); }

$input = json_decode(file_get_contents('php://input'), true);
$email = $input['email'] ?? '';
$password = $input['password'] ?? '';

if (!$email || !$password) { json_response(['error' => 'Email and password required'], 400); }

$user = db_query_one($conn, "SELECT u.*, c.name as company_name, c.is_active as company_active FROM users u JOIN companies c ON u.company_id=c.id WHERE u.email=? AND u.is_active=1", [$email], 's');

if (!$user || !verify_password($password, $user['password'])) {
    json_response(['error' => 'Invalid credentials'], 401);
}
if (!$user['company_active']) {
    json_response(['error' => 'Company inactive'], 403);
}

$token = bin2hex(random_bytes(32));
$stmt = mysqli_prepare($conn, "UPDATE users SET api_token=?, last_login=NOW() WHERE id=?");
mysqli_stmt_bind_param($stmt, "si", $token, $user['id']);
mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);

json_response([
    'token' => $token,
    'user' => [
        'id' => $user['id'],
        'name' => $user['first_name'] . ' ' . $user['last_name'],
        'email' => $user['email'],
        'role' => $user['role'],
        'company' => $user['company_name']
    ]
]);
