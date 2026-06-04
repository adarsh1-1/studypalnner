<?php
// ============================================
// Structured Study Planner - AWS Configuration
// ============================================

// Load environment variables from .env file
function loadEnvFile($file) {
    if (file_exists($file)) {
        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos($line, '=') && strpos($line, '#') === false) {
                [$key, $value] = explode('=', $line, 2);
                $_ENV[trim($key)] = trim($value);
            }
        }
    }
}

// Load .env file if exists
$envFile = dirname(__FILE__) . '/.env';
loadEnvFile($envFile);

// ============================================
// Database Configuration (AWS RDS / Local Dev)
// ============================================
define('DB_HOST', $_ENV['DB_HOST'] ?? $_SERVER['DB_HOST'] ?? 'localhost');
define('DB_USER', $_ENV['DB_USER'] ?? $_SERVER['DB_USER'] ?? 'root');
define('DB_PASS', $_ENV['DB_PASS'] ?? $_SERVER['DB_PASS'] ?? '');
define('DB_NAME', $_ENV['DB_NAME'] ?? $_SERVER['DB_NAME'] ?? 'study_planner');

// Application Configuration
define('APP_ENV', $_ENV['APP_ENV'] ?? $_SERVER['APP_ENV'] ?? 'development');
define('APP_DEBUG', filter_var($_ENV['APP_DEBUG'] ?? $_SERVER['APP_DEBUG'] ?? 'false', FILTER_VALIDATE_BOOLEAN));
define('AWS_REGION', $_ENV['AWS_REGION'] ?? $_SERVER['AWS_REGION'] ?? 'us-east-1');

// Session Configuration for AWS
define('SESSION_PATH', '/tmp/study_planner_sessions');
if (!is_dir(SESSION_PATH)) {
    @mkdir(SESSION_PATH, 0755, true);
}
ini_set('session.save_path', SESSION_PATH);

// ============================================
// Database Connection with Error Handling
// ============================================
try {
    // Build DSN
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    
    // Create PDO connection
    $pdo = new PDO(
        $dsn,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 5,
        ]
    );
    
    // Log successful connection
    logMessage('INFO', 'Database connection successful - Host: ' . DB_HOST);
    
} catch (PDOException $e) {
    $error_msg = 'Database connection failed: ' . $e->getMessage();
    
    if (APP_DEBUG) {
        logMessage('ERROR', $error_msg);
        die($error_msg);
    } else {
        logMessage('ERROR', $error_msg);
        die('Database connection failed. Please contact the administrator.');
    }
}

// ============================================
// Session Management
// ============================================

// Set secure session cookie options for AWS
session_set_cookie_params([
    'lifetime' => 3600,
    'path' => '/',
    'domain' => '',
    'secure' => (APP_ENV === 'production'), // HTTPS only in production
    'httponly' => true,
    'samesite' => 'Strict'
]);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================
// Logging Functions
// ============================================

/**
 * Log messages for AWS CloudWatch
 */
function logMessage($level, $message) {
    $timestamp = date('Y-m-d H:i:s');
    $log_entry = "[$timestamp] [$level] $message\n";
    
    // Log to application log file
    $log_file = dirname(__FILE__) . '/logs/app.log';
    if (is_dir(dirname($log_file))) {
        error_log($log_entry, 3, $log_file);
    } else {
        error_log($log_entry);
    }
}

/**
 * Log database queries in debug mode
 */
function logQuery($query, $params = []) {
    if (APP_DEBUG) {
        $msg = "Query: $query | Params: " . json_encode($params);
        logMessage('DEBUG', $msg);
    }
}

// ============================================
// Authentication Functions
// ============================================

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Require login and redirect if not authenticated
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /login.php');
        exit;
    }
}

/**
 * Get current user ID
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user data
 */
function getCurrentUser() {
    global $pdo;
    
    if (!isLoggedIn()) {
        return null;
    }
    
    $user_id = getCurrentUserId();
    $query = 'SELECT id, name, email, created_at FROM users WHERE id = ?';
    $stmt = $pdo->prepare($query);
    $stmt->execute([$user_id]);
    
    return $stmt->fetch();
}

// ============================================
// Security Functions
// ============================================

/**
 * Sanitize user input
 */
function sanitizeInput($input) {
    if (is_array($input)) {
        return array_map('sanitizeInput', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email format
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Hash password securely
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Verify password
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Log security events
 */
function logSecurityEvent($event, $user_id = null) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $msg = "Security Event: $event | User ID: " . ($user_id ?? 'Anonymous') . " | IP: $ip | User-Agent: " . substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 100);
    logMessage('SECURITY', $msg);
}

// ============================================
// Error Handling
// ============================================

error_reporting(E_ALL);
ini_set('display_errors', APP_DEBUG ? 1 : 0);
ini_set('log_errors', 1);
ini_set('error_log', dirname(__FILE__) . '/logs/error.log');

// Custom error handler
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    logMessage('PHP_ERROR', "$errstr in $errfile on line $errline");
    
    if (APP_DEBUG) {
        echo "<pre>PHP Error ($errno): $errstr in $errfile on line $errline</pre>";
    }
});

// Custom exception handler
set_exception_handler(function($exception) {
    logMessage('EXCEPTION', $exception->getMessage());
    
    if (APP_DEBUG) {
        echo "<pre>Exception: " . $exception->getMessage() . "\n" . $exception->getTraceAsString() . "</pre>";
    } else {
        echo "An error occurred. Please try again later.";
    }
});

// Log startup in production
if (APP_ENV === 'production') {
    logMessage('STARTUP', 'Application started - Environment: ' . APP_ENV);
}

?>
