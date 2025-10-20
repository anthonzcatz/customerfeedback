<?php
/**
 * Notification System Test Page
 * Debug and test notification functionality
 */

require_once '../src/db_config.php';
require_once '../src/auth_helper.php';

// Set page title
$page_title = 'Notification Test';
?>

<?php
// Include admin header
include 'admin_header.php';
?>

<style>
    .test-container {
        max-width: 1000px;
        margin: 0 auto;
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }
    
    .test-section {
        margin-bottom: 30px;
        padding: 20px;
        background: #f8fafc;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
    }
    
    .test-section h3 {
        margin: 0 0 15px 0;
        color: #2d3748;
        font-size: 18px;
        font-weight: 600;
    }
    
    .test-button {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-right: 10px;
        margin-bottom: 10px;
    }
    
    .test-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .test-button.danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    }
    
    .test-button.success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }
    
    .test-results {
        background: #f1f5f9;
        padding: 15px;
        border-radius: 8px;
        margin-top: 15px;
        font-family: monospace;
        font-size: 12px;
        white-space: pre-wrap;
        max-height: 300px;
        overflow-y: auto;
    }
    
    .status-indicator {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin-right: 8px;
    }
    
    .status-indicator.success {
        background: #10b981;
    }
    
    .status-indicator.error {
        background: #ef4444;
    }
    
    .status-indicator.warning {
        background: #f59e0b;
    }
</style>

<div class="test-container">
    <h1><i class="fa-solid fa-bug"></i> Notification System Test</h1>
    
    <div class="test-section">
        <h3><i class="fa-solid fa-database"></i> Database Connection Test</h3>
        <button class="test-button" onclick="testDatabaseConnection()">Test Database Connection</button>
        <div id="dbResults" class="test-results" style="display: none;"></div>
    </div>
    
    <div class="test-section">
        <h3><i class="fa-solid fa-bell"></i> Notification API Test</h3>
        <button class="test-button" onclick="testNotificationAPI()">Test Notification API</button>
        <button class="test-button" onclick="testNotificationCounts()">Test Count API</button>
        <div id="apiResults" class="test-results" style="display: none;"></div>
    </div>
    
    <div class="test-section">
        <h3><i class="fa-solid fa-chart-line"></i> Data Availability Test</h3>
        <button class="test-button" onclick="testDataAvailability()">Check Data Availability</button>
        <div id="dataResults" class="test-results" style="display: none;"></div>
    </div>
    
    <div class="test-section">
        <h3><i class="fa-solid fa-cog"></i> Notification Bell Test</h3>
        <button class="test-button" onclick="testNotificationBell()">Test Notification Bell</button>
        <button class="test-button success" onclick="enableDebugMode()">Enable Debug Mode</button>
        <button class="test-button danger" onclick="disableDebugMode()">Disable Debug Mode</button>
        <div id="bellResults" class="test-results" style="display: none;"></div>
    </div>
    
    <div class="test-section">
        <h3><i class="fa-solid fa-info-circle"></i> System Status</h3>
        <div id="systemStatus">
            <p><span class="status-indicator" id="dbStatus"></span> Database: <span id="dbStatusText">Unknown</span></p>
            <p><span class="status-indicator" id="apiStatus"></span> API: <span id="apiStatusText">Unknown</span></p>
            <p><span class="status-indicator" id="bellStatus"></span> Notification Bell: <span id="bellStatusText">Unknown</span></p>
        </div>
    </div>
</div>

<script>
// Test database connection
async function testDatabaseConnection() {
    const resultsDiv = document.getElementById('dbResults');
    resultsDiv.style.display = 'block';
    resultsDiv.textContent = 'Testing database connection...';
    
    try {
        const response = await fetch('../api/admin/notifications.php?action=get_counts');
        const data = await response.json();
        
        if (data.success) {
            resultsDiv.textContent = `✅ Database connection successful!\n\nResponse: ${JSON.stringify(data, null, 2)}`;
            updateStatus('dbStatus', 'success', 'Connected');
        } else {
            resultsDiv.textContent = `❌ Database connection failed!\n\nError: ${data.message}`;
            updateStatus('dbStatus', 'error', 'Failed');
        }
    } catch (error) {
        resultsDiv.textContent = `❌ Database connection error!\n\nError: ${error.message}`;
        updateStatus('dbStatus', 'error', 'Error');
    }
}

// Test notification API
async function testNotificationAPI() {
    const resultsDiv = document.getElementById('apiResults');
    resultsDiv.style.display = 'block';
    resultsDiv.textContent = 'Testing notification API...';
    
    try {
        const response = await fetch('../api/admin/notifications.php?action=get_notifications&limit=5');
        const data = await response.json();
        
        if (data.success) {
            resultsDiv.textContent = `✅ Notification API successful!\n\nResponse: ${JSON.stringify(data, null, 2)}`;
            updateStatus('apiStatus', 'success', 'Working');
        } else {
            resultsDiv.textContent = `❌ Notification API failed!\n\nError: ${data.message}`;
            updateStatus('apiStatus', 'error', 'Failed');
        }
    } catch (error) {
        resultsDiv.textContent = `❌ Notification API error!\n\nError: ${error.message}`;
        updateStatus('apiStatus', 'error', 'Error');
    }
}

