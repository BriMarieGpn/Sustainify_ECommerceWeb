<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sustainify - Admin - Settings</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* ===== GLOBAL ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', Arial, sans-serif;
            background: #ffffff;
            color: #2e3a2f;
            overflow-x: hidden;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ===== HEADER ===== */
        .header {
            background:#e6e7d4;
            height: 70px;
            display: flex;
            align-items: center;
            padding: 0 30px;
            position: relative;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
            z-index: 100;
        }

        .logo {
            display: flex;
            align-items: center;
            font-size: 22px;
            font-weight: 700;
            color: #2e3a2f;
            font-family: 'Montserrat', sans-serif;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .logo:hover {
            transform: scale(1.05);
        }

        .logo-box {
            width: 45px;
            height: 45px;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: transform 0.3s ease;
        }

        .logo:hover .logo-box {
            transform: rotate(10deg);
        }

        .logo-img {
            width: 130%;
            height: 130%;
            object-fit: contain;
            animation: leaf-sway 3s ease-in-out infinite;
        }

        @keyframes leaf-sway {
            0%, 100% { transform: rotate(0deg); }
            50% { transform: rotate(10deg); }
        }

        .header-title {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            font-size: 22px;
            font-weight: 700;
            color: #2e3a2f;
            font-family: 'Montserrat', sans-serif;
        }

        .admin-info {
            position: absolute;
            right: 30px;
            font-size: 16px;
            display: flex;
            align-items: center;
            color: #2e3a2f;
            font-weight: 600;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .admin-info:hover {
            color: #145214;
        }

        .admin-circle {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #4caf50;
            margin-right: 8px;
            box-shadow: 0 2px 4px rgba(76, 175, 80, 0.4);
        }

        /* ===== LAYOUT ===== */
        .layout {
            display: flex;
            flex: 1;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px;
            background: #f2f3e9;
            height: calc(100vh - 70px);
            padding: 20px;
            box-shadow: 3px 0 6px rgba(0, 0, 0, 0.05);
            overflow-y: auto;
            animation: slideInLeft 0.5s ease;
        }

        @keyframes slideInLeft {
            from {
                transform: translateX(-100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .sidebar-title {
            font-weight: 600;
            margin: 20px 0 10px 0;
            color: #2a4620;
            font-size: 16px;
            display: flex;
            align-items: center;
        }

        .sidebar-title i {
            width: 18px;
            height: 18px;
            margin-right: 8px;
        }

        .sidebar ul {
            list-style: none;
            padding-left: 10px;
        }

        .sidebar li {
            margin: 8px 0;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .sidebar li:before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background: #4caf50;
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .sidebar li:hover {
            background: rgba(76, 175, 80, 0.1);
            padding-left: 16px;
        }

        .sidebar li.active {
            font-weight: 600;
            color: #2a4620;
            background: rgba(76, 175, 80, 0.15);
        }

        .sidebar li.active:before {
            transform: scaleY(1);
        }

        /* ===== MAIN ===== */
        .main {
            flex: 1;
            padding: 30px 40px;
            display: flex;
            flex-direction: column;
            animation: fadeIn 0.7s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ===== TABS ===== */
        .tabs {
            display: flex;
            background: #e6f2e6;
            border-radius: 8px 8px 0 0;
            padding: 0 20px;
            margin-bottom: 0;
        }

        .tab {
            padding: 15px 20px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            color: #2a4620;
            position: relative;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
        }

        .tab:hover {
            background: rgba(76, 175, 80, 0.1);
        }

        .tab.active {
            color: #2a4620;
            border-bottom: 3px solid #4caf50;
        }

        /* ===== TAB CONTENT ===== */
        .tab-content {
            display: none;
            background: #fff;
            border-radius: 0 0 12px 12px;
            padding: 25px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid #d9e7d9;
            border-top: none;
            animation: fadeInUp 0.5s ease;
        }

        .tab-content.active {
            display: block;
        }

        /* ===== PAGE TITLE ===== */
        .page-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #2a4620;
            display: flex;
            align-items: center;
        }

        .page-title i {
            width: 28px;
            height: 28px;
            margin-right: 10px;
            color: #4caf50;
        }

        /* ===== FORM GROUPS ===== */
        .form-section {
            background: #f5f9f5;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #f2f3e9;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 10px;
            color: #f2f3e9;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-label {
            font-size: 14px;
            font-weight: 600;
            color: #2a4620;
        }

        .form-input {
            padding: 10px 12px;
            border: 1px solid #b5d8b5;
            border-radius: 6px;
            background: #fff;
            font-size: 14px;
            color: #2e3a2f;
            outline: none;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            border-color: #4caf50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.3);
        }

        .file-upload {
            position: relative;
            display: inline-block;
            cursor: pointer;
            width: 100%;
        }

        .file-upload input[type=file] {
            position: absolute;
            left: -9999px;
        }

        .file-upload-label {
            display: block;
            padding: 10px 15px;
            border: 1px dashed #b5d8b5;
            border-radius: 6px;
            background: #fff;
            color: #2e3a2f;
            text-align: center;
            transition: all 0.3s ease;
        }

        .file-upload-label:hover {
            background: #e6f2e6;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-cancel {
            background: #f5f9f5;
            border: 1px solid #b5d8b5;
            color: #2a4620;
        }

        .btn-cancel:hover {
            background: #e6f2e6;
        }

        .btn-save {
            background: #4caf50;
            border: none;
            color: white;
        }

        .btn-save:hover {
            background: #388e3c;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(76, 175, 80, 0.3);
        }

        /* ===== PAYMENT METHODS ===== */
        .payment-methods {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .payment-method {
            display: flex;
            align-items: center;
            padding: 15px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }

        .payment-method:hover {
            background: #f5f9f5;
        }

        .payment-icon {
            width: 40px;
            height: 40px;
            margin-right: 15px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #e6f2e6;
            border-radius: 50%;
        }

        .payment-icon i {
            font-size: 20px;
            color: #4caf50;
        }

        .payment-info {
            flex: 1;
        }

        .payment-name {
            font-size: 16px;
            font-weight: 600;
            color: #2a4620;
            margin-bottom: 5px;
        }

        .payment-status {
            font-size: 14px;
            color: #2e3a2f;
        }

        .payment-actions {
            display: flex;
            gap: 10px;
        }

        .payment-btn {
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .payment-btn.edit {
            background: #4caf50;
            color: white;
            border: none;
        }

        .payment-btn.edit:hover {
            background: #388e3c;
        }

        .payment-btn.toggle {
            background: #f5f9f5;
            border: 1px solid #b5d8b5;
            color: #2a4620;
        }

        .payment-btn.toggle:hover {
            background: #e6f2e6;
        }

        .payment-btn.toggle.active {
            background: #e8f5e9;
            color: #2e7d32;
            border-color: #4caf50;
        }

        /* ===== ECO DASHBOARD ===== */
        .eco-dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .eco-card {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            border: 1px solid #d9e7d9;
            transition: all 0.3s ease;
        }

        .eco-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .eco-card-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .eco-icon {
            width: 40px;
            height: 40px;
            margin-right: 15px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #e6f2e6;
            border-radius: 50%;
        }

        .eco-icon i {
            font-size: 20px;
            color: #4caf50;
        }

        .eco-title {
            font-size: 18px;
            font-weight: 600;
            color: #2a4620;
        }

        .eco-stats {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
        }

        .eco-stat {
            text-align: center;
        }

        .eco-value {
            font-size: 24px;
            font-weight: 700;
            color: #2e3a2f;
            margin-bottom: 5px;
        }

        .eco-label {
            font-size: 14px;
            color: #666;
        }

        .eco-chart {
            height: 200px;
            margin-top: 15px;
            position: relative;
        }

        .eco-chart-placeholder {
            width: 100%;
            height: 100%;
            background: #e6f2e6;
            border-radius: 8px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #666;
        }

        /* ===== SUCCESS MESSAGE ===== */
        .success-message {
            position: fixed;
            top: 90px;
            right: 20px;
            background: #4caf50;
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            transform: translateX(150%);
            transition: transform 0.3s ease;
        }

        .success-message.show {
            transform: translateX(0);
        }

        /* ===== FOOTER ===== */
        .footer {
            text-align: center;
            padding: 14px 20px;
            font-size: 14px;
            color: #2e3a2f;
            background: #a5d6a7;
            box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.05);
            transition: background-color 0.3s ease;
        }

        .footer:hover {
            background-color: #8bc34a;
            color: #e8f5e9;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }
            
            .main {
                padding: 20px;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .eco-dashboard {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .layout {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
            }
            
            .tabs {
                flex-wrap: wrap;
            }
            
            .tab {
                flex: 1;
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="logo">
            <div class="logo-box">
                <img src="images/logo.png" alt="Sustainify Logo" class="logo-img">
            </div>Sustainify Admin
        </div>
        <div class="header-title">System Settings</div>
        <div class="admin-info"><div class="admin-circle"></div>Admin User</div>
    </div>

    <div class="layout">
        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="sidebar-title">
                <i class="fas fa-box"></i>
                Products
            </div>
            <ul>
                <li><a href="products.html" style="color: inherit; text-decoration: none;">Manage Products</a></li>
            </ul>

            <div class="sidebar-title">
                <i class="fas fa-shopping-cart"></i>
                Orders
            </div>
            <ul>
                <li><a href="orders.html" style="color: inherit; text-decoration: none;">Manage Orders</a></li>
            </ul>

            <div class="sidebar-title">
                <i class="fas fa-users"></i>
                Users
            </div>
            <ul>
                <li><a href="users.html" style="color: inherit; text-decoration: none;">Manage Users</a></li>
            </ul>

            <div class="sidebar-title">
                <i class="fas fa-cog"></i>
                Settings
            </div>
            <ul>
                <li class="active">System Settings</li>
            </ul>
        </div>

        <!-- MAIN CONTENT -->
        <div class="main">
            <!-- TABS -->
            <div class="tabs">
                <div class="tab active" onclick="showTab('branding', this)">Website Branding</div>
                <div class="tab" onclick="showTab('payment', this)">Payment Configuration</div>
                <div class="tab" onclick="showTab('email', this)">Email Settings</div>
                <div class="tab" onclick="showTab('security', this)">Security</div>
                <div class="tab" onclick="showTab('eco', this)">Eco Settings</div>
            </div>

            <!-- WEBSITE BRANDING TAB -->
            <div id="branding" class="tab-content active">
                <div class="page-title">
                    <i class="fas fa-palette"></i>
                    Website Branding
                </div>

                <div class="form-section">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Site Name</label>
                            <input type="text" class="form-input" value="Sustainify">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Site Email</label>
                            <input type="email" class="form-input" value="info@sustainify.com">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Primary Color</label>
                            <input type="color" class="form-input" value="#4caf50">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Secondary Color</label>
                            <input type="color" class="form-input" value="#a5d6a7">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Site Logo</label>
                            <div class="file-upload">
                                <input type="file" id="logoUpload">
                                <label for="logoUpload" class="file-upload-label">
                                    <i class="fas fa-cloud-upload-alt"></i> Choose Logo
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Favicon</label>
                            <div class="file-upload">
                                <input type="file" id="faviconUpload">
                                <label for="faviconUpload" class="file-upload-label">
                                    <i class="fas fa-cloud-upload-alt"></i> Choose Favicon
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button class="btn btn-cancel">Cancel</button>
                        <button class="btn btn-save" onclick="showSuccessMessage('Branding settings saved successfully!')">Save Changes</button>
                    </div>
                </div>
            </div>

            <!-- PAYMENT CONFIGURATION TAB -->
            <div id="payment" class="tab-content">
                <div class="page-title">
                    <i class="fas fa-credit-card"></i>
                    Payment Configuration
                </div>

                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-wallet"></i>
                        E-Payment Platforms
                    </div>
                    <div class="payment-methods">
                        <div class="payment-method">
                            <div class="payment-icon">
                                <i class="fab fa-cc-visa"></i>
                            </div>
                            <div class="payment-info">
                                <div class="payment-name">Visa</div>
                                <div class="payment-status">Active</div>
                            </div>
                            <div class="payment-actions">
                                <button class="payment-btn edit">Edit</button>
                                <button class="payment-btn toggle active">Enabled</button>
                            </div>
                        </div>
                        <div class="payment-method">
                            <div class="payment-icon">
                                <i class="fab fa-cc-mastercard"></i>
                            </div>
                            <div class="payment-info">
                                <div class="payment-name">Mastercard</div>
                                <div class="payment-status">Active</div>
                            </div>
                            <div class="payment-actions">
                                <button class="payment-btn edit">Edit</button>
                                <button class="payment-btn toggle active">Enabled</button>
                            </div>
                        </div>
                        <div class="payment-method">
                            <div class="payment-icon">
                                <i class="fab fa-paypal"></i>
                            </div>
                            <div class="payment-info">
                                <div class="payment-name">PayPal</div>
                                <div class="payment-status">Active</div>
                            </div>
                            <div class="payment-actions">
                                <button class="payment-btn edit">Edit</button>
                                <button class="payment-btn toggle active">Enabled</button>
                            </div>
                        </div>
                        <div class="payment-method">
                            <div class="payment-icon">
                                <i class="fab fa-apple-pay"></i>
                            </div>
                            <div class="payment-info">
                                <div class="payment-name">Apple Pay</div>
                                <div class="payment-status">Inactive</div>
                            </div>
                            <div class="payment-actions">
                                <button class="payment-btn edit">Edit</button>
                                <button class="payment-btn toggle">Disabled</button>
                            </div>
                        </div>
                    </div>

                    <div class="section-title" style="margin-top: 30px;">
                        <i class="fas fa-money-bill-wave"></i>
                        Cash On Delivery
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Enable COD</label>
                            <select class="form-input">
                                <option>Yes</option>
                                <option>No</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Minimum Order Amount</label>
                            <input type="number" class="form-input" value="10.00">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Additional Fee</label>
                            <input type="number" class="form-input" value="2.50">
                        </div>
                    </div>

                    <div class="section-title" style="margin-top: 30px;">
                        <i class="fas fa-university"></i>
                        Bank Accounts
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Bank Name</label>
                            <input type="text" class="form-input" value="Eco Bank">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Account Number</label>
                            <input type="text" class="form-input" value="1234567890">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Account Holder</label>
                            <input type="text" class="form-input" value="Sustainify Inc.">
                        </div>
                    </div>
                    <div class="form-actions">
                        <button class="btn btn-cancel">Cancel</button>
                        <button class="btn btn-save" onclick="showSuccessMessage('Payment settings saved successfully!')">Save Changes</button>
                    </div>
                </div>
            </div>

            <!-- EMAIL SETTINGS TAB -->
            <div id="email" class="tab-content">
                <div class="page-title">
                    <i class="fas fa-envelope"></i>
                    Email Settings
                </div>

                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-user-shield"></i>
                        User Account Credentials
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Seller Username Format</label>
                            <input type="text" class="form-input" value="seller_{id}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Seller Password Format</label>
                            <input type="text" class="form-input" value="temp_{random}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Buyer Username Format</label>
                            <input type="text" class="form-input" value="buyer_{id}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Buyer Password Format</label>
                            <input type="text" class="form-input" value="temp_{random}">
                        </div>
                    </div>
                    <div class="form-actions">
                        <button class="btn btn-cancel">Cancel</button>
                        <button class="btn btn-save" onclick="showSuccessMessage('Email settings saved successfully!')">Save Changes</button>
                    </div>
                </div>
            </div>

            <!-- SECURITY TAB -->
            <div id="security" class="tab-content">
                <div class="page-title">
                    <i class="fas fa-shield-alt"></i>
                    Security & Admin Settings
                </div>

                <div class="form-section">
                    <div class="section