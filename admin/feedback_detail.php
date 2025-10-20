<?php
/**
 * Customer Feedback Detail Page
 * View and manage individual feedback
 */

require_once '../src/db_config.php';

// Check if user is logged in
if (!isset($_SESSION['CSTDC_SESS_ID'])) {
    header("Location: ../signin.php");
    exit();
}

// Get feedback ID
$feedback_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($feedback_id <= 0) {
    header("Location: feedback_dashboard.php");
    exit();
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_status') {
        $new_status = $_POST['status'];
        $new_priority = $_POST['priority'];
        $notes = $_POST['notes'];
        
        $update_sql = "UPDATE customer_feedback SET status = ?, priority = ?, notes = ? WHERE feedback_id = ?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("sssi", $new_status, $new_priority, $notes, $feedback_id);
        
        if ($stmt->execute()) {
            $success_message = "Feedback updated successfully!";
        } else {
            $error_message = "Failed to update feedback.";
        }
        $stmt->close();
    }
}

// Get feedback details
$sql = "SELECT * FROM customer_feedback WHERE feedback_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $feedback_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: feedback_dashboard.php");
    exit();
}

$feedback = $result->fetch_assoc();
$stmt->close();

// Set page title for admin header
$page_title = "Feedback #{$feedback_id} - Detail";
?>

<?php include 'admin_header.php'; ?>

<!-- Mobile Overlay -->
<div class="admin-overlay" onclick="closeSidebar()"></div>

