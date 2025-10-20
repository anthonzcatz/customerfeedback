<?php
/**
 * Database Configuration and Global Variables
 * 
 * This file handles:
 * - Database connection setup
 * - Session management
 * - Company settings retrieval
 * - Survey and feedback statistics
 * - User authentication and profile data
 */

// ============================================================================
// SECTION 1: SESSION AND TIMEZONE SETUP
// ============================================================================

// Start a session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Set the default timezone
date_default_timezone_set("Asia/Manila");

// Get the current date and time
$dated = date("Y-m-d", strtotime("now"));
$hourMin = date("H:i", strtotime("now"));

// Get the base path of the PHP script
$basepath = basename($_SERVER['PHP_SELF']); 
$basepath2 = substr($basepath, 0, -4);

// ============================================================================
// SECTION 2: DATABASE CONNECTION
// ============================================================================

// Securely retrieve database connection parameters from environment variables
$host = getenv('DB_HOST') ?: 'localhost';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') ?: '';
$database = getenv('DB_NAME') ?: 'cstdc_main';

// LIVE PRODUCTION SETTINGS (commented out for development)
// $host = getenv('DB_HOST') ?: 'localhost';
// $username = getenv('DB_USER') ?: 'u861050830_anthonzcatz';
// $password = getenv('DB_PASS') ?: ':1ayYbFZcstdcanthnz';
// $database = getenv('DB_NAME') ?: 'u861050830_cstdcDB';

// Establish database connection
$conn = mysqli_connect($host, $username, $password, $database);

// Ensure the connection was successful
if (!$conn) {
    error_log("Database connection failed: " . mysqli_connect_error());
    header("Location: ../errors/dberror.php");
    exit();
}

// Set MySQL session timezone to match PHP timezone
$timezone = date_default_timezone_get();
$conn->query("SET time_zone = '+08:00'"); // Asia/Manila is UTC+8

// ============================================================================
// SECTION 3: ENCRYPTION AND SECURITY
// ============================================================================

// Define the encryption key (use a stronger, securely stored key)
$key = getenv('ENCRYPTION_KEY') ?: 'Syntaxerror123!!!';

// ============================================================================
// SECTION 4: GLOBAL VARIABLES INITIALIZATION
// ============================================================================

// Company Settings Global Variables
$G_COMP_ID = '';
$G_COMP_NAME = '';
$G_COMP_ABBR = '';
$G_COMP_EMAIL = '';
$G_COMP_CONTACT = '';
$G_COMP_ADDRESS = '';
$G_COMP_TAGLINE = '';
$G_COMP_YEAR_ESTABLISHED = '';
$G_COMP_LOGO = '';
$G_COMP_FB_LINK = '';

// Survey and Feedback Statistics
$G_SURVEY_RESPONSES_COUNT = 0;
$G_SURVEY_ANSWERS_COUNT = 0;
$G_CUSTOMER_FEEDBACK_COUNT = 0;
$G_FEEDBACK_RESPONDED_COUNT = 0;

// User Profile Variables (will be populated if user is authenticated)
$G_emp = null;
$G_user_img = '';
$G_EmpPosition_name = '';
$G_b_address = '';
$G_user_name = '';
$G_b_contact_no = '';
$G_gender = '';
$G_COMPLETE_NAME = '';
$G_department_name = '';
$G_NAME = '';
$G_NAME_W_M = '';
$G_NAME_FIRST_MIDDLE = '';
$G_can_access_pos = 0;
$G_can_access_admin = 0;

// ============================================================================
// SECTION 5: COMPANY SETTINGS RETRIEVAL
// ============================================================================

$comp_sql = "SELECT * FROM company_setting ORDER BY comp_id ASC LIMIT 1";
$comp_result = $conn->query($comp_sql);

if ($comp_result && $comp_result->num_rows > 0) {
    $comp_data = $comp_result->fetch_assoc();
    
    // Set Company Settings Global Variables
    $G_COMP_ID = htmlspecialchars($comp_data['comp_id']);
    $G_COMP_NAME = htmlspecialchars($comp_data['comp_name']);
    $G_COMP_ABBR = htmlspecialchars($comp_data['comp_abbre']);
    $G_COMP_EMAIL = htmlspecialchars($comp_data['comp_email']);
    $G_COMP_CONTACT = htmlspecialchars($comp_data['comp_cont']);
    $G_COMP_ADDRESS = htmlspecialchars($comp_data['comp_add']);
    $G_COMP_TAGLINE = htmlspecialchars($comp_data['comp_tagline']);
    $G_COMP_YEAR_ESTABLISHED = htmlspecialchars($comp_data['comp_year_establish']);
    $G_COMP_LOGO = htmlspecialchars($comp_data['company_logo']);
    $G_COMP_FB_LINK = htmlspecialchars($comp_data['fb_link']);
    
    $comp_result->free();
} else {
    error_log("Company settings not found in database.");
}

// ============================================================================
// SECTION 6: SURVEY AND FEEDBACK STATISTICS
// ============================================================================

// Fetch survey responses count
$survey_sql = "SELECT COUNT(*) as total_responses FROM survey_responses";
$survey_result = $conn->query($survey_sql);

