<?php
/**
 * AJAX Login API Endpoint
 * Handles user authentication via AJAX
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
        'redirect' => 'admin/surveys_report.php'
    ]);
    exit();
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!$input || !isset($input['username']) || !isset($input['password'])) {
    echo json_encode([
        'success' => false, 
        'message' => 'Username and password are required'
    ]);
    exit();
}

$username = sanitizeInput($input['username']);
$password = $input['password'];

// Validate input
if (empty($username) || empty($password)) {
    echo json_encode([
        'success' => false, 
        'message' => 'Please fill in all fields'
    ]);
    exit();
}

try {
    // Prepare SQL query to check user credentials
    $sql = "SELECT user_id, user_name, email, pass, bio_id FROM users WHERE user_name = ? OR email = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception('Database error');
    }
    
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Verify password
        if (verifyPassword($password, $user['pass'])) {
            // Generate encryption key and IV for session
            $key = getenv('ENCRYPTION_KEY') ?: 'Syntaxerror123!!!';
            $iv = openssl_random_pseudo_bytes(16);
            
            // Encrypt user ID
            $encrypted_user_id = openssl_encrypt($user['bio_id'], 'AES-128-CTR', $key, 0, $iv);
            
            // Store encrypted data in session
            $_SESSION['CSTDC_SESS_ID'] = $encrypted_user_id;
            $_SESSION['iv'] = base64_encode($iv);
            $_SESSION['user_name'] = $user['user_name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['login_time'] = time();
            
            $stmt->close();
            
            echo json_encode([
                'success' => true,
                'message' => 'Login successful',
                'user' => [
                    'user_name' => $user['user_name'],
                    'email' => $user['email']
                ],
                'redirect' => 'admin/surveys_report.php'
            ]);
        } else {
            $stmt->close();
            echo json_encode([
                'success' => false,
                'message' => 'Invalid username/email or password'
            ]);
        }
    } else {
        $stmt->close();
        echo json_encode([
            'success' => false,
            'message' => 'Invalid username/email or password'
        ]);
    }
} catch (Exception $e) {
    error_log("Login error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred. Please try again.'
    ]);
}
?>
