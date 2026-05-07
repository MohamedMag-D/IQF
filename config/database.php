<?php
/**
 * Database Configuration for XAMPP
 * MySQL Connection Settings
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Default XAMPP has no password
define('DB_NAME', 'iqf_loading_db');

/**
 * Get Database Connection
 * @return mysqli|null
 */
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        error_log("Database connection failed: " . $conn->connect_error);
        return null;
    }
    
    // Set charset to UTF-8 for proper character handling
    $conn->set_charset("utf8mb4");
    
    return $conn;
}

/**
 * Close Database Connection
 * @param mysqli $conn
 */
function closeDBConnection($conn) {
    if ($conn) {
        $conn->close();
    }
}

/**
 * Sanitize Input
 * @param mysqli $conn
 * @param string $input
 * @return string
 */
function sanitizeInput($conn, $input) {
    if ($input === null) {
        return null;
    }
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    return $conn->real_escape_string($input);
}

/**
 * Send JSON Response
 * @param bool $success
 * @param string $message
 * @param mixed $data
 */
function sendJsonResponse($success, $message = '', $data = null) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Upload Directory Path
 */
define('UPLOAD_DIR', __DIR__ . '/../uploads/photos/');

/**
 * Ensure upload directory exists
 */
if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}
?>
