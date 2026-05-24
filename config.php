<?php
/**
 * AMSAD Travel Agency And Tours Ltd - Configuration File
 * MySQLi Database Connection
 * cPanel Compatible - No external dependencies
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================
// DATABASE CONFIGURATION
// Update these values with your cPanel database credentials
// ============================================
$DB_HOST = 'localhost';     // Usually localhost for cPanel
$DB_USER = 'root';          // Your cPanel database username
$DB_PASS = '';              // Your cPanel database password
$DB_NAME = 'amsad_travel';  // Your database name

// ============================================
// APPLICATION CONFIGURATION
// ============================================
$APP_NAME = 'AMSAD Travel Agency And Tours Ltd';
$APP_SHORT = 'AMSAD Travel';
$APP_TAGLINE = 'Your Gateway to the World';
$APP_EMAIL = 'info@amsadtravel.com';
$APP_PHONE = '+234 809 690 0035';
$APP_ADDRESS = 'Suite A5, AMSAD Plaza, Central Business District, Abuja, Nigeria';

// Social Media Links
$SOCIAL = [
    'whatsapp' => 'https://wa.me/2348096900035',
    'instagram' => '#',
    'tiktok' => '#',
    'facebook' => '#',
    'twitter' => '#'
];

// Admin session timeout in seconds (30 minutes)
$ADMIN_TIMEOUT = 1800;

// ============================================
// CREATE DATABASE CONNECTION
// ============================================
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

// Check connection
if ($conn->connect_error) {
    die('<div style="padding:20px; background:#fee; color:#c00; font-family:Arial;">
        <h2>Database Connection Failed</h2>
        <p>Please check your database credentials in <strong>config.php</strong></p>
        <p>Error: ' . htmlspecialchars($conn->connect_error) . '</p>
        <p><strong>For cPanel:</strong> Update DB_HOST, DB_USER, DB_PASS, and DB_NAME with your actual database credentials.</p>
    </div>');
}

// Set charset to handle special characters
$conn->set_charset("utf8mb4");

// ============================================
// HELPER FUNCTIONS
// ============================================

/**
 * Generate a unique reference code
 */
function generateRef($prefix = 'REF') {
    return $prefix . date('Y') . strtoupper(substr(uniqid(), -6));
}

/**
 * Sanitize user input to prevent SQL injection and XSS
 */
function sanitize($conn, $input) {
    if (is_array($input)) {
        foreach ($input as $key => $value) {
            $input[$key] = sanitize($conn, $value);
        }
        return $input;
    }
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    return $conn->real_escape_string($input);
}

/**
 * Display flash message
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function showFlash() {
    $flash = getFlash();
    if ($flash) {
        $class = $flash['type'] === 'success' ? 'alert-success' : ($flash['type'] === 'error' ? 'alert-error' : 'alert-info');
        echo '<div class="alert ' . $class . '" id="flash-message">' . $flash['message'] . '</div>';
    }
}

/**
 * Check if admin is logged in
 */
function isAdminLoggedIn() {
    global $ADMIN_TIMEOUT;
    if (isset($_SESSION['admin_id']) && isset($_SESSION['admin_last_activity'])) {
        if (time() - $_SESSION['admin_last_activity'] > $ADMIN_TIMEOUT) {
            // Session expired
            session_destroy();
            return false;
        }
        $_SESSION['admin_last_activity'] = time();
        return true;
    }
    return false;
}

/**
 * Require admin login
 */
function requireAdmin() {
    if (!isAdminLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

/**
 * Redirect with flash message
 */
function redirect($url, $type = null, $message = null) {
    if ($type && $message) {
        setFlash($type, $message);
    }
    header('Location: ' . $url);
    exit();
}

/**
 * Format currency (Naira)
 */
function formatCurrency($amount) {
    return '&#8358;' . number_format($amount, 2);
}

/**
 * Format date
 */
function formatDate($date) {
    return date('F j, Y', strtotime($date));
}

/**
 * Get count from table
 */
function getCount($conn, $table, $where = '') {
    $sql = "SELECT COUNT(*) as total FROM `$table`";
    if ($where) {
        $sql .= " WHERE $where";
    }
    $result = $conn->query($sql);
    if ($result && $row = $result->fetch_assoc()) {
        return $row['total'];
    }
    return 0;
}

/**
 * Upload file helper
 */
function uploadFile($file, $allowedTypes, $maxSize = 5242880) {
    $uploadDir = __DIR__ . '/assets/uploads/';
    
    // Create upload directory if it doesn't exist
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Upload failed with error code: ' . $file['error']];
    }
    
    // Check file size
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'File size exceeds maximum limit of ' . ($maxSize / 1048576) . 'MB'];
    }
    
    // Check file type
    $fileType = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($fileType, $allowedTypes)) {
        return ['success' => false, 'message' => 'Invalid file type. Allowed: ' . implode(', ', $allowedTypes)];
    }
    
    // Generate unique filename
    $newFilename = uniqid() . '_' . time() . '.' . $fileType;
    $targetPath = $uploadDir . $newFilename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['success' => true, 'filename' => $newFilename];
    }
    
    return ['success' => false, 'message' => 'Failed to move uploaded file'];
}

/**
 * Pagination helper
 */
function paginate($conn, $table, $page = 1, $perPage = 10, $where = '', $order = 'id DESC') {
    $page = max(1, intval($page));
    $offset = ($page - 1) * $perPage;
    
    // Get total count
    $countSql = "SELECT COUNT(*) as total FROM `$table`";
    if ($where) {
        $countSql .= " WHERE $where";
    }
    $countResult = $conn->query($countSql);
    $totalRows = $countResult->fetch_assoc()['total'];
    $totalPages = ceil($totalRows / $perPage);
    
    // Get data
    $sql = "SELECT * FROM `$table`";
    if ($where) {
        $sql .= " WHERE $where";
    }
    $sql .= " ORDER BY $order LIMIT $offset, $perPage";
    $result = $conn->query($sql);
    
    $data = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    
    return [
        'data' => $data,
        'total' => $totalRows,
        'pages' => $totalPages,
        'current' => $page,
        'perPage' => $perPage
    ];
}

/**
 * Logout admin
 */
function adminLogout() {
    session_destroy();
    header('Location: login.php');
    exit();
}
?>
