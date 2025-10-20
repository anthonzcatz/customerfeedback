<?php
/**
 * Test Notifications API
 * Simple test to verify the notifications API is working
 */

require_once '../src/db_config.php';
require_once '../src/auth_helper.php';

// Check if user is authenticated
requireAuth();

echo "<h1>Notification API Test</h1>";

// Test 1: Get counts
echo "<h2>Test 1: Get Counts</h2>";
$url = '../api/admin/notifications.php?action=get_counts';
echo "<p>URL: <a href='$url' target='_blank'>$url</a></p>";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']) . '/../api/admin/notifications.php?action=get_counts');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIE, $_SERVER['HTTP_COOKIE']);
$response = curl_exec($ch);
curl_close($ch);

echo "<pre>" . htmlspecialchars($response) . "</pre>";

// Test 2: Get notifications
echo "<h2>Test 2: Get Notifications</h2>";
$url = '../api/admin/notifications.php?action=get_notifications&limit=10';
echo "<p>URL: <a href='$url' target='_blank'>$url</a></p>";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']) . '/../api/admin/notifications.php?action=get_notifications&limit=10');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIE, $_SERVER['HTTP_COOKIE']);
$response = curl_exec($ch);
curl_close($ch);

echo "<pre>" . htmlspecialchars($response) . "</pre>";

// Test 3: Direct database query
echo "<h2>Test 3: Direct Database Query</h2>";

// Check survey responses
$survey_sql = "SELECT COUNT(*) as count FROM survey_responses WHERE submitted_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)";
$result = $conn->query($survey_sql);
$survey_count = $result->fetch_assoc()['count'];
echo "<p>Survey responses (last 24h): $survey_count</p>";

// Check customer feedback
$feedback_sql = "SELECT COUNT(*) as count FROM customer_feedback WHERE created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)";
$result = $conn->query($feedback_sql);
$feedback_count = $result->fetch_assoc()['count'];
echo "<p>Customer feedback (last 24h): $feedback_count</p>";

// Get sample data
echo "<h3>Sample Survey Responses:</h3>";
$sample_survey_sql = "SELECT sr.response_id, s.title, sr.respondent_email, sr.submitted_at 
                     FROM survey_responses sr 
                     JOIN surveys s ON s.survey_id = sr.survey_id 
                     ORDER BY sr.submitted_at DESC 
                     LIMIT 5";
$result = $conn->query($sample_survey_sql);
if ($result && $result->num_rows > 0) {
    echo "<table border='1'><tr><th>ID</th><th>Title</th><th>Email</th><th>Submitted</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['response_id']}</td><td>{$row['title']}</td><td>{$row['respondent_email']}</td><td>{$row['submitted_at']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p>No survey responses found.</p>";
}

echo "<h3>Sample Customer Feedback:</h3>";
$sample_feedback_sql = "SELECT feedback_id, subject, email, priority, created_at 
                       FROM customer_feedback 
                       ORDER BY created_at DESC 
                       LIMIT 5";
$result = $conn->query($sample_feedback_sql);
if ($result && $result->num_rows > 0) {
    echo "<table border='1'><tr><th>ID</th><th>Subject</th><th>Email</th><th>Priority</th><th>Created</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['feedback_id']}</td><td>{$row['subject']}</td><td>{$row['email']}</td><td>{$row['priority']}</td><td>{$row['created_at']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p>No customer feedback found.</p>";
}

// Test 4: Manual SQL query
echo "<h2>Test 4: Manual SQL Query</h2>";
$manual_sql = "SELECT 
    'survey_response' as type,
    sr.response_id as id,
    s.title as title,
    sr.respondent_email as email,
    sr.submitted_at as created_at,
    'New survey response received' as message,
    'info' as priority
FROM survey_responses sr
JOIN surveys s ON s.survey_id = sr.survey_id
WHERE sr.submitted_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)

UNION ALL

SELECT 
    'customer_feedback' as type,
    cf.feedback_id as id,
    cf.subject as title,
    cf.email as email,
    cf.created_at as created_at,
    CASE 
        WHEN cf.priority = 'urgent' THEN 'Urgent feedback received'
        WHEN cf.priority = 'high' THEN 'High priority feedback received'
        ELSE 'New customer feedback received'
    END as message,
    cf.priority as priority
FROM customer_feedback cf
WHERE cf.created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
ORDER BY created_at DESC
LIMIT 10";

$result = $conn->query($manual_sql);
if ($result && $result->num_rows > 0) {
    echo "<table border='1'><tr><th>Type</th><th>ID</th><th>Title</th><th>Email</th><th>Message</th><th>Priority</th><th>Created</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['type']}</td><td>{$row['id']}</td><td>{$row['title']}</td><td>{$row['email']}</td><td>{$row['message']}</td><td>{$row['priority']}</td><td>{$row['created_at']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p>No notifications found with manual query.</p>";
    echo "<p>SQL: <code>" . htmlspecialchars($manual_sql) . "</code></p>";
}
?>
