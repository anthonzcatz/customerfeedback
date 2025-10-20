<?php
/**
 * Survey Router - Handles different URL patterns for surveys
 * 
 * Supported URL patterns:
 * 1. /surveys.php?slug=survey-name
 * 2. /surveys.php?survey_id=123
 * 3. /survey/survey-name (with URL rewriting)
 * 4. /s/survey-name (short URLs)
 */

require_once 'src/conn/conn.php';

class SurveyRouter {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    /**
     * Route survey request based on URL parameters
     */
    public function route() {
        // Check for different URL patterns
        $surveyId = $this->getSurveyId();
        $slug = $this->getSlug();
        
        if (!$surveyId && !$slug) {
            // No survey specified, redirect to survey list
            header('Location: survey_list.php');
            exit;
        }
        
        // Validate survey exists and is published
        $survey = $this->validateSurvey($surveyId, $slug);
        
        if (!$survey) {
            // Survey not found or not published
            $this->showError('Survey not found or no longer available.');
            return;
        }
        
        // Survey is valid, continue with normal flow
        return $survey;
    }
    
    /**
     * Get survey ID from various sources
     */
    private function getSurveyId() {
        // From GET parameter
        if (isset($_GET['survey_id']) && is_numeric($_GET['survey_id'])) {
            return (int)$_GET['survey_id'];
        }
        
        // From POST parameter (for form submissions)
        if (isset($_POST['survey_id']) && is_numeric($_POST['survey_id'])) {
            return (int)$_POST['survey_id'];
        }
        
        // From path info (e.g., /survey/123)
        if (isset($_SERVER['PATH_INFO'])) {
            $pathParts = explode('/', trim($_SERVER['PATH_INFO'], '/'));
            if (count($pathParts) >= 1 && is_numeric($pathParts[0])) {
                return (int)$pathParts[0];
            }
        }
        
        return null;
    }
    
    /**
     * Get survey slug from various sources
     */
    private function getSlug() {
        // From GET parameter
        if (isset($_GET['slug']) && !empty($_GET['slug'])) {
            return $this->sanitizeSlug($_GET['slug']);
        }
        
        // From path info (e.g., /survey/my-survey-name)
        if (isset($_SERVER['PATH_INFO'])) {
            $pathParts = explode('/', trim($_SERVER['PATH_INFO'], '/'));
            if (count($pathParts) >= 1 && !is_numeric($pathParts[0])) {
                return $this->sanitizeSlug($pathParts[0]);
            }
        }
        
        // From REQUEST_URI for rewritten URLs
        $requestUri = $_SERVER['REQUEST_URI'] ?? '';
        
        // Handle /s/slug-name pattern
        if (preg_match('/\/s\/([a-zA-Z0-9\-_]+)/', $requestUri, $matches)) {
            return $this->sanitizeSlug($matches[1]);
        }
        
        // Handle /survey/slug-name pattern
        if (preg_match('/\/survey\/([a-zA-Z0-9\-_]+)/', $requestUri, $matches)) {
            return $this->sanitizeSlug($matches[1]);
        }
        
        return null;
    }
    
    /**
     * Sanitize slug input
     */
    private function sanitizeSlug($slug) {
        return preg_replace('/[^a-zA-Z0-9\-_]/', '', trim($slug));
    }
    
    /**
     * Validate survey exists and is published
     */
    private function validateSurvey($surveyId, $slug) {
        $sql = "SELECT survey_id, title, description, slug, status FROM surveys WHERE status = 'published' AND ";
        $params = [];
        $types = '';
        
        if ($surveyId) {
            $sql .= "survey_id = ?";
            $params[] = $surveyId;
            $types = 'i';
        } else {
            $sql .= "slug = ?";
            $params[] = $slug;
            $types = 's';
        }
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        $survey = $result->fetch_assoc();
        $stmt->close();
        
        return $survey;
    }
    
    /**
     * Show error page
     */
    private function showError($message) {
        http_response_code(404);
        include 'survey_error.php';
        exit;
    }
    
    /**
     * Generate survey URL
     */
    public static function generateUrl($survey) {
        if (!empty($survey['slug'])) {
            return 'surveys.php?slug=' . urlencode($survey['slug']);
        }
        return 'surveys.php?survey_id=' . $survey['survey_id'];
    }
    
    /**
     * Generate short URL
     */
    public static function generateShortUrl($survey) {
        if (!empty($survey['slug'])) {
            return '/s/' . urlencode($survey['slug']);
        }
        return '/s/' . $survey['survey_id'];
    }
}

// Usage in surveys.php
if (basename($_SERVER['PHP_SELF']) === 'surveys.php') {
    $router = new SurveyRouter($conn);
    $currentSurvey = $router->route();
}
?>
