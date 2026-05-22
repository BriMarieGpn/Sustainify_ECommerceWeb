<?php
require_once 'config.php';

// If already logged in, redirect to appropriate dashboard
if (isLoggedIn()) {
    redirectToDashboard();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields!";
    } else {
        // Check in user_basic table
        $stmt = $conn->prepare("SELECT * FROM user_basic WHERE email = ? AND status = 'active'");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        if ($user && password_verify($password, $user['password'])) {
            // Login successful
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['fullname'] = $user['firstname'] . ' ' . $user['lastname'];
            $_SESSION['first_name'] = $user['firstname'];
            $_SESSION['profile_pic'] = $user['profile_pic'];
            
            // Redirect based on role
            redirectToDashboard();
        } else {
            $error = "Invalid email or password!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Sustainify</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            background: linear-gradient(135deg, #f0faf0 0%, #e6f2e6 100%);
            display: flex; justify-content: center; align-items: center; 
            min-height: 100vh; margin: 0; 
        }
        .login-container { 
            background: white; padding: 40px; border-radius: 15px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 400px; 
        }
        .logo { text-align: center; margin-bottom: 30px; }
        .logo h1 { color: #4a6f12; font-size: 32px; }
        .logo p { color: #666; margin-top: 5px; }
        
        .error { 
            color: #f44336; margin-bottom: 15px; padding: 12px; 
            background: #ffebee; border-radius: 8px; text-align: center;
            border-left: 4px solid #f44336;
        }
        .success { 
            color: #4caf50; margin-bottom: 15px; padding: 12px; 
            background: #e8f5e9; border-radius: 8px; text-align: center;
            border-left: 4px solid #4caf50;
        }
        
        input { 
            width: 100%; padding: 14px; margin: 10px 0; 
            border: 1px solid #ddd; border-radius: 8px; 
            font-size: 16px; transition: border 0.3s;
        }
        input:focus { 
            outline: none; border-color: #4caf50; 
            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.2);
        }
        
        button { 
            width: 100%; padding: 14px; background: #4caf50; 
            color: white; border: none; border-radius: 8px; 
            cursor: pointer; font-size: 16px; font-weight: bold;
            margin-top: 10px; transition: background 0.3s;
        }
        button:hover { background: #388e3c; }
        
        .links { text-align: center; margin-top: 25px; }
        .links a { 
            color: #4caf50; text-decoration: none; 
            margin: 0 10px; font-weight: 500;
        }
        .links a:hover { text-decoration: underline; }
        
        .role-links { 
            display: flex; justify-content: center; gap: 15px; 
            margin-top: 20px; flex-wrap: wrap;
        }
        .role-link { 
            padding: 8px 15px; background: #f5f9f5; 
            border-radius: 20px; color: #4a6f12;
            text-decoration: none; font-size: 14px;
        }
        
        @media (max-width: 480px) {
            .login-container { padding: 25px; margin: 15px; }
            .role-links { flex-direction: column; align-items: center; }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <h1>🌿 Sustainify</h1>
            <p>Login to your account</p>
        </div>
        
        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if(isset($_GET['registered']) && $_GET['registered'] == '1'): ?>
            <div class="success">Registration successful! Please login.</div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="email" name="email" placeholder="Email address" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit">Login</button>
        </form>
        
        <div class="links">
            <p><a href="forgot-password.php">Forgot password?</a></p>
            <p>Don't have an account? <a href="signup.php">Sign up here</a></p>
        </div>
        
        <div class="role-links">
            <a href="customer/signup.hindetml" class="role-link">👤 Customer Signup</a>
            <a href="seller/signup1.html" class="role-link">🏪 Seller Signup</a>
            <a href="index.php" class="role-link">🏠 Back to Home</a>
        </div>
    </div>
</body>
</html>