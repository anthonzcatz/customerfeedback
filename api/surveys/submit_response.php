<?php
// Submit a survey response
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

function get_post($key, $default = null) {
    return isset($_POST[$key]) ? $_POST[$key] : $default;
}

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        send_response(false, 'Invalid request method. Only POST is allowed.', null, 405);
    }

    $survey_id = intval(get_post('survey_id', 0));
    if ($survey_id <= 0) {
        send_response(false, 'survey_id is required.', null, 400);
    }

    // Ensure survey exists and is published
    $stmt = $conn->prepare("SELECT survey_id, title, status FROM surveys WHERE survey_id = ? AND status = 'published' LIMIT 1");
    $stmt->bind_param('i', $survey_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $survey = $res->fetch_assoc();
    $stmt->close();

    if (!$survey) {
        send_response(false, 'Survey not found or not published.', null, 404);
    }

    // Load survey questions
    $qstmt = $conn->prepare("SELECT question_id, type, question_text, required, options_json FROM survey_questions WHERE survey_id = ?");
    $qstmt->bind_param('i', $survey_id);
    $qstmt->execute();
    $qres = $qstmt->get_result();
    $questions = [];
    while ($row = $qres->fetch_assoc()) { $questions[] = $row; }
    $qstmt->close();

    if (empty($questions)) {
        send_response(false, 'Survey has no questions.', null, 400);
    }

    // Validate required answers
    $errors = [];
    $answers = [];

    foreach ($questions as $q) {
        $qid = (int)$q['question_id'];
        $field = 'q_' . $qid;
        $type = $q['type'];
        $required = (int)$q['required'] === 1;

        $value = null;
        if ($type === 'multi_choice') {
            $value = isset($_POST[$field]) ? $_POST[$field] : null; // array or scalar
            // Allow single selection to come through as a scalar; normalize to array
            if ($value !== null && !is_array($value)) {
                $value = [$value];
            }
            if ($required && (empty($value) || !is_array($value))) {
                $errors[] = 'Question required: ' . $q['question_text'];
            }
            // Validate against available options if they exist
            if (is_array($value) && !empty($q['options_json'])) {
                $options = json_decode($q['options_json'], true);
                if (is_array($options)) {
                    // Build a flat allowed list that supports ["str", ...] or [{value,label}, ...]
                    $allowed = [];
                    foreach ($options as $opt) {
                        if (is_array($opt)) {
                            if (isset($opt['value'])) { $allowed[] = (string)$opt['value']; }
                            if (isset($opt['label'])) { $allowed[] = (string)$opt['label']; }
                        } else {
                            $allowed[] = (string)$opt;
                        }
                    }
                    foreach ($value as $selectedValue) {
                        if (!in_array((string)$selectedValue, $allowed, true)) {
                            $errors[] = 'Invalid option selected for: ' . $q['question_text'];
                            break;
                        }
                    }
                }
            }
            if (is_array($value)) {
                $answers[$qid] = $value; // store as array
            }
        } else if ($type === 'single_choice') {
            $value = get_post($field);
            if ($required && ($value === null || $value === '')) {
                $errors[] = 'Question required: ' . $q['question_text'];
            }
            // Validate against available options if they exist
            if ($value && !empty($q['options_json'])) {
                $options = json_decode($q['options_json'], true);
                if (is_array($options)) {
                    // Build a flat allowed list supporting strings or {value,label}
                    $allowed = [];
                    foreach ($options as $opt) {
                        if (is_array($opt)) {
                            if (isset($opt['value'])) { $allowed[] = (string)$opt['value']; }
                            if (isset($opt['label'])) { $allowed[] = (string)$opt['label']; }
                        } else {
                            $allowed[] = (string)$opt;
                        }
                    }
                    if (!in_array((string)$value, $allowed, true)) {
                        $errors[] = 'Invalid option selected for: ' . $q['question_text'];
                    }
                }
            }
            $answers[$qid] = $value;
        } else if ($type === 'rating' || $type === 'nps') {
            $value = get_post($field);
            if ($required && ($value === null || $value === '')) {
                $errors[] = 'Question required: ' . $q['question_text'];
            }
            // Validate rating/NPS ranges based on configuration
            if ($value !== null && $value !== '') {
                $numValue = (int)$value;
                
                if ($type === 'rating') {
                    // Get rating configuration
                    $min = 1; $max = 5;
                    if (!empty($q['options_json'])) {
                        $options = json_decode($q['options_json'], true);
                        if (isset($options['config'])) {
                            $min = $options['config']['min'] ?? 1;
                            $max = $options['config']['max'] ?? 5;
                        }
                    }
                    if ($numValue < $min || $numValue > $max) {
                        $errors[] = "Rating must be between $min and $max for: " . $q['question_text'];
                    }
                } else if ($type === 'nps') {
                    // Get NPS configuration
                    $min = 0; $max = 10;
                    if (!empty($q['options_json'])) {
                        $options = json_decode($q['options_json'], true);
                        if (isset($options['config']['range'])) {
                            $range = explode('-', $options['config']['range']);
                            $min = (int)($range[0] ?? 0);
                            $max = (int)($range[1] ?? 10);
                        }
                    }
                    if ($numValue < $min || $numValue > $max) {
                        $errors[] = "NPS score must be between $min and $max for: " . $q['question_text'];
                    }
                }
            }
            $answers[$qid] = $value;
        } else { // text or default
            $value = get_post($field);
            if ($required && ($value === null || trim($value) === '')) {
                $errors[] = 'Question required: ' . $q['question_text'];
            }
            $answers[$qid] = $value;
        }
    }

    if (!empty($errors)) {
        send_response(false, 'Validation failed.', ['errors' => $errors], 400);
    }

    // Insert response
    $respondent_email = get_post('respondent_email');
    $meta_json = null; // could capture ip/user-agent if needed

    $stmt = $conn->prepare("INSERT INTO survey_responses (survey_id, respondent_email, meta_json) VALUES (?, ?, ?)");
    $stmt->bind_param('iss', $survey_id, $respondent_email, $meta_json);
    if (!$stmt->execute()) {
        $msg = 'Failed to save survey response.';
        error_log($msg . ' ' . $stmt->error);
        $stmt->close();
        send_response(false, $msg, null, 500);
    }
    $response_id = $stmt->insert_id;
    $stmt->close();

    // Insert answers
    $ainsert = $conn->prepare("INSERT INTO survey_answers (response_id, question_id, answer_text, answer_value) VALUES (?, ?, ?, ?)");

    foreach ($questions as $q) {
        $qid = (int)$q['question_id'];
        $type = $q['type'];
        $val = isset($answers[$qid]) ? $answers[$qid] : null;

        if ($type === 'multi_choice' && is_array($val)) {
            foreach ($val as $v) {
                $txt = is_array($v) ? json_encode($v) : (string)$v;
                $num = is_numeric($v) ? (float)$v : null;
                $ainsert->bind_param('iisd', $response_id, $qid, $txt, $num);
                $ainsert->execute();
            }
        } else {
            $txt = $val !== null ? (string)$val : null;
            $num = is_numeric($val) ? (float)$val : null;
            $ainsert->bind_param('iisd', $response_id, $qid, $txt, $num);
            $ainsert->execute();
        }
    }

    $ainsert->close();

    send_response(true, 'Thank you for your response!', ['response_id' => $response_id], 201);
} catch (Throwable $e) {
    error_log('submit_response error: ' . $e->getMessage());
    send_response(false, 'Server error.', null, 500);
}

$conn->close();
