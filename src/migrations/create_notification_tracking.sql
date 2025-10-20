-- Notification Tracking Database Schema
-- Run this SQL script to add notification read status tracking

-- Create notification_read_status table
CREATE TABLE IF NOT EXISTS survey_notification_read_status (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    notification_type ENUM('survey_response', 'customer_feedback') NOT NULL,
    notification_id INT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    read_at TIMESTAMP NULL,
    dismissed TINYINT(1) DEFAULT 0,
    dismissed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Composite unique key to prevent duplicates
    UNIQUE KEY uq_user_notification (user_id, notification_type, notification_id),
    
    -- Indexes for performance
    INDEX idx_user_id (user_id),
    INDEX idx_notification_type (notification_type),
    INDEX idx_is_read (is_read),
    INDEX idx_dismissed (dismissed),
    INDEX idx_created_at (created_at),
    
    -- Foreign key to users table (adjust table name as needed)
    FOREIGN KEY (user_id) REFERENCES users(bio_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create notification_preferences table for user settings
CREATE TABLE IF NOT EXISTS survey_notification_preferences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    notification_type ENUM('survey_response', 'customer_feedback', 'all') NOT NULL,
    enabled TINYINT(1) DEFAULT 1,
    time_range_hours INT DEFAULT 168, -- 7 days default
    auto_dismiss_hours INT DEFAULT 24, -- Auto-dismiss after 24 hours if not read
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    UNIQUE KEY uq_user_type (user_id, notification_type),
    FOREIGN KEY (user_id) REFERENCES users(bio_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default preferences for existing users
INSERT IGNORE INTO survey_notification_preferences (user_id, notification_type, enabled, time_range_hours, auto_dismiss_hours)
SELECT bio_id, 'all', 1, 168, 24 FROM users;

-- Create indexes for better performance
CREATE INDEX idx_notification_read_status_composite ON survey_notification_read_status (user_id, notification_type, is_read, dismissed);
CREATE INDEX idx_notification_read_status_time ON survey_notification_read_status (created_at, read_at, dismissed_at);
