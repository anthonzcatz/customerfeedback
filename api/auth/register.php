<?php
/**
 * AJAX Registration API Endpoint
 * Handles user registration via AJAX
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

// Include required files
require_once '../../src/db_config.php';
require_once '../../src/auth_helper.php';

// Check if user is already logged in
if (isAuthenticated()) {
    echo json_encode([
        'success' => true, 
        'message' => 'Already logged in',
        'redirect' => 'index.php'
    ]);
    exit();
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!$input || !isset($input['username']) || !isset($input['email']) || !isset($input['password']) || !isset($input['confirm_password'])) {
    echo json_encode([
        'success' => false, 
        'message' => 'All required fields must be provided'
    ]);
    exit();
}

$username = sanitizeInput($input['username']);
$email = sanitizeInput($input['email']);
$password = $input['password'];
$confirm_password = $input['confirm_password'];
$bio = sanitizeInput($input['bio'] ?? '');

// Validate input
if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
    echo json_encode([
        'success' => false,
        'message' => 'Please fill in all required fields'
    ]);
    exit();
}

if (!isValidEmail($email)) {
    echo json_encode([
        'success' => false,
        'message' => 'Please enter a valid email address'
    ]);
    exit();
}

if ($password !== $confirm_password) {
    echo json_encode([
        'success' => false,
        'message' => 'Passwords do not match'
    ]);
    exit();
}

// Check password strength
$password_check = checkPasswordStrength($password);
if (!$password_check['valid']) {
    echo json_encode([
        'success' => false,
        'message' => 'Password requirements: ' . $password_check['message']
    ]);
    exit();
}

try {
    // Check if username or email already exists
    $check_sql = "SELECT user_id FROM users WHERE user_name = ? OR email = ?";
    $check_stmt = $conn->prepare($check_sql);
    
    if (!$check_stmt) {
        throw new Exception('Database error');
    }
    
    $check_stmt->bind_param("ss", $username, $email);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result && $check_result->num_rows > 0) {
        $check_stmt->close();
        echo json_encode([
            'success' => false,
            'message' => 'Username or email already exists'
        ]);
        exit();
    }
    
    $check_stmt->close();
    
    // Hash password
    $hashed_password = hashPassword($password);
    
    // Insert new user
    $insert_sql = "INSERT INTO users (user_name, email, pass, bio, bio_id) VALUES (?, ?, ?, ?, 0)";
    $insert_stmt = $conn->prepare($insert_sql);
    
    if (!$insert_stmt) {
        throw new Exception('Database error');
    }
    
    $insert_stmt->bind_param("ssss", $username, $email, $hashed_password, $bio);
    
    if ($insert_stmt->execute()) {
        $insert_stmt->close();
        echo json_encode([
            'success' => true,
            'message' => 'Account created successfully! You can now sign in.',
            'redirect' => 'signin.php'
        ]);
    } else {
        $insert_stmt->close();
        echo json_encode([
            'success' => false,
            'message' => 'Failed to create account. Please try again.'
        ]);
    }
} catch (Exception $e) {
    error_log("Registration error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred. Please try again.'
    ]);
}
?>
