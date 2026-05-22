<?php
// change_password.php
session_start();
header('Content-Type: application/json');

// 1. Authorization Check: Ensure user is logged in
if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
    exit();
}

// 2. Database Connection
 $servername = "localhost";
 $dbuser = "root";
 $dbpass = "";
 $dbname = "sustainify";
 $conn = new mysqli($servername, $dbuser, $dbpass, $dbname);

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
    exit();
}

// 3. Get and Sanitize Input Data
 $user_email = $_SESSION['username']; // The user's email for the WHERE clause
 $currentPassword = $_POST['currentPassword'] ?? '';
 $newPassword = $_POST['newPassword'] ?? '';

if (empty($currentPassword) || empty($newPassword)) {
    echo json_encode(['success' => false, 'message' => 'Current and new passwords are required.']);
    exit();
}

// 4. Verify Current Password
// First, retrieve the user's current password hash from the database
 $sql = "SELECT password_hash FROM sellers WHERE email = ?";
 $stmt = $conn->prepare($sql);
 $stmt->bind_param("s", $user_email);
 $stmt->execute();
 $result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'User not found.']);
    exit();
}

 $user = $result->fetch_assoc();
 $stmt->close();

// Check if the provided current password matches the hash in the database
if (!password_verify($currentPassword, $user['password_hash'])) {
    echo json_encode(['success' => false, 'message' => 'The current password you entered is incorrect.']);
    exit();
}

// 5. Hash the New Password and Update Database
 $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT); // Creates a secure hash

 $sql = "UPDATE sellers SET password_hash = ? WHERE email = ?";
 $stmt = $conn->prepare($sql);
 $stmt->bind_param("ss", $newPasswordHash, $user_email);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Password updated successfully!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update password. Please try again.']);
}

 $stmt->close();
 $conn->close();
?>