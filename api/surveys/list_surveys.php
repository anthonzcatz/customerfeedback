<?php
// List all published surveys
header('Content-Type: application/json');
require_once '../../src/db_config.php';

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
    $limit = isset($_GET['limit']) ? min(50, max(5, (int)$_GET['limit'])) : 10;
    $offset = ($page - 1) * $limit;
    
    // Get search parameter
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    
    // Build query
    $whereClause = "WHERE status = 'published'";
    $params = [];
    $types = '';
    
    if (!empty($search)) {
        $whereClause .= " AND (title LIKE ? OR description LIKE ?)";
        $searchParam = '%' . $search . '%';
        $params[] = $searchParam;
        $params[] = $searchParam;
        $types .= 'ss';
    }
    
    // Get total count
    $countSql = "SELECT COUNT(*) as total FROM surveys $whereClause";
    if (!empty($params)) {
        $countStmt = $conn->prepare($countSql);
        $countStmt->bind_param($types, ...$params);
        $countStmt->execute();
        $countResult = $countStmt->get_result();
        $total = $countResult->fetch_assoc()['total'];
        $countStmt->close();
    } else {
        $countResult = $conn->query($countSql);
        $total = $countResult->fetch_assoc()['total'];
    }
    
    // Get surveys with pagination
    $sql = "SELECT survey_id, title, description, slug, created_at, updated_at 
            FROM surveys 
            $whereClause 
            ORDER BY updated_at DESC, created_at DESC 
            LIMIT ? OFFSET ?";
    
    $allParams = array_merge($params, [$limit, $offset]);
    $allTypes = $types . 'ii';
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($allTypes, ...$allParams);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $surveys = [];
    while ($row = $result->fetch_assoc()) {
        // Get question count for each survey
        $qStmt = $conn->prepare("SELECT COUNT(*) as question_count FROM survey_questions WHERE survey_id = ?");
        $qStmt->bind_param('i', $row['survey_id']);
        $qStmt->execute();
        $qResult = $qStmt->get_result();
        $row['question_count'] = $qResult->fetch_assoc()['question_count'];
        $qStmt->close();
        
        $surveys[] = $row;
    }
    $stmt->close();
    
    // Calculate pagination info
    $totalPages = ceil($total / $limit);
    $hasNext = $page < $totalPages;
    $hasPrev = $page > 1;
    
    send_response(true, 'Surveys loaded successfully.', [
        'surveys' => $surveys,
        'pagination' => [
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_items' => (int)$total,
            'items_per_page' => $limit,
            'has_next' => $hasNext,
            'has_previous' => $hasPrev
        ]
    ]);
    
} catch (Throwable $e) {
    error_log('list_surveys error: ' . $e->getMessage());
    send_response(false, 'Server error.', null, 500);
}

$conn->close();
?>
