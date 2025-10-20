<?php
/**
 * Admin API: Get survey analytics and statistics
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
    // Get date range filters
    $date_from = isset($_GET['date_from']) ? $_GET['date_from'] : date('Y-m-01');
    $date_to = isset($_GET['date_to']) ? $_GET['date_to'] : date('Y-m-d');
    $survey_filter = isset($_GET['survey']) ? (int)$_GET['survey'] : null;
    
    // Validate dates
    if (!empty($date_from) && !empty($date_to)) {
        if (strtotime($date_from) > strtotime($date_to)) {
            $date_from = $date_to;
        }
    }
    
    // Build WHERE clause for date range
    $where_clause = "WHERE s.created_at BETWEEN ? AND ?";
    $params = [$date_from . ' 00:00:00', $date_to . ' 23:59:59'];
    $types = 'ss';
    
    if ($survey_filter) {
        $where_clause .= " AND s.survey_id = ?";
        $params[] = $survey_filter;
        $types .= 'i';
    }
    
    // Overall survey statistics
    $stats_sql = "SELECT 
        COUNT(DISTINCT s.survey_id) as total_surveys,
        COUNT(DISTINCT sr.response_id) as total_responses,
        COUNT(DISTINCT sa.answer_id) as total_answers,
        AVG(CASE WHEN sa.answer_value IS NOT NULL THEN sa.answer_value END) as avg_rating,
        COUNT(DISTINCT CASE WHEN s.status = 'published' THEN s.survey_id END) as published_surveys,
        COUNT(DISTINCT CASE WHEN s.status = 'draft' THEN s.survey_id END) as draft_surveys,
        COUNT(DISTINCT CASE WHEN s.status = 'archived' THEN s.survey_id END) as archived_surveys
        FROM surveys s
        LEFT JOIN survey_responses sr ON s.survey_id = sr.survey_id
        LEFT JOIN survey_answers sa ON sr.response_id = sa.response_id
        $where_clause";
    
    $stmt = $conn->prepare($stats_sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $stats = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    // Response rate by survey
    $response_rate_sql = "SELECT 
        s.survey_id,
        s.title,
        s.status,
        COUNT(DISTINCT sr.response_id) as response_count,
        COUNT(DISTINCT sq.question_id) as question_count,
        ROUND(COUNT(DISTINCT sr.response_id) / GREATEST(COUNT(DISTINCT sq.question_id), 1) * 100, 2) as response_rate
        FROM surveys s
        LEFT JOIN survey_questions sq ON s.survey_id = sq.survey_id
        LEFT JOIN survey_responses sr ON s.survey_id = sr.survey_id
        $where_clause
        GROUP BY s.survey_id, s.title, s.status
        ORDER BY response_count DESC";
    
    $stmt = $conn->prepare($response_rate_sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $response_rates = $stmt->get_result();
    
    $response_rates_data = [];
    while ($row = $response_rates->fetch_assoc()) {
        $response_rates_data[] = $row;
    }
    $stmt->close();
    
    // Question type distribution
    $question_types_sql = "SELECT 
        sq.type,
        COUNT(*) as count,
        ROUND(COUNT(*) * 100.0 / (SELECT COUNT(*) FROM survey_questions sq2 
            JOIN surveys s2 ON sq2.survey_id = s2.survey_id WHERE s2.created_at BETWEEN ? AND ?), 2) as percentage
        FROM survey_questions sq
        JOIN surveys s ON sq.survey_id = s.survey_id
        $where_clause
        GROUP BY sq.type
        ORDER BY count DESC";
    
    $stmt = $conn->prepare($question_types_sql);
    $question_types_params = array_merge($params, [$date_from . ' 00:00:00', $date_to . ' 23:59:59']);
    $question_types_types = $types . 'ss';
    $stmt->bind_param($question_types_types, ...$question_types_params);
    $stmt->execute();
    $question_types = $stmt->get_result();
    
    $question_types_data = [];
    while ($row = $question_types->fetch_assoc()) {
        $question_types_data[] = $row;
    }
    $stmt->close();
    
    // Recent responses
    $recent_responses_sql = "SELECT 
        sr.response_id,
        sr.respondent_name,
        sr.respondent_email,
        sr.submitted_at,
        s.title as survey_title,
        COUNT(sa.answer_id) as answers_count
        FROM survey_responses sr
        JOIN surveys s ON sr.survey_id = s.survey_id
        LEFT JOIN survey_answers sa ON sr.response_id = sa.response_id
        $where_clause
        GROUP BY sr.response_id, sr.respondent_name, sr.respondent_email, sr.submitted_at, s.title
        ORDER BY sr.submitted_at DESC
        LIMIT 10";
    
    $stmt = $conn->prepare($recent_responses_sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $recent_responses = $stmt->get_result();
    
    $recent_responses_data = [];
    while ($row = $recent_responses->fetch_assoc()) {
        $recent_responses_data[] = $row;
    }
    $stmt->close();
    
    // Monthly response trends
    $trends_sql = "SELECT 
        DATE_FORMAT(sr.submitted_at, '%Y-%m') as month,
        COUNT(DISTINCT sr.response_id) as response_count,
        COUNT(DISTINCT sr.survey_id) as surveys_responded
        FROM survey_responses sr
        JOIN surveys s ON sr.survey_id = s.survey_id
        WHERE sr.submitted_at BETWEEN ? AND ?
        GROUP BY DATE_FORMAT(sr.submitted_at, '%Y-%m')
        ORDER BY month DESC
        LIMIT 12";
    
    $stmt = $conn->prepare($trends_sql);
    $trends_date_from = $date_from . ' 00:00:00';
    $trends_date_to = $date_to . ' 23:59:59';
    $stmt->bind_param('ss', $trends_date_from, $trends_date_to);
    $stmt->execute();
    $trends = $stmt->get_result();
    
    $trends_data = [];
    while ($row = $trends->fetch_assoc()) {
        $trends_data[] = $row;
    }
    $stmt->close();
    
    // Get survey list for filters
    $surveys_sql = "SELECT survey_id, title, status FROM surveys ORDER BY created_at DESC";
    $surveys_result = $conn->query($surveys_sql);
    
    $surveys_data = [];
    while ($row = $surveys_result->fetch_assoc()) {
        $surveys_data[] = $row;
    }
    
    send_response(true, 'Analytics data loaded successfully.', [
        'statistics' => $stats,
        'response_rates' => $response_rates_data,
        'question_types' => $question_types_data,
        'recent_responses' => $recent_responses_data,
        'trends' => $trends_data,
        'surveys' => $surveys_data,
        'filters' => [
            'date_from' => $date_from,
            'date_to' => $date_to,
            'survey_id' => $survey_filter
        ]
    ]);
    
} catch (Throwable $e) {
    error_log('admin survey_analytics error: ' . $e->getMessage());
    send_response(false, 'Server error.', null, 500);
}

$conn->close();
?>
