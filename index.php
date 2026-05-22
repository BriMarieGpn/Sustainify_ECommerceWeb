<?php
// Start session and include config
require_once 'config.php';

// If user is logged in, redirect to their dashboard
if (isLoggedIn()) {
    switch($_SESSION['role']) {
        case 'admin':
            header('Location: admin/index.html');
            break;
        case 'seller':
            header('Location: seller/dashboard.php');
            break;
        case 'customer':
            header('Location: customer/homepage.html');
            break;
        default:
            // Stay on index
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sustainify - Eco-Friendly Marketplace</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Arial', sans-serif; }
        body { background: #f0faf0; color: #2e3a2f; line-height: 1.6; }
        
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        
        .hero {
            text-align: center; padding: 80px 20px; background: #e6e7d4; 
            border-radius: 15px; margin: 40px 0; box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .hero h1 { color: #4a6f12; font-size: 48px; margin-bottom: 20px; }
        .hero p { font-size: 20px; margin-bottom: 40px; color: #2e3a2f; }
        
        .role-cards { 
            display: flex; justify-content: center; gap: 30px; margin: 40px 0; 
            flex-wrap: wrap;
        }
        .role-card { 
            background: white; padding: 30px; border-radius: 10px; 
            width: 300px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .role-card:hover {
            transform: translateY(-10px);
        }
        .role-card h3 { color: #4a6f12; margin-bottom: 15px; font-size: 22px; }
        .role-card p { color: #666; margin-bottom: 20px; }
        
        .btn { 
            display: inline-block; padding: 12px 30px; background: #4caf50; 
            color: white; text-decoration: none; border-radius: 5px; 
            margin: 10px; font-weight: bold; transition: background 0.3s ease;
        }
        .btn:hover { background: #388e3c; }
        .btn-secondary {
            background: #6c757d;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .features {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px; margin: 50px 0;
        }
        .feature { background: white; padding: 20px; border-radius: 10px; }
        
        @media (max-width: 768px) {
            .hero h1 { font-size: 36px; }
            .role-cards { flex-direction: column; align-items: center; }
            .role-card { width: 90%; }
        }
    </style>
</head>
<body>
    <?php include 'navigation.php'; ?>
    
    <div class="container">
        <div class="hero">
            <h1>Welcome to Sustainify</h1>
            <p>Your eco-friendly marketplace connecting customers, sellers, and admins.</p>
            
            <?php if(!isLoggedIn()): ?>
                <div>
                    <a href="login.php" class="btn">Login</a>
                    <a href="signup.php" class="btn">Sign Up</a>
                    <a href="customer/homepage.html" class="btn btn-secondary">Browse as Guest</a>
                </div>
            <?php else: ?>
                <p>Welcome back, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</p>
                <a href="<?php echo $_SESSION['role']; ?>/dashboard.php" class="btn">Go to Dashboard</a>
            <?php endif; ?>
        </div>
        
        <?php if(!isLoggedIn()): ?>
            <div class="role-cards">
                <div class="role-card">
                    <h3>👤 Customer</h3>
                    <p>Shop for eco-friendly products and support sustainable living.</p>
                    <a href="customer/signup.html" class="btn">Sign Up as Customer</a>
                </div>
                <div class="role-card">
                    <h3>🏪 Seller</h3>
                    <p>Sell sustainable products and grow your eco-friendly business.</p>
                    <a href="seller/signup1.html" class="btn">Sign Up as Seller</a>
                </div>
                <div class="role-card">
                    <h3>👑 Admin</h3>
                    <p>Manage the platform and ensure sustainable commerce.</p>
                    <a href="login.php" class="btn">Admin Login</a>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="features">
            <div class="feature">
                <h3>🌱 Eco-Friendly</h3>
                <p>Every purchase contributes to environmental conservation.</p>
            </div>
            <div class="feature">
                <h3>🛒 Easy Shopping</h3>
                <p>Simple and secure shopping experience for everyone.</p>
            </div>
            <div class="feature">
                <h3>💰 Earn Rewards</h3>
                <p>Get eco-points for sustainable purchases.</p>
            </div>
            <div class="feature">
                <h3>🚚 Fast Delivery</h3>
                <p>Eco-conscious delivery options available.</p>
            </div>
        </div>
    </div>
    
    <footer style="text-align: center; padding: 20px; background: #4a6f12; color: white; margin-top: 50px;">
        <p>© 2025 Sustainify. All Rights Reserved | <a href="login.php" style="color: #a5d6a7;">Staff Login</a></p>
    </footer>
</body>
</html>