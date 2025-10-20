/**
 * Notification Bell Component
 * Real-time notification system for admin dashboard
 */

class NotificationBell {
    constructor() {
        this.notificationCount = 0;
        this.notifications = [];
        this.isOpen = false;
        this.refreshInterval = null;
        this.lastCheck = null;
        this.eventSource = null;
        this.isConnected = false;
        
        this.init();
    }
    
    init() {
        this.createNotificationBell();
        this.bindEvents();
        this.startRealTimeUpdates();
        this.loadInitialNotifications();
    }
    
    createNotificationBell() {
        // Create notification bell button HTML (without dropdown)
        const bellHTML = `
            <div class="notification-bell-container">
                <button class="notification-bell" id="notificationBell" title="Notifications">
                    <i class="fa-solid fa-bell"></i>
                    <span class="notification-count" id="notificationCount">0</span>
                </button>
            </div>
        `;
        
        // Create dropdown HTML separately (to be appended to body)
        const dropdownHTML = `
            <div class="notification-dropdown" id="notificationDropdown">
                <div class="notification-header">
                    <h3><i class="fa-solid fa-bell"></i> Notifications</h3>
                    <div class="notification-actions">
                        <button class="mark-all-read" id="markAllRead">
                            <i class="fa-solid fa-check-double"></i> Mark All Read
                        </button>
                        <button class="dismiss-all" id="dismissAll">
                            <i class="fa-solid fa-times"></i> Dismiss All
                        </button>
                    </div>
                </div>
                
                <div class="notification-list" id="notificationList">
                    <div class="loading-notifications">
                        <i class="fa-solid fa-spinner fa-spin"></i>
                        Loading notifications...
                    </div>
                </div>
                
                <div class="notification-footer">
                    <a href="feedback_dashboard.php" class="view-all-link">
                        <i class="fa-solid fa-eye"></i> View All Feedback
                    </a>
                    <a href="survey_responses.php" class="view-all-link">
                        <i class="fa-solid fa-chart-line"></i> View Survey Responses
                    </a>
                </div>
            </div>
        `;
        
        // Insert bell into admin topbar
        const userInfo = document.querySelector('.admin-user-info');
        if (userInfo) {
            userInfo.insertAdjacentHTML('afterbegin', bellHTML);
        }
        
        // Append dropdown directly to body (outside of any stacking contexts)
        document.body.insertAdjacentHTML('beforeend', dropdownHTML);
        
        this.addNotificationStyles();
    }
    
