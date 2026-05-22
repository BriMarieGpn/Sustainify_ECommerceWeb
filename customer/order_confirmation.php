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

// Get order ID from URL
 $order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if ($order_id <= 0) {
    header('Location: customer/Homepage.html');
    exit;
}

// Get order details
 $sql = "SELECT o.*, u.username FROM orders o 
        JOIN user_basic u ON o.user_id = u.id 
        WHERE o.id = $order_id AND o.user_id = ?";
 $stmt = $conn->prepare($sql);
 $stmt->bind_param("i", $_SESSION['user_id']);
 $stmt->execute();
 $result = $stmt->get_result();

 $order = null;
if ($result->num_rows > 0) {
    $order = $result->fetch_assoc();
}

// If order not found, redirect to homepage
if (!$order) {
    header('Location: customer/Homepage.html');
    exit;
}

// Get order items
 $sql = "SELECT oi.*, p.name, p.image, p.shop_name FROM order_items oi 
        JOIN products p ON oi.product_id = p.id 
        WHERE oi.order_id = $order_id";
 $result = $conn->query($sql);

 $order_items = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $order_items[] = $row;
    }
}

 $conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Sustainify - Order Confirmation</title>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f9f9f9;
        color: #333;
    }
    
    header {
        background: #e6e7d4;
        padding: 10px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #e6e7d4;
    }
    
    .logo-box {
        width: 40px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        cursor: pointer;
    }
    
    .logo-box img {
        width: 150%;
        height: 150%;
        object-fit: contain;
    }
    
    .header-title {
        font-size: 24px;
        font-weight: bold;
        margin-left: 10px;
        color: #4a6f12;
        cursor: pointer;
    }
    
    .header-container {
        display: flex;
        align-items: center;
    }
    
    .container {
        max-width: 800px;
        margin: 20px auto;
        padding: 0 20px;
    }
    
    .confirmation-card {
        background-color: #fff;
        border-radius: 8px;
        padding: 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        text-align: center;
    }
    
    .success-icon {
        font-size: 60px;
        color: #4CAF50;
        margin-bottom: 20px;
    }
    
    .confirmation-title {
        font-size: 28px;
        font-weight: bold;
        color: #4a6f12;
        margin-bottom: 10px;
    }
    
    .order-number {
        font-size: 18px;
        color: #666;
        margin-bottom: 30px;
    }
    
    .order-details {
        background-color: #f9f9f9;
        border-radius: 8px;
        padding: 20px;
        margin-top: 30px;
        text-align: left;
    }
    
    .section-title {
        font-size: 18px;
        font-weight: bold;
        color: #4a6f12;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }
    
    .info-row {
        display: flex;
        margin-bottom: 10px;
    }
    
    .info-label {
        font-weight: bold;
        width: 120px;
        color: #4a6f12;
    }
    
    .order-item {
        display: flex;
        gap: 15px;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }
    
    .order-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .item-image {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 4px;
    }
    
    .item-details {
        flex: 1;
    }
    
    .item-name {
        font-size: 14px;
        font-weight: bold;
        margin-bottom: 3px;
        color: #4a6f12;
    }
    
    .item-shop {
        font-size: 12px;
        color: #666;
        margin-bottom: 3px;
        display: flex;
        align-items: center;
    }
    
    .item-shop::before {
        content: "🏪";
        margin-right: 3px;
    }
    
    .item-price {
        font-size: 14px;
        margin-bottom: 3px;
    }
    
    .item-quantity {
        font-size: 12px;
        color: #666;
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
    }
    
    .summary-total {
        font-size: 18px;
        font-weight: bold;
        color: #4a6f12;
        border-top: 1px solid #eee;
        padding-top: 15px;
        margin-top: 15px;
    }
    
    .action-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        margin-top: 30px;
    }
    
    .btn {
        padding: 12px 20px;
        border: none;
        border-radius: 4px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }
    
    .btn-primary {
        background-color: #84a633;
        color: white;
    }
    
    .btn-primary:hover {
        background-color: #6b8529;
    }
    
    .btn-secondary {
        background-color: #e6e7d4;
        color: #4a6f12;
        border: 1px solid #4a6f12;
    }
    
    .btn-secondary:hover {
        background-color: #d4d5c2;
    }
</style>
</head>
<body>
<header>
    <div class="header-container">
        <div class="logo-box" onclick="window.location.href='customer/Homepage.html'">
            <img src="Logo.png" alt="Sustainify Logo">
        </div>
        <div class="header-title" onclick="window.location.href='customer/Homepage.html'">Sustainify</div>
    </div>
</header>

<div class="container">
    <div class="confirmation-card">
        <div class="success-icon">✓</div>
        <h1 class="confirmation-title">Order Confirmed!</h1>
        <p class="order-number">Order #<?php echo htmlspecialchars($order['order_number']); ?></p>
        
        <p>Thank you for your purchase! Your order has been successfully placed and will be processed shortly.</p>
        
        <div class="order-details">
            <h2 class="section-title">Order Information</h2>
            
            <div class="info-row">
                <div class="info-label">Order Number:</div>
                <div><?php echo htmlspecialchars($order['order_number']); ?></div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Date:</div>
                <div><?php echo date('F j, Y', strtotime($order['created_at'])); ?></div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Status:</div>
                <div><?php echo ucfirst(htmlspecialchars($order['status'])); ?></div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Payment Method:</div>
                <div><?php echo htmlspecialchars($order['payment_method']); ?></div>
            </div>
            
            <h2 class="section-title">Shipping Information</h2>
            
            <div class="info-row">
                <div class="info-label">Name:</div>
                <div><?php echo htmlspecialchars($order['firstname'] . ' ' . $order['lastname']); ?></div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Email:</div>
                <div><?php echo htmlspecialchars($order['email']); ?></div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Phone:</div>
                <div><?php echo htmlspecialchars($order['phone']); ?></div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Address:</div>
                <div><?php echo htmlspecialchars($order['address'] . ', ' . $order['barangay'] . ', ' . $order['zipcode']); ?></div>
            </div>
            
            <h2 class="section-title">Order Items</h2>
            
            <?php foreach ($order_items as $item): ?>
                <div class="order-item">
                    <img src="uploads/products/<?php echo !empty($item['image']) ? htmlspecialchars($item['image']) : 'Logo.png'; ?>" 
                         alt="<?php echo htmlspecialchars($item['name']); ?>" 
                         class="item-image"
                         onerror="this.src='Logo.png'">
                    <div class="item-details">
                        <div class="item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                        <div class="item-shop"><?php echo htmlspecialchars($item['shop_name']); ?></div>
                        <div class="item-price">₱<?php echo htmlspecialchars($item['price']); ?></div>
                        <div class="item-quantity">Quantity: <?php echo htmlspecialchars($item['quantity']); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <div class="summary-row">
                <span>Subtotal:</span>
                <span>₱<?php echo number_format($order['total_amount'], 2); ?></span>
            </div>
            <div class="summary-row">
                <span>Shipping:</span>
                <span>₱<?php echo number_format($order['shipping_amount'], 2); ?></span>
            </div>
            <div class="summary-row summary-total">
                <span>Total:</span>
                <span>₱<?php echo number_format($order['total_amount'] + $order['shipping_amount'], 2); ?></span>
            </div>
        </div>
        
        <div class="action-buttons">
            <a href="Homepage.html" class="btn btn-primary">Continue Shopping</a>
            <a href="mypurchases.html" class="btn btn-secondary">View My Orders</a>
        </div>
    </div>
</div>

</body>
</html>