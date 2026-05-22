<?php
// update_profile_picture.php

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
    exit();
}

 $servername = "localhost";
 $dbuser = "root";
 $dbpass = "";
 $dbname = "sustainify";

 $conn = new mysqli($servername, $dbuser, $dbpass, $dbname);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
    exit();
}

if (!isset($_FILES['profilePicture']) || $_FILES['profilePicture']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'No file uploaded or upload error.']);
    exit();
}

 $file = $_FILES['profilePicture'];

if (getimagesize($file['tmp_name']) === false) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'File is not an image.']);
    exit();
}

 $maxFileSize = 5 * 1024 * 1024;
if ($file['size'] > $maxFileSize) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'File is too large. Max size is 5MB.']);
    exit();
}

 $uploadDir = 'profile_pics/';
 $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
 $uniqueFileName = uniqid('profile_', true) . '.' . $fileExtension;
 $uploadPath = $uploadDir . $uniqueFileName;

if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error moving the uploaded file.']);
    exit();
}

 $user_email = $_SESSION['username'];
// MODIFIED: Update the 'profile_picture' column
 $sql = "UPDATE sellers SET profile_picture = ? WHERE email = ?";
 $stmt = $conn->prepare($sql);
if ($stmt === false) {
    unlink($uploadPath);
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database query preparation failed.']);
    exit();
}

 $stmt->bind_param("ss", $uploadPath, $user_email);
 $success = $stmt->execute();

if ($success) {
    // MODIFIED: Return the path with a key 'profile_picture' for consistency
    echo json_encode([
        'success' => true, 
        'message' => 'Profile picture updated successfully!',
        'profile_picture' => $uploadPath 
    ]);
} else {
    unlink($uploadPath);
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to update database.']);
}

 $stmt->close();
 $conn->close();
?>