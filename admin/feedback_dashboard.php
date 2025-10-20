<?php

/**
 * Customer Feedback Dashboard
 * Admin interface to view and manage customer feedback
 */

require_once '../src/db_config.php';
require_once '../src/auth_helper.php';

// Set page title
$page_title = 'Feedback Dashboard';
?>

<?php
// Include admin header
include 'admin_header.php';
?>

<style>
    .admin-content {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        min-height: 100vh;
    }

    .container {
        max-width: 1400px;
        margin: 0 auto;
        background: white;
        padding: 35px;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        width: 100%;
        box-sizing: border-box;
        animation: fadeInUp 0.6s ease-out;
        position: relative;
        overflow: hidden;
    }

    .container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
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

    h1 {
        color: #2d3748;
        margin-bottom: 35px;
        font-size: 32px;
        font-weight: 700;
        text-align: center;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
    }

    h1::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        border-radius: 2px;
    }

    .filters {
        display: flex;
        gap: 20px;
        margin-bottom: 35px;
        flex-wrap: wrap;
        padding: 25px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 15px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .filter-group {
        position: relative;
        display: flex;
        align-items: center;
        min-width: 200px;
    }

    .filter-group i {
        position: absolute;
        left: 15px;
        color: #667eea;
        font-size: 16px;
        z-index: 2;
        pointer-events: none;
    }

    .filters select,
    .filters input {
        padding: 15px 20px 15px 45px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 500;
        background: white;
        transition: all 0.3s ease;
        width: 100%;
    }

    .auto-refresh-label {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        color: #6B7280;
        font-weight: 600;
        cursor: pointer;
        padding: 15px 20px;
        background: white;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .auto-refresh-label:hover {
        border-color: #667eea;
        background: #f8fafc;
    }

    .auto-refresh-label input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: #667eea;
        cursor: pointer;
    }

    .auto-refresh-label span {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .filters select:focus,
    .filters input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        transform: translateY(-2px);
    }

    .filters button {
        padding: 15px 25px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        position: relative;
        overflow: hidden;
    }

    .filters button::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .filters button:hover::before {
        left: 100%;
    }

    .filters button:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }

    .filters button:active {
        transform: translateY(-1px);
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }

    .stat-card {
        padding: 30px;
        border-radius: 20px;
        color: white;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        cursor: pointer;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
        pointer-events: none;
    }

    .stat-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    }

    .stat-card.new {
        background: linear-gradient(135deg, #3B82F6 0%, #1D4ED8 100%);
    }

    .stat-card.in-progress {
        background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
    }

    .stat-card.resolved {
        background: linear-gradient(135deg, #10B981 0%, #059669 100%);
    }

    .stat-card.closed {
        background: linear-gradient(135deg, #6B7280 0%, #4B5563 100%);
    }

    .stat-card h3 {
        margin: 0 0 15px 0;
        font-size: 16px;
        opacity: 0.95;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        position: relative;
        z-index: 1;
    }

    .stat-card .number {
        font-size: 48px;
        font-weight: 800;
        position: relative;
        z-index: 1;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        animation: countUp 1s ease-out;
    }

    @keyframes countUp {
        from {
            opacity: 0;
            transform: scale(0.5);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .stat-card .icon {
        position: absolute;
        top: 20px;
        right: 20px;
        font-size: 40px;
        opacity: 0.3;
        z-index: 0;
    }

    .table-container {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        margin-bottom: 30px;
        border: 1px solid #e2e8f0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
        table-layout: fixed;
        word-wrap: break-word;
    }

    th,
    td {
        padding: 18px 20px;
        text-align: left;
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.3s ease;
    }

    th {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        font-weight: 700;
        color: #2d3748;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        position: relative;
    }

    th::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    }

    tr {
        transition: all 0.3s ease;
    }

    tr:hover {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        transform: scale(1.01);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    tr:hover td {
        color: #2d3748;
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
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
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

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.05);
        }
    }

    .pagination {
        display: flex;
        gap: 8px;
        justify-content: center;
        margin-top: 30px;
        padding: 20px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 15px;
        border: 1px solid #e2e8f0;
    }

    .pagination a,
    .pagination span,
    .pagination button {
        padding: 12px 18px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        text-decoration: none;
        color: #4a5568;
        font-weight: 600;
        transition: all 0.3s ease;
        background: white;
        cursor: pointer;
        font-size: 14px;
    }

    .pagination a:hover,
    .pagination button:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-color: #667eea;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .pagination .active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-color: #667eea;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .action-btn {
        padding: 10px 18px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        margin-right: 8px;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        position: relative;
        overflow: hidden;
    }

    .action-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .action-btn:hover::before {
        left: 100%;
    }

    .view-btn {
        background: linear-gradient(135deg, #3B82F6 0%, #2563EB 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
    }

    .view-btn:hover {
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
    }

    .no-records {
        text-align: center;
        padding: 60px 40px;
        color: #6B7280;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 15px;
        border: 2px dashed #cbd5e0;
    }

    .no-records i {
        font-size: 48px;
        margin-bottom: 20px;
        opacity: 0.5;
    }

    .no-records h3 {
        margin: 0 0 10px 0;
        font-size: 20px;
        font-weight: 600;
        color: #4a5568;
    }

    .no-records p {
        margin: 0;
        font-size: 16px;
        opacity: 0.8;
    }

    .loading {
        text-align: center;
        padding: 60px;
        color: #6B7280;
    }

    .loading::after {
        content: '';
        display: inline-block;
        width: 40px;
        height: 40px;
        border: 4px solid #e2e8f0;
        border-top: 4px solid #667eea;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-left: 15px;
        vertical-align: middle;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    /* Mobile Responsive Styles */
    @media (max-width: 1024px) {
        .container {
            padding: 20px;
        }
        
        .stats {
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
        }
        
        /* Hide icons in table headers on tablet */
        th i.fa-solid,
        th i.fa,
        th i {
            display: none !important;
        }
        
        /* Adjust table header font size for tablet */
        th {
            font-size: 12px !important;
            padding: 12px 8px !important;
        }
        
        /* Adjust view button for tablet */
        .action-btn {
            padding: 8px 12px !important;
            font-size: 11px !important;
            min-width: 60px !important;
        }
        
        /* Adjust badge font size for tablet */
        .badge {
            font-size: 10px !important;
            padding: 6px 12px !important;
        }
    }

    @media (max-width: 768px) {
        .container {
            padding: 15px;
            margin: 10px;
            width: calc(100% - 20px);
            max-width: none;
        }

        .filters {
            flex-direction: column;
            gap: 10px;
        }

        .filters input,
        .filters select {
            width: 100%;
            margin-bottom: 5px;
        }

        .filters button,
        .filters a {
            width: 100%;
            text-align: center;
        }

        .stats {
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }

        .stat-card {
            padding: 15px;
        }

        .stat-card h3 {
            font-size: 12px;
        }

        .stat-card .number {
            font-size: 24px;
        }

        table {
            font-size: 14px;
        }

        th,
        td {
            padding: 8px 6px;
        }

        /* Hide icons in table headers on mobile */
        th i.fa-solid,
        th i.fa,
        th i {
            display: none !important;
        }
        
        /* Adjust table header font size for mobile */
        th {
            font-size: 11px !important;
            padding: 10px 6px !important;
            font-weight: 600 !important;
        }
        
        /* Adjust view button for mobile */
        .action-btn {
            padding: 6px 10px !important;
            font-size: 10px !important;
            min-width: 50px !important;
            border-radius: 6px !important;
        }
        
        /* Adjust badge font size for mobile */
        .badge {
            font-size: 9px !important;
            padding: 4px 10px !important;
        }

        /* Hide less important columns on mobile */
        .mobile-hide {
            display: none;
        }

        .pagination {
            flex-wrap: wrap;
            gap: 5px;
        }

        .pagination a,
        .pagination span {
            padding: 6px 8px;
            font-size: 12px;
        }
    }

    @media (max-width: 480px) {
        .container {
            padding: 10px;
            margin: 5px;
            width: calc(100% - 10px);
            max-width: none;
        }

        h1 {
            font-size: 20px;
            margin-bottom: 20px;
        }

        .stats {
            grid-template-columns: 1fr;
            gap: 8px;
        }

        .stat-card {
            padding: 12px;
        }

        .stat-card h3 {
            font-size: 11px;
        }

        .stat-card .number {
            font-size: 20px;
        }

        table {
            font-size: 12px;
        }

        th,
        td {
            padding: 6px 4px;
        }

        /* Hide icons in table headers on small mobile */
        th i.fa-solid,
        th i.fa,
        th i {
            display: none !important;
        }
        
        /* Adjust table header font size for small mobile */
        th {
            font-size: 10px !important;
            padding: 8px 4px !important;
            font-weight: 600 !important;
        }
        
        /* Adjust view button for small mobile */
        .action-btn {
            padding: 4px 8px !important;
            font-size: 9px !important;
            min-width: 40px !important;
            border-radius: 4px !important;
        }
        
        /* Adjust badge font size for small mobile */
        .badge {
            font-size: 8px !important;
            padding: 3px 8px !important;
        }

    }
</style>

<div class="container">
    <h1><i class="fa-solid fa-chart-line"></i> Customer Feedback Dashboard</h1>


    <div class="stats" id="feedback-stats">
        <div class="stat-card new">
            <i class="fa-solid fa-plus-circle icon"></i>
            <h3>New Feedback</h3>
            <div class="number">-</div>
        </div>
        <div class="stat-card in-progress">
            <i class="fa-solid fa-spinner icon"></i>
            <h3>In Progress</h3>
            <div class="number">-</div>
        </div>
        <div class="stat-card resolved">
            <i class="fa-solid fa-check-circle icon"></i>
            <h3>Resolved</h3>
            <div class="number">-</div>
        </div>
        <div class="stat-card closed">
            <i class="fa-solid fa-times-circle icon"></i>
            <h3>Closed</h3>
            <div class="number">-</div>
        </div>
    </div>

    <form class="filters" id="feedback-filters">
        <div class="filter-group">
            <i class="fa-solid fa-search"></i>
            <input type="text" name="search" placeholder="Search feedback..." id="search-input">
        </div>

        <div class="filter-group">
            <i class="fa-solid fa-flag"></i>
            <select name="status" id="status-filter">
                <option value="">All Status</option>
                <option value="new">🆕 New</option>
                <option value="in_progress">🔄 In Progress</option>
                <option value="resolved">✅ Resolved</option>
                <option value="closed">❌ Closed</option>
            </select>
        </div>

        <div class="filter-group">
            <i class="fa-solid fa-exclamation-triangle"></i>
            <select name="priority" id="priority-filter">
                <option value="">All Priority</option>
                <option value="low">🔵 Low</option>
                <option value="medium">🟡 Medium</option>
                <option value="high">🟠 High</option>
                <option value="urgent">🔴 Urgent</option>
            </select>
        </div>

        <button type="button" id="filter-btn">
            <i class="fa-solid fa-filter"></i>
            Filter
        </button>
        <button type="button" id="reset-btn">
            <i class="fa-solid fa-undo"></i>
            Reset
        </button>
        <button type="button" id="refresh-btn">
            <i class="fa-solid fa-sync-alt"></i>
            Refresh
        </button>
        <label class="auto-refresh-label">
            <input type="checkbox" id="auto-refresh">
            <span><i class="fa-solid fa-clock"></i> Auto-refresh (30s)</span>
        </label>
    </form>

    <div id="feedback-table-container">
        <div class="loading" id="loading-indicator" style="text-align: center; padding: 40px; display: none;">
            <p>Loading feedback data...</p>
        </div>

        <div id="feedback-table-content">
            <!-- Table content will be loaded here via AJAX -->
        </div>
    </div>
</div>

<script>
    let currentPage = 1;
    let currentFilters = {
        status: '',
        priority: '',
        search: ''
    };

    // Load feedback data via AJAX
    function loadFeedbackData(page = 1, filters = {}) {
        const loadingIndicator = document.getElementById('loading-indicator');
        const tableContent = document.getElementById('feedback-table-content');

        loadingIndicator.style.display = 'block';
        tableContent.innerHTML = '';

        const params = new URLSearchParams({
            page: page,
            limit: 20,
            ...filters
        });

        fetch(`../api/admin/feedback_list.php?${params}`)
            .then(response => response.json())
            .then(data => {
                loadingIndicator.style.display = 'none';

                if (data.success) {
                    updateStatistics(data.data.statistics);
                    renderFeedbackTable(data.data.feedback, data.data.pagination);
                } else {
                    tableContent.innerHTML = '<div class="no-records"><p>Error loading feedback data: ' + data.message + '</p></div>';
                }
            })
            .catch(error => {
                loadingIndicator.style.display = 'none';
                tableContent.innerHTML = '<div class="no-records"><p>Error loading feedback data: ' + error.message + '</p></div>';
            });
    }

    // Update statistics cards
    function updateStatistics(stats) {
        const statCards = document.querySelectorAll('#feedback-stats .stat-card');
        const numbers = [
            stats.new_count,
            stats.in_progress_count,
            stats.resolved_count,
            stats.closed_count
        ];

        statCards.forEach((card, index) => {
            const numberElement = card.querySelector('.number');
            numberElement.textContent = numbers[index] || 0;
        });
    }

    // Render feedback table
    function renderFeedbackTable(feedback, pagination) {
        const tableContent = document.getElementById('feedback-table-content');

        if (feedback.length === 0) {
            tableContent.innerHTML = '<div class="no-records"><p>No feedback records found.</p></div>';
            return;
        }

        let tableHTML = `
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th><i class="fa-solid fa-hashtag"></i> ID</th>
                            <th><i class="fa-solid fa-user"></i> Name</th>
                            <th class="mobile-hide"><i class="fa-solid fa-envelope"></i> Email</th>
                            <th><i class="fa-solid fa-tag"></i> Subject</th>
                            <th><i class="fa-solid fa-flag"></i> Status</th>
                            <th class="mobile-hide"><i class="fa-solid fa-exclamation-triangle"></i> Priority</th>
                            <th class="mobile-hide"><i class="fa-solid fa-calendar"></i> Date</th>
                            <th><i class="fa-solid fa-cog"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        feedback.forEach(row => {
            const subject = row.subject.length > 50 ? row.subject.substring(0, 50) + '...' : row.subject;
            const date = new Date(row.created_at).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            });

            tableHTML += `
                <tr>
                    <td><strong>#${row.feedback_id}</strong></td>
                    <td><strong>${escapeHtml(row.full_name)}</strong></td>
                    <td class="mobile-hide">${escapeHtml(row.email)}</td>
                    <td><strong>${escapeHtml(subject)}</strong></td>
                    <td><span class="badge ${row.status}">${row.status.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())}</span></td>
                    <td class="mobile-hide"><span class="badge ${row.priority}">${row.priority.charAt(0).toUpperCase() + row.priority.slice(1)}</span></td>
                    <td class="mobile-hide"><i class="fa-solid fa-clock"></i> ${date}</td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewFeedback(${row.feedback_id})">
                            <i class="fa-solid fa-eye"></i>
                            View
                        </button>
                    </td>
                </tr>
            `;
        });

        tableHTML += '</tbody></table></div>';

        // Add pagination if needed
        if (pagination.total_pages > 1) {
            tableHTML += '<div class="pagination">';

            if (pagination.has_previous) {
                tableHTML += `<button onclick="changePage(${pagination.current_page - 1})">
                    <i class="fa-solid fa-chevron-left"></i>
                    Previous
                </button>`;
            }

            for (let i = 1; i <= pagination.total_pages; i++) {
                if (i === pagination.current_page) {
                    tableHTML += `<span class="active">${i}</span>`;
                } else {
                    tableHTML += `<button onclick="changePage(${i})">${i}</button>`;
                }
            }

            if (pagination.has_next) {
                tableHTML += `<button onclick="changePage(${pagination.current_page + 1})">
                    Next
                    <i class="fa-solid fa-chevron-right"></i>
                </button>`;
            }

            tableHTML += '</div>';
        }

        tableContent.innerHTML = tableHTML;
    }

    // Change page
    function changePage(page) {
        currentPage = page;
        loadFeedbackData(page, currentFilters);
    }

    // Apply filters
    function applyFilters() {
        currentFilters = {
            status: document.getElementById('status-filter').value,
            priority: document.getElementById('priority-filter').value,
            search: document.getElementById('search-input').value
        };
        currentPage = 1;
        loadFeedbackData(1, currentFilters);
    }

    // Reset filters
    function resetFilters() {
        document.getElementById('status-filter').value = '';
        document.getElementById('priority-filter').value = '';
        document.getElementById('search-input').value = '';
        currentFilters = {
            status: '',
            priority: '',
            search: ''
        };
        currentPage = 1;
        loadFeedbackData(1, currentFilters);
    }

    // Utility function to escape HTML
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Auto-refresh functionality
    let autoRefreshInterval = null;

    function startAutoRefresh() {
        if (autoRefreshInterval) {
            clearInterval(autoRefreshInterval);
        }
        autoRefreshInterval = setInterval(() => {
            loadFeedbackData(currentPage, currentFilters);
        }, 30000); // 30 seconds
    }

    function stopAutoRefresh() {
        if (autoRefreshInterval) {
            clearInterval(autoRefreshInterval);
            autoRefreshInterval = null;
        }
    }

    // Manual refresh
    function manualRefresh() {
        loadFeedbackData(currentPage, currentFilters);
    }

    // Event listeners
    document.getElementById('filter-btn').addEventListener('click', applyFilters);
    document.getElementById('reset-btn').addEventListener('click', resetFilters);
    document.getElementById('refresh-btn').addEventListener('click', manualRefresh);
    document.getElementById('search-input').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            applyFilters();
        }
    });

    // Auto-refresh toggle
    document.getElementById('auto-refresh').addEventListener('change', function(e) {
        if (e.target.checked) {
            startAutoRefresh();
        } else {
            stopAutoRefresh();
        }
    });

    // View feedback function
    function viewFeedback(id) {
        window.location.href = 'feedback_detail.php?id=' + id;
    }

    // Enhanced UI interactions
    function addEnhancedInteractions() {
        // Add hover effects to stat cards
        const statCards = document.querySelectorAll('.stat-card');
        statCards.forEach(card => {
            card.addEventListener('click', function() {
                const status = this.classList.contains('new') ? 'new' :
                    this.classList.contains('in-progress') ? 'in_progress' :
                    this.classList.contains('resolved') ? 'resolved' : 'closed';

                // Filter by status when clicking stat card
                document.getElementById('status-filter').value = status;
                applyFilters();

                // Add visual feedback
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });

        // Add search suggestions
        const searchInput = document.getElementById('search-input');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                if (this.value.length > 2) {
                    // Add search icon animation
                    this.style.backgroundImage = 'url("data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'%23667eea\'%3E%3Cpath stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z\'/%3E%3C/svg%3E")';
                    this.style.backgroundRepeat = 'no-repeat';
                    this.style.backgroundPosition = 'right 15px center';
                    this.style.backgroundSize = '20px';
                } else {
                    this.style.backgroundImage = '';
                }
            });
        }

        // Add loading states to buttons
        const buttons = document.querySelectorAll('.filters button');
        buttons.forEach(button => {
            button.addEventListener('click', function() {
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Loading...';
                this.disabled = true;

                setTimeout(() => {
                    this.innerHTML = originalText;
                    this.disabled = false;
                }, 1000);
            });
        });
    }

    // Add toast notifications
    function showToast(message, type = 'info') {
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
        
        .stat-card {
            cursor: pointer;
        }
        
        .stat-card:active {
            transform: scale(0.95);
        }
    `;
    document.head.appendChild(style);

    // Load data on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadFeedbackData(1, currentFilters);
        addEnhancedInteractions();

        // Add smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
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
    });

    // Clean up on page unload
    window.addEventListener('beforeunload', function() {
        stopAutoRefresh();
    });
</script>

<?php
// Include admin footer
include 'admin_footer.php';
?>