<?php
require_once '../config.php';
requireSeller();

// Get seller info
$sellerStmt = $conn->prepare("SELECT * FROM sellers WHERE user_id = ?");
$sellerStmt->bind_param("i", $_SESSION['user_id']);
$sellerStmt->execute();
$seller = $sellerStmt->get_result()->fetch_assoc();

// Get seller stats
$productStmt = $conn->prepare("SELECT COUNT(*) as total_products, SUM(stock_quantity) as total_stock FROM products WHERE seller_id = ?");
$productStmt->bind_param("i", $seller['id']);
$productStmt->execute();
$productStats = $productStmt->get_result()->fetch_assoc();

$orderStmt = $conn->prepare("SELECT COUNT(DISTINCT o.id) as total_orders FROM orders o JOIN order_items oi ON o.id = oi.order_id JOIN products p ON oi.product_id = p.id WHERE p.seller_id = ?");
$orderStmt->bind_param("i", $seller['id']);
$orderStmt->execute();
$orderStats = $orderStmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Seller Dashboard - Sustainify</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            background: #f0faf0; 
            color: #2e3a2f; 
        }
        
        .dashboard { 
            max-width: 1200px; margin: 0 auto; padding: 30px 20px; 
        }
        
        .welcome { 
            background: linear-gradient(135deg, #e6e7d4 0%, #d4e6d4 100%);
            padding: 30px; border-radius: 15px; margin-bottom: 30px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .welcome h1 { color: #4a6f12; margin-bottom: 10px; }
        .welcome p { color: #555; margin: 5px 0; }
        
        .stats { 
            display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); 
            gap: 20px; margin-bottom: 30px; 
        }
        .stat-card { 
            background: white; padding: 25px; border-radius: 10px; 
            box-shadow: 0 3px 10px rgba(0,0,0,0.1); text-align: center;
            transition: transform 0.3s ease;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-card h3 { color: #4a6f12; margin-bottom: 15px; font-size: 18px; }
        .stat-card .number { 
            font-size: 36px; font-weight: bold; color: #2e7d32;
            margin: 10px 0; 
        }
        .stat-card .label { color: #666; font-size: 14px; }
        
        .quick-actions { 
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px; margin: 30px 0; 
        }
        .action-card { 
            background: white; padding: 20px; border-radius: 10px;
            text-align: center; box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease; cursor: pointer;
        }
        .action-card:hover { 
            background: #4caf50; color: white !important;
            transform: translateY(-5px); 
        }
        .action-card:hover h4 { color: white !important; }
        .action-card h4 { color: #4a6f12; margin-bottom: 10px; }
        
        .btn { 
            display: inline-block; padding: 12px 25px; 
            background: #4caf50; color: white; text-decoration: none; 
            border-radius: 8px; font-weight: bold; margin: 10px 5px;
            transition: background 0.3s; border: none; cursor: pointer;
        }
        .btn:hover { background: #388e3c; }
        .btn-secondary { background: #2196F3; }
        .btn-secondary:hover { background: #1976D2; }
        .btn-warning { background: #FF9800; }
        .btn-warning:hover { background: #F57C00; }
        
        .recent-activity { 
            background: white; padding: 25px; border-radius: 10px;
            margin-top: 30px; box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        @media (max-width: 768px) {
            .dashboard { padding: 20px 15px; }
            .stats, .quick-actions { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <?php include '../navigation.php'; ?>
    
    <div class="dashboard">
        <div class="welcome">
            <h1>Welcome, <?php echo $_SESSION['username']; ?>! 👋</h1>
            <p><strong>Shop Name:</strong> <?php echo $seller['shop_name']; ?></p>
            <p><strong>Email:</strong> <?php echo $seller['email']; ?></p>
            <p><strong>Joined:</strong> <?php echo date('F j, Y', strtotime($seller['registration_date'])); ?></p>
        </div>
        
        <div class="stats">
            <div class="stat-card">
                <h3>📦 Total Products</h3>
                <div class="number"><?php echo $productStats['total_products'] ?? 0; ?></div>
                <div class="label">Items in your inventory</div>
            </div>
            <div class="stat-card">
                <h3>📊 Total Stock</h3>
                <div class="number"><?php echo $productStats['total_stock'] ?? 0; ?></div>
                <div class="label">Units available</div>
            </div>
            <div class="stat-card">
                <h3>📋 Total Orders</h3>
                <div class="number"><?php echo $orderStats['total_orders'] ?? 0; ?></div>
                <div class="label">Customer orders</div>
            </div>
            <div class="stat-card">
                <h3>⭐ Shop Rating</h3>
                <div class="number">4.8</div>
                <div class="label">Based on reviews</div>
            </div>
        </div>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="my_inventory.html" class="btn">📦 Manage Inventory</a>
            <a href="add_new_product.html" class="btn btn-secondary">➕ Add New Product</a>
            <a href="my_order.html" class="btn btn-warning">📋 View Orders</a>
        </div>
        
        <div class="quick-actions">
            <div class="action-card" onclick="window.location.href='basic-business.html'">
                <h4>⚙️ Shop Settings</h4>
                <p>Update shop information</p>
            </div>
            <div class="action-card" onclick="window.location.href='wallet.html'">
                <h4>💰 My Income</h4>
                <p>View earnings & wallet</p>
            </div>
            <div class="action-card" onclick="window.location.href='eco_tracker.html'">
                <h4>🌱 Eco Tracker</h4>
                <p>Track your eco impact</p>
            </div>
            <div class="action-card" onclick="window.location.href='review_management.html'">
                <h4>⭐ Reviews</h4>
                <p>Manage customer reviews</p>
            </div>
        </div>
        
        <div class="recent-activity">
            <h3 style="color: #4a6f12; margin-bottom: 20px;">Recent Activity</h3>
            <p>📈 <strong>Today:</strong> 3 new orders received</p>
            <p>⚠️ <strong>Alert:</strong> 2 products are low in stock</p>
            <p>⭐ <strong>Review:</strong> New 5-star review from Customer123</p>
            <p>💰 <strong>Earnings:</strong> ₱1,250.00 earned this week</p>
        </div>
        
        <div style="text-align: center; margin-top: 40px;">
            <a href="../customer/homepage.php" class="btn" style="background: #6c757d;">🛒 Browse Marketplace</a>
            <a href="../index.php" class="btn" style="background: #9e9e9e;">🏠 Back to Home</a>
        </div>
    </div>
</body>
</html>