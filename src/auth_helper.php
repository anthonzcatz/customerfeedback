<?php
/**
 * Authentication Helper Functions
 * 
 * This file provides utility functions for user authentication
 * and session management across the application.
 */

/**
 * Check if user is authenticated
 * @return bool True if user is logged in, false otherwise
 */
function isAuthenticated() {
    return isset($_SESSION['CSTDC_SESS_ID']) && isset($_SESSION['iv']);
}

/**
 * Get current user ID (decrypted)
 * @return int|false User ID if authenticated, false otherwise
 */
function getCurrentUserId() {
    if (!isAuthenticated()) {
        return false;
    }
    
    $key = getenv('ENCRYPTION_KEY') ?: 'Syntaxerror123!!!';
    $encrypted_user_id = $_SESSION['CSTDC_SESS_ID'];
    $iv = base64_decode($_SESSION['iv']);
    
    return openssl_decrypt($encrypted_user_id, 'AES-128-CTR', $key, 0, $iv);
}

/**
 * Get current user data
 * @param mysqli $conn Database connection
 * @return array|false User data if authenticated, false otherwise
 */
function getCurrentUser($conn) {
    if (!isAuthenticated()) {
        return false;
    }
    
    $user_id = getCurrentUserId();
    if ($user_id === false) {
        return false;
    }
    
    $sql = "SELECT user_id, user_name, email, bio_id FROM users WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $stmt->close();
            return $user;
        }
        $stmt->close();
    }
    
    return false;
}

/**
 * Require authentication - redirect to signin if not logged in
 * @param string $redirect_url URL to redirect to after signin (optional)
 */
function requireAuth($redirect_url = null) {
    if (!isAuthenticated()) {
        $redirect = $redirect_url ? '?redirect=' . urlencode($redirect_url) : '';
        header("Location: signin.php" . $redirect);
        exit();
    }
}

/**
 * Hash password securely
 * @param string $password Plain text password
 * @return string Hashed password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verify password
 * @param string $password Plain text password
 * @param string $hash Hashed password from database
 * @return bool True if password matches, false otherwise
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Generate secure random token
 * @param int $length Token length (default 32)
 * @return string Random token
 */
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

/**
 * Sanitize input data
 * @param string $data Input data
 * @return string Sanitized data
 */
function sanitizeInput($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email format
 * @param string $email Email address
 * @return bool True if valid email, false otherwise
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Check password strength
 * @param string $password Password to check
 * @return array Array with 'valid' boolean and 'message' string
 */
function checkPasswordStrength($password) {
    $errors = [];
    
    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long";
    }
    
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Password must contain at least one uppercase letter";
    }
    
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "Password must contain at least one lowercase letter";
    }
    
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Password must contain at least one number";
    }
    
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        $errors[] = "Password must contain at least one special character";
    }
    
    return [
        'valid' => empty($errors),
        'message' => implode(', ', $errors)
    ];
}
?>