if ($survey_result && $survey_result->num_rows > 0) {
    $survey_data = $survey_result->fetch_assoc();
    $G_SURVEY_RESPONSES_COUNT = (int)$survey_data['total_responses'];
    $survey_result->free();
} else {
    error_log("Failed to fetch survey responses count.");
}

// Fetch survey answers count
$survey_answers_sql = "SELECT COUNT(*) as total_answers FROM survey_answers";
$survey_answers_result = $conn->query($survey_answers_sql);

if ($survey_answers_result && $survey_answers_result->num_rows > 0) {
    $survey_answers_data = $survey_answers_result->fetch_assoc();
    $G_SURVEY_ANSWERS_COUNT = (int)$survey_answers_data['total_answers'];
    $survey_answers_result->free();
} else {
    error_log("Failed to fetch survey answers count.");
}

// Fetch customer feedback count
$customer_feedback_sql = "SELECT COUNT(*) as total_feedback FROM customer_feedback";
$customer_feedback_result = $conn->query($customer_feedback_sql);

if ($customer_feedback_result && $customer_feedback_result->num_rows > 0) {
    $customer_feedback_data = $customer_feedback_result->fetch_assoc();
    $G_CUSTOMER_FEEDBACK_COUNT = (int)$customer_feedback_data['total_feedback'];
    $customer_feedback_result->free();
} else {
    error_log("Failed to fetch customer feedback count.");
}

// Fetch feedback responses count
$feedback_responded_sql = "SELECT COUNT(*) as total_responded FROM feedback_responses";
$feedback_responded_result = $conn->query($feedback_responded_sql);

if ($feedback_responded_result && $feedback_responded_result->num_rows > 0) {
    $feedback_responded_data = $feedback_responded_result->fetch_assoc();
    $G_FEEDBACK_RESPONDED_COUNT = (int)$feedback_responded_data['total_responded'];
    $feedback_responded_result->free();
} else {
    error_log("Failed to fetch feedback responded count.");
}

// ============================================================================
// SECTION 7: USER AUTHENTICATION AND PROFILE DATA
// ============================================================================

// Check if the session variables are set for authenticated user
if (isset($_SESSION['CSTDC_SESS_ID']) && isset($_SESSION['iv'])) {
    // Retrieve the encrypted user ID from session
    $encrypted_user_id = $_SESSION['CSTDC_SESS_ID'];
    
    // Retrieve and decode the IV from session
    $iv = base64_decode($_SESSION['iv']);
    
    // Decrypt the user ID
    $decrypted_user_id = openssl_decrypt($encrypted_user_id, 'AES-128-CTR', $key, 0, $iv);
    
    // Validate if decryption was successful
    if ($decrypted_user_id === false) {
        error_log("Decryption failed for user ID: " . $_SESSION['CSTDC_SESS_ID']);
    } else {
        // Set the MySQL session variable for audit triggers
        $stmt = $conn->prepare("SET @decrypted_user_id = ?");
        $stmt->bind_param("i", $decrypted_user_id);
        $stmt->execute();
        $stmt->close();
        
        // Query user details using the decrypted user ID
        $sql = "SELECT *, department.department_name FROM users
                JOIN employees ON employees.emp_id = users.bio_id
                JOIN position ON position.pos_id = employees.job_title
                JOIN department ON department.dept_id = users.add_dva_id
                WHERE users.bio_id = ?";
        $stmt = $conn->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param("i", $decrypted_user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            // Check if the user exists
            if ($result && $result->num_rows > 0) {
                // Populate global user data
                $G_emp = $result->fetch_assoc();
                $G_user_img = htmlspecialchars($G_emp['user_img']);
                $G_EmpPosition_name = htmlspecialchars($G_emp['position_name']);
                $G_b_address = htmlspecialchars($G_emp['b_permanent_address']);
                $G_user_name = htmlspecialchars($G_emp['user_name']);
                $G_b_contact_no = htmlspecialchars($G_emp['b_cont_no']);
                $G_gender = htmlspecialchars($G_emp['b_sex']);
                
                // Access control fields
                $access = htmlspecialchars($G_emp['access']);
                $add_dva_id = htmlspecialchars($G_emp['add_dva_id']);
                $view_dva_id = htmlspecialchars($G_emp['view_dva_id']);
                $module_level_security_id = htmlspecialchars($G_emp['user_module_level_security_id']);
                
                // Name formatting
                $G_COMPLETE_NAME = htmlspecialchars($G_emp['first_name'] . " " . substr($G_emp['middle_name'], 0, 1) . ". " . $G_emp['last_name']);
                $G_department_name = htmlspecialchars($G_emp['department_name']);
                $G_NAME = htmlspecialchars($G_emp['first_name']);
                $G_NAME_W_M = htmlspecialchars($G_emp['first_name'] . " " . substr($G_emp['last_name'], 0, 1));
                $G_NAME_FIRST_MIDDLE = htmlspecialchars($G_emp['first_name'] . " " . substr($G_emp['middle_name'], 0, 1) . ".");
                
                // Access control permissions
                $G_can_access_pos = (int)$G_emp['can_access_pos'];
                $G_can_access_admin = (int)$G_emp['can_access_admin'];
            }
            
            // Free result and close the statement
            $result->free();
            $stmt->close();
        } else {
            error_log("Failed to prepare SQL statement for user details query.");
        }
    }
} else {
    error_log("Session variables not set: CSTDC_SESS_ID or iv.");
}

?>
