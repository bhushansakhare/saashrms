<?php
require_once __DIR__ . '/index.php';
$user = api_auth($conn);
$company_id = $user['company_id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $emp_id = intval($_GET['employee_id'] ?? 0);
    $date = $_GET['date'] ?? date('Y-m-d');
    $month = intval($_GET['month'] ?? date('m'));
    $year = intval($_GET['year'] ?? date('Y'));

    if ($emp_id && $date) {
        $att = db_query_one($conn, "SELECT * FROM attendance WHERE employee_id=? AND company_id=? AND attendance_date=?", [$emp_id, $company_id, $date], 'iis');
        json_response(['data' => $att]);
    }

    $start = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-01";
    $end = date('Y-m-t', strtotime($start));
    $query = "SELECT a.*, CONCAT(e.first_name,' ',e.last_name) as employee_name FROM attendance a JOIN employees e ON a.employee_id=e.id WHERE a.company_id=? AND a.attendance_date BETWEEN ? AND ?";
    $params = [$company_id, $start, $end]; $types = 'iss';
    if ($emp_id) { $query .= " AND a.employee_id=?"; $params[] = $emp_id; $types .= 'i'; }
    $query .= " ORDER BY a.attendance_date DESC";
    $data = db_query($conn, $query, $params, $types);
    json_response(['data' => $data, 'period' => "$start to $end"]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $emp_id = intval($input['employee_id'] ?? 0);
    $date = $input['date'] ?? date('Y-m-d');
    $status = $input['status'] ?? 'present';
    $check_in = $input['check_in'] ?? null;
    $check_out = $input['check_out'] ?? null;

    if (!$emp_id) json_response(['error' => 'employee_id required'], 400);

    $hours = 0;
    if ($check_in && $check_out) { $hours = round((strtotime($check_out) - strtotime($check_in)) / 3600, 2); }

    $existing = db_query_one($conn, "SELECT id FROM attendance WHERE employee_id=? AND company_id=? AND attendance_date=?", [$emp_id, $company_id, $date], 'iis');
    if ($existing) {
        $stmt = mysqli_prepare($conn, "UPDATE attendance SET status=?, check_in=?, check_out=?, working_hours=?, updated_at=NOW() WHERE id=?");
        mysqli_stmt_bind_param($stmt, "sssdi", $status, $check_in, $check_out, $hours, $existing['id']);
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO attendance (company_id, employee_id, attendance_date, status, check_in, check_out, working_hours, marked_by, created_at) VALUES (?,?,?,?,?,?,?,?,NOW())");
        $marked_by = $user['id'];
        mysqli_stmt_bind_param($stmt, "iissssdi", $company_id, $emp_id, $date, $status, $check_in, $check_out, $hours, $marked_by);
    }
    mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
    json_response(['success' => true, 'message' => 'Attendance recorded']);
}

json_response(['error' => 'Method not allowed'], 405);
