/**
 * Notification System Configuration
 * Control notification behavior and performance settings
 */

window.NotificationConfig = {
    // Performance Settings
    enabled: true,
    realTimeEnabled: false, // Disabled by default for better performance
    updateFrequency: 300000, // 5 minutes (300000ms)
    realTimeFrequency: 60000, // 1 minute when enabled
    
    // UI Settings
    showToast: true,
    showBadge: true,
    maxNotifications: 10,
    
    // Auto-refresh Settings
    autoRefresh: true,
    refreshInterval: 120000, // 2 minutes
    
    // Visibility Settings
    pauseWhenHidden: true,
    resumeWhenVisible: true,
    
    // Debug Settings
    debug: true,
    logLevel: 'debug' // 'error', 'warn', 'info', 'debug'
};

// Override settings based on user preferences or environment
if (localStorage.getItem('notificationSettings')) {
    const userSettings = JSON.parse(localStorage.getItem('notificationSettings'));
    Object.assign(window.NotificationConfig, userSettings);
}

// Save settings to localStorage
function saveNotificationSettings() {
    localStorage.setItem('notificationSettings', JSON.stringify(window.NotificationConfig));
}

// Update settings
function updateNotificationSettings(newSettings) {
    Object.assign(window.NotificationConfig, newSettings);
    saveNotificationSettings();
}

// Reset to defaults
function resetNotificationSettings() {
    localStorage.removeItem('notificationSettings');
    location.reload();
}

// Debug logging
function logNotification(message, level = 'info') {
    if (!window.NotificationConfig.debug) return;
    
    const levels = ['error', 'warn', 'info', 'debug'];
    const currentLevel = levels.indexOf(window.NotificationConfig.logLevel);
    const messageLevel = levels.indexOf(level);
    
    if (messageLevel <= currentLevel) {
        console[level](`[Notification] ${message}`);
    }
}

// Export for use in other scripts
window.NotificationConfig.save = saveNotificationSettings;
window.NotificationConfig.update = updateNotificationSettings;
window.NotificationConfig.reset = resetNotificationSettings;
window.NotificationConfig.log = logNotification;
