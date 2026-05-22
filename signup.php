<?php
require_once 'config.php';

// If already logged in, redirect
if (isLoggedIn()) {
    redirectToDashboard();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sign Up - Sustainify</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            background: linear-gradient(135deg, #f0faf0 0%, #e6f2e6 100%);
            min-height: 100vh; 
        }
        
        .container { 
            max-width: 900px; margin: 0 auto; padding: 40px 20px; 
        }
        h2 { 
            text-align: center; color: #4a6f12; margin-bottom: 40px;
            font-size: 32px; 
        }
        
        .role-options { 
            display: flex; gap: 30px; justify-content: center; 
            margin-bottom: 50px; flex-wrap: wrap;
        }
        .role-card { 
            background: white; padding: 40px; border-radius: 15px; 
            width: 350px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 2px solid transparent;
        }
        .role-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            border-color: #4caf50;
        }
        .role-card h3 { 
            color: #4a6f12; margin-bottom: 20px; font-size: 24px;
            display: flex; align-items: center; justify-content: center; gap: 10px;
        }
        .role-card p { 
            color: #666; margin-bottom: 25px; line-height: 1.6;
        }
        .btn { 
            display: inline-block; padding: 14px 30px; background: #4caf50; 
            color: white; text-decoration: none; border-radius: 8px; 
            font-weight: bold; transition: background 0.3s ease;
            border: none; cursor: pointer; font-size: 16px;
        }
        .btn:hover { background: #388e3c; }
        
        .login-link { 
            text-align: center; margin-top: 40px; padding: 20px;
            background: white; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .login-link a { 
            color: #4caf50; text-decoration: none; font-weight: bold;
        }
        .login-link a:hover { text-decoration: underline; }
        
        .benefits {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px; margin: 40px 0;
        }
        .benefit { 
            background: white; padding: 20px; border-radius: 10px;
            text-align: center; 
        }
        
        @media (max-width: 768px) {
            .role-options { flex-direction: column; align-items: center; }
            .role-card { width: 90%; }
            .container { padding: 20px; }
        }
    </style>
</head>
<body>
    <?php include 'navigation.php'; ?>
    
    <div class="container">
        <h2>Join Sustainify Today</h2>
        
        <div class="role-options">
            <div class="role-card">
                <h3>👤 Customer</h3>
                <p>Shop for eco-friendly products, earn rewards, and contribute to a sustainable future with every purchase.</p>
                <ul style="text-align: left; margin: 20px 0; color: #555; list-style-position: inside;">
                    <li>Browse sustainable products</li>
                    <li>Earn eco-points</li>
                    <li>Track your carbon footprint</li>
                    <li>Secure checkout</li>
                </ul>
                <a href="customer/signup.html" class="btn">Sign Up as Customer</a>
            </div>
            
            <div class="role-card">
                <h3>🏪 Seller</h3>
                <p>Sell sustainable products, reach eco-conscious customers, and grow your green business with our platform.</p>
                <ul style="text-align: left; margin: 20px 0; color: #555; list-style-position: inside;">
                    <li>List your products</li>
                    <li>Manage inventory</li>
                    <li>Track orders & sales</li>
                    <li>Eco-business tools</li>
                </ul>
                <a href="seller/signup1.html" class="btn">Sign Up as Seller</a>
            </div>
        </div>
        
        <div class="benefits">
            <div class="benefit">
                <h4>🌱 Eco-Friendly</h4>
                <p>Every transaction supports environmental initiatives.</p>
            </div>
            <div class="benefit">
                <h4>🛡️ Secure</h4>
                <p>Your data is protected with industry-standard security.</p>
            </div>
            <div class="benefit">
                <h4>🚀 Fast</h4>
                <p>Quick registration and easy-to-use interface.</p>
            </div>
        </div>
        
        <div class="login-link">
            <p>Already have an account? <a href="login.php">Login here</a></p>
            <p>Or continue as <a href="customer/homepage.html">Guest</a> to browse products</p>
        </div>
    </div>
</body>
</html>