<style>
    /* Enhanced Feedback Detail Styles */
    .feedback-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
        animation: fadeInUp 0.6s ease-out;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .feedback-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 25px 35px;
        border-radius: 15px;
        margin-bottom: 25px;
        box-shadow: 0 8px 32px rgba(102, 126, 234, 0.3);
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        overflow: hidden;
    }
    
    .feedback-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(255,255,255,0.1) 0%, transparent 50%);
        pointer-events: none;
    }
    
    .feedback-header h1 {
        color: white;
        font-size: 28px;
        margin: 0;
        font-weight: 700;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        position: relative;
        z-index: 1;
    }
    
    .feedback-header-actions {
        display: flex;
        gap: 15px;
        align-items: center;
        position: relative;
        z-index: 1;
    }
    
    .back-btn {
        padding: 12px 24px;
        background: rgba(255, 255, 255, 0.2);
        color: white;
        text-decoration: none;
        border-radius: 25px;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: 2px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(10px);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .back-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    
    .feedback-content {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 25px;
        animation: fadeInUp 0.8s ease-out 0.2s both;
    }
    
    .feedback-card {
        background: white;
        padding: 35px;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border: 1px solid rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .feedback-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    }
    
    .feedback-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }
    
    .feedback-card h2 {
        color: #2d3748;
        margin-bottom: 25px;
        font-size: 20px;
        font-weight: 700;
        position: relative;
        padding-bottom: 15px;
    }
    
    .feedback-card h2::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 3px;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        border-radius: 2px;
    }
    
    .info-row {
        margin-bottom: 25px;
        padding: 15px;
        background: #f8fafc;
        border-radius: 10px;
        border-left: 4px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    
    .info-row:hover {
        background: #f1f5f9;
        border-left-color: #667eea;
        transform: translateX(5px);
    }
    
    .info-label {
        font-weight: 700;
        color: #4a5568;
        font-size: 12px;
        text-transform: uppercase;
        margin-bottom: 8px;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .info-label::before {
        content: '●';
        color: #667eea;
        font-size: 8px;
    }
    
    .info-value {
        color: #2d3748;
        font-size: 16px;
        font-weight: 500;
        line-height: 1.5;
    }
    
    .message-box {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 25px;
        border-radius: 12px;
        border-left: 5px solid #667eea;
        margin-top: 15px;
        white-space: pre-wrap;
        word-wrap: break-word;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        position: relative;
    }
    
    .message-box::before {
        content: '💬';
        position: absolute;
        top: 15px;
        right: 15px;
        font-size: 20px;
        opacity: 0.3;
    }
    
    .badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    .badge:hover {
        transform: scale(1.05);
    }
    
    .badge.new { 
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); 
        color: #1e40af; 
        border: 1px solid #93c5fd;
    }
    .badge.in-progress { 
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); 
        color: #92400e; 
        border: 1px solid #fbbf24;
    }
    .badge.resolved { 
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); 
        color: #065f46; 
        border: 1px solid #6ee7b7;
    }
    .badge.closed { 
        background: linear-gradient(135deg, #e5e7eb 0%, #d1d5db 100%); 
        color: #374151; 
        border: 1px solid #9ca3af;
    }
    .badge.low { 
        background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); 
        color: #3730a3; 
        border: 1px solid #a5b4fc;
    }
    .badge.medium { 
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); 
        color: #92400e; 
        border: 1px solid #fbbf24;
    }
    .badge.high { 
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%); 
        color: #991b1b; 
        border: 1px solid #f87171;
    }
    .badge.urgent { 
        background: linear-gradient(135deg, #fecaca 0%, #fca5a5 100%); 
        color: #7f1d1d; 
        font-weight: 700; 
        border: 1px solid #ef4444;
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }
    
    .form-group {
        margin-bottom: 25px;
    }
    
    .form-group label {
        display: block;
        font-weight: 700;
        color: #374151;
        margin-bottom: 10px;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 15px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 14px;
        font-family: inherit;
        transition: all 0.3s ease;
        background: #f8fafc;
    }
    
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    .form-group textarea {
        min-height: 120px;
        resize: vertical;
    }
    
    .btn-primary {
        width: 100%;
        padding: 15px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        position: relative;
        overflow: hidden;
    }
    
    .btn-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }
    
    .btn-primary:hover::before {
        left: 100%;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }
    
    .btn-primary:active {
        transform: translateY(0);
    }
    
    .alert {
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 25px;
        font-size: 14px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 12px;
        animation: slideInDown 0.5s ease-out;
        position: relative;
    }
    
    .alert-close {
        position: absolute;
        top: 10px;
        right: 10px;
        background: none;
        border: none;
        color: inherit;
        font-size: 16px;
        cursor: pointer;
        padding: 5px;
        border-radius: 50%;
        transition: all 0.3s ease;
        opacity: 0.7;
    }
    
    .alert-close:hover {
        opacity: 1;
        background: rgba(0, 0, 0, 0.1);
        transform: scale(1.1);
    }
    
    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes slideOutUp {
        from {
            opacity: 1;
            transform: translateY(0);
        }
        to {
            opacity: 0;
            transform: translateY(-20px);
        }
    }
    
    .alert-success {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
        border: 1px solid #6ee7b7;
    }
    
    .alert-error {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #991b1b;
        border: 1px solid #f87171;
    }
    
    .metadata {
        font-size: 12px;
        color: #718096;
        margin-top: 8px;
        font-style: italic;
    }
    
    .status-indicator {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        background: rgba(102, 126, 234, 0.1);
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        color: #667eea;
    }
    
    .priority-indicator {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        background: rgba(245, 158, 11, 0.1);
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        color: #f59e0b;
    }
    
    /* Mobile Responsive Styles */
    @media (max-width: 1024px) {
        .feedback-container {
            max-width: 900px;
        }
        
        .feedback-content {
            gap: 15px;
        }
    }
    
    @media (max-width: 768px) {
        .feedback-container {
            padding: 10px;
        }
        
        .feedback-header {
            flex-direction: column;
            gap: 15px;
            padding: 15px 20px;
        }
        
        .feedback-header h1 {
            font-size: 20px;
        }
        
        .back-btn {
            padding: 8px 16px;
            font-size: 13px;
        }
        
        .feedback-content {
            grid-template-columns: 1fr;
            gap: 15px;
        }
        
        .feedback-card {
            padding: 20px;
        }
        
        .feedback-card h2 {
            font-size: 16px;
            margin-bottom: 15px;
        }
        
        .info-label {
            font-size: 12px;
        }
        
        .info-value {
            font-size: 14px;
        }
        
        .message-box {
            padding: 15px;
            font-size: 14px;
        }
        
        .badge {
            padding: 4px 10px;
            font-size: 12px;
        }
        
        .form-group label {
            font-size: 13px;
        }
        
        .form-group select,
        .form-group textarea {
            font-size: 13px;
            padding: 8px;
        }
        
        .btn-primary {
            padding: 10px;
            font-size: 14px;
        }
    }
    
    @media (max-width: 480px) {
        .feedback-container {
            padding: 5px;
        }
        
        .feedback-header {
            padding: 12px 15px;
        }
        
        .feedback-header h1 {
            font-size: 18px;
        }
        
        .back-btn {
            padding: 6px 12px;
            font-size: 12px;
        }
        
        .feedback-card {
            padding: 15px;
        }
        
        .feedback-card h2 {
            font-size: 15px;
            margin-bottom: 12px;
        }
        
        .info-row {
            margin-bottom: 15px;
        }
        
        .info-label {
            font-size: 11px;
        }
        
        .info-value {
            font-size: 13px;
        }
        
        .message-box {
            padding: 12px;
            font-size: 13px;
        }
        
        .badge {
            padding: 3px 8px;
            font-size: 11px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            font-size: 12px;
        }
        
        .form-group select,
        .form-group textarea {
            font-size: 12px;
            padding: 6px;
        }
        
        .form-group textarea {
            min-height: 100px;
        }
        
        .btn-primary {
            padding: 8px;
            font-size: 13px;
        }
        
        .alert {
            padding: 12px;
            font-size: 13px;
        }
    }
