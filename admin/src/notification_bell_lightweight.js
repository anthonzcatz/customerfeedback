/**
 * Refactored Notification Bell Component
 * Completely rewritten for better positioning and compatibility
 */

class NotificationBell {
    constructor() {
        this.notificationCount = 0;
        this.notifications = [];
        this.isOpen = false;
        this.refreshInterval = null;
        this.updateFrequency = 300000; // 5 minutes
        this.isRealTimeEnabled = false;
        this.eventSource = null;
        this.debug = window.NotificationConfig?.debug || false;
        
        this.init();
    }
    
    init() {
        this.injectStyles();
        this.createBellButton();
        this.createDropdownPanel();
        this.attachEventListeners();
        this.startPolling();
        this.fetchNotificationCount();
    }
    
    injectStyles() {
        if (document.getElementById('notification-bell-styles')) return;
        
        const css = `
            /* Bell Container - Always Visible */
            #notif-bell-wrapper {
                position: relative;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                margin: 0 10px;
            }
            
            /* Bell Button */
            #notif-bell-btn {
                position: relative;
                width: 45px;
                height: 45px;
                border-radius: 50%;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border: none;
                color: white;
                font-size: 18px;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: transform 0.2s ease, box-shadow 0.2s ease;
                box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            }
            
            #notif-bell-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
            }
            
            #notif-bell-btn:active {
                transform: translateY(0);
            }
            
            /* Badge */
            #notif-badge {
                position: absolute;
                top: -5px;
                right: -5px;
                min-width: 20px;
                height: 20px;
                padding: 0 5px;
                border-radius: 10px;
                background: #e53e3e;
                color: white;
                font-size: 11px;
                font-weight: 700;
                display: none;
                align-items: center;
                justify-content: center;
                border: 2px solid white;
                animation: notif-pulse 2s infinite;
            }
            
            #notif-badge.show {
                display: flex;
            }
            
            @keyframes notif-pulse {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.1); }
            }
            
            /* Dropdown Panel - Portal to Body */
            #notif-panel {
                position: fixed;
                width: 380px;
                max-width: calc(100vw - 30px);
                max-height: calc(100vh - 30px);
                background: white;
                border-radius: 12px;
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12), 0 2px 8px rgba(0, 0, 0, 0.08);
                border: 1px solid rgba(0, 0, 0, 0.08);
                display: none;
                flex-direction: column;
                overflow: hidden;
                z-index: 2147483647;
                opacity: 0;
                transform: translateY(-10px);
                transition: opacity 0.2s ease, transform 0.2s ease;
            }
            
            #notif-panel.active {
                display: flex;
            }
            
            #notif-panel.visible {
                opacity: 1;
                transform: translateY(0);
            }
            
            /* Header */
            #notif-header {
                padding: 16px 20px;
                background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
                border-bottom: 1px solid #e2e8f0;
                flex-shrink: 0;
            }
            
            #notif-title {
                margin: 0 0 12px 0;
                font-size: 16px;
                font-weight: 600;
                color: #2d3748;
                display: flex;
                align-items: center;
                gap: 8px;
            }
            
            #notif-actions {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }
            
            .notif-action-btn {
                flex: 1;
                min-width: 120px;
                padding: 8px 12px;
                border: none;
                border-radius: 6px;
                font-size: 12px;
                font-weight: 600;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
                transition: all 0.2s ease;
                white-space: nowrap;
            }
            
            #notif-realtime-btn {
                background: #10b981;
                color: white;
            }
            
            #notif-realtime-btn:hover {
                background: #059669;
            }
            
            #notif-realtime-btn.active {
                background: #ef4444;
            }
            
            #notif-realtime-btn.active:hover {
                background: #dc2626;
            }
            
            #notif-markread-btn {
                background: #3b82f6;
                color: white;
            }
            
            #notif-markread-btn:hover {
                background: #2563eb;
            }
            
            /* List Container */
            #notif-list {
                flex: 1;
                overflow-y: auto;
                overflow-x: hidden;
                min-height: 200px;
                max-height: 400px;
            }
            
            /* List Items */
            .notif-item {
                padding: 16px 20px;
                border-bottom: 1px solid #f1f5f9;
                cursor: pointer;
                transition: background 0.2s ease;
            }
            
            .notif-item:hover {
                background: #f8fafc;
            }
            
            .notif-item:last-child {
                border-bottom: none;
            }
            
            .notif-item-title {
                margin: 0 0 4px 0;
                font-size: 14px;
                font-weight: 600;
                color: #2d3748;
                display: flex;
                align-items: center;
                gap: 8px;
            }
            
            .notif-item-msg {
                margin: 0 0 8px 0;
                font-size: 13px;
                color: #6b7280;
                line-height: 1.4;
            }
            
            .notif-item-time {
                font-size: 11px;
                color: #9ca3af;
                font-weight: 500;
            }
            
            /* Empty/Loading States */
            .notif-state {
                padding: 60px 20px;
                text-align: center;
                color: #6b7280;
                font-size: 14px;
            }
            
            .notif-state i {
                font-size: 32px;
                margin-bottom: 12px;
                display: block;
                opacity: 0.5;
            }
            
            /* Footer */
            #notif-footer {
                padding: 12px 16px;
                background: #f8fafc;
                border-top: 1px solid #e2e8f0;
                display: flex;
                gap: 8px;
                flex-shrink: 0;
            }
            
            .notif-footer-link {
                flex: 1;
                padding: 10px 12px;
                background: white;
                color: #4a5568;
                text-decoration: none;
                border-radius: 6px;
                font-size: 12px;
                font-weight: 600;
                text-align: center;
                border: 1px solid #e2e8f0;
                transition: all 0.2s ease;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
            }
            
            .notif-footer-link:hover {
                background: #667eea;
                color: white;
                border-color: #667eea;
            }
            
            /* Toast Notifications */
            .notif-toast {
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 14px 18px;
                background: white;
                color: #2d3748;
                border-radius: 8px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
                z-index: 2147483646;
                display: flex;
                align-items: center;
                gap: 10px;
                font-size: 14px;
                font-weight: 500;
                animation: notif-slide-in 0.3s ease;
            }
            
            .notif-toast.success {
                background: #10b981;
                color: white;
            }
            
            .notif-toast.info {
                background: #3b82f6;
                color: white;
            }
            
            @keyframes notif-slide-in {
                from {
                    transform: translateX(400px);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            
            /* Mobile Responsive */
            @media (max-width: 768px) {
                #notif-panel {
                    width: calc(100vw - 30px);
                    max-width: 400px;
                }
                
                #notif-actions {
                    flex-direction: column;
                }
                
                .notif-action-btn {
                    width: 100%;
                }
                
                #notif-list {
                    max-height: 350px;
                }
            }
            
            @media (max-width: 480px) {
                #notif-bell-btn {
                    width: 40px;
                    height: 40px;
                    font-size: 16px;
                }
                
                #notif-panel {
                    width: calc(100vw - 20px);
                    max-width: none;
                    border-radius: 10px;
                }
                
                #notif-header {
                    padding: 14px 16px;
                }
                
                #notif-title {
                    font-size: 15px;
                }
                
                .notif-item {
                    padding: 14px 16px;
                }
                
                #notif-list {
                    max-height: 300px;
                }
                
                #notif-footer {
                    flex-direction: column;
                }
            }
        `;
        
        const style = document.createElement('style');
        style.id = 'notification-bell-styles';
        style.textContent = css;
        document.head.appendChild(style);
    }
    
