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

// Get JSON data from request
 $data = json_decode(file_get_contents('php://input'), true);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $response = ['success' => false, 'message' => 'Please log in to update your cart'];
    echo json_encode($response);
    exit;
}

// Get cart ID and quantity from request
 $cart_id = isset($data['cart_id']) ? (int)$data['cart_id'] : 0;
 $quantity = isset($data['quantity']) ? (int)$data['quantity'] : 0;

if ($cart_id <= 0 || $quantity <= 0) {
    $response = ['success' => false, 'message' => 'Invalid cart item or quantity'];
    echo json_encode($response);
    exit;
}

// Get product ID and stock from cart
 $user_id = $_SESSION['user_id'];
 $sql = "SELECT c.product_id, p.stock_quantity FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.id = $cart_id AND c.user_id = $user_id";
 $result = $conn->query($sql);

if ($result->num_rows === 0) {
    $response = ['success' => false, 'message' => 'Cart item not found'];
    echo json_encode($response);
    exit;
}

 $item = $result->fetch_assoc();

if ($item['stock_quantity'] < $quantity) {
    $response = ['success' => false, 'message' => 'Not enough stock available'];
    echo json_encode($response);
    exit;
}

// Update cart item quantity
 $sql = "UPDATE cart SET quantity = $quantity WHERE id = $cart_id AND user_id = $user_id";

if ($conn->query($sql) === TRUE) {
    $response = ['success' => true, 'message' => 'Cart updated'];
} else {
    $response = ['success' => false, 'message' => 'Error updating cart'];
}

 $conn->close();

// Return response as JSON
header('Content-Type: application/json');
echo json_encode($response);
?>