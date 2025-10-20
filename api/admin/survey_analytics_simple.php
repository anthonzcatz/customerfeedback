<?php
/**
 * Admin API: Simple survey analytics (fallback version)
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
    // Get filter parameters
    $survey_filter = isset($_GET['survey']) ? (int)$_GET['survey'] : null;
    $date_from = isset($_GET['date_from']) ? $_GET['date_from'] : date('Y-m-01');
    $date_to = isset($_GET['date_to']) ? $_GET['date_to'] : date('Y-m-d');
    
    // Build WHERE clause
    $where_clause = "WHERE sr.submitted_at BETWEEN ? AND ?";
    $params = [$date_from . ' 00:00:00', $date_to . ' 23:59:59'];
    $types = 'ss';
    
    if ($survey_filter) {
        $where_clause .= " AND sr.survey_id = ?";
        $params[] = $survey_filter;
        $types .= 'i';
    }
    
    // Get basic statistics
    $stats_sql = "SELECT 
        COUNT(DISTINCT sr.response_id) as total_responses,
        COUNT(DISTINCT sq.question_id) as total_questions
        FROM survey_responses sr
        LEFT JOIN survey_questions sq ON sr.survey_id = sq.survey_id
        $where_clause";
    
    $stmt = $conn->prepare($stats_sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $stats = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    // Get question types
    $types_sql = "SELECT 
        sq.type,
        COUNT(*) as count
        FROM survey_questions sq
        JOIN survey_responses sr ON sq.survey_id = sr.survey_id
        $where_clause
        GROUP BY sq.type";
    
    $stmt = $conn->prepare($types_sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $types_result = $stmt->get_result();
    
    $question_types = [];
    while ($row = $types_result->fetch_assoc()) {
        $question_types[] = $row;
    }
    $stmt->close();
    
    // Get simple question analytics
    $questions_sql = "SELECT 
        sq.question_id,
        sq.question_text,
        sq.type,
        COUNT(DISTINCT sr.response_id) as total_responses,
        COUNT(sa.answer_id) as total_answers
        FROM survey_questions sq
        JOIN survey_responses sr ON sq.survey_id = sr.survey_id
        LEFT JOIN survey_answers sa ON sq.question_id = sa.question_id AND sr.response_id = sa.response_id
        $where_clause
        GROUP BY sq.question_id, sq.question_text, sq.type
        ORDER BY sq.question_id";
    
    $stmt = $conn->prepare($questions_sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $questions_result = $stmt->get_result();
    
    $questions_analytics = [];
    while ($question = $questions_result->fetch_assoc()) {
        $answer_rate = 0;
        $skipped = 0;
        if ($question['total_responses'] > 0) {
            $answer_rate = round(($question['total_answers'] / $question['total_responses']) * 100, 1);
            $skipped = $question['total_responses'] - $question['total_answers'];
        }
        
        $questions_analytics[] = [
            'question_id' => $question['question_id'],
            'question_text' => $question['question_text'],
            'type' => $question['type'],
            'total_responses' => $question['total_responses'],
            'total_answers' => $question['total_answers'],
            'skipped' => $skipped,
            'answer_rate' => $answer_rate,
            'answer_distribution' => []
        ];
    }
    $stmt->close();
    
    // Get surveys list
    $surveys_sql = "SELECT survey_id, title, status FROM surveys ORDER BY created_at DESC";
    $surveys_result = $conn->query($surveys_sql);
    
    $surveys = [];
    while ($row = $surveys_result->fetch_assoc()) {
        $surveys[] = $row;
    }
    
    send_response(true, 'Simple analytics loaded successfully.', [
        'total_responses' => $stats['total_responses'],
        'total_questions' => $stats['total_questions'],
        'completion_rate' => 0,
        'question_types_distribution' => $question_types,
        'questions_analytics' => $questions_analytics,
        'insights' => [],
        'surveys' => $surveys
    ]);
    
} catch (Throwable $e) {
    error_log('Simple survey analytics error: ' . $e->getMessage());
    send_response(false, 'Server error: ' . $e->getMessage(), null, 500);
}

$conn->close();
?>
