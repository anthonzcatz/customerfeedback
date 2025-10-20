<?php if (!defined('DB_ACCESS')) {
    define('DB_ACCESS', true);
} ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'structure/head.php'; ?>
    
    <style>
        /* Enhanced Survey List Styles */
        .control-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0.5rem;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }
        
        /* Focus states for inputs */
        #surveySearch:focus,
        #surveySort:focus,
        #surveyPageSize:focus {
            border-color: #3b82f6 !important;
            outline: none !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
            transform: translateY(-1px);
        }
        
        /* Enhanced message styling */
        #surveyAlert {
            border-radius: 12px !important;
            border: none !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1) !important;
            font-weight: 500 !important;
        }
        
        /* Loading state */
        .loading-state {
            text-align: center;
            padding: 3rem 2rem;
            color: #6b7280;
        }
        
        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #e2e8f0;
            border-top: 4px solid #3b82f6;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #6b7280;
        }
        
        .empty-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        /* Enhanced Survey Card Styles */
        .survey-card {
            animation: fadeInUp 0.6s ease-out;
        }
        
        @keyframes fadeInUp {
            0% {
                transform: translateY(20px);
                opacity: 0;
            }
            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        /* Mobile header spacing fix */
        @media (max-width: 768px) {
            /* Fix header spacing - add more space between header and "Available Surveys" */
            .animate_top.bb.ze.rj.ki.xn.vq {
                padding-top: 2rem !important;
                padding-bottom: 1rem !important;
            }
            
            .animate_top.bb.ze.rj.ki.xn.vq h2 {
                font-size: 1.5rem !important;
                margin-bottom: 0.5rem !important;
                line-height: 1.3 !important;
            }
            
            .animate_top.bb.ze.rj.ki.xn.vq p {
                font-size: 0.875rem !important;
                margin-bottom: 0.5rem !important;
                width: 90% !important;
                line-height: 1.4 !important;
            }
        }
        
        /* Mobile collapsible search filter */
        .mobile-filter-toggle {
            display: none;
        }
        
        @media (max-width: 768px) {
            .mobile-filter-toggle {
                display: block !important;
                width: 100% !important;
                padding: 0.75rem 1rem !important;
                background: linear-gradient(135deg, #3b82f6, #8b5cf6) !important;
                color: white !important;
                border: none !important;
                border-radius: 12px !important;
                font-size: 0.9rem !important;
                font-weight: 600 !important;
                margin-bottom: 1rem !important;
                cursor: pointer !important;
                transition: all 0.3s ease !important;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1) !important;
            }
            
            .mobile-filter-toggle:hover {
                transform: translateY(-1px) !important;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15) !important;
            }
            
            .mobile-filter-toggle .toggle-icon {
                margin-left: 0.5rem !important;
                transition: transform 0.3s ease !important;
            }
            
            .mobile-filter-toggle.expanded .toggle-icon {
                transform: rotate(180deg) !important;
            }
            
            /* Hide filter content by default on mobile */
            .mobile-filter-content {
                display: none !important;
            }
            
            .mobile-filter-content.show {
                display: block !important;
                animation: slideDown 0.3s ease-out !important;
            }
            
            /* More specific selectors to ensure it works */
            #surveyControls.mobile-filter-content {
                display: none !important;
            }
            
            #surveyControls.mobile-filter-content.show {
                display: block !important;
                animation: slideDown 0.3s ease-out !important;
            }
            
            /* Force show when JavaScript adds the show class */
            .mobile-filter-content.show,
            #surveyControls.mobile-filter-content.show {
                display: block !important;
                visibility: visible !important;
                opacity: 1 !important;
            }
            
            /* Additional fallback for inline styles */
            #surveyControls[style*="display: block"] {
                display: block !important;
                visibility: visible !important;
                opacity: 1 !important;
            }
            
            /* Ultra-specific override for when show class is added */
            .mobile-filter-content.show,
            #surveyControls.mobile-filter-content.show,
            #surveyControls.show {
                display: block !important;
                visibility: visible !important;
                opacity: 1 !important;
                height: auto !important;
                overflow: visible !important;
                max-height: none !important;
            }
            
            /* Force show when data attribute is set */
            .mobile-filter-content[data-show="true"],
            #surveyControls[data-show="true"] {
                display: block !important;
                visibility: visible !important;
                opacity: 1 !important;
                height: auto !important;
                overflow: visible !important;
            }
        }
        
        /* Ensure the filter content is visible on desktop */
        @media (min-width: 769px) {
            .mobile-filter-content,
            #surveyControls.mobile-filter-content {
                display: block !important;
            }
            
            .mobile-filter-toggle {
                display: none !important;
            }
        }
            
            @keyframes slideDown {
                0% {
                    opacity: 0;
                    transform: translateY(-10px);
                }
                100% {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        }
        
        /* Extra small mobile screens */
        @media (max-width: 480px) {
            .animate_top.bb.ze.rj.ki.xn.vq {
                padding-top: 1.5rem !important;
                padding-bottom: 0.75rem !important;
            }
            
            .animate_top.bb.ze.rj.ki.xn.vq h2 {
                font-size: 1.25rem !important;
                margin-bottom: 0.25rem !important;
            }
            
            .animate_top.bb.ze.rj.ki.xn.vq p {
                font-size: 0.8rem !important;
                margin-bottom: 0.25rem !important;
                width: 95% !important;
            }
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .controls-row {
                grid-template-columns: 1fr !important;
                gap: 1rem !important;
            }
            
            #surveyList {
                max-width: 100% !important;
                padding: 0 0.5rem !important;
            }
            
            #surveyControls {
                padding: 1rem 0.75rem !important;
                margin-bottom: 1.5rem !important;
            }
            
            .controls-header h3 {
                font-size: 0.9rem !important;
            }
            
            .controls-header div {
                width: 28px !important;
                height: 28px !important;
                font-size: 0.875rem !important;
            }
            
            /* Mobile survey cards */
            .survey-card {
                margin-bottom: 1rem !important;
                border-radius: 12px !important;
            }
            
            .survey-card > div {
                padding: 1rem !important;
            }
            
            .survey-card h3 {
                font-size: 0.9rem !important;
                line-height: 1.2 !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
            }
            
            /* Metadata text - ensure single line */
            .survey-card span {
                font-size: 0.75rem !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
            }
            
            .survey-card .take-survey-btn {
                width: 100% !important;
                justify-content: center !important;
                margin-top: 1rem !important;
            }
            
            /* Mobile pagination */
            #surveyPagination > div {
                flex-direction: column !important;
                gap: 1rem !important;
                padding: 1rem 0.75rem !important;
            }
            
            #surveyPagination button {
                width: 100% !important;
            }
        }
        
        /* Extra small screens (phones in portrait) */
        @media (max-width: 480px) {
            #surveyList {
                padding: 0 0.25rem !important;
            }
            
            #surveyControls {
                padding: 0.75rem 0.5rem !important;
                margin-bottom: 1rem !important;
            }
            
            .survey-card > div {
                padding: 0.75rem !important;
            }
            
            #surveyPagination > div {
                padding: 0.75rem 0.5rem !important;
            }
            
            .controls-header div {
                width: 28px !important;
                height: 28px !important;
                font-size: 0.875rem !important;
            }
            
            .controls-header h3 {
                font-size: 0.875rem !important;
            }
            
            .survey-card h3 {
                font-size: 0.8rem !important;
                line-height: 1.1 !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
            }
            
            /* Metadata text - even smaller on small mobile */
            .survey-card span {
                font-size: 0.7rem !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
            }
        }
        
        @media (min-width: 769px) and (max-width: 1024px) {
            .controls-row {
                grid-template-columns: 1.5fr 1fr 1fr !important;
            }
            
            #surveyList {
                max-width: 95% !important;
            }
        }
        
        /* Dark mode support */
        .dark-mode #surveyControls {
            background: linear-gradient(135deg, #1f2937 0%, #111827 100%) !important;
            border-color: #374151 !important;
        }
        
        .dark-mode .controls-header h3 {
            color: #f9fafb !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3) !important;
        }
        
        .dark-mode .control-label {
            color: #e5e7eb !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3) !important;
        }
        
        .dark-mode #surveySearch,
        .dark-mode #surveySort,
        .dark-mode #surveyPageSize {
            background: #374151 !important;
            border-color: #4b5563 !important;
            color: #f9fafb !important;
            font-weight: 500 !important;
        }
        
        .dark-mode #surveySearch::placeholder {
            color: #d1d5db !important;
        }
        
        /* Animation for controls */
        #surveyControls {
            animation: slideInDown 0.6s ease-out;
        }
        
        @keyframes slideInDown {
            0% {
                transform: translateY(-20px);
                opacity: 0;
            }
            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        /* Force button text to be light white */
        .take-survey-btn,
        .take-survey-btn *,
        .take-survey-btn span,
        .take-survey-btn span * {
            color: #f8fafc !important;
        }
        
        /* Dark mode button text */
        .dark-mode .take-survey-btn,
        .dark-mode .take-survey-btn *,
        .dark-mode .take-survey-btn span,
        .dark-mode .take-survey-btn span * {
            color: #f8fafc !important;
        }
    </style>
</head>

<body x-data="{ page: 'surveys', 'darkMode': true, 'stickyMenu': false, 'navigationOpen': false }"
    x-init="
         darkMode = JSON.parse(localStorage.getItem('darkMode'));
         $watch('darkMode', value => localStorage.setItem('darkMode', JSON.stringify(value)))"
    :class="{'b eh': darkMode === true}">
    <?php include 'structure/header.php'; ?>

    <main>
        <section class="i pg fh rm ji gp uq">
            <div class="animate_top bb ze rj ki xn vq">
                <h2 class="fk vj pr kk wm on/5 gq/2 bb _b">Available Surveys</h2>
                <p class="bb on/5 wo/5 hq" style="width: 50%; margin-left: auto; margin-right: auto;">Choose a survey to participate in.</p>
            </div>

            <div class="i va bb ye ki xn wq jb mo">
            <div id="surveyList" class="animate_top w-full" style="max-width: 900px; margin-left: auto; margin-right: auto;">
                <!-- Mobile Filter Toggle Button -->
                <button id="mobileFilterToggle" class="mobile-filter-toggle">
                    🔍 Search & Filter Surveys
                    <span class="toggle-icon">▼</span>
                </button>
                
                <!-- Enhanced Controls Section -->
                <div id="surveyControls" class="survey-controls mobile-filter-content" style="
                    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
                    border-radius: 16px;
                    padding: 1.5rem;
                    margin-bottom: 2rem;
                    border: 2px solid #e2e8f0;
                    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
                ">
                    <div class="controls-header" style="
                        display: flex;
                        align-items: center;
                        gap: 0.75rem;
                        margin-bottom: 1rem;
                    ">
                        <div style="
                            width: 40px;
                            height: 40px;
                            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
                            border-radius: 12px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            color: white;
                            font-size: 1.25rem;
                        ">🔍</div>
                        <h3 style="
                            margin: 0;
                            font-size: 1.125rem;
                            font-weight: 700;
                            color: #111827;
                            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
                        ">Search & Filter Surveys</h3>
                    </div>
                    
                    <div class="controls-row" style="
                        display: grid;
                        grid-template-columns: 2fr 1fr 1fr;
                        gap: 1rem;
                        align-items: end;
                    ">
                        <div class="search-container">
                            <label for="surveySearch" class="control-label">Search surveys</label>
                            <div style="position: relative;">
                                <input id="surveySearch" type="search" placeholder="Type to search surveys..." aria-label="Search surveys"
                                       style="
                                           width: 100%;
                                           padding: 0.75rem 1rem 0.75rem 2.5rem;
                                           border: 2px solid #e2e8f0;
                                           border-radius: 12px;
                                           font-size: 1rem;
                                           font-weight: 500;
                                           color: #111827;
                                           background: white;
                                           transition: all 0.3s ease;
                                       " />
                                <span style="
                                    position: absolute;
                                    left: 0.75rem;
                                    top: 50%;
                                    transform: translateY(-50%);
                                    color: #9ca3af;
                                    font-size: 1.125rem;
                                ">🔍</span>
                            </div>
                        </div>

                        <div class="sort-container">
                            <label for="surveySort" class="control-label">Sort by</label>
                            <select id="surveySort" aria-label="Sort surveys"
                                    style="
                                        width: 100%;
                                        padding: 0.75rem 1rem;
                                        border: 2px solid #e2e8f0;
                                        border-radius: 12px;
                                        background: white;
                                        font-size: 1rem;
                                        font-weight: 500;
                                        color: #111827;
                                        cursor: pointer;
                                        transition: all 0.3s ease;
                                    ">
                                <option value="updated_desc">📅 Most recent</option>
                                <option value="title_asc">🔤 Title A–Z</option>
                                <option value="title_desc">🔤 Title Z–A</option>
                            </select>
                        </div>

                        <div class="page-size-container">
                            <label for="surveyPageSize" class="control-label">Per page</label>
                            <select id="surveyPageSize" aria-label="Page size"
                                    style="
                                        width: 100%;
                                        padding: 0.75rem 1rem;
                                        border: 2px solid #e2e8f0;
                                        border-radius: 12px;
                                        background: white;
                                        font-size: 1rem;
                                        font-weight: 500;
                                        color: #111827;
                                        cursor: pointer;
                                        transition: all 0.3s ease;
                                    ">
                                <option value="5">5 surveys</option>
                                <option value="10" selected>10 surveys</option>
                                <option value="20">20 surveys</option>
                            </select>
                        </div>
                    </div>
                </div>

                    <!-- Message area -->
                    <div id="surveyMessage" class="fb" style="display:none;" role="status" aria-live="polite">
                        <div id="surveyAlert" class="ph sg zk xm ch pm hm dm dn em xi mi" style="padding:1rem; border-radius:0.5rem; margin-bottom:1rem;">
                            <p id="surveyText" style="margin:0;"></p>
                        </div>
                    </div>

                    <!-- List container -->
                    <div id="surveyContainer" class="fb" role="list">
                        <p>Loading surveys...</p>
                    </div>

                    <!-- Pagination container -->
                    <div id="surveyPagination" class="fb" style="margin-top:1rem;"></div>
                </div>
            </div>
        </section>
    </main>

    <?php include 'structure/footer.php'; ?>

    <script defer src="bundle.js"></script>
    <script defer src="src/survey_list.js"></script>
    
    <!-- Fallback mobile filter script -->
    <script>
    // Simple fallback for mobile filter toggle
    document.addEventListener('DOMContentLoaded', function() {
        const toggle = document.getElementById('mobileFilterToggle');
        const controls = document.getElementById('surveyControls');
        
        if (toggle && controls) {
            // Initialize state
            if (window.innerWidth <= 768) {
                controls.style.display = 'none';
            } else {
                controls.style.display = 'block';
            }
            
            // Add click handler
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                if (controls.style.display === 'none' || controls.getAttribute('data-show') !== 'true') {
                    // Show the controls
                    controls.style.display = 'block';
                    controls.style.visibility = 'visible';
                    controls.style.opacity = '1';
                    controls.style.height = 'auto';
                    controls.style.overflow = 'visible';
                    controls.classList.add('show');
                    controls.setAttribute('data-show', 'true');
                    toggle.innerHTML = '🔍 Hide Search & Filter <span class="toggle-icon">▲</span>';
                } else {
                    // Hide the controls
                    controls.style.display = 'none';
                    controls.style.visibility = 'hidden';
                    controls.style.opacity = '0';
                    controls.style.height = '0';
                    controls.style.overflow = 'hidden';
                    controls.classList.remove('show');
                    controls.setAttribute('data-show', 'false');
                    toggle.innerHTML = '🔍 Search & Filter Surveys <span class="toggle-icon">▼</span>';
                }
            });
        }
    });
    </script>
</body>

</html>

