<?php
/**
 * Notification Widget Component
 * Displays recent notifications in a compact widget format
 */

// Include database configuration
require_once '../src/db_config.php';
require_once '../src/auth_helper.php';

// Check if user is authenticated
requireAuth();

// Get notification counts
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

// Get recent notifications
function getRecentNotifications($conn, $limit = 5) {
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
    WHERE sr.submitted_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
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
    WHERE cf.created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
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
    if ($time < 3600) return floor($time/60) . 'm ago';
    if ($time < 86400) return floor($time/3600) . 'h ago';
    if ($time < 2592000) return floor($time/86400) . 'd ago';
    
    return date('M j', strtotime($datetime));
}

// Get data
$counts = getNotificationCounts($conn);
$recent_notifications = getRecentNotifications($conn, 5);
?>

<style>
.notification-widget {
    background: white;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid #e2e8f0;
    overflow: hidden;
    margin-bottom: 30px;
}

.notification-widget-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.notification-widget-header h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.notification-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 15px;
    padding: 20px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
}

.stat-item {
    text-align: center;
    padding: 15px;
    background: white;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
}

.stat-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.stat-item.urgent {
    border-left: 4px solid #ef4444;
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
}

.stat-item.high {
    border-left: 4px solid #f59e0b;
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
}

.stat-item.info {
    border-left: 4px solid #3b82f6;
    background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
}

.stat-number {
    font-size: 24px;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 5px;
}

.stat-label {
    font-size: 12px;
    color: #6b7280;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.notification-list {
    max-height: 300px;
    overflow-y: auto;
}

.notification-item {
    padding: 15px 20px;
    border-bottom: 1px solid #f1f5f9;
    transition: all 0.3s ease;
    cursor: pointer;
    position: relative;
}

.notification-item:hover {
    background: #f8fafc;
}

.notification-item:last-child {
    border-bottom: none;
}

.notification-item.urgent {
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
    border-left: 4px solid #ef4444;
}

.notification-item.high {
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    border-left: 4px solid #f59e0b;
}

.notification-item.info {
    background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    border-left: 4px solid #3b82f6;
}

