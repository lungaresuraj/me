<?php
// Database Configuration
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'medicin_db';

// Create Connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check Connection
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed: ' . $conn->connect_error]));
}

// Set Charset
$conn->set_charset("utf8");

// Start Session
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    session_start();
}

// Set timezone
date_default_timezone_set('Asia/Kolkata');

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['role']) && isset($_SESSION['user']);
}

// Function to require login
function requireLogin() {
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
}

// Test database connection
if ($conn->ping()) {
    // Connection is working
} else {
    die(json_encode(['success' => false, 'message' => 'Database connection lost']));
}
?>