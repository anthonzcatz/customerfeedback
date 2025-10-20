<?php
// Include database configuration
require_once 'src/db_config.php';

// Check if this is an AJAX request
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    // AJAX logout
    header('Content-Type: application/json');
    
    try {
        // Destroy all session data
        session_unset();
        session_destroy();
        
        echo json_encode([
            'success' => true,
            'message' => 'Logged out successfully',
            'redirect' => 'signin.php'
        ]);
    } catch (Exception $e) {
        error_log("Logout error: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'message' => 'An error occurred during logout'
        ]);
    }
} else {
    // Traditional logout
    session_start();
    session_unset();
    session_destroy();
    
    // Redirect to signin page
    header("Location: signin.php");
    exit();
}
?>
