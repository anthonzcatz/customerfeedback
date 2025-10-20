<?php
/**
 * Test Notification Query
 * Debug script to check database data
 */

require_once '../../src/db_config.php';
require_once '../../src/auth_helper.php';

// Check if user is authenticated
requireAuth();

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Notification Query Test</title>
    <style>
        body { font-family: monospace; padding: 20px; background: #f5f5f5; }
        .section { background: white; padding: 20px; margin: 10px 0; border-radius: 8px; }
        h2 { color: #333; border-bottom: 2px solid #667eea; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; text-align: left; border: 1px solid #ddd; }
        th { background: #667eea; color: white; }
        .success { color: green; }
        .error { color: red; }
        .warning { color: orange; }
        pre { background: #f8f8f8; padding: 10px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>🔍 Notification System Database Test</h1>

    <?php
    // Test 1: Check customer_feedback table
    echo '<div class="section">';
    echo '<h2>Test 1: Customer Feedback Table</h2>';
    
    $sql = "SELECT 
        feedback_id,
        subject,
        email,
        priority,
        status,
        created_at,
        TIMESTAMPDIFF(HOUR, created_at, NOW()) as hours_ago
    FROM customer_feedback 
    ORDER BY created_at DESC 
    LIMIT 10";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        echo '<p class="success">✅ Found ' . $result->num_rows . ' customer feedback records</p>';
        echo '<table>';
        echo '<tr><th>ID</th><th>Subject</th><th>Email</th><th>Priority</th><th>Status</th><th>Created At</th><th>Hours Ago</th></tr>';
        
        while ($row = $result->fetch_assoc()) {
            $withinRange = $row['hours_ago'] <= 24 ? 'style="background: #d4edda;"' : 'style="background: #fff3cd;"';
            echo "<tr $withinRange>";
            echo '<td>' . $row['feedback_id'] . '</td>';
            echo '<td>' . htmlspecialchars($row['subject']) . '</td>';
            echo '<td>' . htmlspecialchars($row['email']) . '</td>';
            echo '<td>' . $row['priority'] . '</td>';
            echo '<td>' . $row['status'] . '</td>';
            echo '<td>' . $row['created_at'] . '</td>';
            echo '<td>' . $row['hours_ago'] . ' hours</td>';
            echo '</tr>';
        }
        echo '</table>';
    } else {
        echo '<p class="error">❌ No customer feedback records found</p>';
    }
    echo '</div>';

    // Test 2: Check survey_responses table
    echo '<div class="section">';
    echo '<h2>Test 2: Survey Responses Table</h2>';
    
    $sql = "SELECT 
        sr.response_id,
        s.title as survey_title,
        sr.respondent_email,
        sr.submitted_at,
        TIMESTAMPDIFF(HOUR, sr.submitted_at, NOW()) as hours_ago
    FROM survey_responses sr
    JOIN surveys s ON s.survey_id = sr.survey_id
    ORDER BY sr.submitted_at DESC 
    LIMIT 10";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        echo '<p class="success">✅ Found ' . $result->num_rows . ' survey response records</p>';
        echo '<table>';
        echo '<tr><th>ID</th><th>Survey</th><th>Email</th><th>Submitted At</th><th>Hours Ago</th></tr>';
        
        while ($row = $result->fetch_assoc()) {
            $withinRange = $row['hours_ago'] <= 24 ? 'style="background: #d4edda;"' : 'style="background: #fff3cd;"';
            echo "<tr $withinRange>";
            echo '<td>' . $row['response_id'] . '</td>';
            echo '<td>' . htmlspecialchars($row['survey_title']) . '</td>';
            echo '<td>' . htmlspecialchars($row['respondent_email']) . '</td>';
            echo '<td>' . $row['submitted_at'] . '</td>';
            echo '<td>' . $row['hours_ago'] . ' hours</td>';
            echo '</tr>';
        }
        echo '</table>';
    } else {
        echo '<p class="error">❌ No survey response records found</p>';
    }
    echo '</div>';

    // Test 3: Test the notification query
    echo '<div class="section">';
    echo '<h2>Test 3: Notification Query (Last 24 Hours)</h2>';
    
    $sql = "SELECT 
        type,
        id,
        title,
        email,
        created_at,
        message,
        priority
    FROM (
        SELECT 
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
    ) as combined
    ORDER BY created_at DESC";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        echo '<p class="success">✅ Found ' . $result->num_rows . ' notifications in last 24 hours</p>';
        echo '<table>';
        echo '<tr><th>Type</th><th>ID</th><th>Title</th><th>Email</th><th>Created At</th><th>Message</th><th>Priority</th></tr>';
        
        while ($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>' . $row['type'] . '</td>';
            echo '<td>' . $row['id'] . '</td>';
            echo '<td>' . htmlspecialchars($row['title']) . '</td>';
            echo '<td>' . htmlspecialchars($row['email']) . '</td>';
            echo '<td>' . $row['created_at'] . '</td>';
            echo '<td>' . $row['message'] . '</td>';
            echo '<td>' . $row['priority'] . '</td>';
            echo '</tr>';
        }
        echo '</table>';
    } else {
        echo '<p class="error">❌ No notifications found in last 24 hours</p>';
        echo '<p class="warning">⚠️ This could mean:</p>';
        echo '<ul>';
        echo '<li>No feedback/surveys submitted in the last 24 hours</li>';
        echo '<li>The time filter is too restrictive</li>';
        echo '<li>Data exists but created_at/submitted_at timestamps are older than 24 hours</li>';
        echo '</ul>';
    }
    echo '</div>';

    // Test 4: Check current time
    echo '<div class="section">';
    echo '<h2>Test 4: Server Time Check</h2>';
    
    $sql = "SELECT 
        NOW() as current_time,
        DATE_SUB(NOW(), INTERVAL 24 HOUR) as time_24_hours_ago";
    
    $result = $conn->query($sql);
    $timeData = $result->fetch_assoc();
    
    echo '<p><strong>Current Server Time:</strong> ' . $timeData['current_time'] . '</p>';
    echo '<p><strong>24 Hours Ago:</strong> ' . $timeData['time_24_hours_ago'] . '</p>';
    echo '<p class="warning">⚠️ Records must have created_at/submitted_at AFTER ' . $timeData['time_24_hours_ago'] . ' to show in notifications</p>';
    echo '</div>';

    // Test 5: API Response Simulation
    echo '<div class="section">';
    echo '<h2>Test 5: API Response Simulation</h2>';
    
    $sql = "SELECT 
        type,
        id,
        title,
        email,
        created_at,
        message,
        priority
    FROM (
        SELECT 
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
    ) as combined
    ORDER BY created_at DESC
    LIMIT 10";
    
    $result = $conn->query($sql);
    $notifications = [];
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $notifications[] = $row;
        }
    }
    
    $apiResponse = [
        'success' => true,
        'message' => 'Notifications retrieved successfully',
        'data' => [
            'notifications' => $notifications,
            'total' => count($notifications)
        ],
        'timestamp' => date('Y-m-d H:i:s')
    ];
    
    echo '<p><strong>Expected API Response:</strong></p>';
    echo '<pre>' . json_encode($apiResponse, JSON_PRETTY_PRINT) . '</pre>';
    echo '</div>';
    ?>

    <div class="section">
        <h2>✅ Next Steps</h2>
        <ol>
            <li>If no records show in green (within 24 hours), the notification bell will show count but no details</li>
            <li>Check if feedback/survey timestamps are recent enough</li>
            <li>Consider increasing the time range or adding test data</li>
            <li>The API fix has been applied - refresh and test the notification bell</li>
        </ol>
    </div>

    <p><a href="../admin/recent_activity.php">← Back to Admin</a></p>
</body>
</html>
