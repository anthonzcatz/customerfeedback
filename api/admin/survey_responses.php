<?php
/**
 * Admin API: Get survey responses with questions and answers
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
    // Get parameters
    $survey_id = isset($_GET['survey_id']) ? (int)$_GET['survey_id'] : null;
    $response_id = isset($_GET['response_id']) ? (int)$_GET['response_id'] : null;
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $limit = isset($_GET['limit']) ? min(100, max(5, (int)$_GET['limit'])) : 20;
    $offset = ($page - 1) * $limit;
    
    if ($response_id) {
        // Get specific response with all answers
        $response_sql = "SELECT 
            sr.*, 
            s.title as survey_title,
            s.description as survey_description
            FROM survey_responses sr
            JOIN surveys s ON sr.survey_id = s.survey_id
            WHERE sr.response_id = ?";
        
        $stmt = $conn->prepare($response_sql);
        $stmt->bind_param('i', $response_id);
        $stmt->execute();
        $response = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        
        if (!$response) {
            send_response(false, 'Response not found.', null, 404);
        }
        
        // Get questions and answers for this response
        $qa_sql = "SELECT 
            sq.question_id,
            sq.question_text,
            sq.type as question_type,
            sq.options_json,
            sa.answer_value,
            sa.answer_text,
            sa.answer_id
            FROM survey_questions sq
            LEFT JOIN survey_answers sa ON sq.question_id = sa.question_id AND sa.response_id = ?
            WHERE sq.survey_id = ?
            ORDER BY sq.position ASC, sq.question_id ASC";
        
        $stmt = $conn->prepare($qa_sql);
        $stmt->bind_param('ii', $response_id, $response['survey_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $questions_answers = [];
        while ($row = $result->fetch_assoc()) {
            $questions_answers[] = $row;
        }
        $stmt->close();
        
        send_response(true, 'Response details loaded.', [
            'response' => $response,
            'questions_answers' => $questions_answers
        ]);
        
    } else if ($survey_id) {
        // Get all responses for a specific survey
        $where_sql = "WHERE sr.survey_id = ?";
        $params = [$survey_id];
        $types = 'i';
        
        // Get total count
        $count_sql = "SELECT COUNT(*) as total FROM survey_responses sr $where_sql";
        $count_stmt = $conn->prepare($count_sql);
        $count_stmt->bind_param($types, ...$params);
        $count_stmt->execute();
        $total_records = $count_stmt->get_result()->fetch_assoc()['total'];
        $count_stmt->close();
        
        // Get responses with survey info
        $responses_sql = "SELECT 
            sr.*,
            s.title as survey_title,
            COUNT(sa.answer_id) as answers_count
            FROM survey_responses sr
            JOIN surveys s ON sr.survey_id = s.survey_id
            LEFT JOIN survey_answers sa ON sr.response_id = sa.response_id
            $where_sql
            GROUP BY sr.response_id
            ORDER BY sr.submitted_at DESC
            LIMIT ? OFFSET ?";
        
        $all_params = array_merge($params, [$limit, $offset]);
        $all_types = $types . 'ii';
        
        $stmt = $conn->prepare($responses_sql);
        $stmt->bind_param($all_types, ...$all_params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $responses = [];
        while ($row = $result->fetch_assoc()) {
            $responses[] = $row;
        }
        $stmt->close();
        
        // Get survey questions
        $questions_sql = "SELECT 
            question_id,
            question_text,
            type,
            options_json,
            position
            FROM survey_questions 
            WHERE survey_id = ? 
            ORDER BY position ASC, question_id ASC";
        
        $stmt = $conn->prepare($questions_sql);
        $stmt->bind_param('i', $survey_id);
        $stmt->execute();
        $questions_result = $stmt->get_result();
        
        $questions = [];
        while ($row = $questions_result->fetch_assoc()) {
            $questions[] = $row;
        }
        $stmt->close();
        
        $total_pages = ceil($total_records / $limit);
        
        // Get surveys list for dropdown
        $surveys_sql = "SELECT survey_id, title, status FROM surveys ORDER BY created_at DESC";
        $surveys_result = $conn->query($surveys_sql);
        
        $surveys = [];
        while ($row = $surveys_result->fetch_assoc()) {
            $surveys[] = $row;
        }
        
        send_response(true, 'Survey responses loaded.', [
            'responses' => $responses,
            'questions' => $questions,
            'surveys' => $surveys,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $total_pages,
                'total_items' => (int)$total_records,
                'items_per_page' => $limit,
                'has_next' => $page < $total_pages,
                'has_previous' => $page > 1
            ]
        ]);
        
    } else {
        // Get all responses across all surveys with optional filtering
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $limit = isset($_GET['limit']) ? min(100, max(5, (int)$_GET['limit'])) : 20;
        $offset = ($page - 1) * $limit;
        
        // Get filter parameters
        $survey_filter = isset($_GET['survey']) ? (int)$_GET['survey'] : null;
        $search_filter = isset($_GET['search']) ? trim($_GET['search']) : '';
        
        // Build WHERE clause for filtering
        $where_clauses = [];
        $params = [];
        $types = '';
        
        if ($survey_filter) {
            $where_clauses[] = "sr.survey_id = ?";
            $params[] = $survey_filter;
            $types .= 'i';
        }
        
        if (!empty($search_filter)) {
            $where_clauses[] = "(sr.respondent_name LIKE ? OR sr.respondent_email LIKE ?)";
            $search_term = "%$search_filter%";
            $params[] = $search_term;
            $params[] = $search_term;
            $types .= 'ss';
        }
        
        $where_sql = !empty($where_clauses) ? "WHERE " . implode(" AND ", $where_clauses) : "";
        
        // Get total count with filters
        $count_sql = "SELECT COUNT(*) as total FROM survey_responses sr $where_sql";
        if (!empty($params)) {
            $count_stmt = $conn->prepare($count_sql);
            $count_stmt->bind_param($types, ...$params);
            $count_stmt->execute();
            $total_records = $count_stmt->get_result()->fetch_assoc()['total'];
            $count_stmt->close();
        } else {
            $count_result = $conn->query($count_sql);
            $total_records = $count_result->fetch_assoc()['total'];
        }
        
        // Get responses with filters
        $responses_sql = "SELECT 
            sr.*,
            s.title as survey_title,
            s.description as survey_description,
            COUNT(sa.answer_id) as answers_count
            FROM survey_responses sr
            JOIN surveys s ON sr.survey_id = s.survey_id
            LEFT JOIN survey_answers sa ON sr.response_id = sa.response_id
            $where_sql
            GROUP BY sr.response_id
            ORDER BY sr.submitted_at DESC
            LIMIT ? OFFSET ?";
        
        $all_params = array_merge($params, [$limit, $offset]);
        $all_types = $types . 'ii';
        
        $stmt = $conn->prepare($responses_sql);
        $stmt->bind_param($all_types, ...$all_params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $responses = [];
        while ($row = $result->fetch_assoc()) {
            $responses[] = $row;
        }
        $stmt->close();
        
        $total_pages = ceil($total_records / $limit);
        
        // Get surveys list for dropdown
        $surveys_sql = "SELECT survey_id, title, status FROM surveys ORDER BY created_at DESC";
        $surveys_result = $conn->query($surveys_sql);
        
        $surveys = [];
        while ($row = $surveys_result->fetch_assoc()) {
            $surveys[] = $row;
        }
        
        send_response(true, 'All survey responses loaded.', [
            'responses' => $responses,
            'surveys' => $surveys,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $total_pages,
                'total_items' => (int)$total_records,
                'items_per_page' => $limit,
                'has_next' => $page < $total_pages,
                'has_previous' => $page > 1
            ]
        ]);
    }
    
} catch (Throwable $e) {
    error_log('admin survey_responses error: ' . $e->getMessage());
    send_response(false, 'Server error.', null, 500);
}

$conn->close();
?>
