<?php
/**
 * Admin API: Get feedback list with pagination and filtering
 */

header('Content-Type: application/json');
require_once '../../src/db_config.php';
require_once '../../src/auth_helper.php';

// Check if user is logged in
requireAuth();

function send_response($success, $message, $data = null, $http_code = 200) {
    http_response_code($http_code);
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data,
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    exit;
}

try {
    // Get pagination parameters
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $limit = isset($_GET['limit']) ? min(100, max(5, (int)$_GET['limit'])) : 20;
    $offset = ($page - 1) * $limit;
    
    // Get filter parameters
    $status_filter = isset($_GET['status']) ? trim($_GET['status']) : '';
    $priority_filter = isset($_GET['priority']) ? trim($_GET['priority']) : '';
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    
    // Build WHERE clause
    $where_clauses = [];
    $params = [];
    $types = '';
    
    if (!empty($status_filter)) {
        $where_clauses[] = "status = ?";
        $params[] = $status_filter;
        $types .= 's';
    }
    
    if (!empty($priority_filter)) {
        $where_clauses[] = "priority = ?";
        $params[] = $priority_filter;
        $types .= 's';
    }
    
    if (!empty($search)) {
        $where_clauses[] = "(full_name LIKE ? OR email LIKE ? OR subject LIKE ? OR message LIKE ?)";
        $search_term = "%$search%";
        $params[] = $search_term;
        $params[] = $search_term;
        $params[] = $search_term;
        $params[] = $search_term;
        $types .= 'ssss';
    }
    
    $where_sql = !empty($where_clauses) ? "WHERE " . implode(" AND ", $where_clauses) : "";
    
    // Get total count
    $count_sql = "SELECT COUNT(*) as total FROM customer_feedback $where_sql";
    $count_stmt = $conn->prepare($count_sql);
    if (!empty($params)) {
        $count_stmt->bind_param($types, ...$params);
    }
    $count_stmt->execute();
    $total_records = $count_stmt->get_result()->fetch_assoc()['total'];
    $count_stmt->close();
    
    // Get feedback records
    $sql = "SELECT * FROM customer_feedback $where_sql ORDER BY created_at DESC LIMIT ? OFFSET ?";
    $all_params = array_merge($params, [$limit, $offset]);
    $all_types = $types . 'ii';
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($all_types, ...$all_params);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $feedback = [];
    while ($row = $result->fetch_assoc()) {
        $feedback[] = $row;
    }
    $stmt->close();
    
    // Get statistics
    $stats_sql = "SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'new' THEN 1 ELSE 0 END) as new_count,
        SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_count,
        SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) as resolved_count,
        SUM(CASE WHEN status = 'closed' THEN 1 ELSE 0 END) as closed_count
        FROM customer_feedback";
    $stats_result = $conn->query($stats_sql);
    $stats = $stats_result->fetch_assoc();
    
    // Calculate pagination info
    $total_pages = ceil($total_records / $limit);
    
    send_response(true, 'Feedback data loaded successfully.', [
        'feedback' => $feedback,
        'statistics' => $stats,
        'pagination' => [
            'current_page' => $page,
            'total_pages' => $total_pages,
            'total_items' => (int)$total_records,
            'items_per_page' => $limit,
            'has_next' => $page < $total_pages,
            'has_previous' => $page > 1
        ]
    ]);
    
} catch (Throwable $e) {
    error_log('admin feedback_list error: ' . $e->getMessage());
    send_response(false, 'Server error.', null, 500);
}

$conn->close();
?>
