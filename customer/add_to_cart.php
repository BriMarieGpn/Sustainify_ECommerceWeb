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

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $response = ['success' => false, 'message' => 'Please log in to add items to your cart'];
    echo json_encode($response);
    exit;
}

// Get product ID and quantity from request
 $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
 $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

if ($product_id <= 0 || $quantity <= 0) {
    $response = ['success' => false, 'message' => 'Invalid product or quantity'];
    echo json_encode($response);
    exit;
}

// Check if product exists and get stock
 $sql = "SELECT stock_quantity FROM products WHERE id = $product_id";
 $result = $conn->query($sql);

if ($result->num_rows === 0) {
    $response = ['success' => false, 'message' => 'Product not found'];
    echo json_encode($response);
    exit;
}

 $product = $result->fetch_assoc();
if ($product['stock_quantity'] < $quantity) {
    $response = ['success' => false, 'message' => 'Not enough stock available'];
    echo json_encode($response);
    exit;
}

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

// Check if item already exists in cart
 $user_id = $_SESSION['user_id'];
 $sql = "SELECT id, quantity FROM cart WHERE user_id = $user_id AND product_id = $product_id";
 $result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Update existing cart item
    $cart_item = $result->fetch_assoc();
    $new_quantity = $cart_item['quantity'] + $quantity;
    
    // Check if new quantity exceeds stock
    if ($product['stock_quantity'] < $new_quantity) {
        $response = ['success' => false, 'message' => 'Not enough stock available'];
        echo json_encode($response);
        exit;
    }
    
    $cart_id = $cart_item['id'];
    $sql = "UPDATE cart SET quantity = $new_quantity WHERE id = $cart_id";
} else {
    // Add new item to cart
    $sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, $quantity)";
}

if ($conn->query($sql) === TRUE) {
    $response = ['success' => true, 'message' => 'Product added to cart'];
} else {
    $response = ['success' => false, 'message' => 'Error adding product to cart'];
}

 $conn->close();

// Return response as JSON
header('Content-Type: application/json');
echo json_encode($response);
?>