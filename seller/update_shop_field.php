<?php
// update_shop_field.php

session_start();
header('Content-Type: application/json');

// 1. Authorization Check
if (!isset($_SESSION['username'])) {
    http_response_code(401);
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
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
    exit();
}

// 3. Check request method and get data
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit();
}

 $user_email = $_SESSION['username'];
 $field = $_POST['field'] ?? null;
 $value = $_POST['value'] ?? null;

if (!$field) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Field name not provided.']);
    exit();
}

// 4. Whitelist allowed fields to prevent SQL injection
 $allowed_fields = [
    'shop_name', 'shop_description', 'shop_email', 'shop_phone', 'shop_address', 
    'seller_type', 'last_name', 'first_name', 'middle_name', 'suffix', 
    'business_name', 'general_location', 'registered_address', 'zip_code'
];

if (!in_array($field, $allowed_fields)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid field specified.']);
    exit();
}

// 5. Prepare and execute the update statement dynamically
 $sql = "UPDATE sellers SET $field = ? WHERE email = ?";
 $stmt = $conn->prepare($sql);

if ($stmt === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database query preparation failed.']);
    exit();
}

// 'ss' indicates both parameters are strings. Adjust if a field is numeric (e.g., 'i' for integer).
 $stmt->bind_param("ss", $value, $user_email);
 $success = $stmt->execute();

// 6. Send response
if ($success) {
    echo json_encode(['success' => true, 'message' => 'Field updated successfully.']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to update field.']);
}

// 7. Close connections
 $stmt->close();
 $conn->close();

?>