    createBellButton() {
        const wrapper = document.createElement('div');
        wrapper.id = 'notif-bell-wrapper';
        wrapper.innerHTML = `
            <button id="notif-bell-btn" type="button" aria-label="Notifications">
                <i class="fa-solid fa-bell"></i>
                <span id="notif-badge">0</span>
            </button>
        `;
        
        const userInfo = document.querySelector('.admin-user-info');
        if (userInfo) {
            userInfo.insertBefore(wrapper, userInfo.firstChild);
            this.log('Bell button created');
        } else {
            console.warn('[NotificationBell] .admin-user-info not found');
        }
    }
    
    createDropdownPanel() {
        const panel = document.createElement('div');
        panel.id = 'notif-panel';
        panel.innerHTML = `
            <div id="notif-header">
                <h3 id="notif-title">
                    <i class="fa-solid fa-bell"></i>
                    Notifications
                </h3>
                <div id="notif-actions">
                    <button id="notif-realtime-btn" class="notif-action-btn" type="button">
                        <i class="fa-solid fa-sync-alt"></i>
                        Real-time OFF
                    </button>
                    <button id="notif-markread-btn" class="notif-action-btn" type="button">
                        <i class="fa-solid fa-check-double"></i>
                        Mark All Read
                    </button>
                </div>
            </div>
            <div id="notif-list">
                <div class="notif-state">
                    <i class="fa-solid fa-spinner fa-spin"></i>
                    Loading notifications...
                </div>
            </div>
            <div id="notif-footer">
                <a href="recent_activity.php" class="notif-footer-link">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    Recent Activity
                </a>
                <a href="feedback_dashboard.php" class="notif-footer-link">
                    <i class="fa-solid fa-eye"></i>
                    Dashboard
                </a>
            </div>
        `;
        
        document.body.appendChild(panel);
        this.log('Dropdown panel created');
    }
    