</style>

<div class="feedback-container">
    <div class="feedback-header">
        <h1>📝 Feedback #<?php echo $feedback_id; ?></h1>
        <div class="feedback-header-actions">
            <a href="feedback_dashboard.php" class="back-btn">
                <i class="fa-solid fa-arrow-left"></i>
                Back to Dashboard
            </a>
        </div>
    </div>
    
    <div class="feedback-content">
        <!-- Feedback Details -->
        <div class="feedback-card">
            <h2><i class="fa-solid fa-user-circle"></i> Feedback Details</h2>
            
            <div class="info-row">
                <div class="info-label"><i class="fa-solid fa-user"></i> Full Name</div>
                <div class="info-value"><?php echo htmlspecialchars($feedback['full_name']); ?></div>
            </div>
            
            <div class="info-row">
                <div class="info-label"><i class="fa-solid fa-envelope"></i> Email Address</div>
                <div class="info-value">
                    <a href="mailto:<?php echo htmlspecialchars($feedback['email']); ?>" style="color: #667eea; text-decoration: none; font-weight: 600;">
                        <i class="fa-solid fa-external-link-alt"></i>
                        <?php echo htmlspecialchars($feedback['email']); ?>
                    </a>
                </div>
            </div>
            
            <?php if (!empty($feedback['phone'])): ?>
            <div class="info-row">
                <div class="info-label"><i class="fa-solid fa-phone"></i> Phone Number</div>
                <div class="info-value">
                    <a href="tel:<?php echo htmlspecialchars($feedback['phone']); ?>" style="color: #667eea; text-decoration: none; font-weight: 600;">
                        <i class="fa-solid fa-phone-alt"></i>
                        <?php echo htmlspecialchars($feedback['phone']); ?>
                    </a>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="info-row">
                <div class="info-label"><i class="fa-solid fa-tag"></i> Subject</div>
                <div class="info-value" style="font-weight: 700; font-size: 18px; color: #2d3748;">
                    <?php echo htmlspecialchars($feedback['subject']); ?>
                </div>
            </div>
            
            <div class="info-row">
                <div class="info-label"><i class="fa-solid fa-comment-dots"></i> Message</div>
                <div class="message-box">
                    <?php echo nl2br(htmlspecialchars($feedback['message'])); ?>
                </div>
            </div>
            
            <div class="info-row">
                <div class="info-label"><i class="fa-solid fa-calendar-alt"></i> Submission Date</div>
                <div class="info-value">
                    <i class="fa-solid fa-clock"></i>
                    <?php echo date('F d, Y \a\t h:i A', strtotime($feedback['created_at'])); ?>
                </div>
                <div class="metadata">
                    <i class="fa-solid fa-globe"></i>
                    IP: <?php echo htmlspecialchars($feedback['ip_address'] ?? 'N/A'); ?>
                </div>
            </div>
            
            <?php if (!empty($feedback['notes'])): ?>
            <div class="info-row">
                <div class="info-label"><i class="fa-solid fa-sticky-note"></i> Internal Notes</div>
                <div class="message-box" style="border-left-color: #f59e0b; background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);">
                    <i class="fa-solid fa-info-circle" style="color: #f59e0b; margin-right: 8px;"></i>
                    <?php echo nl2br(htmlspecialchars($feedback['notes'])); ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Management Panel -->
        <div>
            <div class="feedback-card">
                <h2><i class="fa-solid fa-chart-line"></i> Current Status</h2>
                
                <div class="info-row">
                    <div class="info-label"><i class="fa-solid fa-flag"></i> Status</div>
                    <div class="info-value">
                        <span class="badge <?php echo $feedback['status']; ?>">
                            <?php 
                            $status_icons = [
                                'new' => 'fa-solid fa-plus-circle',
                                'in_progress' => 'fa-solid fa-spinner',
                                'resolved' => 'fa-solid fa-check-circle',
                                'closed' => 'fa-solid fa-times-circle'
                            ];
                            $icon = $status_icons[$feedback['status']] ?? 'fa-solid fa-circle';
                            ?>
                            <i class="<?php echo $icon; ?>"></i>
                            <?php echo ucfirst(str_replace('_', ' ', $feedback['status'])); ?>
                        </span>
                    </div>
                </div>
                
                <div class="info-row">
                    <div class="info-label"><i class="fa-solid fa-exclamation-triangle"></i> Priority</div>
                    <div class="info-value">
                        <span class="badge <?php echo $feedback['priority']; ?>">
                            <?php 
                            $priority_icons = [
                                'low' => 'fa-solid fa-arrow-down',
                                'medium' => 'fa-solid fa-minus',
                                'high' => 'fa-solid fa-arrow-up',
                                'urgent' => 'fa-solid fa-fire'
                            ];
                            $icon = $priority_icons[$feedback['priority']] ?? 'fa-solid fa-circle';
                            ?>
                            <i class="<?php echo $icon; ?>"></i>
                            <?php echo ucfirst($feedback['priority']); ?>
                        </span>
                    </div>
                </div>
                
                <div class="info-row">
                    <div class="info-label"><i class="fa-solid fa-clock"></i> Last Updated</div>
                    <div class="info-value">
                        <i class="fa-solid fa-calendar-check"></i>
                        <?php echo date('M d, Y h:i A', strtotime($feedback['updated_at'])); ?>
                    </div>
                </div>
            </div>
            
            <div class="feedback-card" id="update-feedback-section" style="margin-top: 25px;">
                <h2><i class="fa-solid fa-edit"></i> Update Feedback</h2>
                
                <?php if (isset($success_message)): ?>
                <div class="alert alert-success" id="success-alert">
                    <i class="fa-solid fa-check-circle"></i>
                    <span><?php echo $success_message; ?></span>
                    <button type="button" class="alert-close" onclick="closeAlert('success-alert')">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>
                <?php endif; ?>
                
                <?php if (isset($error_message)): ?>
                <div class="alert alert-error">
                    <i class="fa-solid fa-exclamation-circle"></i>
                    <?php echo $error_message; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" id="feedbackForm">
                    <input type="hidden" name="action" value="update_status">
                    
                    <div class="form-group">
                        <label for="status"><i class="fa-solid fa-flag"></i> Status</label>
                        <select name="status" id="status" required>
                            <option value="new" <?php echo $feedback['status'] === 'new' ? 'selected' : ''; ?>>
                                🆕 New
                            </option>
                            <option value="in_progress" <?php echo $feedback['status'] === 'in_progress' ? 'selected' : ''; ?>>
                                🔄 In Progress
                            </option>
                            <option value="resolved" <?php echo $feedback['status'] === 'resolved' ? 'selected' : ''; ?>>
                                ✅ Resolved
                            </option>
                            <option value="closed" <?php echo $feedback['status'] === 'closed' ? 'selected' : ''; ?>>
                                ❌ Closed
                            </option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="priority"><i class="fa-solid fa-exclamation-triangle"></i> Priority</label>
                        <select name="priority" id="priority" required>
                            <option value="low" <?php echo $feedback['priority'] === 'low' ? 'selected' : ''; ?>>
                                🔵 Low
                            </option>
                            <option value="medium" <?php echo $feedback['priority'] === 'medium' ? 'selected' : ''; ?>>
                                🟡 Medium
                            </option>
                            <option value="high" <?php echo $feedback['priority'] === 'high' ? 'selected' : ''; ?>>
                                🟠 High
                            </option>
                            <option value="urgent" <?php echo $feedback['priority'] === 'urgent' ? 'selected' : ''; ?>>
                                🔴 Urgent
                            </option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes"><i class="fa-solid fa-sticky-note"></i> Internal Notes</label>
                        <textarea name="notes" id="notes" placeholder="Add internal notes about this feedback..." rows="4"><?php echo htmlspecialchars($feedback['notes'] ?? ''); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-save"></i>
                        Update Feedback
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Enhanced UI/UX JavaScript functionality

