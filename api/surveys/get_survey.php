<?php
// Get a survey (published) by survey_id or slug and its questions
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

$survey_id = isset($_GET['survey_id']) ? intval($_GET['survey_id']) : null;

if (!$survey_id) {
    send_response(false, 'survey_id is required.', null, 400);
}

try {
    $stmt = $conn->prepare("SELECT * FROM surveys WHERE survey_id = ? AND status = 'published' LIMIT 1");
    $stmt->bind_param('i', $survey_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $survey = $res->fetch_assoc();
    $stmt->close();

    if (!$survey) {
        send_response(false, 'Survey not found or not published.', null, 404);
    }

    $sid = intval($survey['survey_id']);
    $qstmt = $conn->prepare("SELECT question_id, survey_id, type, question_text, required, options_json, position FROM survey_questions WHERE survey_id = ? ORDER BY position ASC, question_id ASC");
    $qstmt->bind_param('i', $sid);
    $qstmt->execute();
    $qres = $qstmt->get_result();
    $questions = [];
    while ($row = $qres->fetch_assoc()) { $questions[] = $row; }
    $qstmt->close();

    send_response(true, 'Survey loaded.', [
        'survey' => $survey,
        'questions' => $questions
    ], 200);
} catch (Throwable $e) {
    error_log('get_survey error: ' . $e->getMessage());
    send_response(false, 'Server error.', null, 500);
}

$conn->close();
