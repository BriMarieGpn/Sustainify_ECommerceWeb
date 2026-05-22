<?php
session_start();

// Database configuration
 $host = 'localhost';
 $username = 'root';
 $password = '';
 $database = 'sustainify';

// Create connection
 $conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Default response
 $response = ['count' => 0];

// Check if user is logged in
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    
    // Create cart table if it doesn't exist
    $createTableSQL = "CREATE TABLE IF NOT EXISTS cart (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        product_id INT NOT NULL,
        quantity INT NOT NULL DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES user_basic(id),
        FOREIGN KEY (product_id) REFERENCES products(id),
        UNIQUE KEY unique_user_product (user_id, product_id)
    )";
    $conn->query($createTableSQL);
    
    // Get cart item count
    $sql = "SELECT SUM(quantity) as total FROM cart WHERE user_id = $user_id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $response['count'] = (int)$row['total'];
    }
}

 $conn->close();

// Return response as JSON
header('Content-Type: application/json');
echo json_encode($response);
?>