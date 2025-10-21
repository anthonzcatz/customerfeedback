<?php
/**
 * Admin Notifications API
 * Provides real-time notifications for new survey responses and customer feedback
 */

header('Content-Type: application/json');
require_once '../../src/db_config.php';
require_once '../../src/auth_helper.php';

// Check if user is authenticated
requireAuth();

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

try {
    $action = $_GET['action'] ?? 'get_notifications';
    
    switch ($action) {
        case 'get_notifications':
            getNotifications();
            break;
        case 'mark_read':
            markNotificationAsRead();
            break;
        case 'mark_all_read':
            markAllNotificationsAsRead();
            break;
        case 'get_counts':
            getNotificationCounts();
            break;
        default:
            send_response(false, 'Invalid action specified.', null, 400);
    }
} catch (Exception $e) {
    error_log("Notification API Error: " . $e->getMessage());
    send_response(false, 'An error occurred while processing your request.', null, 500);
}

function getNotifications() {
    global $conn;
    
    $user_id = getCurrentUserId();
    if (!$user_id) {
        send_response(false, 'User not authenticated', null, 401);
    }
    
    $limit = intval($_GET['limit'] ?? 10);
    $offset = intval($_GET['offset'] ?? 0);
    $type = $_GET['type'] ?? '';
    $priority = $_GET['priority'] ?? '';
    $timeRange = intval($_GET['timeRange'] ?? 168); // Default to 7 days (168 hours)
    $show_read = $_GET['show_read'] ?? 'false'; // Whether to include read notifications
    
    // Build time filter for survey responses (uses submitted_at)
    $surveyTimeFilter = $timeRange > 0 ? "AND sr.submitted_at >= DATE_SUB(NOW(), INTERVAL {$timeRange} HOUR)" : "";
    
    // Build time filter for customer feedback (uses created_at)
    $feedbackTimeFilter = $timeRange > 0 ? "AND cf.created_at >= DATE_SUB(NOW(), INTERVAL {$timeRange} HOUR)" : "";
    
    // Build type filter
    $typeFilter = '';
    if ($type === 'survey_response') {
        $typeFilter = "AND type = 'survey_response'";
    } elseif ($type === 'customer_feedback') {
        $typeFilter = "AND type = 'customer_feedback'";
    }
    
    // Build priority filter
    $priorityFilter = '';
    if ($priority) {
        $priorityFilter = "AND priority = '{$priority}'";
    }
    
    // Build read status filter
    $readStatusFilter = '';
    if ($show_read === 'false') {
        $readStatusFilter = "AND (nrs.is_read IS NULL OR nrs.is_read = 0) AND (nrs.dismissed IS NULL OR nrs.dismissed = 0)";
    }
    
    // Get notifications with filters and read status
    $sql = "SELECT 
        combined.type,
        combined.id,
        combined.title,
        combined.email,
        combined.created_at,
        combined.message,
        combined.priority,
        COALESCE(nrs.is_read, 0) as is_read,
        COALESCE(nrs.dismissed, 0) as dismissed,
        nrs.read_at,
        nrs.dismissed_at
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
        WHERE 1=1 {$surveyTimeFilter}
        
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
        WHERE 1=1 {$feedbackTimeFilter}
    ) as combined
    LEFT JOIN survey_notification_read_status nrs ON (
        nrs.user_id = ? AND 
        nrs.notification_type = combined.type AND 
        nrs.notification_id = combined.id
    )
    WHERE 1=1 {$typeFilter} {$priorityFilter} {$readStatusFilter}
    ORDER BY combined.created_at DESC
    LIMIT ? OFFSET ?";
    
    // Debug: Log the SQL query
    error_log("Notification SQL Query: " . $sql);
    error_log("Notification Parameters: limit=$limit, offset=$offset, type=$type, priority=$priority, timeRange=$timeRange");
    error_log("Survey Time Filter: " . $surveyTimeFilter);
    error_log("Feedback Time Filter: " . $feedbackTimeFilter);
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        error_log("SQL Prepare Error: " . $conn->error);
        send_response(false, 'Database query preparation failed: ' . $conn->error, null, 500);
    }
    
    $stmt->bind_param('iii', $user_id, $limit, $offset);
    $stmt->execute();
    
    if ($stmt->error) {
        error_log("SQL Execute Error: " . $stmt->error);
        send_response(false, 'Database query execution failed: ' . $stmt->error, null, 500);
    }
    
    $notifications = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    // Debug: Log the results
    error_log("Notification Query Results: " . json_encode($notifications));
    
    // Get statistics (without sending response)
    $stats = getNotificationCountsArray($conn);
    
    // Format timestamps
    foreach ($notifications as &$notification) {
        $notification['time_ago'] = getTimeAgo($notification['created_at']);
        $notification['created_at'] = date('Y-m-d H:i:s', strtotime($notification['created_at']));
    }
    
    send_response(true, 'Notifications retrieved successfully', [
        'notifications' => $notifications,
        'total' => count($notifications),
        'statistics' => $stats
    ]);
}

