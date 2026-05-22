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

// Get cart items
 $cart_items = [];
 $total_price = 0;
 $total_shipping = 0;

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    
    // Get cart items with product details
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
}

 $conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Sustainify - Shopping Cart</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=stylesheet" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* Reset and base styles */
    * {
        color: #2e3a2f !important;
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Roboto', Arial, sans-serif;
    }

    body {
        background: #f0faf0;
        overflow-x: hidden;
    }

    /* Animation keyframes */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    @keyframes slideDown {
        from { 
            opacity: 0;
            transform: translateY(-20px);
        }
        to { 
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes slideUp {
        from { 
            opacity: 0;
            transform: translateY(20px);
        }
        to { 
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }

    /* Header styles - matching homepage */
    header {
        background: #a5d6a7;
        padding: 10px 20px;
        display: flex;
        flex-direction: column;
        gap: 5px;
        border-bottom: 1px solid #8bc34a;
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
        animation: slideDown 0.5s ease;
    }

    .header-row1 {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header-row1 .start-follow {
        font-size: 14px;
        font-weight: 500;
        transition: color 0.3s ease;
    }
    
    .header-row1 .start-follow:hover {
        color: #145214 !important;
    }

    .header-row1 .username-dawg {
        display: flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        padding: 5px 10px;
        border-radius: 20px;
        transition: background-color 0.3s ease;
    }
    
    .header-row1 .username-dawg:hover {
        background-color: rgba(255, 255, 255, 0.3);
    }

    .header-row2 {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .logo-box {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        cursor: pointer;
        transition: transform 0.3s ease;
    }
    
    .logo-box:hover {
        transform: scale(1.05);
    }

    .logo-box img {
        width: 80%;
        height: 80%;
        object-fit: contain;
    }

    .header-title {
        font-size: 24px;
        font-weight: bold;
        margin-left: 10px;
        font-family: 'Montserrat', sans-serif;
        cursor: pointer;
        transition: color 0.3s ease;
    }
    
    .header-title:hover {
        color: #145214 !important;
    }

    .searchbar {
        flex: 1;
        display: flex;
        margin-left: 20px;
        margin-right: 20px;
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transition: box-shadow 0.3s ease;
    }
    
    .searchbar:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .searchbar input {
        flex: 1;
        padding: 12px 15px;
        border: none;
        background: white;
        font-size: 14px;
        outline: none;
    }

    .searchbar button {
        padding: 12px 20px;
        border: none;
        background: #4caf50;
        cursor: pointer;
        color: white;
        font-weight: bold;
        transition: background-color 0.3s ease;
    }
    
    .searchbar button:hover {
        background: #388e3c;
    }

    /* Fixed cart icon styling */
    .cart-container {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: transform 0.3s ease;
    }
    
    .cart-container:hover {
        transform: scale(1.1);
    }
    
    .cart-icon {
        font-size: 24px;
        background: #28bb2d;
        color: white !important;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 6px rgba(76, 175, 80, 0.4);
        transition: box-shadow 0.3s ease;
    }
    
    .cart-container:hover .cart-icon {
        box-shadow: 0 6px 10px rgba(76, 175, 80, 0.7);
    }
    
    .cart-count {
        position: absolute;
        top: -5px;
        right: -5px;
        background: #ff5252;
        color: white !important;
        font-size: 11px;
        font-weight: bold;
        min-width: 18px;
        height: 18px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 4px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        animation: pulse 2s infinite;
    }

    /* Breadcrumb navigation */
    .breadcrumb {
        padding: 15px 20px;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        color: #4a6f12 !important;
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .breadcrumb a {
        color: #4a6f12 !important;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .breadcrumb a:hover {
        color: #145214 !important;
        text-decoration: underline;
    }
    
    .breadcrumb .separator {
        color: #8bc34a !important;
    }

    /* Main content styles */
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px 40px;
        animation: fadeIn 0.7s ease;
    }
    
    .page-title {
        font-size: 28px;
        font-weight: 700;
        margin: 20px 0;
        font-family: 'Montserrat', sans-serif;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .page-title i {
        color: #4caf50 !important;
    }
    
    .cart-container {
        display: flex;
        gap: 30px;
    }
    
    .cart-items {
        flex: 2;
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
    }
    
    .cart-summary {
        flex: 1;
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        height: fit-content;
        position: sticky;
        top: 20px;
    }
    
    .section-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f0f0f0;
        font-family: 'Montserrat', sans-serif;
    }
    
    .cart-item {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid #f0f0f0;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 8px;
        padding: 15px;
    }
    
    .cart-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }
    
    .cart-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .item-image {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
        cursor: pointer;
    }
    
    .item-image:hover {
        transform: scale(1.05);
    }
    
    .item-details {
        flex: 1;
    }
    
    .item-name {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 5px;
        color: #2e3a2f !important;
        font-family: 'Montserrat', sans-serif;
        transition: color 0.3s ease;
    }
    
    .item-name:hover {
        color: #4caf50 !important;
    }
    
    .item-shop {
        font-size: 14px;
        color: #666 !important;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .item-shop i {
        color: #4caf50 !important;
    }
    
    .item-price {
        font-size: 18px;
        font-weight: 700;
        color: #4caf50 !important;
        margin-bottom: 15px;
    }
    
    .item-actions {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .quantity-control {
        display: flex;
        align-items: center;
        border: 1px solid #e0e0e0;
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }
    
    .quantity-btn {
        width: 36px;
        height: 36px;
        background: #f5f5f5;
        border: none;
        cursor: pointer;
        font-size: 16px;
        transition: background 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #2e3a2f !important;
    }
    
    .quantity-btn:hover {
        background: #e0e0e0;
    }
    
    .quantity-input {
        width: 50px;
        height: 36px;
        text-align: center;
        border: none;
        font-weight: 500;
        font-size: 16px;
        background: white;
    }
    
    .remove-btn {
        background: #f5f5f5;
        color: #ff5252 !important;
        border: 1px solid #ff5252;
        padding: 8px 15px;
        border-radius: 30px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .remove-btn:hover {
        background: #ff5252;
        color: white !important;
        transform: translateY(-2px);
        box-shadow: 0 3px 8px rgba(255, 82, 82, 0.3);
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
        font-size: 16px;
    }
    
    .summary-row.total {
        font-size: 18px;
        font-weight: 700;
        color: #2e3a2f !important;
        border-top: 1px solid #f0f0f0;
        padding-top: 15px;
        margin-top: 15px;
    }
    
    .checkout-btn {
        background: #4caf50;
        color: white !important;
        border: none;
        padding: 15px 20px;
        font-size: 16px;
        font-weight: 600;
        border-radius: 30px;
        cursor: pointer;
        width: 100%;
        margin-top: 20px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 8px rgba(76, 175, 80, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    
    .checkout-btn:hover {
        background: #388e3c;
        transform: translateY(-3px);
        box-shadow: 0 6px 12px rgba(76, 175, 80, 0.4);
    }
    
    .continue-shopping {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: 15px;
        color: #4caf50 !important;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s ease;
    }
    
    .continue-shopping:hover {
        color: #388e3c !important;
    }
    
    .empty-cart {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        animation: fadeIn 0.7s ease;
    }
    
    .empty-cart-icon {
        font-size: 64px;
        color: #e0e0e0 !important;
        margin-bottom: 20px;
    }
    
    .empty-cart h2 {
        font-size: 24px;
        margin-bottom: 15px;
        color: #2e3a2f !important;
        font-family: 'Montserrat', sans-serif;
    }
    
    .empty-cart p {
        font-size: 16px;
        color: #666 !important;
        margin-bottom: 25px;
    }
    
    .shop-now-btn {
        background: #4caf50;
        color: white !important;
        border: none;
        padding: 12px 25px;
        font-size: 16px;
        font-weight: 600;
        border-radius: 30px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 8px rgba(76, 175, 80, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .shop-now-btn:hover {
        background: #388e3c;
        transform: translateY(-3px);
        box-shadow: 0 6px 12px rgba(76, 175, 80, 0.4);
    }
    
    /* Notification styles */
    .notification {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: #4caf50;
        color: white !important;
        padding: 15px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        z-index: 1000;
        display: flex;
        align-items: center;
        gap: 10px;
        animation: slideUp 0.3s ease;
        max-width: 300px;
    }
    
    .notification.error {
        background: #ff5252;
    }
    
    .notification i {
        font-size: 20px;
    }
    
    /* Responsive adjustments */
    @media (max-width: 992px) {
        .cart-container {
            flex-direction: column;
        }
        
        .cart-summary {
            position: static;
        }
    }
    
    @media (max-width: 768px) {
        .header-row2 {
            flex-direction: column;
        }
        
        .searchbar {
            width: 100%;
            margin: 10px 0;
        }
        
        .cart-item {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        
        .item-actions {
            width: 100%;
            justify-content: center;
        }
    }
    
    @media (max-width: 480px) {
        .page-title {
            font-size: 24px;
        }
        
        .cart-items, .cart-summary {
            padding: 15px;
        }
        
        .item-image {
            width: 80px;
            height: 80px;
        }
    }
</style>
</head>
<body>

<header>
    <div class="header-row1">
        <div class="start-follow">Start Selling | Follow us on</div>
        <div class="username-dawg" aria-label="User profile" onclick="window.location.href='My Account.html'">
            <div role="img" aria-label="User icon" onclick="window.location.href='My Account.html'">👤</div>
            <p>Buyer</p>
        </div>
    </div>

    <div class="header-row2">
        <div style="display:flex;align-items:center;">
            <div class="logo-box" onclick="window.location.href='Homepage.html'">
                <img src="Logo.png" alt="Sustainify Logo">
            </div>
            <div class="header-title" onclick="window.location.href='Homepage.html'">Sustainify</div>
        </div>
        <div class="searchbar">
            <input type="text" placeholder="Search...">
            <button>Search</button>
        </div>
        <div class="cart-container" aria-label="Shopping cart" onclick="window.location.href='cart.php'">
            <div class="cart-icon">🛒</div>
            <div class="cart-count" id="cartCount">0</div>
        </div>
    </div>
</header>

<!-- Breadcrumb navigation -->
<div class="breadcrumb">
    <a href="Homepage.html">Home</a>
    <span class="separator">›</span>
    <span>Shopping Cart</span>
</div>

<div class="container">
    <h1 class="page-title">
        <i class="fas fa-shopping-cart"></i>
        Shopping Cart
    </h1>
    
    <?php if (empty($cart_items)): ?>
        <div class="empty-cart">
            <div class="empty-cart-icon">
                <i class="fas fa-shopping-basket"></i>
            </div>
            <h2>Your cart is empty</h2>
            <p>Add some products to your cart to see them here.</p>
            <a href="Homepage.html" class="shop-now-btn">
                <i class="fas fa-arrow-left"></i>
                Continue Shopping
            </a>
        </div>
    <?php else: ?>
        <div class="cart-container">
            <div class="cart-items">
                <h2 class="section-title">Cart Items (<?php echo count($cart_items); ?>)</h2>
                <?php foreach ($cart_items as $item): ?>
                    <div class="cart-item" data-cart-id="<?php echo $item['cart_id']; ?>">
                        <img src="uploads/products/<?php echo !empty($item['image']) ? htmlspecialchars($item['image']) : 'Logo.png'; ?>" 
                             alt="<?php echo htmlspecialchars($item['name']); ?>" 
                             class="item-image"
                             onerror="this.src='Logo.png'">
                        <div class="item-details">
                            <h3 class="item-name"><?php echo htmlspecialchars($item['name']); ?></h3>
                            <div class="item-shop">
                                <i class="fas fa-store"></i>
                                <?php echo htmlspecialchars($item['shop_name']); ?>
                            </div>
                            <div class="item-price">₱<?php echo number_format($item['price'], 2); ?></div>
                            <div class="item-actions">
                                <div class="quantity-control">
                                    <button class="quantity-btn" onclick="updateQuantity(<?php echo $item['cart_id']; ?>, -1)">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="text" class="quantity-input" value="<?php echo $item['quantity']; ?>" readonly>
                                    <button class="quantity-btn" onclick="updateQuantity(<?php echo $item['cart_id']; ?>, 1)">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                <button class="remove-btn" onclick="removeFromCart(<?php echo $item['cart_id']; ?>)">
                                    <i class="fas fa-trash-alt"></i>
                                    Remove
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="cart-summary">
                <h2 class="section-title">Order Summary</h2>
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span>₱<?php echo number_format($total_price, 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Shipping:</span>
                    <span>₱<?php echo number_format($total_shipping, 2); ?></span>
                </div>
                <div class="summary-row total">
                    <span>Total:</span>
                    <span>₱<?php echo number_format($total_price + $total_shipping, 2); ?></span>
                </div>
                <button class="checkout-btn" onclick="checkout()">
                    <i class="fas fa-lock"></i>
                    Proceed to Checkout
                </button>
                <a href="Homepage.html" class="continue-shopping">
                    <i class="fas fa-arrow-left"></i>
                    Continue Shopping
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
// Function to update quantity
function updateQuantity(cartId, change) {
    const cartItem = document.querySelector(`[data-cart-id="${cartId}"]`);
    const quantityInput = cartItem.querySelector('.quantity-input');
    let newQuantity = parseInt(quantityInput.value) + change;
    
    if (newQuantity < 1) {
        removeFromCart(cartId);
        return;
    }
    
    // Add loading animation
    cartItem.style.opacity = '0.7';
    
    fetch('update_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            cart_id: cartId,
            quantity: newQuantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            quantityInput.value = newQuantity;
            updateSummary();
            updateCartCount();
            showNotification('Cart updated successfully');
        } else {
            showNotification(data.message, true);
        }
        cartItem.style.opacity = '1';
    })
    .catch(error => {
        console.error('Error updating cart:', error);
        showNotification('Error updating cart', true);
        cartItem.style.opacity = '1';
    });
}

// Function to remove from cart
function removeFromCart(cartId) {
    if (confirm('Are you sure you want to remove this item from your cart?')) {
        const cartItem = document.querySelector(`[data-cart-id="${cartId}"]`);
        
        // Add removal animation
        cartItem.style.transform = 'translateX(100%)';
        cartItem.style.opacity = '0';
        cartItem.style.transition = 'transform 0.3s ease, opacity 0.3s ease';
        
        fetch('remove_from_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                cart_id: cartId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                setTimeout(() => {
                    cartItem.remove();
                    updateSummary();
                    updateCartCount();
                    
                    // Check if cart is empty
                    const cartItems = document.querySelectorAll('.cart-item');
                    if (cartItems.length === 0) {
                        location.reload();
                    }
                }, 300);
                showNotification('Item removed from cart');
            } else {
                showNotification(data.message, true);
            }
        })
        .catch(error => {
            console.error('Error removing from cart:', error);
            showNotification('Error removing item from cart', true);
        });
    }
}

// Function to update order summary
function updateSummary() {
    // This would typically be done server-side for accuracy
    // For simplicity, we'll just reload the page
    location.reload();
}

// Function to update cart count in header
function updateCartCount() {
    fetch('get_cart_count.php')
    .then(response => response.json())
    .then(data => {
        const cartCount = document.getElementById('cartCount');
        if (cartCount) {
            cartCount.textContent = data.count;
        }
    })
    .catch(error => {
        console.error('Error updating cart count:', error);
    });
}

// Function to proceed to checkout
function checkout() {
    window.location.href = 'checkout.php';
}

// Function to show notification
function showNotification(message, isError = false) {
    // Remove any existing notifications
    const existingNotification = document.querySelector('.notification');
    if (existingNotification) {
        existingNotification.remove();
    }
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = isError ? 'notification error' : 'notification';
    notification.innerHTML = `
        <i class="fas ${isError ? 'fa-exclamation-circle' : 'fa-check-circle'}"></i>
        <span>${message}</span>
    `;
    
    // Add to DOM
    document.body.appendChild(notification);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideDown 0.3s ease';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// Update cart count on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
    
    // Add animation to cart items
    const cartItems = document.querySelectorAll('.cart-item');
    cartItems.forEach((item, index) => {
        item.style.animation = `fadeIn 0.5s ease ${index * 0.1}s forwards`;
        item.style.opacity = '0';
    });
});
</script>

</body>
</html>