<?php
/**
 * Customer Feedback Submission API
 * Handles POST requests to submit customer feedback
 */

// Enable error reporting for debugging (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Set response header
header('Content-Type: application/json');

// Include database configuration
require_once '../src/db_config.php';

// Function to sanitize input
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Function to validate email
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Function to send JSON response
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

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_response(false, 'Invalid request method. Only POST is allowed.', null, 405);
}

// Get POST data
$full_name = isset($_POST['fullname']) ? sanitize_input($_POST['fullname']) : '';
$email = isset($_POST['email']) ? sanitize_input($_POST['email']) : '';
$phone = isset($_POST['phone']) ? sanitize_input($_POST['phone']) : '';
$subject = isset($_POST['subject']) ? sanitize_input($_POST['subject']) : '';
$message = isset($_POST['message']) ? sanitize_input($_POST['message']) : '';

// Validation
$errors = [];

if (empty($full_name)) {
    $errors[] = 'Full name is required.';
} elseif (strlen($full_name) < 2) {
    $errors[] = 'Full name must be at least 2 characters long.';
}

if (empty($email)) {
    $errors[] = 'Email address is required.';
} elseif (!validate_email($email)) {
    $errors[] = 'Invalid email address format.';
}

if (empty($subject)) {
    $errors[] = 'Subject is required.';
} elseif (strlen($subject) < 5) {
    $errors[] = 'Subject must be at least 5 characters long.';
}

if (empty($message)) {
    $errors[] = 'Message is required.';
} elseif (strlen($message) < 10) {
    $errors[] = 'Message must be at least 10 characters long.';
}

// If validation fails, return errors
if (!empty($errors)) {
    send_response(false, 'Validation failed.', ['errors' => $errors], 400);
}

// Get client information
$ip_address = $_SERVER['REMOTE_ADDR'] ?? null;
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? null;

// Rate limiting check (prevent spam)
$rate_limit_check = "SELECT COUNT(*) as count FROM customer_feedback 
                     WHERE email = ? AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)";
$stmt = $conn->prepare($rate_limit_check);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if ($row['count'] >= 3) {
    send_response(false, 'You have submitted too many feedback requests. Please try again later.', null, 429);
}

// Insert feedback into database
$sql = "INSERT INTO customer_feedback (full_name, email, phone, subject, message, ip_address, user_agent, status, priority) 
        VALUES (?, ?, ?, ?, ?, ?, ?, 'new', 'medium')";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    error_log("Database prepare failed: " . $conn->error);
    send_response(false, 'An error occurred while processing your request. Please try again later.', null, 500);
}

$stmt->bind_param("sssssss", $full_name, $email, $phone, $subject, $message, $ip_address, $user_agent);

if ($stmt->execute()) {
    $feedback_id = $stmt->insert_id;
    $stmt->close();
    
    // Optional: Send email notification to admin
    // mail($G_COMP_EMAIL, "New Feedback: $subject", $message, "From: $email");
    
    send_response(true, 'Thank you for your feedback! We will get back to you soon.', [
        'feedback_id' => $feedback_id
    ], 201);
} else {
    error_log("Database insert failed: " . $stmt->error);
    $stmt->close();
    send_response(false, 'An error occurred while submitting your feedback. Please try again later.', null, 500);
}

// Close database connection
$conn->close();
?>
