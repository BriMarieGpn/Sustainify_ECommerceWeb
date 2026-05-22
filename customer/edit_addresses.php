<?php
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
 $addressId = $_POST['addressId'] ?? '';
 $address = $_POST['address'] ?? '';
 $street = $_POST['street'] ?? '';
 $barangay = $_POST['barangay'] ?? '';
 $zipcode = $_POST['zipcode'] ?? '';
 $isDefault = isset($_POST['isDefault']) ? 1 : 0;
 $sessionUser = $_SESSION['username'];

// Validate inputs
if (empty($addressId) || empty($address) || empty($street) || empty($barangay) || empty($zipcode)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit();
}

// Check if address belongs to current user
 $checkSql = "SELECT id FROM addresses WHERE id = ? AND username = ?";
 $checkStmt = $conn->prepare($checkSql);
 $checkStmt->bind_param("is", $addressId, $sessionUser);
 $checkStmt->execute();
 $checkResult = $checkStmt->get_result();

if ($checkResult->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Address not found']);
    exit();
}

// If setting as default, update all other addresses to not default
if ($isDefault) {
    $updateSql = "UPDATE addresses SET is_default = 0 WHERE username = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param("s", $sessionUser);
    $updateStmt->execute();
    $updateStmt->close();
}

// Update address
 $sql = "UPDATE addresses 
        SET address = ?, street = ?, barangay = ?, zipcode = ?, is_default = ? 
        WHERE id = ? AND username = ?";

 $stmt = $conn->prepare($sql);
 $stmt->bind_param("ssssii", $address, $street, $barangay, $zipcode, $isDefault, $addressId, $sessionUser);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Address updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error updating address']);
}

 $stmt->close();
 $checkStmt->close();
 $conn->close();
?>