// Mobile sidebar toggle functionality
function toggleSidebar() {
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.querySelector('.admin-overlay');
    
    if (sidebar.classList.contains('open')) {
        closeSidebar();
    } else {
        openSidebar();
    }
}

function openSidebar() {
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.querySelector('.admin-overlay');
    
    sidebar.classList.add('open');
    if (overlay) {
        overlay.classList.add('open');
    }
}

function closeSidebar() {
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.querySelector('.admin-overlay');
    
    sidebar.classList.remove('open');
    if (overlay) {
        overlay.classList.remove('open');
    }
}

// Enhanced form interactions
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide success alert after 5 seconds and scroll to update section
    const successAlert = document.getElementById('success-alert');
    if (successAlert) {
        // Scroll to the update feedback section
        const updateSection = document.getElementById('update-feedback-section');
        if (updateSection) {
            setTimeout(() => {
                updateSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                
                // Add highlight effect
                updateSection.style.boxShadow = '0 0 20px rgba(102, 126, 234, 0.3)';
                updateSection.style.border = '2px solid #667eea';
                
                // Remove highlight after 3 seconds
                setTimeout(() => {
                    updateSection.style.boxShadow = '';
                    updateSection.style.border = '';
                }, 3000);
            }, 100);
        }
        
        // Auto-hide alert after 5 seconds
        setTimeout(() => {
            successAlert.style.animation = 'slideOutUp 0.5s ease-in';
            setTimeout(() => {
                successAlert.style.display = 'none';
            }, 500);
        }, 5000);
    }
    
    // Form validation and enhancement
    const form = document.getElementById('feedbackForm');
    const statusSelect = document.getElementById('status');
    const prioritySelect = document.getElementById('priority');
    const notesTextarea = document.getElementById('notes');
    
    // Add real-time validation feedback
    if (statusSelect) {
        statusSelect.addEventListener('change', function() {
            updateStatusIndicator(this.value);
        });
    }
    
    if (prioritySelect) {
        prioritySelect.addEventListener('change', function() {
            updatePriorityIndicator(this.value);
        });
    }
    
    // Auto-resize textarea
    if (notesTextarea) {
        notesTextarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });
    }
    
    // Form submission enhancement
    if (form) {
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Show loading state
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Updating...';
            submitBtn.disabled = true;
            
            // Re-enable after 3 seconds (in case of slow response)
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 3000);
        });
    }
    
    // Add smooth scrolling for better UX
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Add hover effects to cards
    const cards = document.querySelectorAll('.feedback-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // Add click-to-copy functionality for email and phone
    const emailLinks = document.querySelectorAll('a[href^="mailto:"]');
    const phoneLinks = document.querySelectorAll('a[href^="tel:"]');
    
    [...emailLinks, ...phoneLinks].forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const text = this.textContent.trim();
            navigator.clipboard.writeText(text).then(() => {
                showToast('Copied to clipboard!', 'success');
            });
        });
    });
    
    // Overlay click handler
    const overlay = document.querySelector('.admin-overlay');
    if (overlay) {
        overlay.addEventListener('click', closeSidebar);
    }
});

