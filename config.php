<?php
// config.php - Database configuration
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Empty for XAMPP
define('DB_NAME', 'job_portal');
define('SITE_NAME', 'JobPortal');

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8mb4");

// Set timezone
date_default_timezone_set('Asia/Kolkata');

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to get current user type
function getUserType() {
    return $_SESSION['user_type'] ?? null;
}

// Function to get current user ID
function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

// Function to redirect
function redirect($url) {
    header("Location: " . SITE_URL . $url);
    exit();
}

// Function to sanitize input
function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(trim($data)));
}

// Function to display error message
function showError($message) {
    return '<div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> ' . $message . '</div>';
}

// Function to display success message
function showSuccess($message) {
    return '<div class="alert alert-success"><i class="fas fa-check-circle"></i> ' . $message . '</div>';
}

// Function to get user details
function getUserDetails($user_id) {
    global $conn;
    $sql = "SELECT * FROM users WHERE id = $user_id";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}
?>