<?php
// get_shop_info.php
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

// 3. Get Data
 $user_email = $_SESSION['username'];

// MODIFIED: Added 'profile_picture' to the SELECT statement
 $sql = "SELECT shop_name, shop_description, shop_email, shop_phone, shop_address, seller_type, last_name, first_name, middle_name, suffix, business_name, general_location, registered_address, zip_code, profile_picture FROM sellers WHERE email = ?";
 $stmt = $conn->prepare($sql);
if ($stmt === false) {
     http_response_code(500);
     echo json_encode(['success' => false, 'message' => 'Database query failed.']);
     exit();
}

 $stmt->bind_param("s", $user_email);
 $stmt->execute();
 $result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode(['success' => true, 'data' => $row]);
} else {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Seller information not found.']);
}

 $stmt->close();
 $conn->close();
?>