// Test notification counts
async function testNotificationCounts() {
    const resultsDiv = document.getElementById('apiResults');
    resultsDiv.style.display = 'block';
    resultsDiv.textContent = 'Testing notification counts...';
    
    try {
        const response = await fetch('../api/admin/notifications.php?action=get_counts');
        const data = await response.json();
        
        if (data.success) {
            resultsDiv.textContent = `✅ Notification counts successful!\n\nCounts: ${JSON.stringify(data.data, null, 2)}`;
            updateStatus('apiStatus', 'success', 'Working');
        } else {
            resultsDiv.textContent = `❌ Notification counts failed!\n\nError: ${data.message}`;
            updateStatus('apiStatus', 'error', 'Failed');
        }
    } catch (error) {
        resultsDiv.textContent = `❌ Notification counts error!\n\nError: ${error.message}`;
        updateStatus('apiStatus', 'error', 'Error');
    }
}

// Test data availability
async function testDataAvailability() {
    const resultsDiv = document.getElementById('dataResults');
    resultsDiv.style.display = 'block';
    resultsDiv.textContent = 'Checking data availability...';
    
    try {
        const response = await fetch('../api/admin/notifications.php?action=get_notifications&limit=50');
        const data = await response.json();
        
        if (data.success) {
            const notifications = data.data.notifications || [];
            const stats = data.data.statistics || {};
            
            resultsDiv.textContent = `✅ Data availability check complete!\n\n` +
                `Total Notifications: ${notifications.length}\n` +
                `Survey Responses: ${stats.survey_responses || 0}\n` +
                `Customer Feedback: ${stats.customer_feedback || 0}\n` +
                `Urgent Items: ${stats.urgent_feedback || 0}\n` +
                `High Priority: ${stats.high_priority_feedback || 0}\n\n` +
                `Sample Data: ${JSON.stringify(notifications.slice(0, 3), null, 2)}`;
        } else {
            resultsDiv.textContent = `❌ Data availability check failed!\n\nError: ${data.message}`;
        }
    } catch (error) {
        resultsDiv.textContent = `❌ Data availability check error!\n\nError: ${error.message}`;
    }
}

// Test notification bell
function testNotificationBell() {
    const resultsDiv = document.getElementById('bellResults');
    resultsDiv.style.display = 'block';
    resultsDiv.textContent = 'Testing notification bell...';
    
    try {
        if (window.notificationBell) {
            resultsDiv.textContent = `✅ Notification bell is loaded!\n\n` +
                `Count: ${window.notificationBell.notificationCount}\n` +
                `Is Open: ${window.notificationBell.isOpen}\n` +
                `Is Connected: ${window.notificationBell.isConnected}\n` +
                `Real-time Enabled: ${window.notificationBell.isRealTimeEnabled}\n` +
                `Debug Mode: ${window.notificationBell.debug}`;
            updateStatus('bellStatus', 'success', 'Loaded');
        } else {
            resultsDiv.textContent = `❌ Notification bell not found!\n\nMake sure the notification bell script is loaded.`;
            updateStatus('bellStatus', 'error', 'Not Found');
        }
    } catch (error) {
        resultsDiv.textContent = `❌ Notification bell test error!\n\nError: ${error.message}`;
        updateStatus('bellStatus', 'error', 'Error');
    }
}

// Enable debug mode
function enableDebugMode() {
    if (window.NotificationConfig) {
        window.NotificationConfig.update({ debug: true });
        alert('Debug mode enabled! Check browser console for detailed logs.');
    } else {
        alert('NotificationConfig not found. Make sure the config script is loaded.');
    }
}

// Disable debug mode
function disableDebugMode() {
    if (window.NotificationConfig) {
        window.NotificationConfig.update({ debug: false });
        alert('Debug mode disabled.');
    } else {
        alert('NotificationConfig not found. Make sure the config script is loaded.');
    }
}

// Update status indicator
function updateStatus(elementId, status, text) {
    const indicator = document.getElementById(elementId);
    const textElement = document.getElementById(elementId + 'Text');
    
    indicator.className = `status-indicator ${status}`;
    textElement.textContent = text;
}

// Auto-run tests on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('Notification Test Page Loaded');
    
    // Test notification bell availability
    setTimeout(() => {
        testNotificationBell();
    }, 1000);
});
</script>

<?php
// Include admin footer
include 'admin_footer.php';
?>
