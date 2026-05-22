<?php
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

// Get parameters from request
 $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
 $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 12;
 $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

// Build query based on whether there's a search term
if (!empty($search)) {
    $sql = "SELECT id, name, price, image FROM products WHERE name LIKE '%$search%' OR category LIKE '%$search%' OR brand LIKE '%$search%' ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
} else {
    $sql = "SELECT id, name, price, image FROM products ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
}

 $result = $conn->query($sql);

// Store products in an array
 $products = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

 $conn->close();

// Return products as JSON
header('Content-Type: application/json');
echo json_encode(['products' => $products]);
?>