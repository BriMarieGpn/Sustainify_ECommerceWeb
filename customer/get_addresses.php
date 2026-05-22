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

 $sessionUser = $_SESSION['username'];

// Get addresses from database
 $sql = "SELECT id, address, street, barangay, zipcode, is_default 
        FROM addresses 
        WHERE username = ? 
        ORDER BY is_default DESC";

 $stmt = $conn->prepare($sql);
 $stmt->bind_param("s", $sessionUser);
 $stmt->execute();
 $result = $stmt->get_result();

 $addresses = [];
while ($row = $result->fetch_assoc()) {
    $addresses[] = $row;
}

echo json_encode(['success' => true, 'addresses' => $addresses]);

 $stmt->close();
 $conn->close();
?>