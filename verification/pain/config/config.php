<?php
/**
 * Main configuration file
 */

// Debug mode (set to false in production)
define('DEBUG', true);

// Enable error reporting based on debug mode
if (DEBUG) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    error_reporting(0);
}

// Site URL and paths
define('SITE_URL', (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]");
define('ROOT_PATH', dirname(__DIR__));
define('INCLUDES_PATH', ROOT_PATH . '/includes');
define('CLASSES_PATH', ROOT_PATH . '/classes');
define('UPLOADS_PATH', ROOT_PATH . '/uploads');
define('REPORTS_PATH', ROOT_PATH . '/uploads/reports');

// Create uploads and reports directories if they don't exist
if (!file_exists(UPLOADS_PATH)) {
    mkdir(UPLOADS_PATH, 0755, true);
}
if (!file_exists(REPORTS_PATH)) {
    mkdir(REPORTS_PATH, 0755, true);
}

// Session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
    ini_set('session.cookie_secure', 1);
}
session_start();

// Set default timezone
date_default_timezone_set('Australia/Sydney');

// PPSR API Credentials - these would normally be retrieved from environment variables
define('PPSR_ACCOUNT_NAME', getenv('PPSR_ACCOUNT_NAME') ?: 'ppsrseccheck');
define('PPSR_ACCOUNT_NUMBER', getenv('PPSR_ACCOUNT_NUMBER') ?: '101321866');
define('PPSR_USERNAME', getenv('PPSR_USERNAME') ?: 'pps834');
define('PPSR_PASSWORD', getenv('PPSR_PASSWORD') ?: 'M4GZ3RPYLFN6');
define('PPSR_API_ENDPOINT', getenv('PPSR_API_ENDPOINT') ?: 'https://api.ppsr.gov.au/api-gateway');

// Payment gateway settings
define('STRIPE_PUBLIC_KEY', getenv('STRIPE_PUBLIC_KEY') ?: '');
define('STRIPE_SECRET_KEY', getenv('STRIPE_SECRET_KEY') ?: '');
define('STRIPE_WEBHOOK_SECRET', getenv('STRIPE_WEBHOOK_SECRET') ?: '');

// Default search price
define('SEARCH_PRICE', 25.00); // AUD

// Load database configuration
require_once ROOT_PATH . '/config/database.php';

// Autoload classes
spl_autoload_register(function($class) {
    $file = CLASSES_PATH . '/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Error and exception handling
function handleError($errno, $errstr, $errfile, $errline) {
    if (!(error_reporting() & $errno)) {
        // This error code is not included in error_reporting
        return false;
    }

    $error = "ERROR [$errno] $errstr - $errfile:$errline";
    if (DEBUG) {
        echo "<pre>$error</pre>";
    }
    
    // Log the error
    error_log($error);
    
    return true;
}

function handleException($exception) {
    $error = "EXCEPTION: " . $exception->getMessage() . " in " . $exception->getFile() . " on line " . $exception->getLine();
    if (DEBUG) {
        echo "<pre>$error</pre>";
        echo "<pre>" . $exception->getTraceAsString() . "</pre>";
    }
    
    // Log the exception
    error_log($error);
}

set_error_handler('handleError');
set_exception_handler('handleException');

// Helper functions
function redirect($url) {
    header("Location: $url");
    exit;
}

function sanitize($input) {
    if (is_array($input)) {
        foreach ($input as $key => $value) {
            $input[$key] = sanitize($value);
        }
        return $input;
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function getSettings($db, $key = null, $onlyPublic = false) {
    $sql = "SELECT setting_key, setting_value FROM settings";
    $params = [];
    
    if ($key !== null) {
        $sql .= " WHERE setting_key = ?";
        $params[] = $key;
    }
    
    if ($onlyPublic) {
        $sql .= ($key !== null) ? " AND is_public = 1" : " WHERE is_public = 1";
    }
    
    $stmt = $db->prepare($sql);
    if (!empty($params)) {
        $types = str_repeat('s', count($params));
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($key !== null) {
        $setting = $result->fetch_assoc();
        return $setting ? $setting['setting_value'] : null;
    } else {
        $settings = [];
        while ($row = $result->fetch_assoc()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    }
}

// Initialize database connection
$db = new Database();
