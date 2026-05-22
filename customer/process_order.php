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
    $response = ['success' => false, 'message' => 'Please log in to place an order'];
    echo json_encode($response);
    exit;
}

// Get JSON data from request
 $data = json_decode(file_get_contents('php://input'), true);

// Validate required fields
 $required_fields = ['firstname', 'lastname', 'email', 'phone', 'address', 'barangay', 'zipcode'];
foreach ($required_fields as $field) {
    if (empty($data[$field])) {
        $response = ['success' => false, 'message' => 'Missing required field: ' . $field];
        echo json_encode($response);
        exit;
    }
}

// Create orders table if it doesn't exist
 $createOrdersTable = "CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    shipping_amount DECIMAL(10,2) NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    payment_method VARCHAR(50) NOT NULL,
    firstname VARCHAR(100) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    barangay VARCHAR(100) NOT NULL,
    zipcode VARCHAR(10) NOT NULL,
    order_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES user_basic(id)
)";
 $conn->query($createOrdersTable);

// Create order_items table if it doesn't exist
 $createOrderItemsTable = "CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
)";
 $conn->query($createOrderItemsTable);

// Get user's cart items
 $user_id = $_SESSION['user_id'];
 $sql = "SELECT c.product_id, c.quantity, p.price, p.shipping_cost FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = $user_id";
 $result = $conn->query($sql);

if ($result->num_rows === 0) {
    $response = ['success' => false, 'message' => 'Your cart is empty'];
    echo json_encode($response);
    exit;
}

// Calculate totals
 $total_amount = 0;
 $shipping_amount = 0;
 $cart_items = [];

while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $total_amount += $row['price'] * $row['quantity'];
    $shipping_amount += $row['shipping_cost'] * $row['quantity'];
}

// Generate unique order number
 $order_number = 'ORD' . date('Ymd') . rand(1000, 9999);

// Start transaction
 $conn->begin_transaction();

try {
    // Insert order
    $sql = "INSERT INTO orders (user_id, order_number, total_amount, shipping_amount, payment_method, 
            firstname, lastname, email, phone, address, barangay, zipcode, order_notes) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isddsssssssss", 
        $user_id, 
        $order_number, 
        $total_amount, 
        $shipping_amount,
        $data['payment_method'],
        $data['firstname'],
        $data['lastname'],
        $data['email'],
        $data['phone'],
        $data['address'],
        $data['barangay'],
        $data['zipcode'],
        $data['order_notes']
    );
    
    $stmt->execute();
    $order_id = $conn->insert_id;
    
    // Insert order items
    foreach ($cart_items as $item) {
        $sql = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                VALUES (?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiid", 
            $order_id, 
            $item['product_id'], 
            $item['quantity'], 
            $item['price']
        );
        
        $stmt->execute();
        
        // Update product stock
        $sql = "UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $item['quantity'], $item['product_id']);
        $stmt->execute();
    }
    
    // Clear cart
    $sql = "DELETE FROM cart WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    
    // Commit transaction
    $conn->commit();
    
    $response = [
        'success' => true, 
        'message' => 'Order placed successfully',
        'order_id' => $order_id,
        'order_number' => $order_number
    ];
    
} catch (Exception $e) {
    // Rollback transaction
    $conn->rollback();
    
    $response = [
        'success' => false, 
        'message' => 'Error placing order: ' . $e->getMessage()
    ];
}

 $conn->close();

// Return response as JSON
header('Content-Type: application/json');
echo json_encode($response);
?>