function getNotificationCountsArray($conn) {
    $user_id = getCurrentUserId();
    if (!$user_id) {
        return [
            'survey_responses' => 0,
            'customer_feedback' => 0,
            'urgent_feedback' => 0,
            'high_priority_feedback' => 0,
            'total_new' => 0
        ];
    }
    
    // Count unread survey responses (last 7 days)
    $survey_count_sql = "SELECT COUNT(*) as count 
                        FROM survey_responses sr
                        JOIN surveys s ON s.survey_id = sr.survey_id
                        LEFT JOIN survey_notification_read_status nrs ON (
                            nrs.user_id = ? AND 
                            nrs.notification_type = 'survey_response' AND 
                            nrs.notification_id = sr.response_id
                        )
                        WHERE sr.submitted_at >= DATE_SUB(NOW(), INTERVAL 168 HOUR)
                        AND (nrs.is_read IS NULL OR nrs.is_read = 0) 
                        AND (nrs.dismissed IS NULL OR nrs.dismissed = 0)";
    $stmt = $conn->prepare($survey_count_sql);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $survey_count = $result->fetch_assoc()['count'];
    $stmt->close();
    
    // Count unread customer feedback (last 7 days)
    $feedback_count_sql = "SELECT COUNT(*) as count 
                           FROM customer_feedback cf
                           LEFT JOIN survey_notification_read_status nrs ON (
                               nrs.user_id = ? AND 
                               nrs.notification_type = 'customer_feedback' AND 
                               nrs.notification_id = cf.feedback_id
                           )
                           WHERE cf.created_at >= DATE_SUB(NOW(), INTERVAL 168 HOUR)
                           AND (nrs.is_read IS NULL OR nrs.is_read = 0) 
                           AND (nrs.dismissed IS NULL OR nrs.dismissed = 0)";
    $stmt = $conn->prepare($feedback_count_sql);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $feedback_count = $result->fetch_assoc()['count'];
    $stmt->close();
    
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

function getNotificationCounts() {
    global $conn;
    
    $counts = getNotificationCountsArray($conn);
    send_response(true, 'Notification counts retrieved successfully', $counts);
}

function markNotificationAsRead() {
    global $conn;
    
    $user_id = getCurrentUserId();
    if (!$user_id) {
        send_response(false, 'User not authenticated', null, 401);
    }
    
    $notification_type = $_POST['notification_type'] ?? '';
    $notification_id = intval($_POST['notification_id'] ?? 0);
    $action = $_POST['action'] ?? 'read'; // 'read' or 'dismiss'
    
    if (!$notification_type || !$notification_id) {
        send_response(false, 'Missing notification_type or notification_id', null, 400);
    }
    
    if (!in_array($notification_type, ['survey_response', 'customer_feedback'])) {
        send_response(false, 'Invalid notification_type', null, 400);
    }
    
    try {
        if ($action === 'read') {
            // Mark as read
            $sql = "INSERT INTO survey_notification_read_status (user_id, notification_type, notification_id, is_read, read_at) 
                    VALUES (?, ?, ?, 1, NOW()) 
                    ON DUPLICATE KEY UPDATE is_read = 1, read_at = NOW()";
        } else {
            // Mark as dismissed
            $sql = "INSERT INTO survey_notification_read_status (user_id, notification_type, notification_id, dismissed, dismissed_at) 
                    VALUES (?, ?, ?, 1, NOW()) 
                    ON DUPLICATE KEY UPDATE dismissed = 1, dismissed_at = NOW()";
        }
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('isi', $user_id, $notification_type, $notification_id);
        $stmt->execute();
        
        if ($stmt->error) {
            send_response(false, 'Database error: ' . $stmt->error, null, 500);
        }
        
        $stmt->close();
        send_response(true, 'Notification ' . $action . ' successfully');
        
    } catch (Exception $e) {
        error_log("Mark notification error: " . $e->getMessage());
        send_response(false, 'Failed to mark notification as ' . $action, null, 500);
    }
}

function markAllNotificationsAsRead() {
    global $conn;
    
    $user_id = getCurrentUserId();
    if (!$user_id) {
        send_response(false, 'User not authenticated', null, 401);
    }
    
    try {
        // Mark all survey responses as read
        $survey_sql = "INSERT INTO survey_notification_read_status (user_id, notification_type, notification_id, is_read, read_at)
                       SELECT ?, 'survey_response', sr.response_id, 1, NOW()
                       FROM survey_responses sr
                       JOIN surveys s ON s.survey_id = sr.survey_id
                       WHERE sr.submitted_at >= DATE_SUB(NOW(), INTERVAL 168 HOUR)
                       AND NOT EXISTS (
                           SELECT 1 FROM survey_notification_read_status nrs 
                           WHERE nrs.user_id = ? 
                           AND nrs.notification_type = 'survey_response' 
                           AND nrs.notification_id = sr.response_id
                           AND nrs.is_read = 1
                       )
                       ON DUPLICATE KEY UPDATE is_read = 1, read_at = NOW()";
        
        $stmt = $conn->prepare($survey_sql);
        $stmt->bind_param('ii', $user_id, $user_id);
        $stmt->execute();
        
        if ($stmt->error) {
            send_response(false, 'Database error marking survey responses: ' . $stmt->error, null, 500);
        }
        $stmt->close();
        
        // Mark all customer feedback as read
        $feedback_sql = "INSERT INTO survey_notification_read_status (user_id, notification_type, notification_id, is_read, read_at)
                         SELECT ?, 'customer_feedback', cf.feedback_id, 1, NOW()
                         FROM customer_feedback cf
                         WHERE cf.created_at >= DATE_SUB(NOW(), INTERVAL 168 HOUR)
                         AND NOT EXISTS (
                             SELECT 1 FROM survey_notification_read_status nrs 
                             WHERE nrs.user_id = ? 
                             AND nrs.notification_type = 'customer_feedback' 
                             AND nrs.notification_id = cf.feedback_id
                             AND nrs.is_read = 1
                         )
                         ON DUPLICATE KEY UPDATE is_read = 1, read_at = NOW()";
        
        $stmt = $conn->prepare($feedback_sql);
        $stmt->bind_param('ii', $user_id, $user_id);
        $stmt->execute();
        
        if ($stmt->error) {
            send_response(false, 'Database error marking customer feedback: ' . $stmt->error, null, 500);
        }
        $stmt->close();
        
        send_response(true, 'All notifications marked as read successfully');
        
    } catch (Exception $e) {
        error_log("Mark all notifications error: " . $e->getMessage());
        send_response(false, 'Failed to mark all notifications as read', null, 500);
    }
}

function getTimeAgo($datetime) {
    $time = time() - strtotime($datetime);
    
    if ($time < 60) return 'just now';
    if ($time < 3600) return floor($time/60) . ' minutes ago';
    if ($time < 86400) return floor($time/3600) . ' hours ago';
    if ($time < 2592000) return floor($time/86400) . ' days ago';
    
    return date('M j, Y', strtotime($datetime));
}
?>
