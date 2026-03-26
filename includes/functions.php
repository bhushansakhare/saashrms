<?php
/**
 * Helper functions: pagination, flash messages, formatting
 */

function paginate($conn, $query, $params = [], $types = '', $page = 1, $per_page = null) {
    if ($per_page === null) $per_page = RECORDS_PER_PAGE;
    $page = max(1, intval($page));
    $per_page = max(1, intval($per_page));

    // Count total records using subquery
    $count_query = "SELECT COUNT(*) as total FROM ($query) AS count_table";
    $stmt = mysqli_prepare($conn, $count_query);
    if ($stmt && !empty($types) && !empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    $total = $row['total'] ?? 0;
    mysqli_stmt_close($stmt);

    $total_pages = ceil($total / $per_page);
    $offset = ($page - 1) * $per_page;

    // Fetch paginated records
    $data_query = $query . " LIMIT ? OFFSET ?";
    $data_params = $params;
    $data_params[] = $per_page;
    $data_params[] = $offset;
    $data_types = $types . 'ii';

    $stmt = mysqli_prepare($conn, $data_query);
    if ($stmt && !empty($data_types)) {
        mysqli_stmt_bind_param($stmt, $data_types, ...$data_params);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    mysqli_stmt_close($stmt);

    return [
        'data' => $data,
        'total' => $total,
        'pages' => $total_pages,
        'current' => $page,
        'per_page' => $per_page
    ];
}

function render_pagination($pagination, $url) {
    if ($pagination['pages'] <= 1) return '';
    $html = '<div class="pagination">';
    $base = strpos($url, '?') !== false ? $url . '&' : $url . '?';

    if ($pagination['current'] > 1) {
        $html .= '<a href="' . $base . 'page=' . ($pagination['current'] - 1) . '" class="page-link">&laquo; Prev</a>';
    }
    $start = max(1, $pagination['current'] - 2);
    $end = min($pagination['pages'], $pagination['current'] + 2);
    if ($start > 1) {
        $html .= '<a href="' . $base . 'page=1" class="page-link">1</a>';
        if ($start > 2) $html .= '<span class="page-link disabled">...</span>';
    }
    for ($i = $start; $i <= $end; $i++) {
        $active = $i === $pagination['current'] ? ' active' : '';
        $html .= '<a href="' . $base . 'page=' . $i . '" class="page-link' . $active . '">' . $i . '</a>';
    }
    if ($end < $pagination['pages']) {
        if ($end < $pagination['pages'] - 1) $html .= '<span class="page-link disabled">...</span>';
        $html .= '<a href="' . $base . 'page=' . $pagination['pages'] . '" class="page-link">' . $pagination['pages'] . '</a>';
    }
    if ($pagination['current'] < $pagination['pages']) {
        $html .= '<a href="' . $base . 'page=' . ($pagination['current'] + 1) . '" class="page-link">Next &raquo;</a>';
    }
    $html .= '</div>';
    return $html;
}

function flash($type, $message) {
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function display_flash() {
    if (empty($_SESSION['flash'])) return '';
    $html = '';
    foreach ($_SESSION['flash'] as $msg) {
        $type = $msg['type'] === 'error' ? 'danger' : $msg['type'];
        $html .= '<div class="alert alert-' . $type . '">';
        $html .= '<span>' . sanitize_output($msg['message']) . '</span>';
        $html .= '<button class="alert-close" onclick="this.parentElement.remove()">&times;</button>';
        $html .= '</div>';
    }
    unset($_SESSION['flash']);
    return $html;
}

function format_date($date, $format = 'd M Y') {
    if (empty($date) || $date === '0000-00-00') return '-';
    return date($format, strtotime($date));
}

function format_datetime($datetime) {
    if (empty($datetime)) return '-';
    return date('d M Y h:i A', strtotime($datetime));
}

function format_currency($amount) {
    return '₹' . number_format((float)$amount, 2);
}

function format_number($num) {
    return number_format((float)$num);
}

function generate_employee_code($conn, $company_id) {
    // Find the highest numeric suffix among EMP0001-style codes to avoid collision
    $stmt = mysqli_prepare($conn, "SELECT MAX(CAST(SUBSTRING(employee_code, 4) AS UNSIGNED)) as max_num FROM employees WHERE company_id = ? AND employee_code REGEXP '^EMP[0-9]+$'");
    mysqli_stmt_bind_param($stmt, "i", $company_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    $next = ($row && $row['max_num'] !== null) ? intval($row['max_num']) + 1 : 1;
    return 'EMP' . str_pad($next, 4, '0', STR_PAD_LEFT);
}

function get_company_setting($conn, $company_id, $key, $default = null) {
    $stmt = mysqli_prepare($conn, "SELECT setting_value FROM company_settings WHERE company_id = ? AND setting_key = ?");
    mysqli_stmt_bind_param($stmt, "is", $company_id, $key);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $row ? $row['setting_value'] : $default;
}

function set_company_setting($conn, $company_id, $key, $value) {
    $stmt = mysqli_prepare($conn, "INSERT INTO company_settings (company_id, setting_key, setting_value, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW()) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = NOW()");
    mysqli_stmt_bind_param($stmt, "iss", $company_id, $key, $value);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function is_ajax_request() {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

function json_response($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function get_time_ago($datetime) {
    $now = time();
    $diff = $now - strtotime($datetime);
    if ($diff < 60) return 'just now';
    if ($diff < 3600) return floor($diff / 60) . 'm ago';
    if ($diff < 86400) return floor($diff / 3600) . 'h ago';
    if ($diff < 604800) return floor($diff / 86400) . 'd ago';
    return format_date($datetime);
}

function get_initials($name) {
    $parts = explode(' ', trim($name));
    $initials = '';
    foreach ($parts as $part) {
        if (!empty($part)) $initials .= strtoupper($part[0]);
    }
    return substr($initials, 0, 2);
}

function truncate_text($text, $length = 100) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

function get_months() {
    return [1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April', 5 => 'May', 6 => 'June',
        7 => 'July', 8 => 'August', 9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'];
}

function get_financial_year() {
    $month = (int)date('n');
    $year = (int)date('Y');
    if ($month >= 4) {
        return $year . '-' . ($year + 1);
    }
    return ($year - 1) . '-' . $year;
}

function number_to_words($number) {
    $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten',
        'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
    $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

    $number = (int)$number;
    if ($number === 0) return 'Zero';
    if ($number < 0) return 'Minus ' . number_to_words(abs($number));

    $words = '';
    if (($lakh = floor($number / 100000)) > 0) {
        $words .= number_to_words($lakh) . ' Lakh ';
        $number %= 100000;
    }
    if (($thousand = floor($number / 1000)) > 0) {
        $words .= number_to_words($thousand) . ' Thousand ';
        $number %= 1000;
    }
    if (($hundred = floor($number / 100)) > 0) {
        $words .= $ones[$hundred] . ' Hundred ';
        $number %= 100;
    }
    if ($number > 0) {
        if ($words !== '') $words .= 'and ';
        if ($number < 20) {
            $words .= $ones[$number];
        } else {
            $words .= $tens[floor($number / 10)];
            if ($number % 10 > 0) {
                $words .= ' ' . $ones[$number % 10];
            }
        }
    }
    return trim($words);
}

function db_query($conn, $query, $params = [], $types = '') {
    $stmt = mysqli_prepare($conn, $query);
    if (!$stmt) return false;
    if (!empty($types) && !empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($result) {
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        mysqli_stmt_close($stmt);
        return $data;
    }
    $affected = mysqli_stmt_affected_rows($stmt);
    $insert_id = mysqli_stmt_insert_id($stmt);
    mysqli_stmt_close($stmt);
    return ['affected_rows' => $affected, 'insert_id' => $insert_id];
}

function db_query_one($conn, $query, $params = [], $types = '') {
    $result = db_query($conn, $query, $params, $types);
    if (is_array($result) && !empty($result) && isset($result[0])) {
        return $result[0];
    }
    return null;
}
