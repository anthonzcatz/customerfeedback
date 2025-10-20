<?php
/**
 * Notification Debug Test Page
 * Test the notification system with debug information
 */

require_once 'admin_header.php';
?>

<div class="notification-debug-container">
    <h2>Notification System Debug Test</h2>
    
    <div class="debug-section">
        <h3>API Test</h3>
        <button id="testApiButton" class="btn btn-primary">Test API Call</button>
        <div id="apiResult" class="debug-result"></div>
    </div>
    
    <div class="debug-section">
        <h3>Notification Bell Test</h3>
        <button id="testBellButton" class="btn btn-secondary">Test Bell Update</button>
        <div id="bellResult" class="debug-result"></div>
    </div>
    
    <div class="debug-section">
        <h3>Console Logs</h3>
        <div id="consoleLogs" class="debug-console"></div>
    </div>
</div>

<style>
.notification-debug-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
}

.debug-section {
    margin-bottom: 30px;
    padding: 20px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: #f8fafc;
}

.debug-result {
    margin-top: 10px;
    padding: 10px;
    background: white;
    border: 1px solid #d1d5db;
    border-radius: 4px;
    font-family: monospace;
    white-space: pre-wrap;
}

.debug-console {
    height: 200px;
    overflow-y: auto;
    background: #1f2937;
    color: #f9fafb;
    padding: 10px;
    border-radius: 4px;
    font-family: monospace;
    font-size: 12px;
}

.btn {
    padding: 8px 16px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: 500;
}

.btn-primary {
    background: #3b82f6;
    color: white;
}

.btn-secondary {
    background: #6b7280;
    color: white;
}

.btn:hover {
    opacity: 0.9;
}
</style>

<script>
// Override console.log to capture logs
const originalLog = console.log;
const originalWarn = console.warn;
const originalError = console.error;

function captureLog(message, type = 'log') {
    const consoleDiv = document.getElementById('consoleLogs');
    if (consoleDiv) {
        const timestamp = new Date().toLocaleTimeString();
        consoleDiv.innerHTML += `[${timestamp}] ${type.toUpperCase()}: ${message}\n`;
        consoleDiv.scrollTop = consoleDiv.scrollHeight;
    }
}

console.log = function(...args) {
    originalLog.apply(console, args);
    captureLog(args.join(' '), 'log');
};

console.warn = function(...args) {
    originalWarn.apply(console, args);
    captureLog(args.join(' '), 'warn');
};

console.error = function(...args) {
    originalError.apply(console, args);
    captureLog(args.join(' '), 'error');
};

// Test API call
document.getElementById('testApiButton').addEventListener('click', async function() {
    const resultDiv = document.getElementById('apiResult');
    resultDiv.textContent = 'Testing API...';
    
    try {
        const response = await fetch('../api/admin/notifications.php?action=get_counts');
        const data = await response.json();
        
        resultDiv.textContent = JSON.stringify(data, null, 2);
        console.log('API Test Result:', data);
    } catch (error) {
        resultDiv.textContent = 'Error: ' + error.message;
        console.error('API Test Error:', error);
    }
});

// Test notification bell update
document.getElementById('testBellButton').addEventListener('click', function() {
    const resultDiv = document.getElementById('bellResult');
    
    if (window.notificationBell) {
        // Test with different counts
        const testCounts = [0, 1, 5, 99, 100];
        let currentIndex = 0;
        
        const interval = setInterval(() => {
            if (currentIndex < testCounts.length) {
                const count = testCounts[currentIndex];
                window.notificationBell.updateNotificationCount(count);
                resultDiv.textContent = `Updated count to: ${count}`;
                console.log(`Testing count: ${count}`);
                currentIndex++;
            } else {
                clearInterval(interval);
                resultDiv.textContent = 'Test completed. Check the notification bell above.';
            }
        }, 1000);
    } else {
        resultDiv.textContent = 'Notification bell not found!';
        console.error('Notification bell not initialized');
    }
});

// Initialize debug info
document.addEventListener('DOMContentLoaded', function() {
    console.log('Debug test page loaded');
    console.log('Notification bell available:', !!window.notificationBell);
    console.log('Debug mode enabled:', window.NotificationConfig?.debug);
});
</script>

<?php require_once 'admin_footer.php'; ?>
