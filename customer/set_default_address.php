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
 $sessionUser = $_SESSION['username'];

// Validate inputs
if (empty($addressId)) {
    echo json_encode(['success' => false, 'message' => 'Address ID is required']);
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

// Start transaction
 $conn->begin_transaction();

try {
    // Update all addresses to not default
    $updateAllSql = "UPDATE addresses SET is_default = 0 WHERE username = ?";
    $updateAllStmt = $conn->prepare($updateAllSql);
    $updateAllStmt->bind_param("s", $sessionUser);
    $updateAllStmt->execute();
    $updateAllStmt->close();

    // Set selected address as default
    $updateSql = "UPDATE addresses SET is_default = 1 WHERE id = ? AND username = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param("is", $addressId, $sessionUser);
    $updateStmt->execute();
    $updateStmt->close();

    // Commit transaction
    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Default address updated successfully']);
} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Error updating default address']);
}

 $checkStmt->close();
 $conn->close();
?>