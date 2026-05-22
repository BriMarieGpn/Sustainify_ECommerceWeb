<?php
// change_password.php

session_start();
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit();
}

 $servername = "localhost";
 $dbuser = "root";
 $dbpass = "";
 $dbname = "sustainify";

 $conn = new mysqli($servername, $dbuser, $dbpass, $dbname);

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

// Get form data
 $currentPassword = $_POST['currentPassword'] ?? '';
 $newPassword = $_POST['newPassword'] ?? '';

// Validate inputs
if (empty($currentPassword) || empty($newPassword)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit();
}

 $sessionUser = $_SESSION['username'];

// Get current password from database
 $sql = "SELECT password FROM user_basic WHERE username = ? LIMIT 1";
 $stmt = $conn->prepare($sql);
 $stmt->bind_param("s", $sessionUser);
 $stmt->execute();
 $result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'User not found']);
    exit();
}

 $row = $result->fetch_assoc();
 $storedPassword = $row['password'];

// Verify current password
if (!password_verify($currentPassword, $storedPassword)) {
    echo json_encode(['success' => false, 'message' => 'Current password is incorrect']);
    exit();
}

// Hash the new password
 $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);

// Update password in database
 $updateSql = "UPDATE user_basic SET password = ? WHERE username = ?";
 $updateStmt = $conn->prepare($updateSql);
 $updateStmt->bind_param("ss", $newPasswordHash, $sessionUser);

if ($updateStmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Password updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error updating password']);
}

 $updateStmt->close();
 $stmt->close();
 $conn->close();
?>