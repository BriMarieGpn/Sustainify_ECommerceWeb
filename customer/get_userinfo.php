<?php
session_start();
header('Content-Type: application/json');

// Default output if no session
 $response = [
    'username' => 'Guest',
    'profile_pic' => 'default.png'
];

// If user is NOT logged in
if (!isset($_SESSION['username'])) {
    echo json_encode($response);
    exit();
}

// Database connection
 $servername = "localhost";
 $dbuser = "root";
 $dbpass = "";
 $dbname = "sustainify"; // Changed from "e_commerse1" to "sustainify" to match your file

 $conn = new mysqli($servername, $dbuser, $dbpass, $dbname);

// Connection error fallback
if ($conn->connect_error) {
    echo json_encode($response);
    exit();
}

// The username stored from login
 $sessionUser = $_SESSION['username'];

// Query to get username and profile_pic
 $sql = "SELECT username, profile_pic FROM user_basic WHERE username = ? LIMIT 1";
 $stmt = $conn->prepare($sql);
 $stmt->bind_param("s", $sessionUser);
 $stmt->execute();
 $result = $stmt->get_result();

// If user found → fetch data
if ($row = $result->fetch_assoc()) {
    $response['username'] = $row['username'];
    
    // Check if profile_pic exists and is not empty
    if (!empty($row['profile_pic']) && $row['profile_pic'] != 'default.png') {
        $response['profile_pic'] = $row['profile_pic'];
    } else {
        $response['profile_pic'] = 'default.png';
    }
}

 $stmt->close();
 $conn->close();

// Return JSON
echo json_encode($response);
?>