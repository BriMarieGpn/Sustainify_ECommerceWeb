<?php
// add_address.php (BROWSER DEBUG VERSION)

// Turn on error reporting for this script
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    session_start();
    header('Content-Type: application/json');

    // Check if user is logged in
    if (!isset($_SESSION['username'])) {
        throw new Exception('User not logged in');
    }

    $servername = "localhost";
    $dbuser = "root";
    $dbpass = "";
    $dbname = "sustainify";

    $conn = new mysqli($servername, $dbuser, $dbpass, $dbname);

    if ($conn->connect_error) {
        throw new Exception('Database connection failed: ' . $conn->connect_error);
    }

    $sessionUser = $_SESSION['username'];

    // Get form data
    $address = $_POST['address'] ?? '';
    $street = $_POST['street'] ?? '';
    $barangay = $_POST['barangay'] ?? '';
    $zipcode = $_POST['zipcode'] ?? '';
    $isDefault = isset($_POST['isDefault']) ? 1 : 0;

    // Validate inputs
    if (empty($address) || empty($street) || empty($barangay) || empty($zipcode)) {
        throw new Exception('All fields are required');
    }

    // If setting as default, update all other addresses to not default
    if ($isDefault) {
        $updateSql = "UPDATE addresses SET is_default = 0 WHERE username = ?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param("s", $sessionUser);
        $updateStmt->execute();
        $updateStmt->close();
    }

    // Insert new address
    $sql = "INSERT INTO addresses (username, address, street, barangay, zipcode, is_default) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $sessionUser, $address, $street, $barangay, $zipcode, $isDefault);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Address added successfully']);
    } else {
        throw new Exception('Error adding address: ' . $stmt->error);
    }

    $stmt->close();
    $conn->close();

} catch (Exception $e) {
    // Catch any error and return it as JSON
    http_response_code(500); // Internal Server Error
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>