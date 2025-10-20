-- Surveys Schema
-- Run this after create_feedback_table.sql

CREATE TABLE IF NOT EXISTS surveys (
    survey_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NULL,
    status ENUM('draft','published','archived') DEFAULT 'draft',
    slug VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS survey_questions (
    question_id INT AUTO_INCREMENT PRIMARY KEY,
    survey_id INT NOT NULL,
    type ENUM('text','rating','nps','single_choice','multi_choice') NOT NULL,
    question_text VARCHAR(500) NOT NULL,
    required TINYINT(1) DEFAULT 1,
    options_json JSON NULL,
    position INT DEFAULT 0,
    FOREIGN KEY (survey_id) REFERENCES surveys(survey_id) ON DELETE CASCADE,
    INDEX idx_survey_id (survey_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS survey_responses (
    response_id INT AUTO_INCREMENT PRIMARY KEY,
    survey_id INT NOT NULL,
    respondent_email VARCHAR(255) NULL,
    meta_json JSON NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (survey_id) REFERENCES surveys(survey_id) ON DELETE CASCADE,
    INDEX idx_survey_id_resp (survey_id),
    INDEX idx_submitted_at (submitted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS survey_answers (
    answer_id INT AUTO_INCREMENT PRIMARY KEY,
    response_id INT NOT NULL,
    question_id INT NOT NULL,
    answer_text TEXT NULL,
    answer_value DECIMAL(10,2) NULL,
    FOREIGN KEY (response_id) REFERENCES survey_responses(response_id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES survey_questions(question_id) ON DELETE CASCADE,
    INDEX idx_response_id (response_id),
    INDEX idx_question_id (question_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed a sample published survey if none exists
INSERT INTO surveys (title, description, status, slug)
SELECT 'Website Experience Survey', 'Help us improve by rating your experience.', 'published', 'website-experience'
WHERE NOT EXISTS (SELECT 1 FROM surveys LIMIT 1);

-- Insert sample questions for the seeded survey
INSERT INTO survey_questions (survey_id, type, question_text, required, options_json, position)
SELECT s.survey_id, 'nps', 'How likely are you to recommend us to a friend or colleague?', 1, NULL, 1
FROM surveys s WHERE s.slug = 'website-experience' AND NOT EXISTS (
  SELECT 1 FROM survey_questions q WHERE q.survey_id = s.survey_id
);

INSERT INTO survey_questions (survey_id, type, question_text, required, options_json, position)
SELECT s.survey_id, 'rating', 'Overall, how would you rate your experience today? (1-5)', 1, NULL, 2
FROM surveys s WHERE s.slug = 'website-experience' AND NOT EXISTS (
  SELECT 1 FROM survey_questions q WHERE q.survey_id = s.survey_id AND q.position = 2
);

INSERT INTO survey_questions (survey_id, type, question_text, required, options_json, position)
SELECT s.survey_id, 'text', 'Any additional comments?', 0, NULL, 3
FROM surveys s WHERE s.slug = 'website-experience' AND NOT EXISTS (
  SELECT 1 FROM survey_questions q WHERE q.survey_id = s.survey_id AND q.position = 3
);
