<?php
/**
 * Admin API: Robust survey analytics (simplified but comprehensive)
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
    
    
    // Validate dates
    if (!empty($date_from) && !empty($date_to)) {
        if (strtotime($date_from) > strtotime($date_to)) {
            $date_from = $date_to;
        }
    }
    
    // Add timestamps to dates
    $date_from_full = $date_from . ' 00:00:00';
    $date_to_full = $date_to . ' 23:59:59';
    
    // Build WHERE clause for date range and survey filter
    $where_clause = "WHERE sr.submitted_at BETWEEN ? AND ?";
    
    // Get basic statistics - simplified approach
    $stats_sql = "SELECT 
        COUNT(DISTINCT sr.response_id) as total_responses,
        COUNT(DISTINCT sq.question_id) as total_questions
        FROM survey_responses sr
        LEFT JOIN survey_questions sq ON sr.survey_id = sq.survey_id
        $where_clause";
    
    if ($survey_filter) {
        $stats_sql .= " AND sr.survey_id = ?";
    }
    
    $stmt = $conn->prepare($stats_sql);
    if (!$stmt) {
        throw new Exception("Failed to prepare stats query: " . $conn->error);
    }
    
    if ($survey_filter) {
        $stmt->bind_param('ssi', $date_from_full, $date_to_full, $survey_filter);
    } else {
        $stmt->bind_param('ss', $date_from_full, $date_to_full);
    }
    
    if (!$stmt->execute()) {
        throw new Exception("Failed to execute stats query: " . $stmt->error);
    }
    $stats = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    // Calculate completion rate - simplified
    $completion_rate = 0;
    if ($stats['total_responses'] > 0 && $stats['total_questions'] > 0) {
        // Get total answers count
        $answers_sql = "SELECT COUNT(*) as total_answers FROM survey_answers sa
                      JOIN survey_responses sr ON sa.response_id = sr.response_id
                      $where_clause";
        
        if ($survey_filter) {
            $answers_sql .= " AND sr.survey_id = ?";
        }
        
        $answers_stmt = $conn->prepare($answers_sql);
        if ($answers_stmt) {
            if ($survey_filter) {
                $answers_stmt->bind_param('ssi', $date_from_full, $date_to_full, $survey_filter);
            } else {
                $answers_stmt->bind_param('ss', $date_from_full, $date_to_full);
            }
            
            if ($answers_stmt->execute()) {
                $answers_result = $answers_stmt->get_result()->fetch_assoc();
                $total_possible = $stats['total_responses'] * $stats['total_questions'];
                if ($total_possible > 0) {
                    $completion_rate = round(($answers_result['total_answers'] / $total_possible) * 100, 1);
                }
            }
            $answers_stmt->close();
        }
    }
    
    
    // Get question types distribution - simplified
    $question_types_data = [];
    $types_sql = "SELECT 
        sq.type,
        COUNT(*) as count
        FROM survey_questions sq
        JOIN survey_responses sr ON sq.survey_id = sr.survey_id
        $where_clause";
    
    if ($survey_filter) {
        $types_sql .= " AND sr.survey_id = ?";
    }
    
    $types_sql .= " GROUP BY sq.type ORDER BY count DESC";
    
    $stmt = $conn->prepare($types_sql);
    if ($stmt) {
        if ($survey_filter) {
            $stmt->bind_param('ssi', $date_from_full, $date_to_full, $survey_filter);
        } else {
            $stmt->bind_param('ss', $date_from_full, $date_to_full);
        }
        
        if ($stmt->execute()) {
            $types_result = $stmt->get_result();
            while ($row = $types_result->fetch_assoc()) {
                $question_types_data[] = $row;
            }
        }
        $stmt->close();
    }
    
    // Get question analytics - simplified approach
    $questions_analytics = [];
    $questions_sql = "SELECT 
        sq.question_id,
        sq.question_text,
        sq.type,
        sq.options_json,
        COUNT(DISTINCT sr.response_id) as total_responses,
        COUNT(sa.answer_id) as total_answers
        FROM survey_questions sq
        JOIN survey_responses sr ON sq.survey_id = sr.survey_id
        LEFT JOIN survey_answers sa ON sq.question_id = sa.question_id AND sr.response_id = sa.response_id
        $where_clause";
    
    if ($survey_filter) {
        $questions_sql .= " AND sr.survey_id = ?";
    }
    
    $questions_sql .= " GROUP BY sq.question_id, sq.question_text, sq.type, sq.options_json ORDER BY sq.question_id";
    
    $stmt = $conn->prepare($questions_sql);
    if ($stmt) {
        if ($survey_filter) {
            $stmt->bind_param('ssi', $date_from_full, $date_to_full, $survey_filter);
        } else {
            $stmt->bind_param('ss', $date_from_full, $date_to_full);
        }
        
        if ($stmt->execute()) {
            $questions_result = $stmt->get_result();
            
            while ($question = $questions_result->fetch_assoc()) {
                // Calculate basic metrics
                $answer_rate = 0;
                $skipped = 0;
                $avg_value = null;
                $min_value = null;
                $max_value = null;
                
                if ($question['total_responses'] > 0) {
                    $answer_rate = round(($question['total_answers'] / $question['total_responses']) * 100, 1);
                    $skipped = $question['total_responses'] - $question['total_answers'];
                }
                
                // Calculate average value for numeric questions
                if (in_array($question['type'], ['rating', 'number'])) {
                    $avg_sql = "SELECT 
                        AVG(CAST(sa.answer_value AS DECIMAL(10,2))) as avg_val,
                        MIN(CAST(sa.answer_value AS DECIMAL(10,2))) as min_val,
                        MAX(CAST(sa.answer_value AS DECIMAL(10,2))) as max_val
                        FROM survey_answers sa
                        JOIN survey_responses sr ON sa.response_id = sr.response_id
                        WHERE sa.question_id = ? AND sa.answer_value IS NOT NULL AND sa.answer_value != ''";
                    
                    if (!empty($date_from) && !empty($date_to)) {
                        $avg_sql .= " AND sr.submitted_at BETWEEN ? AND ?";
                    }
                    
                    $avg_stmt = $conn->prepare($avg_sql);
                    if ($avg_stmt) {
                        if (!empty($date_from) && !empty($date_to)) {
                            $avg_stmt->bind_param('iss', $question['question_id'], $date_from_full, $date_to_full);
                        } else {
                            $avg_stmt->bind_param('i', $question['question_id']);
                        }
                        
                        if ($avg_stmt->execute()) {
                            $avg_result = $avg_stmt->get_result()->fetch_assoc();
                            if ($avg_result && $avg_result['avg_val'] !== null) {
                                $avg_value = round($avg_result['avg_val'], 2);
                                $min_value = $avg_result['min_val'];
                                $max_value = $avg_result['max_val'];
                            }
                        }
                        $avg_stmt->close();
                    }
                }
                
                // Get answer distribution for this question - simplified
                $answer_distribution = [];
                
                // First try with date filter
                $dist_sql = "SELECT 
                    sa.answer_text,
                    sa.answer_value,
                    COUNT(*) as count
                    FROM survey_answers sa
                    JOIN survey_responses sr ON sa.response_id = sr.response_id
                    WHERE sa.question_id = ? AND sr.submitted_at BETWEEN ? AND ?
                    GROUP BY sa.answer_text, sa.answer_value
                    ORDER BY count DESC
                    LIMIT 10";
                
                $dist_stmt = $conn->prepare($dist_sql);
                if ($dist_stmt) {
                    $dist_stmt->bind_param('iss', $question['question_id'], $date_from_full, $date_to_full);
                    
                    if ($dist_stmt->execute()) {
                        $dist_result = $dist_stmt->get_result();
                        while ($dist_row = $dist_result->fetch_assoc()) {
                            $answer_distribution[] = $dist_row;
                        }
                    }
                    $dist_stmt->close();
                }
                
                // If no results with date filter, try without date filter
                if (empty($answer_distribution)) {
                    $dist_sql = "SELECT 
                        sa.answer_text,
                        sa.answer_value,
                        COUNT(*) as count
                        FROM survey_answers sa
                        JOIN survey_responses sr ON sa.response_id = sr.response_id
                        WHERE sa.question_id = ?
                        GROUP BY sa.answer_text, sa.answer_value
                        ORDER BY count DESC
                        LIMIT 10";
                    
                    $dist_stmt = $conn->prepare($dist_sql);
                    if ($dist_stmt) {
                        $dist_stmt->bind_param('i', $question['question_id']);
                        
                        if ($dist_stmt->execute()) {
                            $dist_result = $dist_stmt->get_result();
                            while ($dist_row = $dist_result->fetch_assoc()) {
                                $answer_distribution[] = $dist_row;
                            }
                        }
                        $dist_stmt->close();
                    }
                }
                
                $questions_analytics[] = [
                    'question_id' => $question['question_id'],
                    'question_text' => $question['question_text'],
                    'type' => $question['type'],
                    'total_responses' => $question['total_responses'],
                    'total_answers' => $question['total_answers'],
                    'skipped' => $skipped,
                    'answer_rate' => $answer_rate,
                    'avg_value' => $avg_value,
                    'min_value' => $min_value,
                    'max_value' => $max_value,
                    'answer_distribution' => $answer_distribution
                ];
            }
        }
        $stmt->close();
    }
    
    // Generate simple insights
    $insights = [];
    
    // Insight 1: High engagement questions
    $high_engagement = array_filter($questions_analytics, function($q) {
        return $q['answer_rate'] > 80;
    });
    
    if (count($high_engagement) > 0) {
        $insights[] = [
            'title' => 'High Engagement',
            'description' => count($high_engagement) . ' question(s) have high answer rates (>80%), showing good user engagement.'
        ];
    }
    
    // Insight 2: Low engagement questions
    $low_engagement = array_filter($questions_analytics, function($q) {
        return $q['answer_rate'] < 50;
    });
    
    if (count($low_engagement) > 0) {
        $insights[] = [
            'title' => 'Attention Needed',
            'description' => count($low_engagement) . ' question(s) have low answer rates (<50%). Consider reviewing question clarity.'
        ];
    }
    
    // Get surveys list
    $surveys = [];
    $surveys_sql = "SELECT survey_id, title, status FROM surveys ORDER BY created_at DESC";
    $surveys_result = $conn->query($surveys_sql);
    if ($surveys_result) {
        while ($row = $surveys_result->fetch_assoc()) {
            $surveys[] = $row;
        }
    }
    
    send_response(true, 'Robust analytics loaded successfully.', [
        'total_responses' => $stats['total_responses'],
        'total_questions' => $stats['total_questions'],
        'completion_rate' => $completion_rate,
        'question_types_distribution' => $question_types_data,
        'questions_analytics' => $questions_analytics,
        'insights' => $insights,
        'surveys' => $surveys,
        'filters' => [
            'survey_id' => $survey_filter,
            'date_from' => $date_from,
            'date_to' => $date_to
        ]
    ]);
    
} catch (Throwable $e) {
    error_log('Robust survey analytics error: ' . $e->getMessage());
    error_log('Stack trace: ' . $e->getTraceAsString());
    send_response(false, 'Server error: ' . $e->getMessage(), null, 500);
}

$conn->close();
?>
