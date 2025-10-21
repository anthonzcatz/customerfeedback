<?php
/**
 * Survey Responses Viewer
 * Admin interface to view survey responses with questions and answers
 */

require_once '../src/db_config.php';
require_once '../src/auth_helper.php';

// Set page title
$page_title = 'Survey Responses';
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

    .response-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        margin-bottom: 20px;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .response-header {
        background: #f8f9fa;
        padding: 20px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .response-info h3 {
        margin: 0 0 5px 0;
        color: #2d3748;
        font-size: 18px;
    }

    .response-meta {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        font-size: 14px;
        color: #718096;
    }

    .response-actions {
        display: flex;
        gap: 10px;
    }

    .btn {
        padding: 8px 16px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.2s;
    }

    .btn-primary {
        background-color: #4F46E5;
        color: white;
    }

    .btn-primary:hover {
        background-color: #4338CA;
    }

    .btn-secondary {
        background-color: #6B7280;
        color: white;
    }

    .btn-secondary:hover {
        background-color: #4B5563;
    }

    .response-content {
        padding: 20px;
    }

    /* Place badge nicely when beside the name */
    .response-info h3 .time-badge {
        margin-left: 8px;
        vertical-align: middle;
    }

    .question-item {
        margin-bottom: 25px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 6px;
        border-left: 4px solid #4F46E5;
    }

    .question-text {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 10px;
        font-size: 16px;
    }

    .question-type {
        display: inline-block;
        background: #E0E7FF;
        color: #3730A3;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 500;
        margin-bottom: 10px;
    }

    .answer-content {
        background: white;
        padding: 12px;
        border-radius: 4px;
        border: 1px solid #e2e8f0;
        color: #4a5568;
        font-size: 14px;
        line-height: 1.5;
    }

    .answer-content.no-answer {
        color: #a0aec0;
        font-style: italic;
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

    .pagination {
        display: flex;
        gap: 10px;
        justify-content: center;
        margin-top: 20px;
    }

    .pagination button,
    .pagination span {
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 5px;
        text-decoration: none;
        color: #333;
        background: white;
        cursor: pointer;
    }

    .pagination button:hover {
        background-color: #4F46E5;
        color: white;
    }

    .pagination .active {
        background-color: #4F46E5;
        color: white;
    }

    /* Relative time badge */
    .time-badge {
        display: inline-block;
        background: #EEF2FF; /* Indigo-50 */
        color: #3730A3;      /* Indigo-800 */
        border: 1px solid #E0E7FF;
        border-radius: 9999px;
        padding: 4px 8px;
        font-size: 12px;
        line-height: 1;
        white-space: nowrap;
    }

    /* Mobile Responsive Styles */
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

        .response-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .response-meta {
            flex-direction: column;
            gap: 5px;
        }

        .response-actions {
            width: 100%;
            justify-content: flex-start;
        }

        .question-item {
            padding: 12px;
        }

        .question-text {
            font-size: 15px;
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

        .response-header {
            padding: 15px;
        }

        .response-content {
            padding: 15px;
        }

        .question-item {
            padding: 10px;
            margin-bottom: 20px;
        }

        .question-text {
            font-size: 14px;
        }

        .answer-content {
            padding: 10px;
            font-size: 13px;
        }

        /* Make the time badge smaller on mobile */
        .time-badge {
            padding: 2px 6px;
            font-size: 11px;
        }

        .response-info h3 .time-badge {
            margin-left: 6px;
        }
    }
</style>

<div class="container">
    <h1>📋 Survey Responses</h1>
    

    <form class="filters" id="responses-filters">
        <select name="survey" id="survey-filter">
            <option value="">All Surveys</option>
        </select>

        <input type="text" name="search" placeholder="Search respondent..." id="search-input">

        <button type="button" id="filter-btn">Filter</button>
        <button type="button" id="reset-btn" style="padding: 10px 20px; background-color: #6B7280; color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer;">Reset</button>
    </form>

    <div id="responses-container">
        <div class="loading" id="loading-indicator" style="display: none;">
            <p>Loading survey responses...</p>
        </div>
        
        <div id="responses-content">
            <!-- Content will be loaded here via AJAX -->
        </div>
    </div>
</div>

<script>
    let currentPage = 1;
    let currentFilters = {
        survey: '',
        search: ''
    };

    // Load survey responses via AJAX
    function loadResponses(page = 1, filters = {}) {
        const loadingIndicator = document.getElementById('loading-indicator');
        const content = document.getElementById('responses-content');
        
        loadingIndicator.style.display = 'block';
        content.innerHTML = '';

        const params = new URLSearchParams({
            page: page,
            limit: 10,
            ...filters
        });

        console.log('Loading responses with filters:', filters);
        console.log('API URL:', `../api/admin/survey_responses.php?${params}`);

        fetch(`../api/admin/survey_responses.php?${params}`)
            .then(response => response.json())
            .then(data => {
                loadingIndicator.style.display = 'none';
                
                if (data.success) {
                    renderResponses(data.data.responses, data.data.pagination);
                    populateSurveyDropdown(data.data.surveys || []);
                } else {
                    content.innerHTML = '<div class="no-data">Error loading responses: ' + data.message + '</div>';
                }
            })
            .catch(error => {
                loadingIndicator.style.display = 'none';
                content.innerHTML = '<div class="no-data">Error loading responses: ' + error.message + '</div>';
            });
    }

    // Render survey responses
    function renderResponses(responses, pagination) {
        const content = document.getElementById('responses-content');
        
        if (responses.length === 0) {
            content.innerHTML = '<div class="no-data">No survey responses found.</div>';
            return;
        }

        let html = '';
        
        responses.forEach(response => {
            const date = new Date(response.submitted_at).toLocaleDateString('en-US', { 
                year: 'numeric', 
                month: 'short', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
            const relative = formatRelativeTime(response.submitted_at);
            
            html += `
                <div class="response-card">
                    <div class="response-header">
                        <div class="response-info">
                            <h3>${escapeHtml(response.respondent_name || 'Anonymous')} <span class="time-badge" title="Submitted ${date}">${relative}</span></h3>
                            <div class="response-meta">
                                <span>📊 ${escapeHtml(response.survey_title)}</span>
                                <span>📅 ${date}</span>
                                <span>💬 ${response.answers_count} answers</span>
                            </div>
                        </div>
                        <div class="response-actions">
                            <button class="btn btn-primary" onclick="viewResponseDetails(${response.response_id})">
                                👁️ View Details
                            </button>
                        </div>
                    </div>
                </div>
            `;
        });

        // Add pagination if needed
        if (pagination.total_pages > 1) {
            html += '<div class="pagination">';
            
            if (pagination.has_previous) {
                html += `<button onclick="changePage(${pagination.current_page - 1})">Previous</button>`;
            }
            
            for (let i = 1; i <= pagination.total_pages; i++) {
                if (i === pagination.current_page) {
                    html += `<span class="active">${i}</span>`;
                } else {
                    html += `<button onclick="changePage(${i})">${i}</button>`;
                }
            }
            
            if (pagination.has_next) {
                html += `<button onclick="changePage(${pagination.current_page + 1})">Next</button>`;
            }
            
            html += '</div>';
        }

        content.innerHTML = html;
    }

    // View response details
    function viewResponseDetails(responseId) {
        const loadingIndicator = document.getElementById('loading-indicator');
        const content = document.getElementById('responses-content');
        
        loadingIndicator.style.display = 'block';
        content.innerHTML = '';

        fetch(`../api/admin/survey_responses.php?response_id=${responseId}`)
            .then(response => response.json())
            .then(data => {
                loadingIndicator.style.display = 'none';
                
                if (data.success) {
                    renderResponseDetails(data.data.response, data.data.questions_answers);
                } else {
                    content.innerHTML = '<div class="no-data">Error loading response details: ' + data.message + '</div>';
                }
            })
            .catch(error => {
                loadingIndicator.style.display = 'none';
                content.innerHTML = '<div class="no-data">Error loading response details: ' + error.message + '</div>';
            });
    }

    // Render detailed response view
    function renderResponseDetails(response, questionsAnswers) {
        const content = document.getElementById('responses-content');
        
        const date = new Date(response.submitted_at).toLocaleDateString('en-US', { 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
        const relative = formatRelativeTime(response.submitted_at);
        
        let html = `
            <div class="response-card">
                <div class="response-header">
                    <div class="response-info">
                        <h3>${escapeHtml(response.respondent_name || 'Anonymous')} <span class="time-badge" title="Submitted ${date}">${relative}</span></h3>
                        <div class="response-meta">
                            <span>📊 ${escapeHtml(response.survey_title)}</span>
                            <span>📅 ${date}</span>
                            <span>📧 ${escapeHtml(response.respondent_email || 'No email provided')}</span>
                        </div>
                    </div>
                    <div class="response-actions">
                        <button class="btn btn-secondary" onclick="goBack()">
                            ← Back to List
                        </button>
                    </div>
                </div>
                <div class="response-content">
        `;
        
        questionsAnswers.forEach(qa => {
            const questionType = qa.question_type.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
            let answerContent = '';
            
            if (qa.answer_value !== null || qa.answer_text !== null) {
                if (qa.question_type === 'multiple_choice' || qa.question_type === 'single_choice') {
                    // Parse options for choice questions
                    try {
                        const options = JSON.parse(qa.options_json || '[]');
                        const selectedOption = options.find(opt => opt.value === qa.answer_value);
                        answerContent = selectedOption ? selectedOption.text : qa.answer_text || 'No answer';
                    } catch (e) {
                        answerContent = qa.answer_text || qa.answer_value || 'No answer';
                    }
                } else {
                    answerContent = qa.answer_text || qa.answer_value || 'No answer';
                }
            } else {
                answerContent = 'No answer provided';
            }
            
            html += `
                <div class="question-item">
                    <div class="question-type">${questionType}</div>
                    <div class="question-text">${escapeHtml(qa.question_text)}</div>
                    <div class="answer-content ${qa.answer_value === null && qa.answer_text === null ? 'no-answer' : ''}">
                        ${escapeHtml(answerContent)}
                    </div>
                </div>
            `;
        });
        
        html += '</div></div>';
        
        content.innerHTML = html;
    }

    // Go back to responses list
    function goBack() {
        loadResponses(currentPage, currentFilters);
    }

    // Change page
    function changePage(page) {
        currentPage = page;
        loadResponses(page, currentFilters);
    }

    // Apply filters
    function applyFilters() {
        currentFilters = {
            survey: document.getElementById('survey-filter').value,
            search: document.getElementById('search-input').value
        };
        currentPage = 1;
        loadResponses(1, currentFilters);
    }

    // Reset filters
    function resetFilters() {
        document.getElementById('survey-filter').value = '';
        document.getElementById('search-input').value = '';
        currentFilters = { survey: '', search: '' };
        currentPage = 1;
        loadResponses(1, currentFilters);
    }

    // Populate survey dropdown
    function populateSurveyDropdown(surveys) {
        const surveySelect = document.getElementById('survey-filter');
        surveySelect.innerHTML = '<option value="">All Surveys</option>';
        
        surveys.forEach(survey => {
            const option = document.createElement('option');
            option.value = survey.survey_id;
            option.textContent = survey.title;
            surveySelect.appendChild(option);
        });
    }

    // Utility function to escape HTML
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Utility: format relative time like "2 minutes ago", "4 hours ago", "2 days ago", "1 month ago", "1 year ago"
    function formatRelativeTime(dateInput) {
        const now = new Date();
        const then = new Date(dateInput);
        const seconds = Math.max(0, Math.floor((now - then) / 1000));

        const minute = 60;
        const hour = 60 * minute;
        const day = 24 * hour;
        const month = 30 * day; // approximate
        const year = 365 * day; // approximate

        if (seconds < minute) return 'just now';
        if (seconds < hour) {
            const m = Math.floor(seconds / minute);
            return `${m} ${m === 1 ? 'minute' : 'minutes'} ago`;
        }
        if (seconds < day) {
            const h = Math.floor(seconds / hour);
            return `${h} ${h === 1 ? 'hour' : 'hours'} ago`;
        }
        if (seconds < month) {
            const d = Math.floor(seconds / day);
            return `${d} ${d === 1 ? 'day' : 'days'} ago`;
        }
        if (seconds < year) {
            const mo = Math.floor(seconds / month);
            return `${mo} ${mo === 1 ? 'month' : 'months'} ago`;
        }
        const y = Math.floor(seconds / year);
        return `${y} ${y === 1 ? 'year' : 'years'} ago`;
    }

    // Event listeners
    document.getElementById('filter-btn').addEventListener('click', applyFilters);
    document.getElementById('reset-btn').addEventListener('click', resetFilters);
    document.getElementById('search-input').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            applyFilters();
        }
    });

    // Load data on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadResponses(1, currentFilters);
    });
</script>

<?php
// Include admin footer
include 'admin_footer.php';
?>
