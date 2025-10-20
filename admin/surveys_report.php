<?php
/**
 * Surveys Report Dashboard
 * Comprehensive analytics and reporting for survey data
 */

// Include database configuration
require_once '../src/db_config.php';
require_once '../src/auth_helper.php';

// Set page title
$page_title = 'Survey Reports Dashboard';
?>

<?php
// Include admin header
include 'admin_header.php';
?>

<script src="src/chart.js"></script>
<style>
    .admin-content {
        background: #f8fafc;
    }
    .container {
        max-width: 1400px;
        margin: 0 auto;
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        width: 100%;
        box-sizing: border-box;
    }
    h1 {
        color: #333;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .filters {
        display: flex;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
        align-items: end;
    }
    .filters select, .filters input {
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 14px;
    }
    .filters button {
        padding: 10px 20px;
        background-color: #4F46E5;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
    }
    .filters button:hover {
        background-color: #4338CA;
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    .stat-card {
        padding: 20px;
        border-radius: 8px;
        color: white;
        text-align: center;
    }
    .stat-card.primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .stat-card.success { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .stat-card.warning { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
    .stat-card.info { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
    .stat-card h3 {
        margin: 0 0 10px 0;
        font-size: 14px;
        opacity: 0.9;
    }
    .stat-card .number {
        font-size: 32px;
        font-weight: bold;
    }
    .charts-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        margin-bottom: 30px;
    }
    .chart-container {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .chart-container canvas {
        max-width: 100%;
        height: auto;
    }
    .chart-container h3 {
        margin: 0 0 20px 0;
        color: #333;
        font-size: 18px;
    }
    .data-table {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    .data-table h3 {
        margin: 0;
        padding: 20px;
        background: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
        color: #333;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        word-wrap: break-word;
    }
    th, td {
        padding: 12px 20px;
        text-align: left;
        border-bottom: 1px solid #dee2e6;
    }
    th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #333;
    }
    tr:hover {
        background-color: #f8f9fa;
    }
    .badge {
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
        display: inline-block;
    }
    .badge.published { background-color: #D1FAE5; color: #065F46; }
    .badge.draft { background-color: #FEF3C7; color: #92400E; }
    .badge.archived { background-color: #E5E7EB; color: #374151; }
    .progress-bar {
        width: 100%;
        height: 8px;
        background-color: #e5e7eb;
        border-radius: 4px;
        overflow: hidden;
    }
    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #4F46E5, #7C3AED);
        transition: width 0.3s ease;
    }
    .no-data {
        text-align: center;
        padding: 40px;
        color: #6B7280;
        font-style: italic;
    }
    
    /* Pagination Styles */
    .pagination-controls {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 15px;
        padding: 15px 0;
        border-top: 1px solid #e2e8f0;
    }
    
    .pagination-info {
        font-size: 14px;
        color: #6B7280;
    }
    
    .pagination-buttons {
        display: flex;
        gap: 5px;
        align-items: center;
    }
    
    .pagination-btn {
        padding: 8px 12px;
        border: 1px solid #d1d5db;
        background: white;
        color: #374151;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        transition: all 0.2s ease;
    }
    
    .pagination-btn:hover {
        background: #f3f4f6;
        border-color: #9ca3af;
    }
    
    .pagination-btn.active {
        background: #4F46E5;
        color: white;
        border-color: #4F46E5;
    }
    
    .pagination-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    
    .pagination-ellipsis {
        padding: 8px 4px;
        color: #6B7280;
        font-size: 14px;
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
        margin: 0;
        flex-shrink: 0;
    }

    .auto-refresh-label span {
        display: flex;
        align-items: center;
        gap: 8px;
        line-height: 1;
    }
    /* Tablet and Mobile Responsive Styles */
    @media (max-width: 1024px) {
        .container {
            padding: 20px;
        }
        
        .stats-grid {
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
        }
        
        .charts-grid {
            gap: 20px;
        }
        
        .chart-container canvas {
            max-height: 350px;
        }
        
        /* Auto-refresh tablet styles */
        .auto-refresh-label {
            padding: 12px 18px;
            font-size: 15px;
        }
        
        .auto-refresh-label input[type="checkbox"] {
            width: 20px;
            height: 20px;
            margin: 0;
            flex-shrink: 0;
        }
    }
    
    @media (max-width: 768px) {
        .container {
            padding: 15px;
            margin: 10px;
            width: calc(100% - 20px);
            max-width: none;
        }
        
        h1 {
            font-size: 22px;
            margin-bottom: 20px;
        }
        
        .filters {
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
        }
        
        .filters > div {
            width: 100%;
        }
        
        .filters label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #374151;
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
        
        /* Auto-refresh mobile styles */
        .auto-refresh-label {
            width: 100%;
            justify-content: center;
            padding: 15px 20px;
            font-size: 16px;
            min-height: 48px; /* Touch-friendly minimum height */
        }
        
        .auto-refresh-label input[type="checkbox"] {
            width: 20px;
            height: 20px;
            margin: 0;
            flex-shrink: 0;
        }
        
        .stats-grid {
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
        
        .charts-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .data-tables-grid {
            grid-template-columns: 1fr !important;
            gap: 20px !important;
        }
        
        .chart-container {
            padding: 15px;
        }
        
        .chart-container h3 {
            font-size: 16px;
            margin-bottom: 15px;
        }
        
        .chart-container canvas {
            max-height: 300px;
        }
        
        .data-table h3 {
            padding: 15px;
            font-size: 16px;
        }
        
        table {
            font-size: 14px;
        }
        
        th, td {
            padding: 8px 12px;
        }
        
        /* Hide less important columns on mobile */
        .mobile-hide {
            display: none;
        }
        
        .progress-bar {
            height: 6px;
        }
        
        .pagination-controls {
            flex-direction: column;
            gap: 10px;
            align-items: stretch;
        }
        
        .pagination-info {
            text-align: center;
            font-size: 12px;
        }
        
        .pagination-buttons {
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .pagination-btn {
            padding: 6px 10px;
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
            font-size: 18px;
            margin-bottom: 15px;
        }
        
        .stats-grid {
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
        
        .chart-container {
            padding: 10px;
        }
        
        .chart-container h3 {
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .chart-container canvas {
            max-height: 250px;
        }
        
        .data-table h3 {
            padding: 12px;
            font-size: 14px;
        }
        
        table {
            font-size: 12px;
        }
        
        th, td {
            padding: 6px 8px;
        }
        
        .badge {
            padding: 2px 8px;
            font-size: 10px;
        }
        
        .progress-bar {
            height: 4px;
        }
        
        .data-tables-grid {
            grid-template-columns: 1fr !important;
            gap: 15px !important;
        }
        
        .pagination-controls {
            padding: 10px 0;
        }
        
        .pagination-info {
            font-size: 11px;
        }
        
        .pagination-btn {
            padding: 5px 8px;
            font-size: 11px;
        }
        
        /* Auto-refresh small mobile styles */
        .auto-refresh-label {
            padding: 12px 16px;
            font-size: 14px;
            min-height: 44px;
        }
        
        .auto-refresh-label input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin: 0;
            flex-shrink: 0;
        }
    }
</style>

<div class="container">
    <h1>📊 Surveys Report Dashboard</h1>
        
        <form class="filters" id="analytics-filters">
            <div>
                <label for="date_from">From Date:</label>
                <input type="date" name="date_from" id="date_from" value="<?php echo date('Y-m-01'); ?>">
            </div>
            <div>
                <label for="date_to">To Date:</label>
                <input type="date" name="date_to" id="date_to" value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div>
                <label for="survey">Survey:</label>
                <select name="survey" id="survey">
                    <option value="">All Surveys</option>
                </select>
            </div>
            <button type="button" id="apply-filters-btn">Apply Filters</button>
            <button type="button" id="reset-filters-btn" style="padding: 10px 20px; background-color: #6B7280; color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer;">Reset</button>
            <button type="button" id="refresh-analytics-btn" style="padding: 10px 20px; background-color: #10B981; color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer;">🔄 Refresh</button>
            <label class="auto-refresh-label">
                <input type="checkbox" id="auto-refresh-analytics">
                <span><i class="fa-solid fa-clock"></i> Auto-refresh (60s)</span>
            </label>
        </form>
        
        <!-- Statistics Cards -->
        <div class="stats-grid" id="analytics-stats">
            <div class="stat-card primary">
                <h3>Total Surveys</h3>
                <div class="number">-</div>
            </div>
            <div class="stat-card success">
                <h3>Total Responses</h3>
                <div class="number">-</div>
            </div>
            <div class="stat-card warning">
                <h3>Total Answers</h3>
                <div class="number">-</div>
            </div>
            <div class="stat-card info">
                <h3>Avg Rating</h3>
                <div class="number">-</div>
            </div>
        </div>
        
        <!-- Charts Section -->
        <div class="charts-grid">
            <!-- Response Rate Chart -->
            <div class="chart-container">
                <h3>Survey Response Rates</h3>
                <canvas id="responseRateChart" width="400" height="200"></canvas>
            </div>
            
            <!-- Question Types Chart -->
            <div class="chart-container">
                <h3>Question Types Distribution</h3>
                <canvas id="questionTypesChart" width="400" height="200"></canvas>
            </div>
        </div>
        
        <!-- Loading indicator -->
        <div id="analytics-loading" style="text-align: center; padding: 40px; display: none;">
            <p>Loading analytics data...</p>
        </div>
        
        <!-- Data Tables -->
        <div id="analytics-tables">
            <!-- Content will be loaded via AJAX -->
        </div>
    </div>
    
    <script>
        let responseRateChart = null;
        let questionTypesChart = null;
        let currentFilters = {
            date_from: document.getElementById('date_from').value,
            date_to: document.getElementById('date_to').value,
            survey: ''
        };

        // Load analytics data via AJAX
        function loadAnalyticsData(filters = {}) {
            const loadingIndicator = document.getElementById('analytics-loading');
            const tablesContainer = document.getElementById('analytics-tables');
            
            loadingIndicator.style.display = 'block';
            tablesContainer.innerHTML = '';

            const params = new URLSearchParams(filters);

            fetch(`../api/admin/survey_analytics.php?${params}`)
                .then(response => response.json())
                .then(data => {
                    loadingIndicator.style.display = 'none';
                    
                    if (data.success) {
                        updateStatistics(data.data.statistics);
                        updateCharts(data.data.response_rates, data.data.question_types);
                        renderDataTables(data.data);
                        populateSurveyDropdown(data.data.surveys);
                    } else {
                        tablesContainer.innerHTML = '<div class="no-data">Error loading analytics data: ' + data.message + '</div>';
                    }
                })
                .catch(error => {
                    loadingIndicator.style.display = 'none';
                    tablesContainer.innerHTML = '<div class="no-data">Error loading analytics data: ' + error.message + '</div>';
                });
        }

        // Update statistics cards
        function updateStatistics(stats) {
            const statCards = document.querySelectorAll('#analytics-stats .stat-card .number');
            const values = [
                stats.total_surveys || 0,
                stats.total_responses || 0,
                stats.total_answers || 0,
                stats.avg_rating ? parseFloat(stats.avg_rating).toFixed(1) : 'N/A'
            ];
            
            statCards.forEach((card, index) => {
                card.textContent = values[index];
            });
        }

        // Update charts
        function updateCharts(responseRates, questionTypes) {
            // Update Response Rate Chart
            if (responseRateChart) {
                responseRateChart.destroy();
            }
            
            const responseRateCtx = document.getElementById('responseRateChart').getContext('2d');
            const responseRateData = {
                labels: responseRates.map(rate => rate.title.length > 20 ? rate.title.substring(0, 20) + '...' : rate.title),
                datasets: [{
                    label: 'Response Rate %',
                    data: responseRates.map(rate => rate.response_rate),
                    backgroundColor: 'rgba(79, 70, 229, 0.2)',
                    borderColor: 'rgba(79, 70, 229, 1)',
                    borderWidth: 2,
                    fill: true
                }]
            };
            
            responseRateChart = new Chart(responseRateCtx, {
                type: 'bar',
                data: responseRateData,
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100
                        }
                    }
                }
            });

            // Update Question Types Chart
            if (questionTypesChart) {
                questionTypesChart.destroy();
            }
            
            const questionTypesCtx = document.getElementById('questionTypesChart').getContext('2d');
            const questionTypesData = {
                labels: questionTypes.map(type => type.type.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())),
                datasets: [{
                    data: questionTypes.map(type => type.count),
                    backgroundColor: [
                        '#4F46E5',
                        '#7C3AED',
                        '#EC4899',
                        '#F59E0B',
                        '#10B981',
                        '#EF4444'
                    ]
                }]
            };
            
            questionTypesChart = new Chart(questionTypesCtx, {
                type: 'doughnut',
                data: questionTypesData,
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        // Pagination variables for recent responses
        let currentPage = 1;
        const responsesPerPage = 5;
        let allRecentResponses = [];

        // Render data tables
        function renderDataTables(data) {
            const tablesContainer = document.getElementById('analytics-tables');
            
            // Store all responses for pagination
            allRecentResponses = data.recent_responses || [];
            
            let tablesHTML = `
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;" class="data-tables-grid">
                    <!-- Survey Status -->
                    <div class="data-table">
                        <h3>Survey Status Overview</h3>
                        <table>
                            <thead>
                                <tr>
                                    <th>Status</th>
                                    <th>Count</th>
                                    <th>Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="badge published">Published</span></td>
                                    <td>${data.statistics.published_surveys || 0}</td>
                                    <td>${data.statistics.total_surveys > 0 ? ((data.statistics.published_surveys / data.statistics.total_surveys) * 100).toFixed(1) : 0}%</td>
                                </tr>
                                <tr>
                                    <td><span class="badge draft">Draft</span></td>
                                    <td>${data.statistics.draft_surveys || 0}</td>
                                    <td>${data.statistics.total_surveys > 0 ? ((data.statistics.draft_surveys / data.statistics.total_surveys) * 100).toFixed(1) : 0}%</td>
                                </tr>
                                <tr>
                                    <td><span class="badge archived">Archived</span></td>
                                    <td>${data.statistics.archived_surveys || 0}</td>
                                    <td>${data.statistics.total_surveys > 0 ? ((data.statistics.archived_surveys / data.statistics.total_surveys) * 100).toFixed(1) : 0}%</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Recent Responses -->
                    <div class="data-table">
                        <h3>Recent Responses</h3>
            `;
            
            if (allRecentResponses.length > 0) {
                tablesHTML += renderRecentResponsesTable();
            } else {
                tablesHTML += '<div class="no-data">No recent responses found</div>';
            }
            
            tablesHTML += '</div></div>';
            
            // Response Rates Table
            tablesHTML += `
                <div class="data-table">
                    <h3>Survey Response Analysis</h3>
            `;
            
            if (data.response_rates && data.response_rates.length > 0) {
                tablesHTML += `
                    <table>
                        <thead>
                            <tr>
                                <th>Survey Title</th>
                                <th class="mobile-hide">Status</th>
                                <th>Responses</th>
                                <th class="mobile-hide">Questions</th>
                                <th>Rate</th>
                                <th class="mobile-hide">Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                `;
                
                data.response_rates.forEach(rate => {
                    tablesHTML += `
                        <tr>
                            <td>${escapeHtml(rate.title)}</td>
                            <td class="mobile-hide"><span class="badge ${rate.status}">${rate.status.charAt(0).toUpperCase() + rate.status.slice(1)}</span></td>
                            <td>${rate.response_count}</td>
                            <td class="mobile-hide">${rate.question_count}</td>
                            <td>${parseFloat(rate.response_rate).toFixed(1)}%</td>
                            <td class="mobile-hide">
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: ${Math.min(rate.response_rate, 100)}%"></div>
                                </div>
                            </td>
                        </tr>
                    `;
                });
                
                tablesHTML += '</tbody></table>';
            } else {
                tablesHTML += '<div class="no-data">No survey data found for the selected period</div>';
            }
            
            tablesHTML += '</div>';
            
            tablesContainer.innerHTML = tablesHTML;
        }

        // Render recent responses table with pagination
        function renderRecentResponsesTable() {
            const totalPages = Math.ceil(allRecentResponses.length / responsesPerPage);
            const startIndex = (currentPage - 1) * responsesPerPage;
            const endIndex = startIndex + responsesPerPage;
            const currentResponses = allRecentResponses.slice(startIndex, endIndex);
            
            let html = `
                <table>
                    <thead>
                        <tr>
                            <th>Respondent</th>
                            <th>Survey</th>
                            <th>Answers</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
            `;
            
            currentResponses.forEach(response => {
                const surveyTitle = response.survey_title.length > 30 ? response.survey_title.substring(0, 30) + '...' : response.survey_title;
                const date = new Date(response.submitted_at).toLocaleDateString('en-US', { 
                    year: 'numeric', 
                    month: 'short', 
                    day: 'numeric' 
                });
                
                html += `
                    <tr>
                        <td>${escapeHtml(response.respondent_name || 'Anonymous')}</td>
                        <td>${escapeHtml(surveyTitle)}</td>
                        <td>${response.answers_count}</td>
                        <td>${date}</td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            
            // Add pagination controls
            if (totalPages > 1) {
                html += `
                    <div class="pagination-controls">
                        <div class="pagination-info">
                            Showing ${startIndex + 1}-${Math.min(endIndex, allRecentResponses.length)} of ${allRecentResponses.length} responses
                        </div>
                        <div class="pagination-buttons">
                `;
                
                // Previous button
                if (currentPage > 1) {
                    html += `<button class="pagination-btn" onclick="changePage(${currentPage - 1})">‹ Previous</button>`;
                }
                
                // Page numbers
                const maxVisiblePages = 5;
                let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
                let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);
                
                if (endPage - startPage + 1 < maxVisiblePages) {
                    startPage = Math.max(1, endPage - maxVisiblePages + 1);
                }
                
                if (startPage > 1) {
                    html += `<button class="pagination-btn" onclick="changePage(1)">1</button>`;
                    if (startPage > 2) {
                        html += `<span class="pagination-ellipsis">...</span>`;
                    }
                }
                
                for (let i = startPage; i <= endPage; i++) {
                    const isActive = i === currentPage ? 'active' : '';
                    html += `<button class="pagination-btn ${isActive}" onclick="changePage(${i})">${i}</button>`;
                }
                
                if (endPage < totalPages) {
                    if (endPage < totalPages - 1) {
                        html += `<span class="pagination-ellipsis">...</span>`;
                    }
                    html += `<button class="pagination-btn" onclick="changePage(${totalPages})">${totalPages}</button>`;
                }
                
                // Next button
                if (currentPage < totalPages) {
                    html += `<button class="pagination-btn" onclick="changePage(${currentPage + 1})">Next ›</button>`;
                }
                
                html += `
                        </div>
                    </div>
                `;
            }
            
            return html;
        }

        // Change page function
        function changePage(page) {
            currentPage = page;
            const tablesContainer = document.getElementById('analytics-tables');
            const dataTablesGrid = tablesContainer.querySelector('.data-tables-grid');
            if (dataTablesGrid) {
                const recentResponsesTable = dataTablesGrid.querySelector('.data-table:nth-child(2)');
                if (recentResponsesTable) {
                    recentResponsesTable.innerHTML = `
                        <h3>Recent Responses</h3>
                        ${renderRecentResponsesTable()}
                    `;
                }
            }
        }

        // Populate survey dropdown
        function populateSurveyDropdown(surveys) {
            const surveySelect = document.getElementById('survey');
            surveySelect.innerHTML = '<option value="">All Surveys</option>';
            
            surveys.forEach(survey => {
                const option = document.createElement('option');
                option.value = survey.survey_id;
                option.textContent = `${survey.title} (${survey.status.charAt(0).toUpperCase() + survey.status.slice(1)})`;
                surveySelect.appendChild(option);
            });
        }

        // Apply filters
        function applyFilters() {
            currentFilters = {
                date_from: document.getElementById('date_from').value,
                date_to: document.getElementById('date_to').value,
                survey: document.getElementById('survey').value
            };
            loadAnalyticsData(currentFilters);
        }

        // Reset filters
        function resetFilters() {
            document.getElementById('date_from').value = '<?php echo date('Y-m-01'); ?>';
            document.getElementById('date_to').value = '<?php echo date('Y-m-d'); ?>';
            document.getElementById('survey').value = '';
            currentFilters = {
                date_from: document.getElementById('date_from').value,
                date_to: document.getElementById('date_to').value,
                survey: ''
            };
            loadAnalyticsData(currentFilters);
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
                loadAnalyticsData(currentFilters);
            }, 60000); // 60 seconds
        }

        function stopAutoRefresh() {
            if (autoRefreshInterval) {
                clearInterval(autoRefreshInterval);
                autoRefreshInterval = null;
            }
        }

        // Manual refresh
        function manualRefresh() {
            loadAnalyticsData(currentFilters);
        }

        // Event listeners
        document.getElementById('apply-filters-btn').addEventListener('click', applyFilters);
        document.getElementById('reset-filters-btn').addEventListener('click', resetFilters);
        document.getElementById('refresh-analytics-btn').addEventListener('click', manualRefresh);

        // Auto-refresh toggle
        document.getElementById('auto-refresh-analytics').addEventListener('change', function(e) {
            if (e.target.checked) {
                startAutoRefresh();
            } else {
                stopAutoRefresh();
            }
        });

        // Load data on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadAnalyticsData(currentFilters);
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
