<?php
// Database configuration
$host = 'localhost';
$dbname = 'sustainify';
$username = 'root';
$password = '';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set default role to 'guest' if not logged in
if (!isset($_SESSION['role'])) {
    $_SESSION['role'] = 'guest';
    $_SESSION['username'] = 'Guest';
    $_SESSION['user_id'] = 0;
}

// Create database connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set default timezone
date_default_timezone_set('Asia/Manila');

// ============ HELPER FUNCTIONS ============

function isLoggedIn() {
    return isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0 && $_SESSION['role'] !== 'guest';
}

function getUserRole() {
    return $_SESSION['role'] ?? 'guest';
}

function requireLogin($redirect = 'login.php') {
    if (!isLoggedIn()) {
        header("Location: $redirect");
        exit();
    }
}

function requireRole($requiredRole, $redirect = 'login.php') {
    requireLogin($redirect);
    if ($_SESSION['role'] != $requiredRole) {
        // Redirect to appropriate dashboard
        switch($_SESSION['role']) {
            case 'admin': header('Location: admin/index.html'); break;
            case 'seller': header('Location: seller/ecotracker.html'); break;
            case 'customer': header('Location: customer/homepage.html'); break;
            default: header("Location: $redirect");
        }
        exit();
    }
}

// Admin-specific function
function requireAdmin() {
    requireLogin('../login.php');
    if ($_SESSION['role'] != 'admin') {
        header('Location: ../index.php');
        exit();
    }
}

// Seller-specific function
function requireSeller() {
    requireLogin('../login.php');
    if ($_SESSION['role'] != 'seller') {
        header('Location: ../index.php');
        exit();
    }
}

// Customer-specific function
function requireCustomer() {
    requireLogin('../login.php');
    if ($_SESSION['role'] != 'customer') {
        header('Location: ../index.php');
        exit();
    }
}

// Sanitize input
function sanitize($input) {
    global $conn;
    if (is_array($input)) {
        foreach($input as $key => $value) {
            $input[$key] = sanitize($value);
        }
        return $input;
    }
    return htmlspecialchars(strip_tags(trim($input)));
}

// Get user info
function getUserInfo($userId = null) {
    global $conn;
    if ($userId === null && isset($_SESSION['user_id'])) {
        $userId = $_SESSION['user_id'];
    }
    
    if (!$userId || $userId == 0) return null;
    
    $stmt = $conn->prepare("SELECT * FROM user_basic WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Get seller info
function getSellerInfo($userId = null) {
    global $conn;
    if ($userId === null && isset($_SESSION['user_id'])) {
        $userId = $_SESSION['user_id'];
    }
    
    if (!$userId || $userId == 0) return null;
    
    $stmt = $conn->prepare("SELECT s.* FROM sellers s WHERE s.user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Check if email exists
function emailExists($email) {
    global $conn;
    $stmt = $conn->prepare("SELECT id FROM user_basic WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    return $stmt->num_rows > 0;
}

// Check if username exists
function usernameExists($username) {
    global $conn;
    $stmt = $conn->prepare("SELECT id FROM user_basic WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    return $stmt->num_rows > 0;
}

// Get cart count for current user
function getCartCount() {
    global $conn;
    if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] == 0) {
        return 0;
    }
    
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['count'] ?? 0;
}

// Redirect to dashboard based on role
function redirectToDashboard() {
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit();
    }
    
    switch($_SESSION['role']) {
        case 'admin': header('Location: admin/settings.php'); break;
        case 'seller': header('Location: seller/eco_tracker.html'); break;
        case 'customer': header('Location: customer/homepage.html'); break;
        default: header('Location: index.php');
    }
    exit();
}
?>