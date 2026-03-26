<?php
require_once __DIR__ . '/index.php';
$user = api_auth($conn);
$company_id = $user['company_id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = intval($_GET['id'] ?? 0);
    if ($id) {
        $emp = db_query_one($conn, "SELECT e.id, e.employee_code, e.first_name, e.last_name, e.email, e.phone, e.department_id, d.name as department, e.designation_id, des.name as designation, e.date_of_joining, e.employment_type, e.employment_status FROM employees e LEFT JOIN departments d ON e.department_id=d.id LEFT JOIN designations des ON e.designation_id=des.id WHERE e.id=? AND e.company_id=?", [$id, $company_id], 'ii');
        if (!$emp) json_response(['error' => 'Not found'], 404);
        json_response(['data' => $emp]);
    }

    $page = intval($_GET['page'] ?? 1);
    $search = $_GET['search'] ?? '';
    $query = "SELECT e.id, e.employee_code, e.first_name, e.last_name, e.email, e.phone, d.name as department, des.name as designation, e.employment_status FROM employees e LEFT JOIN departments d ON e.department_id=d.id LEFT JOIN designations des ON e.designation_id=des.id WHERE e.company_id=? AND e.is_active=1";
    $params = [$company_id]; $types = 'i';
    if ($search) { $s = "%$search%"; $query .= " AND (e.first_name LIKE ? OR e.last_name LIKE ? OR e.email LIKE ?)"; $params = array_merge($params, [$s,$s,$s]); $types .= 'sss'; }
    $query .= " ORDER BY e.first_name";
    $pagination = paginate($conn, $query, $params, $types, $page, 25);
    json_response(['data' => $pagination['data'], 'total' => $pagination['total'], 'page' => $pagination['current'], 'pages' => $pagination['pages']]);
}

json_response(['error' => 'Method not allowed'], 405);
