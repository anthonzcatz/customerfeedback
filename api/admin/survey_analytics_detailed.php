<?php
/**
 * Admin API: Get detailed survey analytics with question-by-question analysis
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
    
    // Log the request for debugging
    error_log("Survey Analytics Detailed - Filters: survey=$survey_filter, date_from=$date_from, date_to=$date_to");
    
    // Validate dates
    if (!empty($date_from) && !empty($date_to)) {
        if (strtotime($date_from) > strtotime($date_to)) {
            $date_from = $date_to;
        }
    }
    
    // Build WHERE clause for date range and survey filter
    $where_clause = "WHERE sr.submitted_at BETWEEN ? AND ?";
    $params = [$date_from . ' 00:00:00', $date_to . ' 23:59:59'];
    $types = 'ss';
    
    if ($survey_filter) {
        $where_clause .= " AND sr.survey_id = ?";
        $params[] = $survey_filter;
        $types .= 'i';
    }
    
    // Get overall statistics
    $stats_sql = "SELECT 
        COUNT(DISTINCT sr.response_id) as total_responses,
        COUNT(DISTINCT sq.question_id) as total_questions
        FROM survey_responses sr
        LEFT JOIN survey_questions sq ON sr.survey_id = sq.survey_id
        $where_clause";
    
    $stmt = $conn->prepare($stats_sql);
    if (!$stmt) {
        throw new Exception("Failed to prepare stats query: " . $conn->error);
    }
    if ($types === 'ss') {
        $stmt->bind_param($types, $params[0], $params[1]);
    } else {
        $stmt->bind_param($types, $params[0], $params[1], $params[2]);
    }
    if (!$stmt->execute()) {
        throw new Exception("Failed to execute stats query: " . $stmt->error);
    }
    $stats = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    // Calculate completion rate (simplified for now)
    $completion_rate = 0;
    if ($stats['total_responses'] > 0) {
        // Get total possible answers (responses * questions)
        $total_possible_answers = $stats['total_responses'] * $stats['total_questions'];
        if ($total_possible_answers > 0) {
            // Get actual answers count
            $answers_sql = "SELECT COUNT(*) as total_answers FROM survey_answers sa
                          JOIN survey_responses sr ON sa.response_id = sr.response_id
                          $where_clause";
            $answers_stmt = $conn->prepare($answers_sql);
            if (!$answers_stmt) {
                throw new Exception("Failed to prepare answers query: " . $conn->error);
            }
            if ($types === 'ss') {
                $answers_stmt->bind_param($types, $params[0], $params[1]);
            } else {
                $answers_stmt->bind_param($types, $params[0], $params[1], $params[2]);
            }
            if (!$answers_stmt->execute()) {
                throw new Exception("Failed to execute answers query: " . $answers_stmt->error);
            }
            $answers_result = $answers_stmt->get_result()->fetch_assoc();
            $answers_stmt->close();
            
            $completion_rate = round(($answers_result['total_answers'] / $total_possible_answers) * 100, 1);
        }
    }
    
    // Get question types distribution
    $question_types_sql = "SELECT 
        sq.type,
        COUNT(*) as count
        FROM survey_questions sq
        JOIN survey_responses sr ON sq.survey_id = sr.survey_id
        $where_clause
        GROUP BY sq.type
        ORDER BY count DESC";
    
    $stmt = $conn->prepare($question_types_sql);
    if (!$stmt) {
        throw new Exception("Failed to prepare question types query: " . $conn->error);
    }
    if ($types === 'ss') {
        $stmt->bind_param($types, $params[0], $params[1]);
    } else {
        $stmt->bind_param($types, $params[0], $params[1], $params[2]);
    }
    if (!$stmt->execute()) {
        throw new Exception("Failed to execute question types query: " . $stmt->error);
    }
    $question_types = $stmt->get_result();
    
    $question_types_data = [];
    while ($row = $question_types->fetch_assoc()) {
        $question_types_data[] = $row;
    }
    $stmt->close();
    
    // Get detailed question analytics
    $questions_analytics_sql = "SELECT 
        sq.question_id,
        sq.question_text,
        sq.type,
        sq.options_json,
        sq.position,
        COUNT(DISTINCT sr.response_id) as total_responses,
        COUNT(sa.answer_id) as total_answers,
        AVG(CASE WHEN sa.answer_value IS NOT NULL THEN sa.answer_value END) as avg_value,
        MIN(CASE WHEN sa.answer_value IS NOT NULL THEN sa.answer_value END) as min_value,
        MAX(CASE WHEN sa.answer_value IS NOT NULL THEN sa.answer_value END) as max_value
        FROM survey_questions sq
        JOIN survey_responses sr ON sq.survey_id = sr.survey_id
        LEFT JOIN survey_answers sa ON sq.question_id = sa.question_id AND sr.response_id = sa.response_id
        $where_clause
        GROUP BY sq.question_id, sq.question_text, sq.type, sq.options_json, sq.position
        ORDER BY sq.position ASC, sq.question_id ASC";
    
    $stmt = $conn->prepare($questions_analytics_sql);
    if (!$stmt) {
        throw new Exception("Failed to prepare questions analytics query: " . $conn->error);
    }
    if ($types === 'ss') {
        $stmt->bind_param($types, $params[0], $params[1]);
    } else {
        $stmt->bind_param($types, $params[0], $params[1], $params[2]);
    }
    if (!$stmt->execute()) {
        throw new Exception("Failed to execute questions analytics query: " . $stmt->error);
    }
    $questions_result = $stmt->get_result();
    
    $questions_analytics = [];
    while ($question = $questions_result->fetch_assoc()) {
        // Calculate answer rate and skipped count
        $answer_rate = 0;
        $skipped = 0;
        if ($question['total_responses'] > 0) {
            $answer_rate = round(($question['total_answers'] / $question['total_responses']) * 100, 1);
            $skipped = $question['total_responses'] - $question['total_answers'];
        }
        
        // Get answer distribution for this question
        $distribution_sql = "SELECT 
            sa.answer_text,
            sa.answer_value,
            COUNT(*) as count
            FROM survey_answers sa
            JOIN survey_responses sr ON sa.response_id = sr.response_id
            WHERE sa.question_id = ? AND sr.submitted_at BETWEEN ? AND ?
            GROUP BY sa.answer_text, sa.answer_value
            ORDER BY count DESC";
        
        $dist_stmt = $conn->prepare($distribution_sql);
        if (!$dist_stmt) {
            error_log("Failed to prepare distribution query for question {$question['question_id']}: " . $conn->error);
            $answer_distribution = [];
        } else {
            $dist_stmt->bind_param('iss', $question['question_id'], $date_from . ' 00:00:00', $date_to . ' 23:59:59');
            if (!$dist_stmt->execute()) {
                error_log("Failed to execute distribution query for question {$question['question_id']}: " . $dist_stmt->error);
                $answer_distribution = [];
            } else {
                $distribution_result = $dist_stmt->get_result();
                
                $answer_distribution = [];
                while ($dist_row = $distribution_result->fetch_assoc()) {
                    $answer_distribution[] = $dist_row;
                }
            }
            $dist_stmt->close();
        }
        
        // For choice questions, parse options and match with answers
        if (in_array($question['type'], ['single_choice', 'multiple_choice']) && !empty($question['options_json'])) {
            try {
                $options = json_decode($question['options_json'], true);
                $parsed_distribution = [];
                
                foreach ($options as $option) {
                    $count = 0;
                    foreach ($answer_distribution as $dist) {
                        if ($dist['answer_value'] == $option['value']) {
                            $count = $dist['count'];
                            break;
                        }
                    }
                    $parsed_distribution[] = [
                        'answer_text' => $option['text'],
                        'answer_value' => $option['value'],
                        'count' => $count
                    ];
                }
                $answer_distribution = $parsed_distribution;
            } catch (Exception $e) {
                // Keep original distribution if JSON parsing fails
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
            'avg_value' => $question['avg_value'] ? round($question['avg_value'], 2) : null,
            'min_value' => $question['min_value'],
            'max_value' => $question['max_value'],
            'answer_distribution' => $answer_distribution
        ];
    }
    $stmt->close();
    
    // Generate insights
    $insights = [];
    
    // Insight 1: Most answered question
    if (!empty($questions_analytics)) {
        $most_answered = array_reduce($questions_analytics, function($carry, $item) {
            return ($carry === null || $item['answer_rate'] > $carry['answer_rate']) ? $item : $carry;
        });
        
        if ($most_answered['answer_rate'] > 80) {
            $insights[] = [
                'title' => 'High Engagement',
                'description' => "Question '{$most_answered['question_text']}' has {$most_answered['answer_rate']}% answer rate, showing high user engagement."
            ];
        }
    }
    
    // Insight 2: Skipped questions
    $highly_skipped = array_filter($questions_analytics, function($q) {
        return $q['answer_rate'] < 50;
    });
    
    if (count($highly_skipped) > 0) {
        $insights[] = [
            'title' => 'Attention Needed',
            'description' => count($highly_skipped) . ' question(s) have low answer rates (<50%). Consider reviewing question clarity.'
        ];
    }
    
    // Insight 3: Rating questions analysis
    $rating_questions = array_filter($questions_analytics, function($q) {
        return $q['type'] === 'rating' && $q['avg_value'] !== null;
    });
    
    if (count($rating_questions) > 0) {
        $avg_rating = array_sum(array_column($rating_questions, 'avg_value')) / count($rating_questions);
        if ($avg_rating > 4) {
            $insights[] = [
                'title' => 'Positive Feedback',
                'description' => 'Average rating across all rating questions is ' . round($avg_rating, 1) . '/5, indicating positive user sentiment.'
            ];
        } elseif ($avg_rating < 3) {
            $insights[] = [
                'title' => 'Areas for Improvement',
                'description' => 'Average rating is ' . round($avg_rating, 1) . '/5, suggesting areas that need attention.'
            ];
        }
    }
    
    // Get surveys list for dropdown
    $surveys_sql = "SELECT survey_id, title, status FROM surveys ORDER BY created_at DESC";
    $surveys_result = $conn->query($surveys_sql);
    
    $surveys = [];
    if ($surveys_result) {
        while ($row = $surveys_result->fetch_assoc()) {
            $surveys[] = $row;
        }
    } else {
        error_log("Failed to get surveys list: " . $conn->error);
    }
    
    send_response(true, 'Detailed analytics loaded successfully.', [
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
    error_log('admin survey_analytics_detailed error: ' . $e->getMessage());
    error_log('Stack trace: ' . $e->getTraceAsString());
    send_response(false, 'Server error: ' . $e->getMessage(), null, 500);
}

$conn->close();
?>
