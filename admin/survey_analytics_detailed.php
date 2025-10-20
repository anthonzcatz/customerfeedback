<?php
/**
 * Detailed Survey Analytics
 * Comprehensive analysis of survey answers and responses
 */

require_once '../src/db_config.php';
require_once '../src/auth_helper.php';

// Set page title
$page_title = 'Survey Analytics - Detailed';
?>

<?php
// Include admin header
include 'admin_header.php';
?>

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
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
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

    .filters select,
    .filters input {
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

    .analytics-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        margin-bottom: 30px;
    }

    .analytics-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .analytics-card h3 {
        margin: 0 0 20px 0;
        color: #2d3748;
        font-size: 18px;
        border-bottom: 2px solid #4F46E5;
        padding-bottom: 10px;
    }

    .question-analytics {
        grid-column: 1 / -1;
    }

    .question-item {
        background: #f8f9fa;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .question-header {
        background: #4F46E5;
        color: white;
        padding: 15px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .question-title {
        font-weight: 600;
        font-size: 16px;
        margin: 0;
    }

    .question-type {
        background: rgba(255, 255, 255, 0.2);
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }

    .question-content {
        padding: 20px;
    }

    .answer-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }

    .stat-item {
        background: white;
        padding: 15px;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        text-align: center;
    }

    .stat-number {
        font-size: 24px;
        font-weight: bold;
        color: #4F46E5;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 12px;
        color: #6B7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .answer-distribution {
        margin-top: 20px;
    }

    .distribution-item {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
        padding: 10px;
        background: white;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
    }

    .distribution-label {
        flex: 1;
        font-size: 14px;
        color: #2d3748;
    }

    .distribution-bar {
        flex: 2;
        height: 20px;
        background: #e2e8f0;
        border-radius: 10px;
        margin: 0 15px;
        overflow: hidden;
        position: relative;
    }

    .distribution-fill {
        height: 100%;
        background: linear-gradient(90deg, #4F46E5, #7C3AED);
        border-radius: 10px;
        transition: width 0.3s ease;
    }

    .distribution-count {
        font-size: 12px;
        color: #6B7280;
        font-weight: 600;
        min-width: 40px;
        text-align: right;
    }

    .distribution-percentage {
        font-size: 12px;
        color: #4F46E5;
        font-weight: 600;
        min-width: 50px;
        text-align: right;
    }

    .chart-container {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .chart-container canvas {
        max-width: 100%;
        height: auto;
    }

    .chart-container h4 {
        margin: 0 0 15px 0;
        color: #2d3748;
        font-size: 16px;
    }

    .loading {
        text-align: center;
        padding: 40px;
        color: #6B7280;
    }

    .no-data {
        text-align: center;
        padding: 40px;
        color: #6B7280;
        font-style: italic;
    }

    .insights-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .insight-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border-radius: 8px;
        text-align: center;
    }

    .insight-card h4 {
        margin: 0 0 10px 0;
        font-size: 16px;
    }

    .insight-card p {
        margin: 0;
        font-size: 14px;
        opacity: 0.9;
    }

    .chart-section {
        margin-top: 20px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .chart-stats {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .stat-badge {
        background: #4F46E5;
        color: white;
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
    }

    .chart-toggle-btn {
        background: linear-gradient(135deg, #4F46E5, #7C3AED);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(79, 70, 229, 0.2);
    }

    .chart-toggle-btn:hover {
        background: linear-gradient(135deg, #4338CA, #6D28D9);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(79, 70, 229, 0.3);
    }

    .chart-toggle-btn:active {
        transform: translateY(0);
    }

    .chart-toggle-btn.chart-open {
        background: linear-gradient(135deg, #10B981, #059669);
    }

    .chart-toggle-btn.chart-open:hover {
        background: linear-gradient(135deg, #059669, #047857);
    }

    /* Tablet and Mobile Responsive Styles */
    @media (max-width: 1024px) {
        .analytics-grid {
            grid-template-columns: 1fr;
            gap: 25px;
        }

        .distribution-item {
            flex-direction: column;
            align-items: stretch;
            gap: 8px;
        }

        .distribution-bar {
            margin: 0;
            flex: none;
            width: 100%;
        }

        .distribution-label {
            flex: none;
            width: 100%;
        }

        .distribution-count,
        .distribution-percentage {
            flex: none;
            width: auto;
            text-align: left;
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
            align-items: stretch;
            gap: 10px;
        }

        .filters input,
        .filters select {
            width: 100%;
        }

        .analytics-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .analytics-card {
            padding: 15px;
        }

        .analytics-card h3 {
            font-size: 16px;
            margin-bottom: 15px;
        }

        .answer-stats {
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .stat-item {
            padding: 12px 8px;
        }

        .stat-number {
            font-size: 20px;
            margin-bottom: 3px;
        }

        .stat-label {
            font-size: 11px;
        }

        .chart-container {
            padding: 15px;
        }

        .chart-container canvas {
            max-height: 250px;
        }

        .question-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }

        .distribution-item {
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
        }

        .distribution-bar {
            margin: 0;
            flex: none;
            width: 100%;
        }

        .distribution-label {
            flex: none;
            width: 100%;
        }

        .distribution-count,
        .distribution-percentage {
            flex: none;
            width: auto;
            text-align: left;
        }

        .chart-section {
            padding: 10px;
        }

        .chart-toggle-btn {
            width: 100%;
            padding: 12px;
            font-size: 16px;
        }

        .chart-header {
            flex-direction: column;
            align-items: stretch;
        }

        .chart-stats {
            justify-content: center;
            margin-top: 10px;
        }
    }

    @media (max-width: 480px) {
        .container {
            padding: 10px;
            margin: 5px;
            width: calc(100% - 10px);
        }

        h1 {
            font-size: 20px;
            margin-bottom: 20px;
        }

        .analytics-card {
            padding: 12px;
        }

        .analytics-card h3 {
            font-size: 14px;
            margin-bottom: 12px;
        }

        .question-content {
            padding: 15px;
        }

        .answer-stats {
            grid-template-columns: 1fr;
            gap: 8px;
        }

        .stat-item {
            padding: 10px 8px;
        }

        .stat-number {
            font-size: 18px;
            margin-bottom: 2px;
        }

        .stat-label {
            font-size: 10px;
        }

        .chart-container {
            padding: 10px;
        }

        .chart-container canvas {
            max-height: 200px;
        }

        .chart-toggle-btn {
            padding: 10px;
            font-size: 14px;
        }

        .chart-stats {
            gap: 6px;
        }

        .stat-badge {
            font-size: 10px;
            padding: 3px 6px;
        }

        .distribution-item {
            flex-direction: column;
            align-items: stretch;
            gap: 8px;
        }

        .distribution-bar {
            margin: 0;
            flex: none;
            width: 100%;
            height: 16px;
        }

        .distribution-label {
            flex: none;
            width: 100%;
            font-size: 12px;
        }

        .distribution-count,
        .distribution-percentage {
            flex: none;
            width: auto;
            text-align: left;
            font-size: 10px;
        }
    }
</style>

<div class="container">
    <h1>📊 Survey Analytics - Detailed</h1>

    <form class="filters" id="analytics-filters">
        <div>
            <label for="survey-select">Survey:</label>
            <select name="survey" id="survey-select">
                <option value="">All Surveys</option>
            </select>
        </div>

        <div>
            <label for="date-from">From Date:</label>
            <input type="date" name="date_from" id="date-from" value="<?php echo date('Y-m-01'); ?>">
        </div>

        <div>
            <label for="date-to">To Date:</label>
            <input type="date" name="date_to" id="date-to" value="<?php echo date('Y-m-d'); ?>">
        </div>

        <button type="button" id="apply-filters-btn">Apply Filters</button>
        <button type="button" id="reset-filters-btn" style="padding: 10px 20px; background-color: #6B7280; color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer;">Reset</button>
        <button type="button" id="refresh-analytics-btn" style="padding: 10px 20px; background-color: #10B981; color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer;">🔄 Refresh</button>
    </form>

    <div id="analytics-loading" style="text-align: center; padding: 40px; display: none;">
        <p>Loading detailed analytics...</p>
    </div>

    <div id="analytics-content">
        <!-- Content will be loaded here via AJAX -->
    </div>
</div>

<script src="src/chart.js"></script>
<script>
    let currentFilters = {
        survey: '',
        date_from: document.getElementById('date-from').value,
        date_to: document.getElementById('date-to').value
    };

    // Load detailed analytics via AJAX
    function loadDetailedAnalytics(filters = {}) {
        const loadingIndicator = document.getElementById('analytics-loading');
        const content = document.getElementById('analytics-content');
        
        loadingIndicator.style.display = 'block';
        content.innerHTML = '';

        const params = new URLSearchParams(filters);

        fetch(`../api/admin/survey_analytics_robust.php?${params}`)
            .then(response => response.json())
            .then(data => {
                loadingIndicator.style.display = 'none';
                
                if (data.success) {
                    renderDetailedAnalytics(data.data);
                    populateSurveyDropdown(data.data.surveys || []);
                } else {
                    // Try simple version as fallback
                    return fetch(`../api/admin/survey_analytics_simple.php?${params}`)
                        .then(response => response.json())
                        .then(simpleData => {
                            if (simpleData.success) {
                                renderDetailedAnalytics(simpleData.data);
                                populateSurveyDropdown(simpleData.data.surveys || []);
                            } else {
                                content.innerHTML = '<div class="no-data">Error loading analytics: ' + simpleData.message + '</div>';
                            }
                        });
                }
            })
            .catch(error => {
                loadingIndicator.style.display = 'none';
                content.innerHTML = '<div class="no-data">Error loading analytics: ' + error.message + '</div>';
            });
    }

    // Render detailed analytics
    function renderDetailedAnalytics(data) {
        const content = document.getElementById('analytics-content');
        
        // Store data globally for chart access
        window.currentAnalyticsData = data;
        
        if (!data.questions_analytics || data.questions_analytics.length === 0) {
            content.innerHTML = '<div class="no-data">No survey data found for the selected criteria.</div>';
            return;
        }

        let html = `
            <div class="analytics-grid">
                <div class="analytics-card">
                    <h3>📈 Response Overview</h3>
                    <div class="answer-stats">
                        <div class="stat-item">
                            <div class="stat-number">${data.total_responses || 0}</div>
                            <div class="stat-label">Total Responses</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">${data.total_questions || 0}</div>
                            <div class="stat-label">Questions</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">${data.completion_rate || 0}%</div>
                            <div class="stat-label">Completion Rate</div>
                        </div>
                    </div>
                </div>

                <div class="analytics-card">
                    <h3>📊 Question Types Distribution</h3>
                    <div class="chart-container">
                        <canvas id="questionTypesChart" width="400" height="200"></canvas>
                    </div>
                </div>
            </div>

            <div class="question-analytics">
                <h3>📋 Question-by-Question Analysis</h3>
        `;

        // Render each question's analytics
        data.questions_analytics.forEach((question, index) => {
            html += renderQuestionAnalytics(question, index);
        });

        html += '</div>';

        // Add insights if available
        if (data.insights && data.insights.length > 0) {
            html += '<div class="insights-grid">';
            data.insights.forEach(insight => {
                html += `
                    <div class="insight-card">
                        <h4>${escapeHtml(insight.title)}</h4>
                        <p>${escapeHtml(insight.description)}</p>
                    </div>
                `;
            });
            html += '</div>';
        }

        content.innerHTML = html;

        // Initialize charts after content is rendered
        if (data.question_types_distribution) {
            initializeQuestionTypesChart(data.question_types_distribution);
        }
    }

    // Render individual question analytics
    function renderQuestionAnalytics(question, index) {
        let html = `
            <div class="question-item" data-question-index="${index}">
                <div class="question-header">
                    <div>
                        <h4 class="question-title">${escapeHtml(question.question_text)}</h4>
                    </div>
                    <div class="question-type">${question.type.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())}</div>
                </div>
                <div class="question-content">
                    <div class="answer-stats">
                        <div class="stat-item">
                            <div class="stat-number">${question.total_answers || 0}</div>
                            <div class="stat-label">Total Answers</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">${question.answer_rate || 0}%</div>
                            <div class="stat-label">Answer Rate</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">${question.avg_value || 'N/A'}</div>
                            <div class="stat-label">Average Value</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">${question.skipped || 0}</div>
                            <div class="stat-label">Skipped</div>
                        </div>
                    </div>
        `;

        // Add answer distribution if available
        if (question.answer_distribution && question.answer_distribution.length > 0) {
            html += '<div class="answer-distribution">';
            html += '<h4>Answer Distribution</h4>';
            
            question.answer_distribution.forEach(dist => {
                const percentage = question.total_answers > 0 ? ((dist.count / question.total_answers) * 100).toFixed(1) : 0;
                html += `
                    <div class="distribution-item">
                        <div class="distribution-label">${escapeHtml(dist.answer_text || dist.answer_value || 'No Answer')}</div>
                        <div class="distribution-bar">
                            <div class="distribution-fill" style="width: ${percentage}%"></div>
                        </div>
                        <div class="distribution-count">${dist.count}</div>
                        <div class="distribution-percentage">${percentage}%</div>
                    </div>
                `;
            });
            
            html += '</div>';
        }

        // Add chart button and container for all question types
        const totalResponses = question.total_responses || 0;
        const totalAnswers = question.total_answers || 0;
        const skippedCount = question.skipped || 0;
        
        html += `
            <div class="chart-section">
                <div class="chart-header">
                    <button class="chart-toggle-btn" onclick="toggleChart(${index})" id="chartBtn${index}">
                        📊 Show Chart
                    </button>
                    <div class="chart-stats">
                        <span class="stat-badge">${totalAnswers} Answers</span>
                        <span class="stat-badge">${skippedCount} Skipped</span>
                        <span class="stat-badge">${question.answer_rate || 0}% Rate</span>
                    </div>
                </div>
                <div class="chart-container" id="chartContainer${index}" style="display: none;">
                    <h4>Answer Distribution Chart</h4>
                    <div style="position: relative; height: 300px; width: 100%;">
                        <canvas id="questionChart${index}"></canvas>
                    </div>
                </div>
            </div>
        `;

        html += '</div></div>';

        return html;
    }

    // Initialize question types chart
    function initializeQuestionTypesChart(data) {
        const ctx = document.getElementById('questionTypesChart').getContext('2d');
        
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: data.map(item => item.type.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())),
                datasets: [{
                    data: data.map(item => item.count),
                    backgroundColor: [
                        '#4F46E5',
                        '#7C3AED',
                        '#EC4899',
                        '#F59E0B',
                        '#10B981',
                        '#EF4444',
                        '#8B5CF6',
                        '#06B6D4'
                    ]
                }]
            },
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

    // Toggle chart visibility
    function toggleChart(index) {
        const container = document.getElementById(`chartContainer${index}`);
        const button = document.getElementById(`chartBtn${index}`);
        
        if (container.style.display === 'none') {
            container.style.display = 'block';
            button.textContent = '📊 Hide Chart';
            button.classList.add('chart-open');
            
            // Create chart if it doesn't exist
            if (!window.questionCharts) {
                window.questionCharts = {};
            }
            
            if (!window.questionCharts[index]) {
                // Ensure we have the analytics data
                if (!window.currentAnalyticsData) {
                    button.textContent = '📊 No Data';
                    button.disabled = true;
                    return;
                }
                createQuestionChart(index);
            }
        } else {
            container.style.display = 'none';
            button.textContent = '📊 Show Chart';
            button.classList.remove('chart-open');
        }
    }

    // Create chart for a specific question
    function createQuestionChart(index) {
        const canvas = document.getElementById(`questionChart${index}`);
        if (!canvas) return;
        
        const ctx = canvas.getContext('2d');
        
        // Get question data from the current analytics data
        const questionData = window.currentAnalyticsData?.questions_analytics?.[index];
        
        if (!questionData) {
            ctx.fillStyle = '#6B7280';
            ctx.font = '16px Arial';
            ctx.textAlign = 'center';
            ctx.fillText('No question data found', canvas.width / 2, canvas.height / 2);
            return;
        }
        
        if (!questionData.answer_distribution || questionData.answer_distribution.length === 0) {
            ctx.fillStyle = '#6B7280';
            ctx.font = '16px Arial';
            ctx.textAlign = 'center';
            ctx.fillText('No answer data available', canvas.width / 2, canvas.height / 2);
            return;
        }
        
        const distribution = questionData.answer_distribution;
        const labels = distribution.map(item => {
            const text = item.answer_text || item.answer_value || 'No Answer';
            return text.length > 20 ? text.substring(0, 20) + '...' : text;
        });
        const data = distribution.map(item => item.count);
        
        // Choose chart type based on question type
        let chartType = 'bar';
        if (questionData.type === 'rating' || questionData.type === 'number') {
            chartType = 'bar';
        } else if (questionData.type === 'single_choice' || questionData.type === 'multiple_choice' || questionData.type === 'multi_choice') {
            chartType = 'doughnut';
        } else {
            chartType = 'bar';
        }
        
        const chartConfig = {
            type: chartType,
            data: {
                labels: labels,
                datasets: [{
                    label: 'Responses',
                    data: data,
                    backgroundColor: [
                        '#4F46E5',
                        '#7C3AED',
                        '#EC4899',
                        '#F59E0B',
                        '#10B981',
                        '#EF4444',
                        '#8B5CF6',
                        '#06B6D4',
                        '#F97316',
                        '#84CC16'
                    ],
                    borderColor: '#ffffff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const total = data.reduce((a, b) => a + b, 0);
                                const percentage = ((context.parsed / total) * 100).toFixed(1);
                                return `${context.label}: ${context.parsed} (${percentage}%)`;
                            }
                        }
                    }
                },
                scales: chartType === 'bar' ? {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                } : {}
            }
        };
        
        window.questionCharts[index] = new Chart(ctx, chartConfig);
    }

    // Populate survey dropdown
    function populateSurveyDropdown(surveys) {
        const surveySelect = document.getElementById('survey-select');
        surveySelect.innerHTML = '<option value="">All Surveys</option>';
        
        surveys.forEach(survey => {
            const option = document.createElement('option');
            option.value = survey.survey_id;
            option.textContent = survey.title;
            surveySelect.appendChild(option);
        });
    }

    // Apply filters
    function applyFilters() {
        currentFilters = {
            survey: document.getElementById('survey-select').value,
            date_from: document.getElementById('date-from').value,
            date_to: document.getElementById('date-to').value
        };
        loadDetailedAnalytics(currentFilters);
    }

    // Reset filters
    function resetFilters() {
        document.getElementById('survey-select').value = '';
        document.getElementById('date-from').value = '<?php echo date('Y-m-01'); ?>';
        document.getElementById('date-to').value = '<?php echo date('Y-m-d'); ?>';
        currentFilters = {
            survey: '',
            date_from: document.getElementById('date-from').value,
            date_to: document.getElementById('date-to').value
        };
        loadDetailedAnalytics(currentFilters);
    }

    // Manual refresh
    function manualRefresh() {
        loadDetailedAnalytics(currentFilters);
    }

    // Utility function to escape HTML
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Event listeners
    document.getElementById('apply-filters-btn').addEventListener('click', applyFilters);
    document.getElementById('reset-filters-btn').addEventListener('click', resetFilters);
    document.getElementById('refresh-analytics-btn').addEventListener('click', manualRefresh);

    // Load data on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadDetailedAnalytics(currentFilters);
    });
</script>

<?php
// Include admin footer
include 'admin_footer.php';
?>