    addNotificationStyles() {
        const style = document.createElement('style');
        style.textContent = `
            .notification-bell-container {
                position: relative !important;
                display: inline-block !important;
                z-index: 999999 !important;
            }
            
            .notification-bell {
                position: relative;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border: none;
                color: white;
                padding: 12px;
                border-radius: 50%;
                cursor: pointer;
                font-size: 18px;
                transition: all 0.3s ease;
                box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
                width: 45px;
                height: 45px;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            .notification-bell:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
            }
            
            .notification-bell:active {
                transform: translateY(0);
            }
            
            .notification-count {
                position: absolute;
                top: -5px;
                right: -5px;
                background: #e53e3e;
                color: white;
                border-radius: 50%;
                width: 20px;
                height: 20px;
                font-size: 11px;
                font-weight: 700;
                display: flex;
                align-items: center;
                justify-content: center;
                animation: pulse 2s infinite;
                border: 2px solid white;
            }
            
            .notification-count.hidden {
                display: none;
            }
            
            @keyframes pulse {
                0% { transform: scale(1); }
                50% { transform: scale(1.1); }
                100% { transform: scale(1); }
            }
            
            .notification-dropdown {
                position: fixed !important;
                top: 70px !important;
                right: 20px !important;
                width: 350px !important;
                background: white !important;
                border-radius: 15px !important;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15) !important;
                border: 1px solid #e2e8f0 !important;
                z-index: 999999 !important;
                opacity: 0;
                visibility: hidden;
                transform: translateY(-10px);
                transition: all 0.3s ease;
                margin-top: 10px;
            }
            
            .notification-dropdown.open {
                opacity: 1;
                visibility: visible;
                transform: translateY(0);
            }
            
            .notification-header {
                padding: 20px;
                border-bottom: 1px solid #e2e8f0;
                display: flex;
                justify-content: space-between;
                align-items: center;
                background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
                border-radius: 15px 15px 0 0;
            }
            
            .notification-header h3 {
                margin: 0;
                font-size: 16px;
                color: #2d3748;
                font-weight: 600;
                display: flex;
                align-items: center;
                gap: 8px;
            }
            
            .mark-all-read {
                background: #10b981;
                color: white;
                border: none;
                padding: 6px 12px;
                border-radius: 6px;
                font-size: 12px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                display: flex;
                align-items: center;
                gap: 4px;
            }
            
            .mark-all-read:hover {
                background: #059669;
                transform: translateY(-1px);
            }
            
            .dismiss-all {
                background: #ef4444;
                color: white;
                border: none;
                padding: 8px 12px;
                border-radius: 6px;
                font-size: 12px;
                cursor: pointer;
                transition: all 0.3s ease;
                display: flex;
                align-items: center;
                gap: 4px;
            }
            
            .dismiss-all:hover {
                background: #dc2626;
                transform: translateY(-1px);
            }
            
            .notification-item .notification-actions {
                position: absolute;
                top: 10px;
                right: 10px;
                display: flex;
                gap: 5px;
                opacity: 0;
                transition: opacity 0.3s ease;
            }
            
            .notification-item:hover .notification-actions {
                opacity: 1;
            }
            
            .mark-read-btn, .dismiss-btn {
                width: 24px;
                height: 24px;
                border: none;
                border-radius: 50%;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 10px;
                transition: all 0.3s ease;
            }
            
            .mark-read-btn {
                background: #10b981;
                color: white;
            }
            
            .mark-read-btn:hover {
                background: #059669;
                transform: scale(1.1);
            }
            
            .dismiss-btn {
                background: #ef4444;
                color: white;
            }
            
            .dismiss-btn:hover {
                background: #dc2626;
                transform: scale(1.1);
            }
            
            .notification-item.read {
                opacity: 0.6;
                background: #f8fafc;
            }
            
            .notification-item.dismissed {
                display: none;
            }
            
            .notification-list {
                max-height: 400px;
                overflow-y: auto;
                padding: 0;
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
            
            .loading-notifications {
                padding: 40px 20px;
                text-align: center;
                color: #6b7280;
                font-size: 14px;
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
            
            .notification-footer {
                padding: 15px 20px;
                border-top: 1px solid #e2e8f0;
                background: #f8fafc;
                border-radius: 0 0 15px 15px;
                display: flex;
                gap: 10px;
            }
            
            .view-all-link {
                flex: 1;
                text-align: center;
                padding: 8px 12px;
                background: white;
                color: #4a5568;
                text-decoration: none;
                border-radius: 6px;
                font-size: 12px;
                font-weight: 600;
                transition: all 0.3s ease;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
                border: 1px solid #e2e8f0;
            }
            
            .view-all-link:hover {
                background: #667eea;
                color: white;
                transform: translateY(-1px);
            }
            
            /* Mobile responsive */
            @media (max-width: 768px) {
                .notification-dropdown {
                    width: 300px;
                    right: 20px;
                    top: 60px;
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
                .notification-dropdown {
                    width: 280px;
                    right: 10px;
                    top: 55px;
                    max-width: calc(100vw - 20px);
                }
                
                /* Ensure dropdown doesn't go off-screen on very small devices */
                @media (max-width: 360px) {
                    .notification-dropdown {
                        width: 260px;
                        right: 5px;
                        top: 50px;
                    }
                }
                
                .notification-bell {
                    width: 40px;
                    height: 40px;
                    font-size: 16px;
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
                
                .notification-header {
                    text-align: center;
                }
                
                .notification-header h3 {
                    justify-content: center;
                }
                
                .notification-footer {
                    flex-direction: column;
                    gap: 10px;
                }
                
                .view-all-link {
                    width: 100%;
                }
            }
        `;
        
        document.head.appendChild(style);
        
        // Add additional high-priority CSS to ensure dropdown is always on top
        const highPriorityStyle = document.createElement('style');
        highPriorityStyle.textContent = `
            .notification-dropdown {
                z-index: 999999 !important;
                position: fixed !important;
            }
            .notification-bell-container {
                z-index: 999999 !important;
            }
        `;
        document.head.appendChild(highPriorityStyle);
    }
    
