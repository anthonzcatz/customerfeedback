<?php
/**
 * Real-time Notification Stream
 * Server-Sent Events (SSE) for live notifications
 */

header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Cache-Control');

require_once '../../src/db_config.php';
require_once '../../src/auth_helper.php';

// Check if user is authenticated
requireAuth();

// Function to send SSE data
function sendSSE($data, $event = 'notification') {
    echo "event: $event\n";
    echo "data: " . json_encode($data) . "\n\n";
    ob_flush();
    flush();
}

// Function to get notification counts
function getNotificationCounts($conn) {
    // Count new survey responses (last 24 hours)
    $survey_count_sql = "SELECT COUNT(*) as count FROM survey_responses 
                        WHERE submitted_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)";
    $result = $conn->query($survey_count_sql);
    $survey_count = $result->fetch_assoc()['count'];
    
    // Count new customer feedback (last 24 hours)
    $feedback_count_sql = "SELECT COUNT(*) as count FROM customer_feedback 
                           WHERE created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)";
    $result = $conn->query($feedback_count_sql);
    $feedback_count = $result->fetch_assoc()['count'];
    
    // Count urgent feedback
    $urgent_count_sql = "SELECT COUNT(*) as count FROM customer_feedback 
                        WHERE priority = 'urgent' AND status IN ('new', 'in_progress')";
    $result = $conn->query($urgent_count_sql);
    $urgent_count = $result->fetch_assoc()['count'];
    
    // Count high priority feedback
    $high_count_sql = "SELECT COUNT(*) as count FROM customer_feedback 
                      WHERE priority = 'high' AND status IN ('new', 'in_progress')";
    $result = $conn->query($high_count_sql);
    $high_count = $result->fetch_assoc()['count'];
    
    return [
        'survey_responses' => (int)$survey_count,
        'customer_feedback' => (int)$feedback_count,
        'urgent_feedback' => (int)$urgent_count,
        'high_priority_feedback' => (int)$high_count,
        'total_new' => (int)$survey_count + (int)$feedback_count
    ];
}

// Function to get latest notifications
function getLatestNotifications($conn, $limit = 5) {
    // Get recent survey responses
    $survey_sql = "SELECT 
        'survey_response' as type,
        sr.response_id as id,
        s.title as title,
        sr.respondent_email as email,
        sr.submitted_at as created_at,
        'New survey response received' as message,
        'info' as priority
    FROM survey_responses sr
    JOIN surveys s ON s.survey_id = sr.survey_id
    WHERE sr.submitted_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)
    ORDER BY sr.submitted_at DESC
    LIMIT ?";
    
    $stmt = $conn->prepare($survey_sql);
    $stmt->bind_param('i', $limit);
    $stmt->execute();
    $survey_results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    // Get recent customer feedback
    $feedback_sql = "SELECT 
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
    WHERE cf.created_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)
    ORDER BY cf.created_at DESC
    LIMIT ?";
    
    $stmt = $conn->prepare($feedback_sql);
    $stmt->bind_param('i', $limit);
    $stmt->execute();
    $feedback_results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    // Combine and sort by creation time
    $all_notifications = array_merge($survey_results, $feedback_results);
    usort($all_notifications, function($a, $b) {
        return strtotime($b['created_at']) - strtotime($a['created_at']);
    });
    
    // Format timestamps
    foreach ($all_notifications as &$notification) {
        $notification['time_ago'] = getTimeAgo($notification['created_at']);
        $notification['created_at'] = date('Y-m-d H:i:s', strtotime($notification['created_at']));
    }
    
    return array_slice($all_notifications, 0, $limit);
}

function getTimeAgo($datetime) {
    $time = time() - strtotime($datetime);
    
    if ($time < 60) return 'just now';
    if ($time < 3600) return floor($time/60) . ' minutes ago';
    if ($time < 86400) return floor($time/3600) . ' hours ago';
    if ($time < 2592000) return floor($time/86400) . ' days ago';
    
    return date('M j, Y', strtotime($datetime));
}

// Send initial connection message
sendSSE([
    'type' => 'connection',
    'message' => 'Connected to notification stream',
    'timestamp' => date('Y-m-d H:i:s')
], 'connection');

// Store last check time
$last_check = time();
$last_counts = getNotificationCounts($conn);

// Main loop - check for updates every 30 seconds (reduced frequency)
$check_interval = 30; // Increased from 5 to 30 seconds
$heartbeat_interval = 120; // Increased from 30 to 120 seconds

while (true) {
    // Check if client is still connected
    if (connection_aborted()) {
        break;
    }
    
    // Get current counts (with caching)
    $current_counts = getNotificationCounts($conn);
    
    // Check for changes
    if ($current_counts['total_new'] != $last_counts['total_new']) {
        // Send count update
        sendSSE([
            'type' => 'count_update',
            'counts' => $current_counts,
            'timestamp' => date('Y-m-d H:i:s')
        ], 'count_update');
        
        // If there are new notifications, send them
        if ($current_counts['total_new'] > $last_counts['total_new']) {
            $new_notifications = getLatestNotifications($conn, 3);
            if (!empty($new_notifications)) {
                sendSSE([
                    'type' => 'new_notifications',
                    'notifications' => $new_notifications,
                    'timestamp' => date('Y-m-d H:i:s')
                ], 'new_notifications');
            }
        }
        
        $last_counts = $current_counts;
    }
    
    // Send heartbeat every 2 minutes (reduced frequency)
    if (time() - $last_check >= $heartbeat_interval) {
        sendSSE([
            'type' => 'heartbeat',
            'timestamp' => date('Y-m-d H:i:s')
        ], 'heartbeat');
        $last_check = time();
    }
    
    // Sleep for 30 seconds before next check (reduced frequency)
    sleep($check_interval);
}

// Send disconnect message
sendSSE([
    'type' => 'disconnect',
    'message' => 'Disconnected from notification stream',
    'timestamp' => date('Y-m-d H:i:s')
], 'disconnect');
?>
