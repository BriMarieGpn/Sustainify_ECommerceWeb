<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

// Database connection settings
$servername = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "sustainify";

$conn = new mysqli($servername, $dbuser, $dbpass, $dbname);
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
    exit();
}

// Get POST data correctly
$username = $_SESSION['username'];
$firstname = $_POST['firstname'] ?? '';
$lastname = $_POST['lastname'] ?? '';
$phone = $_POST['phone'] ?? '';
$gender = $_POST['gender'] ?? '';
$birthdate = $_POST['birthdate'] ?? ''; // expecting ISO format yyyy-mm-dd

$sql = "UPDATE user_basic 
        SET firstname = ?, lastname = ?, phone = ?, gender = ?, birthdate = ? 
        WHERE username = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssss", $firstname, $lastname, $phone, $gender, $birthdate, $username);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Update failed: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>