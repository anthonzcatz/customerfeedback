<?php
/**
 * Notification Settings Page
 * Admin interface to configure notification system
 */

require_once '../src/db_config.php';
require_once '../src/auth_helper.php';

// Set page title
$page_title = 'Notification Settings';
?>

<?php
// Include admin header
include 'admin_header.php';
?>

<style>
    .settings-container {
        max-width: 800px;
        margin: 0 auto;
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }
    
    .settings-section {
        margin-bottom: 30px;
        padding: 20px;
        background: #f8fafc;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
    }
    
    .settings-section h3 {
        margin: 0 0 15px 0;
        color: #2d3748;
        font-size: 18px;
        font-weight: 600;
    }
    
    .setting-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .setting-item:last-child {
        border-bottom: none;
    }
    
    .setting-label {
        font-weight: 500;
        color: #4a5568;
    }
    
    .setting-description {
        font-size: 12px;
        color: #6b7280;
        margin-top: 5px;
    }
    
    .setting-control {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .toggle-switch {
        position: relative;
        width: 50px;
        height: 24px;
        background: #cbd5e0;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .toggle-switch.active {
        background: #10b981;
    }
    
    .toggle-switch::after {
        content: '';
        position: absolute;
        top: 2px;
        left: 2px;
        width: 20px;
        height: 20px;
        background: white;
        border-radius: 50%;
        transition: all 0.3s ease;
    }
    
    .toggle-switch.active::after {
        transform: translateX(26px);
    }
    
    .select-control {
        padding: 8px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background: white;
        font-size: 14px;
    }
    
    .save-button {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .save-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    /* Enhanced Alert Styles */
    .alert-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 10000;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }
    
    .alert-overlay.show {
        opacity: 1;
        visibility: visible;
    }
    
    .alert-box {
        background: white;
        border-radius: 15px;
        padding: 30px;
        max-width: 400px;
        width: 90%;
        text-align: center;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        transform: scale(0.8);
        transition: all 0.3s ease;
    }
    
    .alert-overlay.show .alert-box {
        transform: scale(1);
    }
    
    .alert-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        margin: 0 auto 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
    }
    
    .alert-icon.success {
        background: linear-gradient(135deg, #10b981, #059669);
    }
    
    .alert-icon.error {
        background: linear-gradient(135deg, #ef4444, #dc2626);
    }
    
    .alert-title {
        font-size: 20px;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 10px;
    }
    
    .alert-message {
        color: #6b7280;
        margin-bottom: 25px;
        line-height: 1.5;
    }
    
    .alert-buttons {
        display: flex;
        gap: 10px;
        justify-content: center;
    }
    
    .alert-button {
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        min-width: 80px;
    }
    
    .alert-button.primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .alert-button.primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .alert-button.secondary {
        background: #f3f4f6;
        color: #6b7280;
    }
    
    .alert-button.secondary:hover {
        background: #e5e7eb;
    }
    
    /* Toast notification styles */
    .toast-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        background: white;
        border-radius: 10px;
        padding: 15px 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        border-left: 4px solid #10b981;
        z-index: 9999;
        transform: translateX(400px);
        transition: all 0.3s ease;
        max-width: 350px;
    }
    
    .toast-notification.show {
        transform: translateX(0);
    }
    
    .toast-content {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .toast-icon {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #10b981;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
    }
    
    .toast-text {
        flex: 1;
    }
    
    .toast-title {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 2px;
    }
    
    .toast-message {
        font-size: 14px;
        color: #6b7280;
    }
    
    .status-indicator {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin-right: 8px;
    }
    
    .status-indicator.online {
        background: #10b981;
    }
    
    .status-indicator.offline {
        background: #ef4444;
    }
    
    .performance-metrics {
        background: #f1f5f9;
        padding: 15px;
        border-radius: 8px;
        margin-top: 15px;
    }
    
    .metric-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
    }
    
    .metric-item:last-child {
        margin-bottom: 0;
    }
    
    .metric-label {
        font-weight: 500;
        color: #4a5568;
    }
    
    .metric-value {
        color: #2d3748;
        font-weight: 600;
    }
</style>

<div class="settings-container">
    <h1><i class="fa-solid fa-cog"></i> Notification Settings</h1>
    
    <div class="settings-section">
        <h3><i class="fa-solid fa-bell"></i> General Settings</h3>
        
        <div class="setting-item">
            <div>
                <div class="setting-label">Enable Notifications</div>
                <div class="setting-description">Show notification bell and alerts</div>
            </div>
            <div class="setting-control">
                <div class="toggle-switch active" id="enableNotifications"></div>
            </div>
        </div>
        
        <div class="setting-item">
            <div>
                <div class="setting-label">Real-time Updates</div>
                <div class="setting-description">Enable instant notifications (may impact performance)</div>
            </div>
            <div class="setting-control">
                <div class="toggle-switch" id="realTimeUpdates"></div>
            </div>
        </div>
        
        <div class="setting-item">
            <div>
                <div class="setting-label">Update Frequency</div>
                <div class="setting-description">How often to check for new notifications</div>
            </div>
            <div class="setting-control">
                <select class="select-control" id="updateFrequency">
                    <option value="60000">1 minute</option>
                    <option value="120000" selected>2 minutes</option>
                    <option value="300000">5 minutes</option>
                    <option value="600000">10 minutes</option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="settings-section">
        <h3><i class="fa-solid fa-eye"></i> Display Settings</h3>
        
        <div class="setting-item">
            <div>
                <div class="setting-label">Show Toast Messages</div>
                <div class="setting-description">Display pop-up notifications for new activity</div>
            </div>
            <div class="setting-control">
                <div class="toggle-switch active" id="showToast"></div>
            </div>
        </div>
        
        <div class="setting-item">
            <div>
                <div class="setting-label">Show Badge Count</div>
                <div class="setting-description">Display notification count on bell icon</div>
            </div>
            <div class="setting-control">
                <div class="toggle-switch active" id="showBadge"></div>
            </div>
        </div>
        
        <div class="setting-item">
            <div>
                <div class="setting-label">Max Notifications</div>
                <div class="setting-description">Maximum number of notifications to display</div>
            </div>
            <div class="setting-control">
                <select class="select-control" id="maxNotifications">
                    <option value="5">5</option>
                    <option value="10" selected>10</option>
                    <option value="20">20</option>
                    <option value="50">50</option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="settings-section">
        <h3><i class="fa-solid fa-chart-line"></i> Performance Monitor</h3>
        
        <div class="performance-metrics" id="performanceMetrics">
            <div class="metric-item">
                <span class="metric-label">Status:</span>
                <span class="metric-value">
                    <span class="status-indicator online"></span>
                    Online
                </span>
            </div>
            <div class="metric-item">
                <span class="metric-label">API Calls:</span>
                <span class="metric-value" id="apiCalls">0</span>
            </div>
            <div class="metric-item">
                <span class="metric-label">Errors:</span>
                <span class="metric-value" id="errors">0</span>
            </div>
            <div class="metric-item">
                <span class="metric-label">Response Time:</span>
                <span class="metric-value" id="responseTime">0ms</span>
            </div>
            <div class="metric-item">
                <span class="metric-label">Performance Score:</span>
                <span class="metric-value" id="performanceScore">100/100</span>
            </div>
        </div>
    </div>
    
    <div style="text-align: center; margin-top: 30px;">
        <button class="save-button" id="saveSettings">
            <i class="fa-solid fa-save"></i>
            Save Settings
        </button>
        <button class="save-button" id="resetSettings" style="background: #ef4444; margin-left: 10px;">
            <i class="fa-solid fa-undo"></i>
            Reset to Defaults
        </button>
    </div>
</div>

<!-- Enhanced Alert Modal -->
<div class="alert-overlay" id="alertOverlay">
    <div class="alert-box">
        <div class="alert-icon success" id="alertIcon">
            <i class="fa-solid fa-check"></i>
        </div>
        <div class="alert-title" id="alertTitle">Settings Saved!</div>
        <div class="alert-message" id="alertMessage">Your notification settings have been successfully updated and applied.</div>
        <div class="alert-buttons">
            <button class="alert-button primary" id="alertConfirm">Got it!</button>
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div class="toast-notification" id="toastNotification">
    <div class="toast-content">
        <div class="toast-icon">
            <i class="fa-solid fa-check"></i>
        </div>
        <div class="toast-text">
            <div class="toast-title">Settings Updated</div>
            <div class="toast-message">Notification preferences saved successfully</div>
        </div>
    </div>
</div>

<script>
// Load current settings
function loadSettings() {
    const settings = window.NotificationConfig || {};
    
    // Update toggles
    document.getElementById('enableNotifications').classList.toggle('active', settings.enabled !== false);
    document.getElementById('realTimeUpdates').classList.toggle('active', settings.realTimeEnabled === true);
    document.getElementById('showToast').classList.toggle('active', settings.showToast !== false);
    document.getElementById('showBadge').classList.toggle('active', settings.showBadge !== false);
    
    // Update selects
    document.getElementById('updateFrequency').value = settings.updateFrequency || 120000;
    document.getElementById('maxNotifications').value = settings.maxNotifications || 10;
}

// Enhanced alert functions
function showAlert(title, message, type = 'success', showToast = true) {
    const overlay = document.getElementById('alertOverlay');
    const icon = document.getElementById('alertIcon');
    const titleEl = document.getElementById('alertTitle');
    const messageEl = document.getElementById('alertMessage');
    
    // Update content
    titleEl.textContent = title;
    messageEl.textContent = message;
    
    // Update icon and styling
    icon.className = `alert-icon ${type}`;
    if (type === 'success') {
        icon.innerHTML = '<i class="fa-solid fa-check"></i>';
    } else if (type === 'error') {
        icon.innerHTML = '<i class="fa-solid fa-times"></i>';
    } else if (type === 'warning') {
        icon.innerHTML = '<i class="fa-solid fa-exclamation"></i>';
    }
    
    // Show overlay
    overlay.classList.add('show');
    
    // Show toast if enabled
    if (showToast) {
        showToastNotification(title, message, type);
    }
}

function hideAlert() {
    const overlay = document.getElementById('alertOverlay');
    overlay.classList.remove('show');
}

function showToastNotification(title, message, type = 'success') {
    const toast = document.getElementById('toastNotification');
    const toastTitle = toast.querySelector('.toast-title');
    const toastMessage = toast.querySelector('.toast-message');
    const toastIcon = toast.querySelector('.toast-icon');
    
    // Update content
    toastTitle.textContent = title;
    toastMessage.textContent = message;
    
    // Update icon
    if (type === 'success') {
        toastIcon.innerHTML = '<i class="fa-solid fa-check"></i>';
        toastIcon.style.background = '#10b981';
        toast.style.borderLeftColor = '#10b981';
    } else if (type === 'error') {
        toastIcon.innerHTML = '<i class="fa-solid fa-times"></i>';
        toastIcon.style.background = '#ef4444';
        toast.style.borderLeftColor = '#ef4444';
    } else if (type === 'warning') {
        toastIcon.innerHTML = '<i class="fa-solid fa-exclamation"></i>';
        toastIcon.style.background = '#f59e0b';
        toast.style.borderLeftColor = '#f59e0b';
    }
    
    // Show toast
    toast.classList.add('show');
    
    // Auto hide after 4 seconds
    setTimeout(() => {
        toast.classList.remove('show');
    }, 4000);
}

// Save settings with enhanced feedback
function saveSettings() {
    try {
        const settings = {
            enabled: document.getElementById('enableNotifications').classList.contains('active'),
            realTimeEnabled: document.getElementById('realTimeUpdates').classList.contains('active'),
            showToast: document.getElementById('showToast').classList.contains('active'),
            showBadge: document.getElementById('showBadge').classList.contains('active'),
            updateFrequency: parseInt(document.getElementById('updateFrequency').value),
            maxNotifications: parseInt(document.getElementById('maxNotifications').value)
        };
        
        // Validate settings
        if (settings.updateFrequency < 10000) {
            showAlert('Invalid Settings', 'Update frequency must be at least 10 seconds for optimal performance.', 'warning');
            return;
        }
        
        if (settings.maxNotifications < 1 || settings.maxNotifications > 100) {
            showAlert('Invalid Settings', 'Maximum notifications must be between 1 and 100.', 'warning');
            return;
        }
        
        // Update global config
        if (window.NotificationConfig) {
            window.NotificationConfig.update(settings);
        }
        
        // Save to localStorage
        localStorage.setItem('notificationSettings', JSON.stringify(settings));
        
        // Show success with detailed feedback
        const changes = [];
        if (settings.enabled) changes.push('notifications enabled');
        if (settings.realTimeEnabled) changes.push('real-time updates enabled');
        if (settings.showToast) changes.push('toast messages enabled');
        if (settings.showBadge) changes.push('badge count enabled');
        
        const message = `Your notification settings have been saved successfully. ${changes.length > 0 ? 'Active features: ' + changes.join(', ') + '.' : ''}`;
        
        showAlert('Settings Saved!', message, 'success');
        
    } catch (error) {
        console.error('Error saving settings:', error);
        showAlert('Save Failed', 'There was an error saving your settings. Please try again.', 'error');
    }
}

// Enhanced reset settings with confirmation
function resetSettings() {
    showAlert(
        'Reset Settings', 
        'Are you sure you want to reset all notification settings to their default values? This action cannot be undone.',
        'warning',
        false
    );
    
    // Update alert buttons for confirmation
    const alertButtons = document.querySelector('.alert-buttons');
    alertButtons.innerHTML = `
        <button class="alert-button primary" id="confirmReset">Yes, Reset</button>
        <button class="alert-button secondary" id="cancelReset">Cancel</button>
    `;
    
    // Add event listeners for confirmation
    document.getElementById('confirmReset').addEventListener('click', function() {
        try {
            localStorage.removeItem('notificationSettings');
            hideAlert();
            showAlert('Settings Reset', 'All notification settings have been reset to their default values.', 'success');
            setTimeout(() => {
                location.reload();
            }, 2000);
        } catch (error) {
            showAlert('Reset Failed', 'There was an error resetting your settings. Please try again.', 'error');
        }
    });
    
    document.getElementById('cancelReset').addEventListener('click', function() {
        hideAlert();
    });
}

// Update performance metrics
function updatePerformanceMetrics() {
    if (window.performanceMonitor) {
        const metrics = window.performanceMonitor.getMetrics();
        
        document.getElementById('apiCalls').textContent = metrics.apiCalls;
        document.getElementById('errors').textContent = metrics.errors;
        document.getElementById('responseTime').textContent = Math.round(metrics.averageResponseTime) + 'ms';
        document.getElementById('performanceScore').textContent = metrics.performanceScore + '/100';
    }
}

// Bind events
document.addEventListener('DOMContentLoaded', function() {
    loadSettings();
    
    // Toggle switches
    document.querySelectorAll('.toggle-switch').forEach(toggle => {
        toggle.addEventListener('click', function() {
            this.classList.toggle('active');
        });
    });
    
    // Save button
    document.getElementById('saveSettings').addEventListener('click', saveSettings);
    
    // Reset button
    document.getElementById('resetSettings').addEventListener('click', resetSettings);
    
    // Alert overlay click to close
    document.getElementById('alertOverlay').addEventListener('click', function(e) {
        if (e.target === this) {
            hideAlert();
        }
    });
    
    // Alert confirm button
    document.getElementById('alertConfirm').addEventListener('click', hideAlert);
    
    // Close toast notification on click
    document.getElementById('toastNotification').addEventListener('click', function() {
        this.classList.remove('show');
    });
    
    // Update performance metrics every 5 seconds
    setInterval(updatePerformanceMetrics, 5000);
    updatePerformanceMetrics();
    
    // Show welcome message on first load
    const hasSeenWelcome = localStorage.getItem('notificationSettingsWelcome');
    if (!hasSeenWelcome) {
        setTimeout(() => {
            showAlert(
                'Welcome to Notification Settings!',
                'Configure your notification preferences here. You can enable/disable features, adjust update frequency, and monitor performance.',
                'success'
            );
            localStorage.setItem('notificationSettingsWelcome', 'true');
        }, 1000);
    }
});
</script>

<?php
// Include admin footer
include 'admin_footer.php';
?>
