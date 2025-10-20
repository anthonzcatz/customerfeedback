<?php if (!defined('DB_ACCESS')) {
    define('DB_ACCESS', true);
} ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'structure/head.php'; ?>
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
                <div style="text-align: center; margin-bottom: 1rem;">
                    <a href="survey_list.php?page=1&limit=10&sort=updated_desc" id="backButton" style="
                        display: inline-flex; 
                        align-items: center; 
                        color: #3b82f6; 
                        text-decoration: none; 
                        font-size: 0.875rem; 
                        font-weight: 500;
                        margin-bottom: 1rem;
                        padding: 0.5rem 1rem;
                        border-radius: 8px;
                        background: rgba(59, 130, 246, 0.1);
                        border: 1px solid rgba(59, 130, 246, 0.2);
                        transition: all 0.3s ease;
                        min-height: 44px;
                        min-width: 120px;
                        justify-content: center;
                        touch-action: manipulation;
                    ">
                        ← Back to Survey List
                    </a>
                </div>
                <h2 class="fk vj pr kk wm on/5 gq/2 bb _b">Customer Surveys </h2>
                <p class="bb on/5 wo/5 hq" style="width: 100%; max-width: 600px; margin-left: auto; margin-right: auto; padding-left: 2rem; padding-right: 2rem; box-sizing: border-box;">Share your experience to help us improve.</p>
            </div>

            <div class="i va bb ye ki xn wq jb mo">
                <div id="surveyRoot" class="animate_top w-full nn/5 vo/3 vk sg hh sm yh tq" style="max-width: 760px; margin-left: auto; margin-right: auto; padding-left: 2rem; padding-right: 2rem; box-sizing: border-box; width: 100%;"
                    data-survey-id="<?php echo isset($_GET['survey_id']) ? intval($_GET['survey_id']) : ''; ?>">
                    <div id="surveyMessage" class="fb" style="display:none;">
                        <div id="surveyAlert" class="ph sg zk xm ch pm hm dm dn em xi mi" style="padding:1rem; border-radius:0.5rem; margin-bottom:1rem; word-wrap: break-word; overflow-wrap: break-word;">
                            <p id="surveyText" style="margin:0;"></p>
                        </div>
                    </div>

                    <div id="surveyContainer" class="fb" style="overflow-x: hidden;">
                        <p>Loading survey...</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include 'structure/footer.php'; ?>

    <!-- Hidden placeholders to satisfy Isotope init on pages without projects section -->
    <div class="projects-tab" style="display:none"></div>
    <div class="projects-wrapper" style="display:none"><div class="project-sizer"></div></div>

    <style>
        /* Tablet optimizations */
        @media (min-width: 768px) and (max-width: 1024px) {
            #surveyRoot {
                max-width: 95% !important;
                padding-left: 3rem !important;
                padding-right: 3rem !important;
                margin-left: 1rem !important;
                margin-right: 1rem !important;
            }
            
            .survey-form h3 {
                font-size: 2rem !important;
                margin-bottom: 1.5rem !important;
            }
            
            .survey-form p {
                font-size: 1.125rem !important;
                max-width: 800px !important;
            }
            
            .survey-form .survey-form-description {
                font-size: 1rem !important;
                line-height: 1.6 !important;
                max-width: 900px !important;
            }
            
            /* Header optimizations for tablet */
            .animate_top.bb.ze.rj.ki.xn.vq h2 {
                font-size: 2.5rem !important;
                margin-bottom: 1rem !important;
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }
            
            .animate_top.bb.ze.rj.ki.xn.vq p {
                font-size: 1.125rem !important;
                max-width: 700px !important;
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }
            
            /* Ensure header container has proper padding */
            .animate_top.bb.ze.rj.ki.xn.vq {
                padding-left: 2rem !important;
                padding-right: 2rem !important;
            }
            
            .survey-multi-choice {
                display: grid !important;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) !important;
                gap: 1rem !important;
            }
            
            .survey-multi-choice label,
            .survey-single-choice label {
                font-size: 1rem !important;
                margin-bottom: 0.75rem !important;
            }
            
            .survey-question {
                font-size: 1.125rem !important;
                margin-bottom: 1rem !important;
            }
            
            input[type="text"], 
            input[type="date"], 
            input[type="email"], 
            textarea {
                font-size: 1rem !important;
                padding: 0.75rem !important;
            }
            
            .survey-rating-container,
            .survey-nps-container {
                gap: 1rem !important;
            }
            
            /* Better button styling for tablet */
            .survey-form button[type="submit"] {
                font-size: 1.125rem !important;
                padding: 1rem 2rem !important;
                margin-top: 2rem !important;
            }
            
            /* Improve spacing for better tablet experience */
            .survey-form > div {
                margin-bottom: 2rem !important;
            }
            
            /* Make form elements more touch-friendly on tablet */
            input[type="checkbox"],
            input[type="radio"] {
                transform: scale(1.2) !important;
                margin-right: 0.75rem !important;
            }
        }

        /* Mobile optimizations */
        @media (max-width: 767px) {
            #surveyRoot {
                max-width: 100% !important;
                padding-left: 0.5rem !important;
                padding-right: 0.5rem !important;
            }
            
            /* FORCE 2-COLUMN LAYOUT FOR RADIO BUTTONS - HIGHEST SPECIFICITY */
            .tc.wf.fg.survey-single-choice,
            div.tc.wf.fg.survey-single-choice,
            .survey-form div.tc.wf.fg.survey-single-choice,
            .survey-wizard div.tc.wf.fg.survey-single-choice {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 0.5rem !important;
                flex-direction: unset !important;
                flex-wrap: unset !important;
                grid-auto-flow: row !important;
            }
            
            .survey-form-container {
                padding: 1rem !important;
            }
            
            /* Make checkbox containers wrap properly on mobile - OVERRIDE FOR SINGLE CHOICE */
            .survey-multi-choice {
                flex-direction: column !important;
                gap: 0.75rem !important;
            }
            
            /* Force single choice to use grid instead of flex */
            .survey-single-choice {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 0.5rem !important;
                flex-direction: unset !important;
            }
            
            .survey-multi-choice label,
            .survey-single-choice label {
                margin-right: 0 !important;
                margin-bottom: 0.5rem !important;
                min-width: auto !important;
                white-space: normal !important;
                font-size: 0.875rem !important;
                display: flex !important;
                align-items: center !important; /* Changed from flex-start to center */
                padding: 0.5rem !important; /* Add padding for better touch targets */
                min-height: 44px !important; /* Ensure minimum touch target size */
                cursor: pointer !important;
                position: relative !important;
            }
            
            /* Ensure radio buttons are visible and properly sized on mobile */
            .survey-single-choice input[type="radio"] {
                width: 18px !important;
                height: 18px !important;
                margin-right: 0.5rem !important;
                flex-shrink: 0 !important;
                cursor: pointer !important;
                accent-color: #3b82f6 !important;
            }
            
            /* Ensure inputs don't overflow */
            input[type="text"], 
            input[type="date"], 
            input[type="email"], 
            textarea {
                width: 100% !important;
                max-width: 100% !important;
                box-sizing: border-box !important;
            }
            
            /* Make rating scales horizontal on mobile - ULTRA AGGRESSIVE */
            .survey-rating-container,
            .tc.wf.fg.survey-rating-container,
            div.tc.wf.fg.survey-rating-container,
            .survey-form .tc.wf.fg.survey-rating-container,
            .survey-wizard .tc.wf.fg.survey-rating-container {
                display: flex !important;
                flex-direction: row !important;
                flex-wrap: nowrap !important;
                gap: 0.5rem !important;
                overflow-x: auto !important;
                padding: 1rem 0.5rem !important;
                justify-content: center !important;
                align-items: center !important;
                width: 100% !important;
                max-width: 100% !important;
            }
            
            .survey-rating-container label,
            .tc.wf.fg.survey-rating-container label,
            div.tc.wf.fg.survey-rating-container label {
                min-width: 40px !important;
                width: 40px !important;
                height: 40px !important;
                flex-shrink: 0 !important;
                font-size: 0.875rem !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
            }
            
            /* NPS scale responsiveness */
            .survey-nps-container {
                overflow-x: auto !important;
                padding-bottom: 0.5rem !important;
            }
            
            .survey-nps-scale {
                min-width: max-content !important;
            }
        }
        
        /* General overflow prevention */
        .survey-form {
            overflow-x: hidden !important;
            word-wrap: break-word !important;
        }
        
        /* Ensure proper text wrapping */
        .survey-question {
            word-wrap: break-word !important;
            overflow-wrap: break-word !important;
        }
        
        /* Make sure form elements don't exceed container */
        .survey-form * {
            max-width: 100% !important;
            box-sizing: border-box !important;
        }
        
        /* Additional mobile optimizations */
        @media (max-width: 480px) {
            #surveyRoot {
                padding-left: 0.25rem !important;
                padding-right: 0.25rem !important;
            }
            
            .survey-form h3 {
                font-size: 1.5rem !important;
                line-height: 1.4 !important;
                padding: 0 0.5rem !important;
            }
            
            .survey-form p {
                font-size: 0.875rem !important;
                padding-left: 0.5rem !important;
                padding-right: 0.5rem !important;
            }
            
            .survey-question {
                font-size: 0.875rem !important;
                line-height: 1.4 !important;
            }
            
            .survey-multi-choice label,
            .survey-single-choice label {
                font-size: 0.8rem !important;
                padding: 0.25rem 0 !important;
            }
            
            input[type="checkbox"],
            input[type="radio"] {
                margin-right: 0.5rem !important;
                flex-shrink: 0 !important;
            }
        }
        
        /* Large tablet optimizations (iPad Pro, etc.) */
        @media (min-width: 1024px) and (max-width: 1366px) {
            #surveyRoot {
                max-width: 90% !important;
                padding-left: 4rem !important;
                padding-right: 4rem !important;
                margin-left: 1.5rem !important;
                margin-right: 1.5rem !important;
            }
            
            .survey-multi-choice {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)) !important;
                gap: 1.5rem !important;
            }
            
            .survey-form h3 {
                font-size: 2.25rem !important;
            }
            
            .survey-form .survey-form-description {
                max-width: 1000px !important;
                font-size: 1.125rem !important;
            }
        }
        
        /* Native mobile app spacing */
        @media (max-width: 767px) {
            #surveyRoot {
                max-width: 100% !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
                margin-left: 0 !important;
                margin-right: 0 !important;
            }
            
            .i.va.bb.ye.ki.xn.wq.jb.mo {
                padding-left: 0 !important;
                padding-right: 0 !important;
            }
            
            /* Reduce margin below description text */
            .animate_top.bb.ze.rj.ki.xn.vq p {
                margin-bottom: 0.25rem !important;
            }
        }

        /* Prevent horizontal scrolling on all devices */
        body {
            overflow-x: hidden !important;
        }
        
        .survey-form {
            min-width: 0 !important;
        }
        
        /* Survey Wizard Styles */
        .survey-wizard {
            max-width: 800px !important;
            margin: 0 auto !important;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%) !important;
            border-radius: 1rem !important;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1) !important;
            overflow: hidden !important;
            position: relative !important;
        }
        
        .survey-wizard::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6, #06b6d4, #10b981);
            background-size: 300% 300%;
            animation: gradientShift 3s ease infinite;
        }
        
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        .survey-wizard-container {
            padding: 1.5rem 2rem !important;
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px) !important;
            margin: 4px 0 0 0 !important;
            /* Reserve space for iOS Safari bottom bar so actions aren't hidden */
            padding-bottom: calc(1.5rem + env(safe-area-inset-bottom, 0px)) !important;
        }
        
        .survey-progress {
            margin-bottom: 1rem !important;
        }
        
        .progress-bar {
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%) !important;
            border-radius: 12px !important;
            overflow: hidden !important;
            height: 8px !important;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1) !important;
            position: relative !important;
        }
        
        .progress-fill {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%) !important;
            transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1) !important;
            position: relative !important;
            border-radius: 12px !important;
        }
        
        .progress-fill::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shimmer 2s infinite;
        }
        
        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        .progress-text {
            margin-top: 0.75rem !important;
            font-size: 0.875rem !important;
            color: #64748b !important;
            font-weight: 500 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em !important;
        }
        
        .question-wrapper {
            min-height: 250px !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: center !important;
            padding: 1rem 0 !important;
            position: relative !important;
        }
        
        .question-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6);
            border-radius: 2px;
            opacity: 0.3;
        }
        
        .survey-navigation {
            margin-top: 0.5rem !important;
            display: flex !important;
            justify-content: space-between !important;
            gap: 1rem !important;
            position: sticky !important;              /* keep actions visible */
            bottom: calc(env(safe-area-inset-bottom, 0px) + 8px) !important;
            z-index: 20 !important;
            background: linear-gradient(180deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.9) 40%, rgba(255,255,255,1) 100%) !important;
            padding-bottom: calc(env(safe-area-inset-bottom, 0px)) !important;
        }
        
        .nav-btn {
            padding: 0.6rem 1.25rem !important;
            border-radius: 8px !important;
            font-size: 0.9rem !important;
            font-weight: 600 !important;
            cursor: pointer !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            border: none !important;
            position: relative !important;
            overflow: hidden !important;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.12) !important;
        }
        
        .nav-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .nav-btn:hover::before {
            left: 100%;
        }
        
        .back-btn {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%) !important;
            color: #374151 !important;
            border: 2px solid #e2e8f0 !important;
        }
        
        .back-btn:hover {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%) !important;
            border-color: #cbd5e1 !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
        }
        
        .next-btn {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
            color: white !important;
            margin-left: auto !important;
        }
        
        .next-btn:hover:not(:disabled) {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4) !important;
        }
        
        .next-btn:disabled {
            opacity: 0.5 !important;
            cursor: not-allowed !important;
        }
        
        .submit-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
            position: relative !important;
        }
        
        .submit-btn:hover:not(:disabled) {
            background: linear-gradient(135deg, #059669 0%, #047857 100%) !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4) !important;
        }
        
        .submit-btn::after {
            content: '✨';
            margin-left: 0.5rem;
            animation: sparkle 1.5s ease-in-out infinite;
        }
        
        @keyframes sparkle {
            0%, 100% { transform: scale(1) rotate(0deg); }
            50% { transform: scale(1.2) rotate(180deg); }
        }
        
        /* Floating particles animation */
        .survey-wizard::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(59, 130, 246, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(139, 92, 246, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(6, 182, 212, 0.1) 0%, transparent 50%);
            animation: floatParticles 20s ease-in-out infinite;
        }
        
        @keyframes floatParticles {
            0%, 100% { 
                transform: translateY(0px) rotate(0deg);
                opacity: 0.3;
            }
            50% { 
                transform: translateY(-10px) rotate(180deg);
                opacity: 0.6;
            }
        }
        
        /* Enhanced Back Button Styles */
        #backButton {
            user-select: none !important;
            -webkit-user-select: none !important;
            -moz-user-select: none !important;
            -ms-user-select: none !important;
            -webkit-tap-highlight-color: transparent !important;
        }
        
        #backButton:hover {
            background: rgba(59, 130, 246, 0.15) !important;
            border-color: rgba(59, 130, 246, 0.3) !important;
            transform: translateY(-1px) !important;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2) !important;
        }
        
        #backButton:active {
            transform: translateY(0) !important;
            background: rgba(59, 130, 246, 0.2) !important;
        }
        
        /* Mobile-specific back button styles */
        @media (max-width: 768px) {
            .animate_top.bb.ze.rj.ki.xn.vq {
                padding-top: 0.75rem !important;
                padding-left: 1rem !important;
                padding-right: 1rem !important;
                display: flex !important;            /* enable ordering */
                flex-direction: column !important;    /* vertical stacking */
            }

            /* Push entire surveys block below the site header on mobile */
            section.i.pg.fh.rm.ji.gp.uq {
                margin-top: 5rem !important;         /* ensure below sticky header */
            }
            
            .animate_top.bb.ze.rj.ki.xn.vq > div:first-child {
                order: 1 !important;                  /* place BEFORE title and description */
                margin-top: 0.25rem !important;
                margin-bottom: 0.5rem !important;     /* small gap below button */
                display: flex !important;
                justify-content: center !important;   /* center the back button away from logo */
                text-align: center !important;
                align-self: stretch !important;
                margin-left: 0 !important;
            }
            
            .animate_top.bb.ze.rj.ki.xn.vq h2 {
                order: 2 !important;
                font-size: 1.75rem !important;
                margin-bottom: 0.3rem !important;
            }
            
            .animate_top.bb.ze.rj.ki.xn.vq p {
                order: 3 !important;
                font-size: 0.875rem !important;
                margin-bottom: 0.5rem !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
            }
            
            #backButton {
                min-height: 36px !important; /* compact but tappable */
                min-width: 0 !important;
                font-size: 0.8rem !important;
                padding: 0.35rem 0.6rem !important;
                margin-top: 0.15rem !important; /* small top space, container handles main spacing */
                margin-bottom: 0.5rem !important;
                max-width: 60vw !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
                box-shadow: 0 2px 6px rgba(59, 130, 246, 0.15) !important;
            }
        }
        
        @media (max-width: 480px) {
            .animate_top.bb.ze.rj.ki.xn.vq {
                padding-top: 0.75rem !important;  /* keep compact; section margin handles clearance */
                padding-left: 0.75rem !important;
                padding-right: 0.75rem !important;
                display: flex !important;
                flex-direction: column !important;
            }

            section.i.pg.fh.rm.ji.gp.uq {
                margin-top: 5.5rem !important;        /* a bit more on very small screens */
            }
            
            .animate_top.bb.ze.rj.ki.xn.vq > div:first-child {
                order: 1 !important;                   /* button first */
                margin-top: 0.2rem !important;
                margin-bottom: 0.45rem !important;
                display: flex !important;
                justify-content: center !important;
                text-align: center !important;
                align-self: stretch !important;
                margin-left: 0 !important;
            }
            
            .animate_top.bb.ze.rj.ki.xn.vq h2 {
                order: 2 !important;
                font-size: 1.5rem !important;
                margin-bottom: 0.2rem !important;
            }
            
            .animate_top.bb.ze.rj.ki.xn.vq p {
                order: 3 !important;
                font-size: 0.8rem !important;
                margin-bottom: 0.45rem !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
            }
            
            #backButton {
                min-height: 34px !important;
                min-width: 0 !important;
                font-size: 0.75rem !important;
                padding: 0.3rem 0.55rem !important;
                margin-top: 0.1rem !important; /* container spacing handles the gap */
                margin-bottom: 0.4rem !important;
                max-width: 62vw !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
            }
        }
        
        /* Enhanced Success Message Styles */
        .success-message-container {
            max-width: 600px !important;
            margin: 0 auto !important;
        }
        
        @media (max-width: 767px) {
            .success-message-container {
                padding: 2rem 1rem !important;
                min-height: 350px !important;
            }
            
            .success-message-container h2 {
                font-size: 2rem !important;
            }
            
            .success-message-container p {
                font-size: 1rem !important;
            }
            
            .success-message-container .button-container {
                flex-direction: column !important;
                gap: 0.75rem !important;
            }
            
            .success-message-container a {
                width: 100% !important;
                justify-content: center !important;
            }
        }
        
        @media (min-width: 768px) and (max-width: 1024px) {
            .success-message-container {
                padding: 3rem 2.5rem !important;
                min-height: 450px !important;
            }
            
            .success-message-container h2 {
                font-size: 2.75rem !important;
            }
            
            .success-message-container p {
                font-size: 1.25rem !important;
            }
        }
        
        /* Mobile wizard optimizations */
        @media (max-width: 767px) {
            .survey-wizard-container {
                padding: 0.5rem !important;
                margin: 0 !important;
            }
            
            /* Force 2-column layout for single choice questions on mobile */
            .survey-wizard .survey-single-choice,
            .survey-form .survey-single-choice,
            .tc.wf.fg.survey-single-choice {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 0.5rem !important;
                flex-direction: unset !important;
                flex-wrap: unset !important;
            }
            
            .survey-wizard {
                margin: 0 !important;
                border-radius: 0 !important;
            }
            
            .question-wrapper {
                min-height: 150px !important;
                padding: 0.25rem 0 !important;
            }
            
            .survey-progress {
                margin-bottom: 0.75rem !important;
            }
            
            .progress-text {
                font-size: 0.75rem !important;
                margin-top: 0.25rem !important;
            }
            
            .survey-navigation {
                flex-direction: column !important;
                gap: 0.4rem !important;
                margin-top: 0.4rem !important;
                bottom: calc(env(safe-area-inset-bottom, 0px) + 6px) !important;
            }
            
            .nav-btn {
                width: 100% !important;
                padding: 0.4rem 0.75rem !important;
                font-size: 0.75rem !important;
                min-height: 36px !important;
            }
            
            .survey-single-choice,
            .survey-multi-choice {
                gap: 0.5rem !important;
            }
            
            /* Force 2-column layout on mobile for multi-choice */
            .survey-multi-choice {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 0.5rem !important;
            }
            
            /* Single choice also uses 2 columns like multi choice */
            .survey-single-choice {
                grid-template-columns: repeat(2, 1fr) !important;
                display: grid !important;
                gap: 0.5rem !important;
            }
            
            /* Force override any conflicting flexbox styles */
            .survey-form .survey-single-choice {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 0.5rem !important;
                flex-direction: unset !important;
            }
            
            /* Extra small screens - keep 2 columns but reduce gap */
            @media (max-width: 480px) {
                .survey-multi-choice {
                    gap: 0.375rem !important;
                }
                
                .survey-single-choice {
                    gap: 0.375rem !important;
                    display: grid !important;
                    grid-template-columns: repeat(2, 1fr) !important;
                }
                
                .survey-single-choice label,
                .survey-multi-choice label {
                    padding: 0.4rem 0.5rem !important;
                    font-size: 0.75rem !important;
                    min-height: 32px !important;
                }
            }
            
            .survey-single-choice label,
            .survey-multi-choice label {
                padding: 0.5rem !important;
                font-size: 0.8rem !important;
                min-height: 36px !important;
                display: flex !important;
                align-items: center !important;
            }
            
            .survey-single-choice input[type="radio"],
            .survey-multi-choice input[type="checkbox"] {
                align-self: center !important;
                margin-top: 0 !important;
                margin-bottom: 0 !important;
                vertical-align: middle !important;
                position: relative !important;
                top: 0 !important;
                transform: scale(1.0) !important;
                width: 14px !important;
                height: 14px !important;
            }
        }
        
        /* Tablet wizard optimizations */
        @media (min-width: 768px) and (max-width: 1024px) {
            .survey-wizard-container {
                padding: 1.5rem !important;
            }
            
            .question-wrapper {
                min-height: 250px !important;
            }
            
            .survey-navigation {
                gap: 1.5rem !important;
            }
            
            .nav-btn {
                padding: 0.6rem 1.25rem !important;
                font-size: 0.9rem !important;
            }
        }
        
        /* Large screen optimizations */
        @media (min-width: 1025px) {
            .nav-btn {
                padding: 0.8rem 1.75rem !important;
                font-size: 1rem !important;
                border-radius: 10px !important;
            }
            
            .survey-single-choice label,
            .survey-multi-choice label {
                min-height: 56px !important;
                padding: 1rem 1.25rem !important;
                font-size: 1rem !important;
                border-radius: 12px !important;
            }
            
            .survey-single-choice input[type="radio"],
            .survey-multi-choice input[type="checkbox"] {
                width: 20px !important;
                height: 20px !important;
            }
            
            .survey-form textarea,
            .survey-form input[type="text"],
            .survey-form input[type="date"],
            .survey-form input[type="email"] {
                padding: 1rem 1.25rem !important;
                font-size: 1rem !important;
                border-radius: 12px !important;
            }
            
            .survey-navigation {
                gap: 2rem !important;
            }
        }
        
        /* Enhanced form element styling */
        .survey-single-choice label,
        .survey-multi-choice label {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-start !important;
            min-height: 48px !important;
            padding: 0.75rem 1rem !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 10px !important;
            cursor: pointer !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%) !important;
            position: relative !important;
            overflow: visible !important;
            touch-action: manipulation !important;
            -webkit-tap-highlight-color: transparent !important;
            word-wrap: break-word !important;
            overflow-wrap: break-word !important;
            white-space: normal !important;
            text-align: left !important;
        }
        
        /* Hover effects only on desktop/tablet (not mobile) */
        @media (min-width: 768px) {
            .survey-single-choice label:hover:not([data-selected="true"]),
            .survey-multi-choice label:hover {
                border-color: #3b82f6 !important;
                transform: translateY(-2px) !important;
                box-shadow: 0 8px 25px rgba(59, 130, 246, 0.15) !important;
            }
            
            .survey-rating-container label:hover:not([data-selected="true"]) {
                transform: scale(1.1) translateY(-2px) !important;
                border-color: #3b82f6 !important;
                box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3) !important;
            }
        }
        
        /* Active state feedback for mobile */
        @media (max-width: 767px) {
            .survey-single-choice label:active,
            .survey-multi-choice label:active,
            .survey-rating-container label:active {
                transform: scale(0.98) !important;
                opacity: 0.9 !important;
            }
        }
        
        /* Animated shine effect - only on desktop/tablet */
        @media (min-width: 768px) {
            .survey-single-choice label::before,
            .survey-multi-choice label::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.1), transparent);
                transition: left 0.5s;
                pointer-events: none;
                z-index: 0;
            }
            
            .survey-single-choice label:hover::before,
            .survey-multi-choice label:hover::before {
                left: 100%;
            }
            
            /* Ensure radio buttons and text are above the shine effect */
            .survey-single-choice input[type="radio"],
            .survey-multi-choice input[type="checkbox"],
            .survey-single-choice label > span,
            .survey-multi-choice label > span {
                position: relative;
                z-index: 1;
            }
        }
        
        .survey-single-choice input[type="radio"],
        .survey-multi-choice input[type="checkbox"] {
            align-self: center !important;
            flex-shrink: 0 !important;
            vertical-align: middle !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            margin-right: 0.5rem !important;
            position: relative !important;
            top: 0 !important;
            width: 18px !important;
            height: 18px !important;
            accent-color: #3b82f6 !important;
            cursor: pointer !important;
            z-index: 1 !important;
        }
        
        /* Enhanced textarea and input styling */
        .survey-form textarea,
        .survey-form input[type="text"],
        .survey-form input[type="date"],
        .survey-form input[type="email"] {
            border: 1px solid #e2e8f0 !important;
            border-radius: 10px !important;
            padding: 0.75rem 1rem !important;
            font-size: 1rem !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%) !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05) !important;
        }
        
        .survey-form textarea:focus,
        .survey-form input[type="text"]:focus,
        .survey-form input[type="date"]:focus,
        .survey-form input[type="email"]:focus {
            border-color: #3b82f6 !important;
            outline: none !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
            transform: translateY(-1px) !important;
        }
        
        /* Make asterisks red for required fields */
        .survey-question::after {
            content: attr(data-asterisk);
            color: #ef4444 !important;
            font-weight: bold !important;
        }
        
        /* Alternative method for asterisks in question text */
        .survey-question {
            position: relative !important;
        }
        
        .survey-question:has-text("*") {
            color: inherit !important;
        }
        
        /* Ensure red asterisk styling is consistent */
        .survey-question span {
            color: #ef4444 !important;
            font-weight: bold !important;
        }
        
        /* Make sure asterisks are visible on all screen sizes */
        @media (max-width: 767px) {
            .survey-question span {
                font-size: 1rem !important;
            }
        }
        
        @media (min-width: 768px) {
            .survey-question span {
                font-size: 1.125rem !important;
            }
        }
        
        /* General fixes to prevent left-side cutoff */
        @media (min-width: 768px) {
            /* Ensure main container has proper left margin */
            .i.va.bb.ye.ki.xn.wq.jb.mo {
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }
            
            /* Ensure all content has minimum left spacing */
            .animate_top.bb.ze.rj.ki.xn.vq,
            .animate_top.w-full.nn\/5.vo\/3.vk.sg.hh.sm.yh.tq {
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }
        }
        
        /* Dark Mode Support */
        .b.eh #backButton {
            background: rgba(59, 130, 246, 0.2) !important;
            border-color: rgba(59, 130, 246, 0.4) !important;
            color: #93c5fd !important;
        }
        
        .b.eh #backButton:hover {
            background: rgba(59, 130, 246, 0.3) !important;
            border-color: rgba(59, 130, 246, 0.5) !important;
            color: #dbeafe !important;
        }
        
        .b.eh .survey-wizard {
            background: linear-gradient(135deg, #1f2937 0%, #111827 100%) !important;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3) !important;
        }
        
        .b.eh .survey-wizard-container {
            background: rgba(17, 24, 39, 0.95) !important;
        }
        
        .b.eh .progress-bar {
            background: linear-gradient(135deg, #374151 0%, #1f2937 100%) !important;
        }
        
        .b.eh .progress-text {
            color: #9ca3af !important;
        }
        
        .b.eh .question-wrapper {
            color: #f3f4f6 !important;
        }
        
        .b.eh .survey-question {
            color: #f3f4f6 !important;
        }
        
        .b.eh .survey-single-choice label,
        .b.eh .survey-multi-choice label {
            background: linear-gradient(135deg, #374151 0%, #1f2937 100%) !important;
            border-color: #4b5563 !important;
            color: #f3f4f6 !important;
        }
        
        .b.eh .survey-single-choice label:hover,
        .b.eh .survey-multi-choice label:hover {
            border-color: #3b82f6 !important;
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%) !important;
        }
        
        .b.eh .survey-form textarea,
        .b.eh .survey-form input[type="text"],
        .b.eh .survey-form input[type="date"],
        .b.eh .survey-form input[type="email"] {
            background: linear-gradient(135deg, #374151 0%, #1f2937 100%) !important;
            border-color: #4b5563 !important;
            color: #f3f4f6 !important;
        }
        
        .b.eh .survey-form textarea:focus,
        .b.eh .survey-form input[type="text"]:focus,
        .b.eh .survey-form input[type="date"]:focus,
        .b.eh .survey-form input[type="email"]:focus {
            border-color: #3b82f6 !important;
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%) !important;
        }
        
        .b.eh .survey-form textarea::placeholder,
        .b.eh .survey-form input[type="text"]::placeholder,
        .b.eh .survey-form input[type="email"]::placeholder {
            color: #9ca3af !important;
        }
        
        .b.eh .nav-btn {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3) !important;
        }
        
        .b.eh .back-btn {
            background: linear-gradient(135deg, #374151 0%, #1f2937 100%) !important;
            color: #f3f4f6 !important;
            border-color: #4b5563 !important;
        }
        
        .b.eh .back-btn:hover {
            background: linear-gradient(135deg, #4b5563 0%, #374151 100%) !important;
            border-color: #6b7280 !important;
        }
        
        .b.eh .success-message-container {
            background: linear-gradient(135deg, #1f2937 0%, #111827 100%) !important;
            color: #f3f4f6 !important;
        }
        
        .b.eh .success-message-container h2 {
            color: #f3f4f6 !important;
        }
        
        .b.eh .success-message-container p {
            color: #d1d5db !important;
        }
        
        /* Dark mode for rating containers */
        .b.eh .survey-rating-container {
            background: linear-gradient(135deg, #374151 0%, #1f2937 100%) !important;
            border-color: #4b5563 !important;
        }
        
        /* Dark mode floating particles */
        .b.eh .survey-wizard::after {
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(59, 130, 246, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(139, 92, 246, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(6, 182, 212, 0.2) 0%, transparent 50%);
        }

        /* FINAL OVERRIDE - tighten space below header and above card */
        .animate_top.bb.ze.rj.ki.xn.vq {
            margin-bottom: 0.75rem !important; /* reduce gap under description on all screens */
        }
        .i.va.bb.ye.ki.xn.wq.jb.mo {
            margin-top: 0 !important; /* remove extra top margin before card wrapper */
            padding-top: 0 !important; /* neutralize template padding */
        }
        #surveyRoot {
            margin-top: 0 !important;
            padding-top: 0 !important;
        }

        @media (max-width: 767px) {
            .animate_top.bb.ze.rj.ki.xn.vq {
                margin-bottom: 0.4rem !important; /* even tighter on mobile */
            }
        }
        
            /* ULTRA-AGGRESSIVE OVERRIDE - FORCE 2-COLUMN LAYOUT FOR RADIO BUTTONS ON MOBILE */
        @media (max-width: 767px) {
            /* Target every possible selector combination with maximum specificity */
            .tc.wf.fg.survey-single-choice,
            div.tc.wf.fg.survey-single-choice,
            .survey-form .tc.wf.fg.survey-single-choice,
            .survey-wizard .tc.wf.fg.survey-single-choice,
            .survey-form div.tc.wf.fg.survey-single-choice,
            .survey-wizard div.tc.wf.fg.survey-single-choice,
            .question-container .tc.wf.fg.survey-single-choice,
            .question-wrapper .tc.wf.fg.survey-single-choice,
            form .tc.wf.fg.survey-single-choice,
            .survey-form form .tc.wf.fg.survey-single-choice,
            .survey-wizard form .tc.wf.fg.survey-single-choice,
            .question-wrapper form .tc.wf.fg.survey-single-choice,
            .survey-wizard-container .tc.wf.fg.survey-single-choice,
            .question-container form .tc.wf.fg.survey-single-choice {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 0.25rem !important;
                flex-direction: unset !important;
                flex-wrap: unset !important;
                grid-auto-flow: row !important;
                width: 100% !important;
                max-width: 100% !important;
                align-items: stretch !important;
                justify-content: stretch !important;
            }
            
            /* Also target by class name only with maximum specificity */
            .survey-single-choice,
            .survey-form .survey-single-choice,
            .survey-wizard .survey-single-choice,
            .question-container .survey-single-choice,
            .question-wrapper .survey-single-choice,
            form .survey-single-choice,
            .survey-form form .survey-single-choice,
            .survey-wizard form .survey-single-choice {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 0.25rem !important;
                flex-direction: unset !important;
                flex-wrap: unset !important;
                width: 100% !important;
                max-width: 100% !important;
            }
            
            /* Force override any inline styles that might be set by JavaScript */
            .tc.wf.fg.survey-single-choice[style*="display"],
            .survey-single-choice[style*="display"] {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 0.25rem !important;
            }
            
            /* ULTRA-AGGRESSIVE OVERRIDE - Target any element with these classes */
            div[class*="survey-single-choice"],
            div[class*="tc wf fg"],
            .survey-form div[class*="survey-single-choice"],
            .survey-wizard div[class*="survey-single-choice"] {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 0.25rem !important;
                flex-direction: unset !important;
                flex-wrap: unset !important;
                width: 100% !important;
                max-width: 100% !important;
            }
            
            /* NUCLEAR OPTION - Override everything */
            *[class*="single-choice"] {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 0.25rem !important;
            }
            
            /* Adjust label styling for 2-column layout on mobile */
            .tc.wf.fg.survey-single-choice label,
            .survey-single-choice label {
                padding: 0.5rem !important;
                font-size: 0.875rem !important;
                min-height: 44px !important; /* Increased for better touch targets */
                text-align: left !important;
                white-space: normal !important;
                overflow: visible !important;
                text-overflow: unset !important;
                display: flex !important;
                align-items: center !important;
                cursor: pointer !important;
                position: relative !important;
            }
            
            /* Ensure radio buttons are visible and work properly on mobile */
            .tc.wf.fg.survey-single-choice input[type="radio"],
            .survey-single-choice input[type="radio"] {
                width: 18px !important;
                height: 18px !important;
                margin-right: 0.5rem !important;
                margin-top: 0 !important;
                margin-bottom: 0 !important;
                flex-shrink: 0 !important;
                cursor: pointer !important;
                accent-color: #3b82f6 !important;
                position: relative !important;
                opacity: 1 !important;
            }
        }
        
        /* FORCE 3-COLUMN LAYOUT FOR LARGE SCREENS */
        @media (min-width: 768px) {
            .tc.wf.fg.survey-single-choice,
            div.tc.wf.fg.survey-single-choice,
            .survey-form .tc.wf.fg.survey-single-choice,
            .survey-wizard .tc.wf.fg.survey-single-choice,
            .survey-form div.tc.wf.fg.survey-single-choice,
            .survey-wizard div.tc.wf.fg.survey-single-choice,
            .question-container .tc.wf.fg.survey-single-choice,
            .question-wrapper .tc.wf.fg.survey-single-choice,
            form .tc.wf.fg.survey-single-choice,
            .survey-form form .tc.wf.fg.survey-single-choice,
            .survey-wizard form .tc.wf.fg.survey-single-choice,
            .question-wrapper form .tc.wf.fg.survey-single-choice,
            .survey-wizard-container .tc.wf.fg.survey-single-choice,
            .question-container form .tc.wf.fg.survey-single-choice {
                display: grid !important;
                grid-template-columns: repeat(3, 1fr) !important;
                gap: 0.75rem !important;
                flex-direction: unset !important;
                flex-wrap: unset !important;
                grid-auto-flow: row !important;
                width: 100% !important;
                max-width: 100% !important;
                align-items: stretch !important;
                justify-content: stretch !important;
            }
            
            .survey-single-choice,
            .survey-form .survey-single-choice,
            .survey-wizard .survey-single-choice,
            .question-container .survey-single-choice,
            .question-wrapper .survey-single-choice,
            form .survey-single-choice,
            .survey-form form .survey-single-choice,
            .survey-wizard form .survey-single-choice {
                display: grid !important;
                grid-template-columns: repeat(3, 1fr) !important;
                gap: 0.75rem !important;
                flex-direction: unset !important;
                flex-wrap: unset !important;
                width: 100% !important;
                max-width: 100% !important;
            }
            
            /* Adjust label styling for 3-column layout on large screens */
            .tc.wf.fg.survey-single-choice label,
            .survey-single-choice label {
                display: flex !important;
                align-items: center !important;
                justify-content: flex-start !important;
                padding: 0.75rem !important;
                font-size: 1rem !important;
                min-height: 48px !important;
                text-align: left !important;
                white-space: normal !important;
                overflow: visible !important;
                word-wrap: break-word !important;
                overflow-wrap: break-word !important;
            }
            
            /* Ensure radio buttons are visible on desktop */
            .tc.wf.fg.survey-single-choice input[type="radio"],
            .survey-single-choice input[type="radio"] {
                width: 18px !important;
                height: 18px !important;
                margin-right: 0.5rem !important;
                margin-top: 0 !important;
                margin-bottom: 0 !important;
                flex-shrink: 0 !important;
                cursor: pointer !important;
                accent-color: #3b82f6 !important;
                position: relative !important;
                opacity: 1 !important;
            }
        }
        
        /* FINAL Mobile spacing override: reduce space ABOVE description */
        @media (max-width: 767px) {
            section.i.pg.fh.rm.ji.gp.uq {
                padding-top: 0.5rem !important; /* shrink section top padding */
            }
            .animate_top.bb.ze.rj.ki.xn.vq {
                padding-top: 0.5rem !important; /* header container top padding */
            }
            .animate_top.bb.ze.rj.ki.xn.vq h2 {
                margin-top: 0 !important; /* remove extra top margin before title */
            }
            
            /* Reduce spacing between back button and title */
            .animate_top.bb.ze.rj.ki.xn.vq > div:first-child {
                margin-bottom: 0.25rem !important; /* reduce gap below back button */
            }
            
            /* Reduce spacing between title and description */
            .animate_top.bb.ze.rj.ki.xn.vq h2 {
                margin-bottom: 0.1rem !important; /* reduce gap below title */
            }
            
            .animate_top.bb.ze.rj.ki.xn.vq p {
                margin-top: 0 !important; /* remove top margin from description */
                margin-bottom: 0.25rem !important; /* reduce bottom margin */
            }
        }
        
        @media (max-width: 480px) {
            section.i.pg.fh.rm.ji.gp.uq {
                padding-top: 0.375rem !important; /* even tighter on very small screens */
            }
            .animate_top.bb.ze.rj.ki.xn.vq {
                padding-top: 0.375rem !important;
            }
            
            /* Even tighter spacing on very small screens */
            .animate_top.bb.ze.rj.ki.xn.vq > div:first-child {
                margin-bottom: 0.15rem !important;
            }
            
            .animate_top.bb.ze.rj.ki.xn.vq h2 {
                margin-bottom: 0.05rem !important;
            }
            
            .animate_top.bb.ze.rj.ki.xn.vq p {
                margin-top: 0 !important;
                margin-bottom: 0.15rem !important;
            }
        }

        /* FINAL: tighten title-description gap globally */
        .animate_top.bb.ze.rj.ki.xn.vq h2 {
            margin-bottom: 0.2rem !important;
        }
        .animate_top.bb.ze.rj.ki.xn.vq p {
            margin-top: 0 !important;
        }
        @media (max-width: 767px) {
            .animate_top.bb.ze.rj.ki.xn.vq h2 { margin-bottom: 0.15rem !important; }
            .animate_top.bb.ze.rj.ki.xn.vq p { margin-top: 0 !important; }
        }
        @media (max-width: 480px) {
            .animate_top.bb.ze.rj.ki.xn.vq h2 { margin-bottom: 0.1rem !important; }
        }

        /* Mobile: nudge site header logo slightly upward to create spacing */
        @media (max-width: 767px) {
            header img[src*="logo" i],
            header img[src*="logo-dark" i],
            header img[src*="logo-light" i] {
                transform: translateY(-6px) !important;
            }
        }
        
        /* NUCLEAR OPTION - Force 2-column layout with maximum specificity */
        @media (max-width: 767px) {
            /* Target all possible combinations with maximum specificity */
            .survey-wizard .question-container .tc.wf.fg.survey-single-choice,
            .survey-wizard .question-wrapper .tc.wf.fg.survey-single-choice,
            .survey-wizard-container .question-container .tc.wf.fg.survey-single-choice,
            .survey-wizard-container .question-wrapper .tc.wf.fg.survey-single-choice,
            .survey-form .question-container .tc.wf.fg.survey-single-choice,
            .survey-form .question-wrapper .tc.wf.fg.survey-single-choice,
            .survey-wizard form .question-container .tc.wf.fg.survey-single-choice,
            .survey-wizard form .question-wrapper .tc.wf.fg.survey-single-choice,
            .survey-form form .question-container .tc.wf.fg.survey-single-choice,
            .survey-form form .question-wrapper .tc.wf.fg.survey-single-choice {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 0.25rem !important;
                flex-direction: unset !important;
                flex-wrap: unset !important;
                grid-auto-flow: row !important;
                width: 100% !important;
                max-width: 100% !important;
                align-items: stretch !important;
                justify-content: stretch !important;
            }
            
            /* Override any conflicting styles from other CSS files */
            .tc.wf.fg.survey-single-choice * {
                box-sizing: border-box !important;
            }
            
            /* NUCLEAR OPTION - Force rating scale horizontal layout */
            .tc.wf.fg.survey-rating-container,
            div.tc.wf.fg.survey-rating-container,
            .survey-wizard .tc.wf.fg.survey-rating-container,
            .survey-form .tc.wf.fg.survey-rating-container,
            .question-container .tc.wf.fg.survey-rating-container,
            .question-wrapper .tc.wf.fg.survey-rating-container {
                display: flex !important;
                flex-direction: row !important;
                flex-wrap: nowrap !important;
                gap: 0.5rem !important;
                justify-content: center !important;
                align-items: center !important;
                width: 100% !important;
                max-width: 100% !important;
            }
        }
    </style>

    <script defer src="bundle.js"></script>
    <script defer src="src/surveys.js"></script>
</body>

</html>