    attachEventListeners() {
        // Toggle dropdown
        const btn = document.getElementById('notif-bell-btn');
        if (btn) {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                this.togglePanel();
            });
        }
        
        // Real-time toggle
        const realtimeBtn = document.getElementById('notif-realtime-btn');
        if (realtimeBtn) {
            realtimeBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                this.toggleRealtime();
            });
        }
        
        // Mark all read
        const markReadBtn = document.getElementById('notif-markread-btn');
        if (markReadBtn) {
            markReadBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                this.markAllRead();
            });
        }
        
        // Click outside to close
        document.addEventListener('click', (e) => {
            const panel = document.getElementById('notif-panel');
            const wrapper = document.getElementById('notif-bell-wrapper');
            
            if (this.isOpen && 
                !panel.contains(e.target) && 
                !wrapper.contains(e.target)) {
                this.closePanel();
            }
        });
        
        // Notification item clicks
        document.addEventListener('click', (e) => {
            const item = e.target.closest('.notif-item');
            if (item) {
                const type = item.dataset.type;
                const id = item.dataset.id;
                this.handleItemClick(type, id);
            }
        });
        
        // Window resize - reposition if open
        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
                if (this.isOpen) {
                    this.positionPanel();
                }
            }, 150);
        });
        
        // Scroll - reposition if open
        window.addEventListener('scroll', () => {
            if (this.isOpen) {
                this.positionPanel();
            }
        }, { passive: true });
        
        this.log('Event listeners attached');
    }
    
    togglePanel() {
        if (this.isOpen) {
            this.closePanel();
        } else {
            this.openPanel();
        }
    }
    
    openPanel() {
        this.isOpen = true;
        const panel = document.getElementById('notif-panel');
        
        if (!panel) return;
        
        // Make panel active (display: flex)
        panel.classList.add('active');
        
        // Position it
        this.positionPanel();
        
        // Trigger transition after positioning
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                panel.classList.add('visible');
            });
        });
        
        // Load notifications
        this.loadNotifications();
        
        this.log('Panel opened');
    }
    
    closePanel() {
        this.isOpen = false;
        const panel = document.getElementById('notif-panel');
        
        if (!panel) return;
        
        panel.classList.remove('visible');
        
        setTimeout(() => {
            panel.classList.remove('active');
        }, 200);
        
        this.log('Panel closed');
    }
    
    positionPanel() {
        const panel = document.getElementById('notif-panel');
        const btn = document.getElementById('notif-bell-btn');
        
        if (!panel || !btn) return;
        
        const btnRect = btn.getBoundingClientRect();
        const panelRect = panel.getBoundingClientRect();
        const viewportWidth = window.innerWidth;
        const viewportHeight = window.innerHeight;
        const scrollX = window.scrollX || window.pageXOffset;
        const scrollY = window.scrollY || window.pageYOffset;
        
        let left, top;
        
        // Calculate position relative to viewport
        left = btnRect.right - panelRect.width;
        top = btnRect.bottom + 10;
        
        // Convert to absolute positioning for fixed panel
        left += scrollX;
        top += scrollY;
        
        // Boundary checks with more tolerance
        const minLeft = 10;
        const maxLeft = viewportWidth + scrollX - panelRect.width - 10;
        const minTop = 10;
        const maxTop = viewportHeight + scrollY - panelRect.height - 10;
        
        // Adjust if out of bounds
        if (left < minLeft) left = minLeft;
        if (left > maxLeft) left = maxLeft;
        if (top < minTop) top = minTop;
        if (top > maxTop) {
            // If bottom is out of bounds, position above the button
            top = btnRect.top + scrollY - panelRect.height - 10;
            // Ensure it doesn't go above viewport
            if (top < minTop) top = minTop;
        }
        
        // Apply positions
        panel.style.left = `${Math.round(left)}px`;
        panel.style.top = `${Math.round(top)}px`;
        
        this.log('Panel positioned', { 
            left, top, 
            viewport: { width: viewportWidth, height: viewportHeight },
            scroll: { x: scrollX, y: scrollY }
        });
    }
    
    async fetchNotificationCount() {
        try {
            const res = await fetch('../api/admin/notifications.php?action=get_counts');
            const data = await res.json();
            
            if (data.success && data.data) {
                this.updateBadge(data.data.total_new || 0);
            }
        } catch (err) {
            console.error('[NotificationBell] Count fetch error:', err);
        }
    }
    
    async loadNotifications() {
        const list = document.getElementById('notif-list');
        if (!list) return;
        
        list.innerHTML = `
            <div class="notif-state">
                <i class="fa-solid fa-spinner fa-spin"></i>
                Loading notifications...
            </div>
        `;
        
        try {
            const res = await fetch('../api/admin/notifications.php?action=get_notifications&limit=10');
            const data = await res.json();
            
            if (data.success && data.data) {
                const items = data.data.notifications || [];
                const total = data.data.total || 0;
                
                this.renderNotifications(items);
                this.updateBadge(total);
            } else {
                this.showEmptyState();
            }
        } catch (err) {
            console.error('[NotificationBell] Load error:', err);
            this.showErrorState();
        }
    }
    
    renderNotifications(items) {
        const list = document.getElementById('notif-list');
        if (!list) return;
        
        if (!items || items.length === 0) {
            this.showEmptyState();
            return;
        }
        
        let html = '';
        items.forEach(item => {
            if (!item || !item.type || !item.id) return;
            
            const icon = item.type === 'survey_response' ? 'fa-chart-line' : 'fa-comment';
            
            html += `
                <div class="notif-item" data-type="${this.escape(item.type)}" data-id="${this.escape(item.id)}">
                    <h4 class="notif-item-title">
                        <i class="fa-solid ${icon}"></i>
                        ${this.escape(item.title || 'Notification')}
                    </h4>
                    <p class="notif-item-msg">${this.escape(item.message || '')}</p>
                    <div class="notif-item-time">${this.escape(item.time_ago || 'Just now')}</div>
                </div>
            `;
        });
        
        list.innerHTML = html;
        this.log('Rendered', items.length, 'notifications');
    }
    
    showEmptyState() {
        const list = document.getElementById('notif-list');
        if (list) {
            list.innerHTML = `
                <div class="notif-state">
                    <i class="fa-solid fa-bell-slash"></i>
                    No notifications
                </div>
            `;
        }
    }
    
    showErrorState() {
        const list = document.getElementById('notif-list');
        if (list) {
            list.innerHTML = `
                <div class="notif-state">
                    <i class="fa-solid fa-exclamation-triangle"></i>
                    Error loading notifications
                </div>
            `;
        }
    }
    
    updateBadge(count) {
        const badge = document.getElementById('notif-badge');
        if (!badge) return;
        
        this.notificationCount = count;
        
        if (count > 0) {
            badge.textContent = count > 99 ? '99+' : count;
            badge.classList.add('show');
        } else {
            badge.classList.remove('show');
        }
        
        this.log('Badge updated:', count);
    }
    
    toggleRealtime() {
        this.isRealTimeEnabled = !this.isRealTimeEnabled;
        const btn = document.getElementById('notif-realtime-btn');
        
        if (!btn) return;
        
        if (this.isRealTimeEnabled) {
            btn.classList.add('active');
            btn.innerHTML = '<i class="fa-solid fa-sync-alt fa-spin"></i> Real-time ON';
            this.startRealtime();
        } else {
            btn.classList.remove('active');
            btn.innerHTML = '<i class="fa-solid fa-sync-alt"></i> Real-time OFF';
            this.stopRealtime();
        }
    }
    
    startPolling() {
        this.refreshInterval = setInterval(() => {
            if (document.visibilityState === 'visible') {
                this.fetchNotificationCount();
            }
        }, this.updateFrequency);
    }
    
    startRealtime() {
        try {
            this.eventSource = new EventSource('../api/admin/notifications_stream.php');
            
            this.eventSource.onopen = () => {
                this.log('SSE connected');
            };
            
            this.eventSource.addEventListener('count_update', (e) => {
                const data = JSON.parse(e.data);
                this.updateBadge(data.counts.total_new);
            });
            
            this.eventSource.addEventListener('new_notifications', () => {
                this.showToast('New notification received', 'info');
                this.fetchNotificationCount();
            });
            
            this.eventSource.onerror = () => {
                this.log('SSE error - will retry');
                this.stopRealtime();
                
                setTimeout(() => {
                    if (this.isRealTimeEnabled && document.visibilityState === 'visible') {
                        this.startRealtime();
                    }
                }, 60000);
            };
        } catch (err) {
            console.error('[NotificationBell] SSE error:', err);
        }
    }
    
    stopRealtime() {
        if (this.eventSource) {
            this.eventSource.close();
            this.eventSource = null;
            this.log('SSE closed');
        }
    }
    
    async markAllRead() {
        try {
            const res = await fetch('../api/admin/notifications.php?action=mark_read', {
                method: 'POST'
            });
            
            if (res.ok) {
                this.updateBadge(0);
                this.showToast('All notifications marked as read', 'success');
                this.loadNotifications();
            }
        } catch (err) {
            console.error('[NotificationBell] Mark read error:', err);
        }
    }
    
    handleItemClick(type, id) {
        this.closePanel();
        
        if (type === 'customer_feedback') {
            window.location.href = `feedback_detail.php?id=${id}`;
        } else if (type === 'survey_response') {
            window.location.href = `survey_responses.php?response_id=${id}`;
        }
    }
    
    showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `notif-toast ${type}`;
        
        const icon = type === 'success' ? 'fa-check-circle' : 'fa-info-circle';
        toast.innerHTML = `
            <i class="fa-solid ${icon}"></i>
            <span>${this.escape(message)}</span>
        `;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            if (toast.parentNode) {
                toast.style.animation = 'notif-slide-in 0.3s ease reverse';
                setTimeout(() => toast.remove(), 300);
            }
        }, 3000);
    }
    
    escape(str) {
        const div = document.createElement('div');
        div.textContent = String(str);
        return div.innerHTML;
    }
    
    log(...args) {
        if (this.debug) {
            console.log('[NotificationBell]', ...args);
        }
    }
    
    destroy() {
        this.stopRealtime();
        
        if (this.refreshInterval) {
            clearInterval(this.refreshInterval);
        }
        
        const wrapper = document.getElementById('notif-bell-wrapper');
        const panel = document.getElementById('notif-panel');
        const styles = document.getElementById('notification-bell-styles');
        
        if (wrapper) wrapper.remove();
        if (panel) panel.remove();
        if (styles) styles.remove();
        
        this.log('Destroyed');
    }
}

// Initialize
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.notificationBell = new NotificationBell();
    });
} else {
    window.notificationBell = new NotificationBell();
}

// Cleanup
window.addEventListener('beforeunload', () => {
    if (window.notificationBell) {
        window.notificationBell.destroy();
    }
});

// Handle visibility changes
document.addEventListener('visibilitychange', () => {
    if (window.notificationBell) {
        if (document.hidden) {
            window.notificationBell.stopRealtime();
        } else if (window.notificationBell.isRealTimeEnabled) {
            window.notificationBell.startRealtime();
        }
    }
});