// Update status indicator with animation
function updateStatusIndicator(status) {
    const statusBadge = document.querySelector('.badge.' + status);
    if (statusBadge) {
        statusBadge.style.animation = 'pulse 0.5s ease-in-out';
        setTimeout(() => {
            statusBadge.style.animation = '';
        }, 500);
    }
}

// Update priority indicator with animation
function updatePriorityIndicator(priority) {
    const priorityBadge = document.querySelector('.badge.' + priority);
    if (priorityBadge) {
        priorityBadge.style.animation = 'pulse 0.5s ease-in-out';
        setTimeout(() => {
            priorityBadge.style.animation = '';
        }, 500);
    }
}

// Close alert function
function closeAlert(alertId) {
    const alert = document.getElementById(alertId);
    if (alert) {
        alert.style.animation = 'slideOutUp 0.5s ease-in';
        setTimeout(() => {
            alert.style.display = 'none';
        }, 500);
    }
}

// Toast notification system
function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `
        <i class="fa-solid fa-${type === 'success' ? 'check-circle' : 'info-circle'}"></i>
        <span>${message}</span>
    `;
    
    // Add toast styles
    toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? '#10b981' : '#3b82f6'};
        color: white;
        padding: 15px 20px;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        z-index: 10000;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 600;
        animation: slideInRight 0.3s ease-out;
    `;
    
    document.body.appendChild(toast);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        toast.style.animation = 'slideOutRight 0.3s ease-in';
        setTimeout(() => {
            document.body.removeChild(toast);
        }, 300);
    }, 3000);
}

// Add CSS for animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    
    @keyframes slideOutRight {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(style);

// Logout confirmation with enhanced UI
function confirmLogout() {
    if (confirm('Are you sure you want to logout?')) {
        // Add loading state
        const logoutBtn = document.querySelector('.admin-logout');
        if (logoutBtn) {
            logoutBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Logging out...';
            logoutBtn.style.pointerEvents = 'none';
        }
        window.location.href = '../logout.php';
    }
}

// Add keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + S to save form
    if ((e.ctrlKey || e.metaKey) && e.key === 's') {
        e.preventDefault();
        const form = document.getElementById('feedbackForm');
        if (form) {
            form.submit();
        }
    }
    
    // Escape to close sidebar on mobile
    if (e.key === 'Escape') {
        closeSidebar();
    }
});
</script>

            </div>
        </div>
    </div>
</body>
</html>

<?php
$conn->close();
?>
