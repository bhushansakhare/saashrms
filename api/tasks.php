<?php
require_once __DIR__ . '/index.php';
$user = api_auth($conn);
$company_id = $user['company_id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = intval($_GET['id'] ?? 0);
    if ($id) {
        $task = db_query_one($conn, "SELECT t.*, CONCAT(a.first_name,' ',a.last_name) as assignee FROM tasks t LEFT JOIN employees a ON t.assigned_to=a.id WHERE t.id=? AND t.company_id=?", [$id, $company_id], 'ii');
        if (!$task) json_response(['error' => 'Not found'], 404);
        json_response(['data' => $task]);
    }

    $status = $_GET['status'] ?? '';
    $assigned_to = intval($_GET['assigned_to'] ?? 0);
    $query = "SELECT t.id, t.title, t.priority, t.status, t.progress, t.due_date, CONCAT(a.first_name,' ',a.last_name) as assignee FROM tasks t LEFT JOIN employees a ON t.assigned_to=a.id WHERE t.company_id=?";
    $params = [$company_id]; $types = 'i';
    if ($status) { $query .= " AND t.status=?"; $params[] = $status; $types .= 's'; }
    if ($assigned_to) { $query .= " AND t.assigned_to=?"; $params[] = $assigned_to; $types .= 'i'; }
    $query .= " ORDER BY t.created_at DESC";
    $data = db_query($conn, $query, $params, $types);
    json_response(['data' => $data]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $title = $input['title'] ?? '';
    if (!$title) json_response(['error' => 'title required'], 400);
    $desc = $input['description'] ?? '';
    $assigned_to = intval($input['assigned_to'] ?? 0) ?: null;
    $priority = $input['priority'] ?? 'medium';
    $due = $input['due_date'] ?? null;

    $stmt = mysqli_prepare($conn, "INSERT INTO tasks (company_id, title, description, assigned_to, priority, due_date, status, progress, created_by, created_at) VALUES (?,?,?,?,?,?,'pending',0,?,NOW())");
    $created_by = $user['id'];
    mysqli_stmt_bind_param($stmt, "ississi", $company_id, $title, $desc, $assigned_to, $priority, $due, $created_by);
    mysqli_stmt_execute($stmt);
    $task_id = mysqli_stmt_insert_id($stmt);
    mysqli_stmt_close($stmt);
    json_response(['success' => true, 'id' => $task_id], 201);
}

if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $input = json_decode(file_get_contents('php://input'), true);
    $id = intval($input['id'] ?? $_GET['id'] ?? 0);
    if (!$id) json_response(['error' => 'id required'], 400);

    $fields = []; $params = []; $types = '';
    foreach (['title'=>'s','description'=>'s','status'=>'s','priority'=>'s','progress'=>'i','due_date'=>'s'] as $f => $t) {
        if (isset($input[$f])) { $fields[] = "$f=?"; $params[] = $input[$f]; $types .= $t; }
    }
    if (empty($fields)) json_response(['error' => 'No fields to update'], 400);

    $params[] = $id; $types .= 'i';
    $params[] = $company_id; $types .= 'i';
    $stmt = mysqli_prepare($conn, "UPDATE tasks SET " . implode(',', $fields) . ", updated_at=NOW() WHERE id=? AND company_id=?");
    mysqli_stmt_bind_param($stmt, $types, ...$params);
    mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
    json_response(['success' => true]);
}

json_response(['error' => 'Method not allowed'], 405);
