<?php
/**
 * Recent Activity Page
 * Dedicated page for viewing all recent notifications and activity
 */

require_once '../src/db_config.php';
require_once '../src/auth_helper.php';

// Set page title
$page_title = 'Recent Activity';
?>

<?php
// Include admin header
include 'admin_header.php';
?>

<style>
    .activity-container {
        display: flex;
        gap: 30px;
        max-width: 1400px;
        margin: 0 auto;
    }
    
    .activity-sidebar {
        width: 300px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
        height: fit-content;
        position: sticky;
        top: 20px;
    }
    
    .activity-main {
        flex: 1;
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }
    
    .sidebar-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border-radius: 15px 15px 0 0;
    }
    
    .sidebar-header h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .sidebar-stats {
        padding: 20px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .stat-card {
        background: white;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 10px;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
    
    .stat-card.urgent {
        border-left: 4px solid #ef4444;
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
    }
    
    .stat-card.high {
        border-left: 4px solid #f59e0b;
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    }
    
    .stat-card.info {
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
    
    .sidebar-filters {
        padding: 20px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .filter-group {
        margin-bottom: 15px;
    }
    
    .filter-group label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .filter-group select,
    .filter-group input {
        width: 100%;
        padding: 10px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 14px;
        background: white;
    }
    
    .filter-group select:focus,
    .filter-group input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    .sidebar-actions {
        padding: 20px;
    }
    
    .action-btn {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    
    .action-btn.primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .action-btn.primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .action-btn.secondary {
        background: #f8fafc;
        color: #4a5568;
        border: 1px solid #e2e8f0;
    }
    
    .action-btn.secondary:hover {
        background: #e2e8f0;
    }
    
    .main-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 25px 30px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .main-header h1 {
        margin: 0;
        color: #2d3748;
        font-size: 24px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .header-controls {
        display: flex;
        gap: 15px;
        align-items: center;
    }
    
    .refresh-btn {
        background: #10b981;
        color: white;
        border: none;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .refresh-btn:hover {
        background: #059669;
        transform: translateY(-1px);
    }
    
    .refresh-btn.loading {
        background: #6b7280;
        cursor: not-allowed;
    }
    
    .activity-list {
        max-height: 600px;
        overflow-y: auto;
    }
    
    .activity-item {
        padding: 20px 30px;
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.3s ease;
        cursor: pointer;
        position: relative;
    }
    
    .activity-item:hover {
        background: #f8fafc;
    }
    
    .activity-item:last-child {
        border-bottom: none;
    }
    
    .activity-item.urgent {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        border-left: 4px solid #ef4444;
    }
    
    .activity-item.high {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border-left: 4px solid #f59e0b;
    }
    
    .activity-item.info {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        border-left: 4px solid #3b82f6;
    }
    
    .activity-content {
        display: flex;
        align-items: flex-start;
        gap: 15px;
    }
    
    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: white;
        flex-shrink: 0;
    }
    
    .activity-icon.survey {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    }
    
    .activity-icon.feedback {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }
    
    .activity-icon.urgent {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    }
    
    .activity-details {
        flex: 1;
    }
    
    .activity-title {
        font-weight: 600;
        color: #2d3748;
        font-size: 16px;
        margin: 0 0 5px 0;
    }
    
    .activity-message {
        color: #6b7280;
        font-size: 14px;
        margin: 0 0 10px 0;
    }
    
    .activity-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12px;
        color: #9ca3af;
    }
    
    .activity-time {
        font-weight: 500;
    }
    
    .activity-type {
        padding: 4px 8px;
        border-radius: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 10px;
    }
    
    .activity-type.survey_response {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .activity-type.customer_feedback {
        background: #d1fae5;
        color: #065f46;
    }
    
    .no-activity {
        padding: 60px 30px;
        text-align: center;
        color: #6b7280;
    }
    
    .no-activity i {
        font-size: 64px;
        margin-bottom: 20px;
        opacity: 0.5;
    }
    
    .no-activity h3 {
        margin: 0 0 10px 0;
        font-size: 20px;
        font-weight: 600;
        color: #4a5568;
    }
    
    .no-activity p {
        margin: 0;
        font-size: 16px;
    }
    
    .loading-indicator {
        padding: 40px;
        text-align: center;
        color: #6b7280;
    }
    
    .loading-indicator i {
        font-size: 24px;
        margin-bottom: 10px;
    }
    
    /* Mobile responsive */
    @media (max-width: 1024px) {
        .activity-container {
            flex-direction: column;
        }
        
        .activity-sidebar {
            width: 100%;
            position: static;
        }
    }
    
    @media (max-width: 768px) {
        .activity-container {
            gap: 20px;
        }
        
        .main-header {
            flex-direction: column;
            gap: 15px;
            align-items: flex-start;
        }
        
        .header-controls {
            width: 100%;
            justify-content: space-between;
        }
        
        .activity-item {
            padding: 15px 20px;
        }
        
        .activity-content {
            gap: 10px;
        }
        
        .activity-icon {
            width: 35px;
            height: 35px;
            font-size: 16px;
        }
    }
</style>

<div class="activity-container">
    <!-- Sidebar -->
    <div class="activity-sidebar">
        <div class="sidebar-header">
            <h3>
                <i class="fa-solid fa-chart-line"></i>
                Activity Overview
            </h3>
        </div>
        
        <div class="sidebar-stats" id="sidebarStats">
            <div class="stat-card info">
                <div class="stat-number" id="totalActivity">-</div>
                <div class="stat-label">Total Activity</div>
            </div>
            <div class="stat-card info">
                <div class="stat-number" id="surveyResponses">-</div>
                <div class="stat-label">Survey Responses</div>
            </div>
            <div class="stat-card info">
                <div class="stat-number" id="customerFeedback">-</div>
                <div class="stat-label">Customer Feedback</div>
            </div>
            <div class="stat-card urgent" id="urgentCard" style="display: none;">
                <div class="stat-number" id="urgentCount">-</div>
                <div class="stat-label">Urgent Items</div>
            </div>
            <div class="stat-card high" id="highCard" style="display: none;">
                <div class="stat-number" id="highCount">-</div>
                <div class="stat-label">High Priority</div>
            </div>
        </div>
        
        <div class="sidebar-filters">
            <div class="filter-group">
                <label>Filter by Type</label>
                <select id="typeFilter">
                    <option value="">All Types</option>
                    <option value="survey_response">Survey Responses</option>
                    <option value="customer_feedback">Customer Feedback</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label>Filter by Priority</label>
                <select id="priorityFilter">
                    <option value="">All Priorities</option>
                    <option value="urgent">Urgent</option>
                    <option value="high">High</option>
                    <option value="medium">Medium</option>
                    <option value="low">Low</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label>Time Range</label>
                <select id="timeFilter">
                    <option value="24">Last 24 Hours</option>
                    <option value="168">Last 7 Days</option>
                    <option value="720">Last 30 Days</option>
                    <option value="0">All Time</option>
                </select>
            </div>
        </div>
        
        <div class="sidebar-actions">
            <button class="action-btn primary" id="refreshActivity">
                <i class="fa-solid fa-sync-alt"></i>
                Refresh Activity
            </button>
            <button class="action-btn secondary" id="markAllRead">
                <i class="fa-solid fa-check-double"></i>
                Mark All Read
            </button>
            <button class="action-btn secondary" id="exportActivity">
                <i class="fa-solid fa-download"></i>
                Export Data
            </button>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="activity-main">
        <div class="main-header">
            <h1>
                <i class="fa-solid fa-clock-rotate-left"></i>
                Recent Activity
            </h1>
            <div class="header-controls">
                <button class="refresh-btn" id="mainRefreshBtn">
                    <i class="fa-solid fa-sync-alt"></i>
                    Refresh
                </button>
                <span id="lastUpdated">Last updated: Just now</span>
            </div>
        </div>
        
        <div class="activity-list" id="activityList">
            <div class="loading-indicator">
                <i class="fa-solid fa-spinner fa-spin"></i>
                <p>Loading recent activity...</p>
            </div>
        </div>
    </div>
</div>

<script>
class RecentActivityManager {
    constructor() {
        this.currentFilters = {
            type: '',
            priority: '',
            timeRange: '24'
        };
        this.refreshInterval = null;
        this.isLoading = false;
        
        this.init();
    }
    
    init() {
        this.bindEvents();
        this.loadActivity();
        this.startAutoRefresh();
    }
    
    bindEvents() {
        // Filter controls
        document.getElementById('typeFilter').addEventListener('change', (e) => {
            this.currentFilters.type = e.target.value;
            this.loadActivity();
        });
        
        document.getElementById('priorityFilter').addEventListener('change', (e) => {
            this.currentFilters.priority = e.target.value;
            this.loadActivity();
        });
        
        document.getElementById('timeFilter').addEventListener('change', (e) => {
            this.currentFilters.timeRange = e.target.value;
            this.loadActivity();
        });
        
        // Action buttons
        document.getElementById('refreshActivity').addEventListener('click', () => {
            this.loadActivity();
        });
        
        document.getElementById('mainRefreshBtn').addEventListener('click', () => {
            this.loadActivity();
        });
        
        document.getElementById('markAllRead').addEventListener('click', () => {
            this.markAllAsRead();
        });
        
        document.getElementById('exportActivity').addEventListener('click', () => {
            this.exportActivity();
        });
        
        // Activity item clicks
        document.addEventListener('click', (e) => {
            if (e.target.closest('.activity-item')) {
                const item = e.target.closest('.activity-item');
                const type = item.dataset.type;
                const id = item.dataset.id;
                this.handleActivityClick(type, id);
            }
        });
    }
    
    async loadActivity() {
        if (this.isLoading) return;
        
        this.isLoading = true;
        this.showLoading();
        
        try {
            const params = new URLSearchParams({
                action: 'get_notifications',
                limit: 50,
                ...this.currentFilters
            });
            
            const response = await fetch(`../api/admin/notifications.php?${params}`);
            const data = await response.json();
            
            if (data.success) {
                this.updateStats(data.data.statistics || {});
                this.renderActivity(data.data.notifications || []);
                this.updateLastUpdated();
            } else {
                this.showError('Failed to load activity: ' + data.message);
            }
        } catch (error) {
            console.error('Error loading activity:', error);
            this.showError('Error loading activity: ' + error.message);
        } finally {
            this.isLoading = false;
        }
    }
    
    updateStats(stats) {
        document.getElementById('totalActivity').textContent = stats.total_new || 0;
        document.getElementById('surveyResponses').textContent = stats.survey_responses || 0;
        document.getElementById('customerFeedback').textContent = stats.customer_feedback || 0;
        
        // Show/hide urgent and high priority cards
        const urgentCard = document.getElementById('urgentCard');
        const highCard = document.getElementById('highCard');
        
        if (stats.urgent_feedback > 0) {
            document.getElementById('urgentCount').textContent = stats.urgent_feedback;
            urgentCard.style.display = 'block';
        } else {
            urgentCard.style.display = 'none';
        }
        
        if (stats.high_priority_feedback > 0) {
            document.getElementById('highCount').textContent = stats.high_priority_feedback;
            highCard.style.display = 'block';
        } else {
            highCard.style.display = 'none';
        }
    }
    
    renderActivity(activities) {
        const container = document.getElementById('activityList');
        
        if (activities.length === 0) {
            container.innerHTML = `
                <div class="no-activity">
                    <i class="fa-solid fa-bell-slash"></i>
                    <h3>No Recent Activity</h3>
                    <p>No activity found for the selected filters.</p>
                </div>
            `;
            return;
        }
        
        let html = '';
        activities.forEach(activity => {
            const iconClass = activity.type === 'survey_response' ? 'survey' : 'feedback';
            const icon = activity.type === 'survey_response' ? 'fa-chart-line' : 'fa-comment';
            const priorityClass = activity.priority || 'info';
            
            html += `
                <div class="activity-item ${priorityClass}" 
                     data-type="${activity.type}" 
                     data-id="${activity.id}">
                    <div class="activity-content">
                        <div class="activity-icon ${iconClass} ${priorityClass}">
                            <i class="fa-solid ${icon}"></i>
                        </div>
                        <div class="activity-details">
                            <h4 class="activity-title">${this.escapeHtml(activity.title)}</h4>
                            <p class="activity-message">${this.escapeHtml(activity.message)}</p>
                            <div class="activity-meta">
                                <span class="activity-time">${activity.time_ago}</span>
                                <span class="activity-type ${activity.type}">
                                    ${activity.type.replace('_', ' ')}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        
        container.innerHTML = html;
    }
    
    handleActivityClick(type, id) {
        if (type === 'customer_feedback') {
            window.location.href = `feedback_detail.php?id=${id}`;
        } else if (type === 'survey_response') {
            window.location.href = `survey_responses.php?response_id=${id}`;
        }
    }
    
    async markAllAsRead() {
        try {
            const response = await fetch('../api/admin/notifications.php?action=mark_read', {
                method: 'POST'
            });
            
            if (response.ok) {
                this.showToast('All notifications marked as read', 'success');
                this.loadActivity();
            }
        } catch (error) {
            console.error('Error marking notifications as read:', error);
            this.showToast('Error marking notifications as read', 'error');
        }
    }
    
    exportActivity() {
        // Simple CSV export
        const activities = document.querySelectorAll('.activity-item');
        let csv = 'Type,Title,Message,Time\n';
        
        activities.forEach(activity => {
            const type = activity.dataset.type;
            const title = activity.querySelector('.activity-title').textContent;
            const message = activity.querySelector('.activity-message').textContent;
            const time = activity.querySelector('.activity-time').textContent;
            
            csv += `"${type}","${title}","${message}","${time}"\n`;
        });
        
        const blob = new Blob([csv], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `activity-${new Date().toISOString().split('T')[0]}.csv`;
        a.click();
        window.URL.revokeObjectURL(url);
    }
    
    showLoading() {
        const container = document.getElementById('activityList');
        container.innerHTML = `
            <div class="loading-indicator">
                <i class="fa-solid fa-spinner fa-spin"></i>
                <p>Loading recent activity...</p>
            </div>
        `;
    }
    
    showError(message) {
        const container = document.getElementById('activityList');
        container.innerHTML = `
            <div class="no-activity">
                <i class="fa-solid fa-exclamation-triangle"></i>
                <h3>Error</h3>
                <p>${message}</p>
            </div>
        `;
    }
    
    updateLastUpdated() {
        const now = new Date();
        const timeString = now.toLocaleTimeString();
        document.getElementById('lastUpdated').textContent = `Last updated: ${timeString}`;
    }
    
    startAutoRefresh() {
        // Refresh every 5 minutes
        this.refreshInterval = setInterval(() => {
            if (document.visibilityState === 'visible') {
                this.loadActivity();
            }
        }, 300000);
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
        if (this.refreshInterval) {
            clearInterval(this.refreshInterval);
        }
    }
}

// Initialize activity manager
document.addEventListener('DOMContentLoaded', function() {
    window.activityManager = new RecentActivityManager();
});

// Clean up on page unload
window.addEventListener('beforeunload', function() {
    if (window.activityManager) {
        window.activityManager.destroy();
    }
});
</script>

<?php
// Include admin footer
include 'admin_footer.php';
?>