.notification-content {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.notification-title {
    font-weight: 600;
    color: #2d3748;
    font-size: 14px;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.notification-message {
    color: #6b7280;
    font-size: 13px;
    margin: 0;
}

.notification-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 8px;
}

.notification-time {
    font-size: 11px;
    color: #9ca3af;
    font-weight: 500;
}

.notification-type {
    font-size: 10px;
    padding: 2px 6px;
    border-radius: 10px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.notification-type.survey_response {
    background: #dbeafe;
    color: #1e40af;
}

.notification-type.customer_feedback {
    background: #d1fae5;
    color: #065f46;
}

.notification-widget-footer {
    padding: 15px 20px;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    text-align: center;
}

.view-all-btn {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    text-decoration: none;
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.view-all-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    color: white;
}

.no-notifications {
    padding: 40px 20px;
    text-align: center;
    color: #6b7280;
}

.no-notifications i {
    font-size: 48px;
    margin-bottom: 15px;
    opacity: 0.5;
}

/* Mobile responsive */
@media (max-width: 768px) {
    .notification-stats {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }
    
    .stat-item {
        padding: 10px;
        text-align: center;
    }
    
    .stat-number {
        font-size: 20px;
    }
    
    .stat-label {
        font-size: 11px;
    }
    
    .notification-widget {
        margin: 10px;
        width: calc(100% - 20px);
    }
    
    .notification-widget-header {
        text-align: center;
    }
    
    .notification-widget-header h3 {
        justify-content: center;
    }
    
    .notification-item {
        text-align: center;
    }
    
    .notification-content {
        text-align: center;
    }
    
    .notification-meta {
        justify-content: center;
        flex-direction: column;
        gap: 5px;
    }
    
    .notification-time {
        text-align: center;
    }
}

@media (max-width: 480px) {
    .notification-stats {
        grid-template-columns: 1fr;
    }
    
    .notification-widget {
        margin: 5px;
        width: calc(100% - 10px);
    }
    
    .notification-widget-header {
        text-align: center;
        padding: 15px;
    }
    
    .notification-widget-header h3 {
        justify-content: center;
        font-size: 14px;
    }
    
    .notification-item {
        text-align: center;
        padding: 12px 15px;
    }
    
    .notification-content {
        text-align: center;
    }
    
    .notification-meta {
        justify-content: center;
        flex-direction: column;
        gap: 5px;
    }
    
    .notification-time {
        text-align: center;
    }
    
    .notification-widget-footer {
        text-align: center;
    }
    
    .view-all-btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="notification-widget">
    <div class="notification-widget-header">
        <h3>
            <i class="fa-solid fa-bell"></i>
            Recent Activity
        </h3>
        <span class="notification-count" id="widgetNotificationCount">
            <?php echo $counts['total_new']; ?>
        </span>
    </div>
    
    <div class="notification-stats">
        <div class="stat-item info">
            <div class="stat-number"><?php echo $counts['survey_responses']; ?></div>
            <div class="stat-label">Survey Responses</div>
        </div>
        <div class="stat-item info">
            <div class="stat-number"><?php echo $counts['customer_feedback']; ?></div>
            <div class="stat-label">Customer Feedback</div>
        </div>
        <?php if ($counts['urgent_feedback'] > 0): ?>
        <div class="stat-item urgent">
            <div class="stat-number"><?php echo $counts['urgent_feedback']; ?></div>
            <div class="stat-label">Urgent</div>
        </div>
        <?php endif; ?>
        <?php if ($counts['high_priority_feedback'] > 0): ?>
        <div class="stat-item high">
            <div class="stat-number"><?php echo $counts['high_priority_feedback']; ?></div>
            <div class="stat-label">High Priority</div>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="notification-list">
        <?php if (empty($recent_notifications)): ?>
            <div class="no-notifications">
                <i class="fa-solid fa-bell-slash"></i>
                <p>No recent activity</p>
            </div>
        <?php else: ?>
            <?php foreach ($recent_notifications as $notification): ?>
                <div class="notification-item <?php echo $notification['priority']; ?>" 
                     data-type="<?php echo $notification['type']; ?>" 
                     data-id="<?php echo $notification['id']; ?>"
                     onclick="handleNotificationClick('<?php echo $notification['type']; ?>', <?php echo $notification['id']; ?>)">
                    <div class="notification-content">
                        <h4 class="notification-title">
                            <i class="fa-solid fa-<?php echo $notification['type'] === 'survey_response' ? 'chart-line' : 'comment'; ?>"></i>
                            <?php echo htmlspecialchars($notification['title']); ?>
                        </h4>
                        <p class="notification-message"><?php echo htmlspecialchars($notification['message']); ?></p>
                        <div class="notification-meta">
                            <span class="notification-time"><?php echo $notification['time_ago']; ?></span>
                            <span class="notification-type <?php echo $notification['type']; ?>">
                                <?php echo str_replace('_', ' ', $notification['type']); ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <div class="notification-widget-footer">
        <a href="feedback_dashboard.php" class="view-all-btn">
            <i class="fa-solid fa-eye"></i>
            View All Activity
        </a>
    </div>
</div>

<script>
function handleNotificationClick(type, id) {
    if (type === 'customer_feedback') {
        window.location.href = `feedback_detail.php?id=${id}`;
    } else if (type === 'survey_response') {
        window.location.href = `survey_responses.php?response_id=${id}`;
    }
}

// Auto-refresh notification count every 2 minutes (reduced frequency)
setInterval(function() {
    // Only refresh if page is visible
    if (document.visibilityState === 'visible') {
        fetch('../api/admin/notifications.php?action=get_counts')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const countElement = document.getElementById('widgetNotificationCount');
                    if (countElement) {
                        countElement.textContent = data.data.total_new;
                    }
                }
            })
            .catch(error => {
                console.error('Error refreshing notification count:', error);
            });
    }
}, 120000); // Increased from 30 to 120 seconds
</script>
