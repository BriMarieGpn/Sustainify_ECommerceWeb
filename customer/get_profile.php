<?php
session_start();
header('Content-Type: application/json');

// Default response if not logged in
$response = [
    'username' => 'Guest',
    'firstname' => '',
    'lastname' => '',
    'email' => '',
    'phone' => '',
    'gender' => '',
    'birthdate' => '',   // ISO format yyyy-mm-dd
    'profile_pic' => 'uploads/profile/default.png'
];

if (!isset($_SESSION['username'])) {
    echo json_encode($response);
    exit();
}

$servername = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "sustainify";

$conn = new mysqli($servername, $dbuser, $dbpass, $dbname);

if ($conn->connect_error) {
    echo json_encode($response);
    exit();
}

$sessionUser = $_SESSION['username'];

$sql = "SELECT username, firstname, lastname, email, phone, gender, birthdate, profile_pic 
        FROM user_basic 
        WHERE username = ? 
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $sessionUser);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    // Compose birthdate in ISO format yyyy-mm-dd if possible
    $birthdate = '';
    if (!empty($row['birthdate'])) {
        $d = date_create($row['birthdate']);
        if ($d) {
            $birthdate = date_format($d, 'Y-m-d');
        }
    }

    $response = [
        'username' => $row['username'],
        'firstname' => $row['firstname'] ?? '',
        'lastname' => $row['lastname'] ?? '',
        'email' => $row['email'] ?? '',
        'phone' => $row['phone'] ?? '',
        'gender' => $row['gender'] ?? '',
        'birthdate' => $birthdate,
        'profile_pic' => !empty($row['profile_pic']) ? 'uploads/profile/' . $row['profile_pic'] : 'uploads/profile/default.png'
    ];
}

$stmt->close();
$conn->close();

echo json_encode($response);
?>