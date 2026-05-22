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
    header('Location: login.php');
    exit;
}

// Get user information
 $user_id = $_SESSION['user_id'];
 $sql = "SELECT * FROM user_basic WHERE id = $user_id";
 $user_result = $conn->query($sql);
 $user = null;
if ($user_result->num_rows > 0) {
    $user = $user_result->fetch_assoc();
}

// Get cart items
 $cart_items = [];
 $total_price = 0;
 $total_shipping = 0;

 $sql = "SELECT c.id as cart_id, c.quantity, p.* FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = $user_id";
 $result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $cart_items[] = $row;
        $total_price += $row['price'] * $row['quantity'];
        $total_shipping += $row['shipping_cost'] * $row['quantity'];
    }
}

 $conn->close();

// If cart is empty, redirect to cart page
if (empty($cart_items)) {
    header('Location: cart.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Sustainify - Checkout</title>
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
        max-width: 1200px;
        margin: 20px auto;
        padding: 0 20px;
    }
    
    .checkout-title {
        font-size: 24px;
        font-weight: bold;
        color: #4a6f12;
        margin-bottom: 20px;
        text-align: center;
    }
    
    .checkout-container {
        display: flex;
        gap: 30px;
    }
    
    .checkout-form {
        flex: 2;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .order-summary {
        flex: 1;
        background-color: #fff;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        height: fit-content;
    }
    
    .form-section {
        background-color: #fff;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .section-title {
        font-size: 18px;
        font-weight: bold;
        color: #4a6f12;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }
    
    .form-group {
        margin-bottom: 15px;
    }
    
    .form-row {
        display: flex;
        gap: 15px;
    }
    
    .form-row .form-group {
        flex: 1;
    }
    
    label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        color: #4a6f12;
    }
    
    input, select, textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
        box-sizing: border-box;
    }
    
    input:focus, select:focus, textarea:focus {
        outline: none;
        border-color: #84a633;
    }
    
    .cart-item {
        display: flex;
        gap: 15px;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }
    
    .cart-item:last-child {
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
    
    .payment-methods {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    
    .payment-method {
        display: flex;
        align-items: center;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        cursor: pointer;
    }
    
    .payment-method:hover {
        border-color: #84a633;
    }
    
    .payment-method input[type="radio"] {
        width: auto;
        margin-right: 10px;
    }
    
    .payment-logo {
        width: 40px;
        height: 25px;
        margin-right: 10px;
        object-fit: contain;
    }
    
    .place-order-btn {
        background-color: #84a633;
        color: white;
        border: none;
        padding: 15px 20px;
        font-size: 16px;
        font-weight: bold;
        border-radius: 4px;
        cursor: pointer;
        width: 100%;
        margin-top: 20px;
    }
    
    .place-order-btn:hover {
        background-color: #6b8529;
    }
    
    .back-button {
        background-color: #e6e7d4;
        color: #4a6f12;
        border: 1px solid #4a6f12;
        padding: 8px 15px;
        font-size: 14px;
        border-radius: 4px;
        cursor: pointer;
        margin-bottom: 20px;
    }
    
    .back-button:hover {
        background-color: #d4d5c2;
    }
    
    .error-message {
        color: #f44336;
        font-size: 12px;
        margin-top: 5px;
        display: none;
    }
    
    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 4px;
        color: white;
        font-weight: bold;
        z-index: 1000;
        display: none;
    }
    
    .success {
        background-color: #4CAF50;
    }
    
    .error {
        background-color: #f44336;
    }
</style>
</head>
<body>
<header>
    <div class="header-container">
        <div class="logo-box" onclick="window.location.href='Homepage.html'">
            <img src="Logo.png" alt="Sustainify Logo">
        </div>
        <div class="header-title" onclick="window.location.href='Homepage.html'">Sustainify</div>
    </div>
    <button class="back-button" onclick="window.location.href='cart.php'">← Back to Cart</button>
</header>

<div class="container">
    <h1 class="checkout-title">Checkout</h1>
    
    <div class="checkout-container">
        <div class="checkout-form">
            <form id="checkoutForm">
                <div class="form-section">
                    <h2 class="section-title">Shipping Information</h2>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="firstname">First Name</label>
                            <input type="text" id="firstname" name="firstname" value="<?php echo htmlspecialchars($user['firstname'] ?? ''); ?>" required>
                            <div class="error-message" id="firstname-error"></div>
                        </div>
                        <div class="form-group">
                            <label for="lastname">Last Name</label>
                            <input type="text" id="lastname" name="lastname" value="<?php echo htmlspecialchars($user['lastname'] ?? ''); ?>" required>
                            <div class="error-message" id="lastname-error"></div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                        <div class="error-message" id="email-error"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['cellphone'] ?? ''); ?>" required>
                        <div class="error-message" id="phone-error"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Street Address</label>
                        <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>" required>
                        <div class="error-message" id="address-error"></div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="barangay">Barangay</label>
                            <input type="text" id="barangay" name="barangay" value="<?php echo htmlspecialchars($user['barangay'] ?? ''); ?>" required>
                            <div class="error-message" id="barangay-error"></div>
                        </div>
                        <div class="form-group">
                            <label for="zipcode">Zip Code</label>
                            <input type="text" id="zipcode" name="zipcode" value="<?php echo htmlspecialchars($user['zipcode'] ?? ''); ?>" required>
                            <div class="error-message" id="zipcode-error"></div>
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h2 class="section-title">Payment Method</h2>
                    
                    <div class="payment-methods">
                        <div class="payment-method">
                            <input type="radio" id="gcash" name="payment_method" value="gcash" checked>
                            <img src="logo2.webp" alt="GCash" class="payment-logo">
                            <label for="gcash">GCash</label>
                        </div>
                        
                        <div class="payment-method">
                            <input type="radio" id="cod" name="payment_method" value="cod">
                            <label for="cod">Cash on Delivery</label>
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h2 class="section-title">Order Notes (Optional)</h2>
                    <div class="form-group">
                        <textarea id="order_notes" name="order_notes" rows="4" placeholder="Special instructions for delivery..."></textarea>
                    </div>
                </div>
            </form>
        </div>
        
        <div class="order-summary">
            <h2 class="section-title">Order Summary</h2>
            
            <div class="order-items">
                <?php foreach ($cart_items as $item): ?>
                    <div class="cart-item">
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
            </div>
            
            <div class="summary-row">
                <span>Subtotal:</span>
                <span>₱<?php echo number_format($total_price, 2); ?></span>
            </div>
            <div class="summary-row">
                <span>Shipping:</span>
                <span>₱<?php echo number_format($total_shipping, 2); ?></span>
            </div>
            <div class="summary-row summary-total">
                <span>Total:</span>
                <span>₱<?php echo number_format($total_price + $total_shipping, 2); ?></span>
            </div>
            
            <button class="place-order-btn" onclick="placeOrder()">Place Order</button>
        </div>
    </div>
</div>

<div id="notification" class="notification"></div>

<script>
// Function to place order
function placeOrder() {
    // Clear previous error messages
    document.querySelectorAll('.error-message').forEach(el => el.style.display = 'none');
    
    // Validate form
    const form = document.getElementById('checkoutForm');
    const formData = new FormData(form);
    
    let isValid = true;
    
    // Check required fields
    const requiredFields = ['firstname', 'lastname', 'email', 'phone', 'address', 'barangay', 'zipcode'];
    requiredFields.forEach(field => {
        const input = document.getElementById(field);
        const error = document.getElementById(field + '-error');
        
        if (!input.value.trim()) {
            error.textContent = 'This field is required';
            error.style.display = 'block';
            isValid = false;
        }
    });
    
    // Validate email
    const email = document.getElementById('email');
    const emailError = document.getElementById('email-error');
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    
    if (email.value && !emailRegex.test(email.value)) {
        emailError.textContent = 'Please enter a valid email address';
        emailError.style.display = 'block';
        isValid = false;
    }
    
    if (!isValid) {
        showNotification('Please fill in all required fields correctly', 'error');
        return;
    }
    
    // Prepare order data
    const orderData = {
        firstname: formData.get('firstname'),
        lastname: formData.get('lastname'),
        email: formData.get('email'),
        phone: formData.get('phone'),
        address: formData.get('address'),
        barangay: formData.get('barangay'),
        zipcode: formData.get('zipcode'),
        payment_method: formData.get('payment_method'),
        order_notes: formData.get('order_notes')
    };
    
    // Send order to server
    fetch('process_order.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(orderData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Order placed successfully!', 'success');
            setTimeout(() => {
                window.location.href = 'order_confirmation.php?order_id=' + data.order_id;
            }, 2000);
        } else {
            showNotification(data.message || 'Error placing order', 'error');
        }
    })
    .catch(error => {
        console.error('Error placing order:', error);
        showNotification('Error placing order', 'error');
    });
}

// Function to show notification
function showNotification(message, type) {
    const notification = document.getElementById('notification');
    notification.textContent = message;
    notification.className = 'notification ' + type;
    notification.style.display = 'block';
    
    setTimeout(() => {
        notification.style.display = 'none';
    }, 3000);
}

// Add click event to payment methods
document.querySelectorAll('.payment-method').forEach(method => {
    method.addEventListener('click', function() {
        const radio = this.querySelector('input[type="radio"]');
        radio.checked = true;
    });
});
</script>

</body>
</html>