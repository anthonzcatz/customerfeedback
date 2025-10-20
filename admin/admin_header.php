<?php
/**
 * Admin Header Component
 * Reusable header for admin pages with navigation
 */

// Include database configuration
require_once '../src/db_config.php';
require_once '../src/auth_helper.php';

// Check if user is logged in
requireAuth();

// Get current page for active navigation
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../ICON.ico">
    <title><?php echo isset($page_title) ? $page_title : 'Admin Dashboard'; ?></title>
    <link rel="stylesheet" href="../style.css">
    <!-- SweetAlert2 CDN -->
    <script src="src/sweetalert.js"></script>
    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Notification Configuration -->
    <script src="src/notification_config.js"></script>
    <!-- Performance Monitor (Debug Mode) -->
    <script src="src/performance_monitor.js"></script>
    <!-- Notification Bell (Lightweight Version) -->
    <script src="src/notification_bell_lightweight.js"></script>

    <style>
        * {
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8fafc;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
        
        .admin-container {
            display: flex;
            min-height: 100vh;
            width: 100%;
            overflow-x: hidden;
        }
        
        /* Sidebar Styles */
        .admin-sidebar {
            width: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .admin-sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            position: relative;
        }
        
        /* Close button inside sidebar */
        .sidebar-close-btn {
            display: none;
            position: absolute;
            top: 15px;
            right: 10px;
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 0;
            border-radius: 50%;
            cursor: pointer;
            font-size: 18px;
            transition: all 0.3s ease;
            z-index: 1002;
            backdrop-filter: blur(10px);
            width: 40px;
            height: 40px;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }
        
        .sidebar-close-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.05);
        }
        
        .admin-sidebar-header h2 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
        }
        
        .admin-sidebar-header p {
            margin: 5px 0 0 0;
            font-size: 18px;
            opacity: 0.9;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-shadow: 0 1px 2px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .admin-sidebar-header p:hover {
            opacity: 1;
            transform: translateY(-1px);
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        .admin-sidebar-header img {
            width: 120px;
            height: 100px;
            object-fit: contain;
            margin-right: 25px;
            margin-left: -10px;
            margin-top: -27px;
            vertical-align: middle;
        }
        
        .admin-nav {
            padding: 20px 0;
        }
        
        .admin-nav-item {
            display: block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .admin-nav-item:hover {
            background-color: rgba(255,255,255,0.1);
            border-left-color: rgba(255,255,255,0.3);
        }
        
        .admin-nav-item.active {
            background-color: rgba(255,255,255,0.2);
            border-left-color: white;
            font-weight: 600;
        }
        
        .admin-nav-item i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .admin-nav-section {
            margin-bottom: 30px;
        }
        
        .admin-nav-section-title {
            padding: 0 20px 10px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.7;
            font-weight: 600;
        }
        
        /* Main Content Styles */
        .admin-main {
            flex: 1;
            margin-left: 250px;
            padding: 0;
            width: calc(100% - 250px);
            overflow-x: hidden;
        }
        
        .admin-topbar {
            background: white;
            padding: 15px 30px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .admin-topbar h1 {
            margin: 0;
            color: #2d3748;
            font-size: 24px;
            font-weight: 600;
        }
        
        .admin-user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .admin-user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 16px;
            overflow: hidden;
        }
        
        .admin-user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }
        
        .admin-user-details h4 {
            margin: 0;
            font-size: 14px;
            color: #2d3748;
        }
        
        .admin-user-details p {
            margin: 0;
            font-size: 12px;
            color: #718096;
        }
        
        .admin-logout {
            padding: 8px 16px;
            background: #e53e3e;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-weight: 500;
        }
        
        .admin-logout:hover {
            background: #c53030;
        }
        
        .admin-content {
            padding: 30px;
        }
        
        @media (max-width: 768px) {
            .admin-content {
                padding: 20px 15px;
                width: 100%;
                overflow-x: hidden;
            }
        }
        
        @media (max-width: 480px) {
            .admin-content {
                padding: 15px 10px;
                width: 100%;
                overflow-x: hidden;
            }
        }
        
        /* Mobile Responsive */
        @media (max-width: 1024px) {
            .admin-sidebar {
                width: 220px;
            }
            
            .admin-main {
                margin-left: 220px;
            }
        }
        
        @media (max-width: 768px) {
            .admin-sidebar {
                width: 280px;
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .admin-sidebar.open {
                transform: translateX(0);
            }
            
            .admin-main {
                margin-left: 0;
                width: 100%;
            }
            
            /* Show toggle button only on mobile */
            .admin-mobile-toggle {
                display: block !important;
            }
            
            /* Show close button inside sidebar when open */
            .admin-sidebar.open .sidebar-close-btn {
                display: block;
            }
            
            /* Hide main toggle button when sidebar is open */
            .admin-sidebar.open ~ .admin-main .admin-mobile-toggle {
                opacity: 0;
                pointer-events: none;
            }
            
            /* Reset button position when sidebar closes */
            .admin-mobile-toggle {
                transition: all 0.3s ease, transform 0.3s ease;
            }
            
            .admin-mobile-toggle {
                display: block !important;
                background: rgba(255, 255, 255, 0.1);
                border: 2px solid rgba(255, 255, 255, 0.2);
                font-size: 14px;
                cursor: pointer;
                padding: 12px 18px;
                color: #4F46E5;
                border-radius: 50px;
                transition: all 0.3s ease, transform 0.3s ease;
                z-index: 1001;
                position: relative;
                min-width: 90px;
                font-weight: 500;
                box-shadow: 0 2px 10px rgba(79, 70, 229, 0.1);
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
                backdrop-filter: blur(20px);
                overflow: hidden;
            }
            
            .admin-mobile-toggle::before {
                content: '';
                position: absolute;
                top: 50%;
                left: 50%;
                width: 0;
                height: 0;
                background: rgba(79, 70, 229, 0.1);
                border-radius: 50%;
                transform: translate(-50%, -50%);
                transition: all 0.3s ease;
            }
            
            .admin-mobile-toggle:hover::before {
                width: 100%;
                height: 100%;
            }
            
            .admin-mobile-toggle:hover {
                background: rgba(79, 70, 229, 0.1);
                border-color: #4F46E5;
                color: #4F46E5;
                transform: translateY(-1px);
                box-shadow: 0 4px 20px rgba(79, 70, 229, 0.2);
            }
            
            .admin-mobile-toggle:active {
                transform: translateY(0);
                box-shadow: 0 2px 8px rgba(79, 70, 229, 0.15);
            }
            
            .admin-mobile-toggle .hamburger-icon {
                font-size: 16px;
                transition: all 0.3s ease;
                display: inline-block;
            }
            
            .admin-mobile-toggle:hover .hamburger-icon {
                transform: scale(1.1);
            }
            
            .admin-topbar {
                padding: 18px 25px;
                background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
                border-bottom: 1px solid #cbd5e0;
            }
            
            .admin-topbar h1 {
                font-size: 22px;
                font-weight: 700;
                color: #2d3748;
            }
            
            .admin-user-info {
                gap: 12px;
                padding: 10px 16px;
                background: rgba(255, 255, 255, 0.9);
                border-radius: 10px;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            }
            
            .admin-user-details h4 {
                font-size: 14px;
                font-weight: 600;
                color: #2d3748;
            }
            
            .admin-user-details p {
                font-size: 12px;
                color: #718096;
                font-weight: 500;
            }
            
            .admin-logout {
                padding: 12px 20px;
                font-size: 13px;
                font-weight: 600;
                border-radius: 8px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }
            
            .admin-logout span {
                display: none;
            }
        }
        
        @media (max-width: 480px) {
            .admin-topbar {
                padding: 15px 20px;
                flex-direction: row;
                gap: 15px;
                align-items: center;
                justify-content: space-between;
                background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
                border-bottom: 1px solid #cbd5e0;
            }
            
            .admin-topbar > div:first-child {
                display: flex;
                align-items: center;
                gap: 15px;
                flex: 1;
            }
            
            .admin-topbar h1 {
                display: none;
            }
            
            .admin-mobile-toggle {
                display: block !important;
                padding: 10px 16px;
                font-size: 13px;
                min-width: 80px;
                background: rgba(255, 255, 255, 0.08);
                border: 2px solid rgba(79, 70, 229, 0.2);
                border-radius: 40px;
                font-weight: 500;
                box-shadow: 0 2px 8px rgba(79, 70, 229, 0.08);
                backdrop-filter: blur(15px);
                transition: all 0.3s ease;
                color: #4F46E5;
            }
            
            .admin-mobile-toggle:hover {
                background: rgba(79, 70, 229, 0.08);
                border-color: #4F46E5;
                transform: translateY(-1px);
                box-shadow: 0 3px 15px rgba(79, 70, 229, 0.15);
            }
            
            .admin-user-info {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 8px 12px;
                background: rgba(255, 255, 255, 0.9);
                border-radius: 25px;
                border: 1px solid rgba(255, 255, 255, 0.3);
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                backdrop-filter: blur(10px);
                flex-shrink: 0;
            }
            
            .admin-user-details {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 1px;
            }
            
            .admin-user-details h4 {
                font-size: 13px;
                font-weight: 600;
                color: #2d3748;
                margin: 0;
                line-height: 1.2;
            }
            
            .admin-user-details p {
                font-size: 11px;
                color: #718096;
                margin: 0;
                font-weight: 500;
                line-height: 1.2;
            }
            
            .admin-user-avatar {
                width: 32px;
                height: 32px;
                font-size: 12px;
                flex-shrink: 0;
                overflow: hidden;
            }
            
            .admin-user-avatar img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 50%;
            }
            
            .admin-logout {
                padding: 10px 16px;
                font-size: 11px;
                font-weight: 600;
                border-radius: 15px;
                text-transform: uppercase;
                letter-spacing: 0.3px;
                flex-shrink: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 4px;
            }
            
            .admin-logout i {
                font-size: 12px;
            }
            
            .admin-logout span {
                display: none;
            }
            
            .admin-sidebar-header h2 {
                font-size: 18px;
            }
            
            .admin-sidebar-header p {
                font-size: 16px;
                font-weight: 700;
                letter-spacing: 0.3px;
                text-shadow: 0 1px 2px rgba(0,0,0,0.1);
            }
            
            .admin-sidebar-header img {
                width: 100px;
                height: 100px;
                margin-right: 12px;
                margin-left: -10px;
                margin-top: -27px;
            }
            
            .admin-nav-item {
                padding: 10px 15px;
                font-size: 14px;
            }
            
            .admin-nav-section-title {
                padding: 0 15px 8px;
                font-size: 11px;
            }
            
            .admin-mobile-toggle {
                padding: 10px 14px;
                font-size: 16px;
            }
        }
        
        .admin-mobile-toggle {
            display: none;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            font-size: 14px;
            cursor: pointer;
            padding: 12px 18px;
            color: #4F46E5;
            border-radius: 50px;
            transition: all 0.3s ease;
            font-weight: 500;
            box-shadow: 0 2px 10px rgba(79, 70, 229, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            backdrop-filter: blur(20px);
            overflow: hidden;
            position: relative;
        }
        
        /* Hide toggle button and close button on desktop screens */
        @media (min-width: 769px) {
            .admin-mobile-toggle {
                display: none !important;
            }
            
            .sidebar-close-btn {
                display: none !important;
            }
        }
        
        .admin-mobile-toggle::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(79, 70, 229, 0.1);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: all 0.3s ease;
        }
        
        .admin-mobile-toggle:hover::before {
            width: 100%;
            height: 100%;
        }
        
        .admin-mobile-toggle:hover {
            background: rgba(79, 70, 229, 0.1);
            border-color: #4F46E5;
            color: #4F46E5;
            transform: translateY(-1px);
            box-shadow: 0 4px 20px rgba(79, 70, 229, 0.2);
        }
        
        .admin-mobile-toggle:active {
            transform: translateY(0);
            box-shadow: 0 2px 8px rgba(79, 70, 229, 0.15);
        }
        
        .admin-mobile-toggle .hamburger-icon {
            font-size: 16px;
            transition: all 0.3s ease;
            display: inline-block;
        }
        
        .admin-mobile-toggle:hover .hamburger-icon {
            transform: scale(1.1);
        }
        
        .admin-mobile-toggle .menu-text {
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0.3px;
        }
        
        /* Subtle pulsing animation for mobile toggle when sidebar is closed */
        @keyframes subtlePulse {
            0% { 
                box-shadow: 0 2px 10px rgba(79, 70, 229, 0.1);
                border-color: rgba(79, 70, 229, 0.2);
            }
            50% { 
                box-shadow: 0 3px 15px rgba(79, 70, 229, 0.2);
                border-color: rgba(79, 70, 229, 0.4);
            }
            100% { 
                box-shadow: 0 2px 10px rgba(79, 70, 229, 0.1);
                border-color: rgba(79, 70, 229, 0.2);
            }
        }
        
        .admin-mobile-toggle.pulse {
            animation: subtlePulse 3s infinite;
        }
        
        /* Breathing effect for active state */
        @keyframes breathe {
            0% { 
                box-shadow: 0 2px 10px rgba(79, 70, 229, 0.1);
                transform: scale(1);
            }
            50% { 
                box-shadow: 0 4px 20px rgba(79, 70, 229, 0.2);
                transform: scale(1.01);
            }
            100% { 
                box-shadow: 0 2px 10px rgba(79, 70, 229, 0.1);
                transform: scale(1);
            }
        }
        
        .admin-mobile-toggle.active {
            animation: breathe 2s infinite;
        }
        
        /* Overlay for mobile */
        .admin-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }
        
        .admin-overlay.open {
            display: block;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="admin-sidebar" id="adminSidebar">
            <div class="admin-sidebar-header">
                <button class="sidebar-close-btn" onclick="closeSidebar()" title="Close Menu">✕</button>
                    <img src="../admin/images/<?php echo $G_COMP_LOGO; ?>" alt="Company Logo">
                <p class="fw-bold">Survey & Feedback Management</p>
            </div>
            
            <nav class="admin-nav">
                <div class="admin-nav-section">
                    <div class="admin-nav-section-title">Reports & Analytics</div>
                    <a href="surveys_report.php" class="admin-nav-item <?php echo $current_page === 'surveys_report.php' ? 'active' : ''; ?>">
                        <i>📈</i> Survey Reports
                    </a>
                    <a href="survey_analytics_detailed.php" class="admin-nav-item <?php echo $current_page === 'survey_analytics_detailed.php' ? 'active' : ''; ?>">
                        <i>📊</i> Survey Analytics
                    </a>
                    <a href="survey_responses.php" class="admin-nav-item <?php echo $current_page === 'survey_responses.php' ? 'active' : ''; ?>">
                        <i>📋</i> Survey Responses
                    </a>
                    <a href="feedback_dashboard.php" class="admin-nav-item <?php echo $current_page === 'feedback_dashboard.php' ? 'active' : ''; ?>">
                        <i>💬</i> Feedback Dashboard
                    </a>
                    <a href="recent_activity.php" class="admin-nav-item <?php echo $current_page === 'recent_activity.php' ? 'active' : ''; ?>">
                        <i>🕒</i> Recent Activity
                    </a>
                </div>
                
                <div class="admin-nav-section">
                    <div class="admin-nav-section-title">Navigation</div>
                    <a href="../index.php" class="admin-nav-item">
                        <i>🏠</i> Home Page
                    </a>
                    <a href="../surveys.php" class="admin-nav-item">
                        <i>📋</i> Public Surveys
                    </a>
                    <a href="notification_settings.php" class="admin-nav-item">
                        <i>⚙️</i> Notification Settings
                    </a>
                </div>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="admin-main">
            <!-- Top Bar -->
            <div class="admin-topbar">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <button class="admin-mobile-toggle" onclick="toggleSidebar()" title="Toggle Navigation Menu">
                        <span class="hamburger-icon">≡</span>
                        <span class="menu-text"></span>
                    </button>
                    <h1><?php echo isset($page_title) ? $page_title : 'Admin Dashboard'; ?></h1>
                </div>
                
                <div class="admin-user-info">
                    <div class="admin-user-avatar">
                        <img src="../admin/images/<?php echo $G_user_img; ?>" alt="User Avatar">
                    </div>
                    <div class="admin-user-details">
                        <h4><?php echo htmlspecialchars($G_NAME_W_M); ?></h4>
                        <p><?php echo htmlspecialchars($G_EmpPosition_name); ?></p>
                    </div>
                    <a href="#" onclick="confirmLogout()" class="admin-logout">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
            
            <!-- Content Area -->
            <div class="admin-content">
                <!-- Page content will be inserted here -->
