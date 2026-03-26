<?php
require_once __DIR__ . '/../includes/init.php';

header('Content-Type: application/json');

$user_id = null;
if (is_logged_in()) {
    $user_id = get_user_id();
} else {
    $headers = getallheaders();
    $token = isset($headers['Authorization']) ? str_replace('Bearer ', '', $headers['Authorization']) : '';
    if ($token) {
        $user = db_query_one($conn, "SELECT id FROM users WHERE api_token=? AND is_active=1", [$token], 's');
        if ($user) $user_id = $user['id'];
    }
}

if (!$user_id) { json_response(['success' => false, 'error' => 'Unauthorized'], 401); }

// Mark single notification as read
if (isset($_GET['mark_read'])) {
    $notif_id = intval($_GET['mark_read']);
    $stmt = mysqli_prepare($conn, "UPDATE notifications SET is_read=1 WHERE id=? AND user_id=?");
    mysqli_stmt_bind_param($stmt, "ii", $notif_id, $user_id);
    mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
    json_response(['success' => true]);
}

// Mark all as read
if (isset($_GET['mark_all_read'])) {
    $stmt = mysqli_prepare($conn, "UPDATE notifications SET is_read=1 WHERE user_id=? AND is_read=0");
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
    json_response(['success' => true]);
}

// GET - Fetch notifications
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $rows = db_query($conn, "SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT 20", [$user_id], 'i');
    $unread = db_query_one($conn, "SELECT COUNT(*) as c FROM notifications WHERE user_id=? AND is_read=0", [$user_id], 'i');
    $unread_count = $unread ? intval($unread['c']) : 0;

    $notifications = [];
    if ($rows && is_array($rows)) {
        foreach ($rows as $n) {
            $notifications[] = [
                'id' => $n['id'],
                'title' => $n['title'],
                'message' => $n['message'],
                'type' => $n['type'],
                'module' => $n['module'] ?? '',
                'is_read' => $n['is_read'],
                'time_ago' => get_time_ago($n['created_at']),
                'created_at' => $n['created_at']
            ];
        }
    }

    json_response([
        'success' => true,
        'notifications' => $notifications,
        'unread_count' => $unread_count
    ]);
}

// POST - mark read via JSON body
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $input['action'] ?? '';

    if ($action === 'mark_read') {
        $notif_id = intval($input['id'] ?? 0);
        if ($notif_id) {
            $stmt = mysqli_prepare($conn, "UPDATE notifications SET is_read=1 WHERE id=? AND user_id=?");
            mysqli_stmt_bind_param($stmt, "ii", $notif_id, $user_id);
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE notifications SET is_read=1 WHERE user_id=?");
            mysqli_stmt_bind_param($stmt, "i", $user_id);
        }
        mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        json_response(['success' => true]);
    }
}

json_response(['success' => false, 'error' => 'Method not allowed'], 405);
