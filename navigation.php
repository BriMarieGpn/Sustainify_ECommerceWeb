<?php
// Include config if not already included
if (!isset($conn) || !function_exists('isLoggedIn')) {
    require_once 'config.php';
}
?>
<nav style="
    background: linear-gradient(135deg, #4a6f12 0%, #2e7d32 100%);
    padding: 15px 30px;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 1000;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
">
    <div>
        <a href="index.php" style="color: white; text-decoration: none; font-weight: bold; font-size: 24px; display: flex; align-items: center; gap: 10px;">
            <span style="font-size: 28px;">🌿</span> Sustainify
        </a>
    </div>
    
    <div style="display: flex; gap: 20px; align-items: center;">
        <?php if(isLoggedIn()): ?>
            <span style="font-weight: 600; background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 20px;">
                👋 Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!
            </span>
            
            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="admin/settings.phpp" style="color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; transition: background 0.3s;">Admin Panel</a>
                <a href="admin/settings.php" style="color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; transition: background 0.3s;">Settings</a>
            <?php elseif($_SESSION['role'] == 'seller'): ?>
                <a href="seller/dashboard.php" style="color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; transition: background 0.3s;">Dashboard</a>
                <a href="seller/my_inventory.html" style="color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; transition: background 0.3s;">Inventory</a>
                <a href="seller/my_order.html" style="color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; transition: background 0.3s;">Orders</a>
            <?php elseif($_SESSION['role'] == 'customer'): ?>
                <a href="customer/homepage.html" style="color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; transition: background 0.3s;">Home</a>
                <a href="customer/cart.php" style="color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; transition: background 0.3s;">🛒 Cart</a>
                <a href="customer/profile.html" style="color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; transition: background 0.3s;">Profile</a>
            <?php endif; ?>
            
            <a href="../logout.php" style="color: white; text-decoration: none; background: #f44336; padding: 8px 15px; border-radius: 5px; transition: background 0.3s;">Logout</a>
            
        <?php else: ?>
            <span style="font-weight: 600;">👋 Welcome, Guest!</span>
            <a href="login.php" style="color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; background: rgba(255,255,255,0.2); transition: background 0.3s;">Login</a>
            <a href="signup.php" style="color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; background: #4caf50; transition: background 0.3s;">Sign Up</a>
            <a href="../customer/homepage.html" style="color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; background: #2196F3; transition: background 0.3s;">Browse Products</a>
        <?php endif; ?>
    </div>
</nav>

<style>
    nav a:hover {
        background: rgba(255,255,255,0.3) !important;
    }
    @media (max-width: 768px) {
        nav {
            flex-direction: column;
            gap: 10px;
            padding: 10px;
        }
        nav > div {
            flex-wrap: wrap;
            justify-content: center;
        }
    }
</style>