    bindEvents() {
        const bell = document.getElementById('notificationBell');
        const dropdown = document.getElementById('notificationDropdown');
        const markAllRead = document.getElementById('markAllRead');
        
        if (bell) {
            bell.addEventListener('click', (e) => {
                e.stopPropagation();
                this.toggleDropdown();
            });
        }
        
        if (markAllRead) {
            markAllRead.addEventListener('click', (e) => {
                e.stopPropagation();
                this.markAllAsRead();
            });
        }
        
        // Dismiss all notifications
        const dismissAll = document.getElementById('dismissAll');
        if (dismissAll) {
            dismissAll.addEventListener('click', (e) => {
                e.stopPropagation();
                this.dismissAllNotifications();
            });
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.notification-bell-container')) {
                this.closeDropdown();
            }
        });
        
        // Handle notification item clicks
        document.addEventListener('click', (e) => {
            if (e.target.closest('.notification-item')) {
                const item = e.target.closest('.notification-item');
                const type = item.dataset.type;
                const id = item.dataset.id;
                this.handleNotificationClick(type, id);
            }
        });
    }
    
    toggleDropdown() {
        this.isOpen = !this.isOpen;
        const dropdown = document.getElementById('notificationDropdown');
        
        if (this.isOpen) {
            dropdown.classList.add('open');
            this.loadNotifications();
        } else {
            dropdown.classList.remove('open');
        }
    }
    
    closeDropdown() {
        this.isOpen = false;
        const dropdown = document.getElementById('notificationDropdown');
        dropdown.classList.remove('open');
    }
    
    async loadInitialNotifications() {
        try {
            const response = await fetch('../api/admin/notifications.php?action=get_counts');
            const data = await response.json();
            
            if (data.success) {
                this.updateNotificationCount(data.data.total_new);
            }
        } catch (error) {
            console.error('Error loading initial notifications:', error);
        }
    }
    
    async loadNotifications() {
        const list = document.getElementById('notificationList');
        list.innerHTML = '<div class="loading-notifications"><i class="fa-solid fa-spinner fa-spin"></i> Loading notifications...</div>';
        
        try {
            const response = await fetch('../api/admin/notifications.php?action=get_notifications&limit=10');
            const data = await response.json();
            
            if (data.success) {
                this.renderNotifications(data.data.notifications);
                this.updateNotificationCount(data.data.total);
            } else {
                list.innerHTML = '<div class="no-notifications"><i class="fa-solid fa-bell-slash"></i><p>No notifications available</p></div>';
            }
        } catch (error) {
            console.error('Error loading notifications:', error);
            list.innerHTML = '<div class="no-notifications"><i class="fa-solid fa-exclamation-triangle"></i><p>Error loading notifications</p></div>';
        }
    }
    
    renderNotifications(notifications) {
        const list = document.getElementById('notificationList');
        
        if (notifications.length === 0) {
            list.innerHTML = '<div class="no-notifications"><i class="fa-solid fa-bell-slash"></i><p>No new notifications</p></div>';
            return;
        }
        
        let html = '';
        notifications.forEach(notification => {
            const icon = notification.type === 'survey_response' ? 'fa-chart-line' : 'fa-comment';
            const priorityClass = notification.priority || 'info';
            
            const isRead = notification.is_read == 1;
            const isDismissed = notification.dismissed == 1;
            
            html += `
                <div class="notification-item ${priorityClass} ${isRead ? 'read' : ''} ${isDismissed ? 'dismissed' : ''}" 
                     data-type="${notification.type}" data-id="${notification.id}">
                    <div class="notification-content">
                        <h4 class="notification-title">
                            <i class="fa-solid ${icon}"></i>
                            ${this.escapeHtml(notification.title)}
                        </h4>
                        <p class="notification-message">${this.escapeHtml(notification.message)}</p>
                        <div class="notification-meta">
                            <span class="notification-time">${notification.time_ago}</span>
                            <span class="notification-type ${notification.type}">${notification.type.replace('_', ' ')}</span>
                        </div>
                    </div>
                    ${!isRead && !isDismissed ? `
                        <div class="notification-actions">
                            <button class="mark-read-btn" onclick="event.stopPropagation(); notificationBell.markNotificationAsRead('${notification.type}', '${notification.id}')">
                                <i class="fa-solid fa-check"></i>
                            </button>
                            <button class="dismiss-btn" onclick="event.stopPropagation(); notificationBell.dismissNotification('${notification.type}', '${notification.id}')">
                                <i class="fa-solid fa-times"></i>
                            </button>
                        </div>
                    ` : ''}
                </div>
            `;
        });
        
        list.innerHTML = html;
    }
    
    updateNotificationCount(count) {
        const countElement = document.getElementById('notificationCount');
        this.notificationCount = count;
        
        if (count > 0) {
            countElement.textContent = count > 99 ? '99+' : count;
            countElement.classList.remove('hidden');
        } else {
            countElement.classList.add('hidden');
        }
    }
    
    handleNotificationClick(type, id) {
        this.closeDropdown();
        
        if (type === 'customer_feedback') {
            window.location.href = `feedback_detail.php?id=${id}`;
        } else if (type === 'survey_response') {
            window.location.href = `survey_responses.php?response_id=${id}`;
        }
    }
    
    async markAllAsRead() {
        try {
            // Mark each notification as read individually
            const notificationItems = document.querySelectorAll('.notification-item');
            const promises = [];
            
            for (const item of notificationItems) {
                const type = item.dataset.type;
                const id = item.dataset.id;
                
                if (type && id) {
                    promises.push(this.markNotificationAsRead(type, id));
                }
            }
            
            await Promise.all(promises);
            this.updateNotificationCount(0);
            this.showToast('All notifications marked as read', 'success');
            this.closeDropdown();
            
        } catch (error) {
            console.error('Error marking notifications as read:', error);
            this.showToast('Error marking notifications as read', 'error');
        }
    }
    
    async dismissAllNotifications() {
        try {
            // Dismiss each notification individually
            const notificationItems = document.querySelectorAll('.notification-item');
            const promises = [];
            
            for (const item of notificationItems) {
                const type = item.dataset.type;
                const id = item.dataset.id;
                
                if (type && id) {
                    promises.push(this.dismissNotification(type, id));
                }
            }
            
            await Promise.all(promises);
            this.updateNotificationCount(0);
            this.showToast('All notifications dismissed', 'success');
            this.closeDropdown();
            
        } catch (error) {
            console.error('Error dismissing notifications:', error);
            this.showToast('Error dismissing notifications', 'error');
        }
    }
    
    async markNotificationAsRead(type, id) {
        try {
            const response = await fetch('../api/admin/notifications.php?action=mark_read', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `notification_type=${type}&notification_id=${id}&action=read`
            });
            
            if (response.ok) {
                // Update the notification item UI
                const item = document.querySelector(`[data-type="${type}"][data-id="${id}"]`);
                if (item) {
                    item.classList.add('read');
                    item.querySelector('.notification-actions')?.remove();
                }
            }
            
            return response.ok;
        } catch (error) {
            console.error('Error marking notification as read:', error);
            return false;
        }
    }
    
    async dismissNotification(type, id) {
        try {
            const response = await fetch('../api/admin/notifications.php?action=mark_read', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `notification_type=${type}&notification_id=${id}&action=dismiss`
            });
            
            if (response.ok) {
                // Remove the notification item from UI
                const item = document.querySelector(`[data-type="${type}"][data-id="${id}"]`);
                if (item) {
                    item.remove();
                }
            }
            
            return response.ok;
        } catch (error) {
            console.error('Error dismissing notification:', error);
            return false;
        }
    }
    
    startRealTimeUpdates() {
        // Only start SSE if user is actively using the page
        if (document.visibilityState === 'visible') {
            this.connectToNotificationStream();
        }
        
        // Fallback: Refresh every 60 seconds if SSE fails (reduced frequency)
        this.refreshInterval = setInterval(() => {
            if (!this.isConnected && document.visibilityState === 'visible') {
                this.loadInitialNotifications();
            }
        }, 60000); // Increased from 30 to 60 seconds
    }
    
    connectToNotificationStream() {
        try {
            this.eventSource = new EventSource('../api/admin/notifications_stream.php');
            
            this.eventSource.onopen = () => {
                this.isConnected = true;
                console.log('Connected to notification stream');
            };
            
            this.eventSource.onmessage = (event) => {
                this.handleNotificationEvent(event);
            };
            
            this.eventSource.addEventListener('count_update', (event) => {
                const data = JSON.parse(event.data);
                this.updateNotificationCount(data.counts.total_new);
            });
            
            this.eventSource.addEventListener('new_notifications', (event) => {
                const data = JSON.parse(event.data);
                this.handleNewNotifications(data.notifications);
            });
            
            this.eventSource.addEventListener('heartbeat', (event) => {
                // Connection is alive
                console.log('Notification stream heartbeat');
            });
            
            this.eventSource.addEventListener('connection', (event) => {
                console.log('Notification stream connected');
            });
            
            this.eventSource.onerror = (error) => {
                console.error('Notification stream error:', error);
                this.isConnected = false;
                this.eventSource.close();
                
                // Retry connection after 30 seconds (increased delay)
                setTimeout(() => {
                    if (document.visibilityState === 'visible') {
                        this.connectToNotificationStream();
                    }
                }, 30000);
            };
            
        } catch (error) {
            console.error('Failed to create EventSource:', error);
            this.isConnected = false;
        }
    }
    
    handleNotificationEvent(event) {
        try {
            const data = JSON.parse(event.data);
            
            switch (data.type) {
                case 'count_update':
                    this.updateNotificationCount(data.counts.total_new);
                    break;
                case 'new_notifications':
                    this.handleNewNotifications(data.notifications);
                    break;
                case 'heartbeat':
                    // Connection is alive
                    break;
            }
        } catch (error) {
            console.error('Error handling notification event:', error);
        }
    }
    
    handleNewNotifications(notifications) {
        // Show toast for new notifications
        notifications.forEach(notification => {
            this.showToast(notification.message, notification.priority || 'info');
        });
        
        // Update notification count
        this.loadInitialNotifications();
        
        // If dropdown is open, refresh the list
        if (this.isOpen) {
            this.loadNotifications();
        }
    }
    
    stopRealTimeUpdates() {
        if (this.eventSource) {
            this.eventSource.close();
            this.eventSource = null;
        }
        
        if (this.refreshInterval) {
            clearInterval(this.refreshInterval);
            this.refreshInterval = null;
        }
        
        this.isConnected = false;
    }
    
    showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `
            <i class="fa-solid fa-${type === 'success' ? 'check-circle' : 'info-circle'}"></i>
            <span>${message}</span>
        `;
        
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
        
        setTimeout(() => {
            toast.style.animation = 'slideOutRight 0.3s ease-in';
            setTimeout(() => {
                if (document.body.contains(toast)) {
                    document.body.removeChild(toast);
                }
            }, 300);
        }, 3000);
    }
    
    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    destroy() {
        this.stopRealTimeUpdates();
        const container = document.querySelector('.notification-bell-container');
        if (container) {
            container.remove();
        }
    }
}

// Initialize notification bell when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.notificationBell = new NotificationBell();
});

// Clean up on page unload
window.addEventListener('beforeunload', function() {
    if (window.notificationBell) {
        window.notificationBell.destroy();
    }
});

// Handle page visibility changes
document.addEventListener('visibilitychange', function() {
    if (window.notificationBell) {
        if (document.hidden) {
            // Page is hidden, pause real-time updates
            window.notificationBell.stopRealTimeUpdates();
        } else {
            // Page is visible, resume real-time updates
            window.notificationBell.startRealTimeUpdates();
        }
    }
});
