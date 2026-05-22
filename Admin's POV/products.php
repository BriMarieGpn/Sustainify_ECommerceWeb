<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sustainify - Admin - Products Management</title>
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
            background: #f0faf0;
            color: #2e3a2f;
            overflow-x: hidden;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ===== HEADER ===== */
        .header {
            background: #e6e7d4;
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
            cursor: pointer;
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
            justify-content: space-between;
        }

        .page-title-left {
            display: flex;
            align-items: center;
        }

        .page-title-left i {
            width: 28px;
            height: 28px;
            margin-right: 10px;
            color: #4caf50;
        }

        .add-btn {
            padding: 10px 20px;
            background: #4caf50;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }

        .add-btn:hover {
            background: #388e3c;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(76, 175, 80, 0.3);
        }

        .add-btn i {
            margin-right: 8px;
        }

        /* ===== FILTERS ===== */
        .filters {
            background: #f5f9f5;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: center;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .filter-label {
            font-size: 14px;
            font-weight: 600;
            color: #2a4620;
        }

        .filter-select {
            padding: 8px 12px;
            border: 1px solid #b5d8b5;
            border-radius: 6px;
            background: #fff;
            font-size: 14px;
            color: #2e3a2f;
            outline: none;
            transition: all 0.3s ease;
            min-width: 150px;
        }

        .filter-select:focus {
            border-color: #4caf50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.3);
        }

        .search-box {
            flex: 1;
            min-width: 200px;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 8px 12px 8px 35px;
            border: 1px solid #b5d8b5;
            border-radius: 6px;
            background: #fff;
            font-size: 14px;
            color: #2e3a2f;
            outline: none;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            border-color: #4caf50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.3);
        }

        .search-icon {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: #999;
        }

        .filter-btn {
            padding: 8px 16px;
            background: #4caf50;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            align-self: flex-end;
        }

        .filter-btn:hover {
            background: #388e3c;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(76, 175, 80, 0.3);
        }

        /* ===== PRODUCTS TABLE ===== */
        .products-container {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            border: 1px solid #d9e7d9;
            overflow: hidden;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .products-table {
            width: 100%;
            border-collapse: collapse;
        }

        .products-table th {
            background: #4a6f12;
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            color: #ffffff;
            font-size: 14px;
            position: sticky;
            top: 0;
        }

        .products-table td {
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 14px;
            color: #2e3a2f;
        }

        .products-table tr:hover {
            background: #f5f9f5;
        }

        .product-img {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            object-fit: cover;
        }

        .product-name {
            font-weight: 600;
            color: #2e3a2f;
        }

        .product-category {
            background: #e6f2e6;
            color: #2a4620;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }

        .status-active {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .status-inactive {
            background: #ffebee;
            color: #c62828;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #f5f9f5;
            border: 1px solid #b5d8b5;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            background: #e6f2e6;
            transform: scale(1.1);
        }

        .action-btn.edit {
            color: #4caf50;
        }

        .action-btn.delete {
            color: #f44336;
        }

        /* ===== CATEGORIES GRID ===== */
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .category-card {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            border: 1px solid #d9e7d9;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .category-card:after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: #4caf50;
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .category-card:hover:after {
            transform: scaleY(1);
        }

        .category-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .category-name {
            font-size: 18px;
            font-weight: 600;
            color: #2a4620;
        }

        .category-actions {
            display: flex;
            gap: 8px;
        }

        .category-stats {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #e0e0e0;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: #2e3a2f;
        }

        .stat-label {
            font-size: 12px;
            color: #666;
        }

        /* ===== INVENTORY FORM ===== */
        .inventory-form {
            background: #f5f9f5;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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

        /* ===== PAGINATION ===== */
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
            gap: 5px;
        }

        .page-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #fff;
            border: 1px solid #b5d8b5;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 14px;
            font-weight: 500;
            color: #2a4620;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .page-btn:hover {
            background: #e6f2e6;
            transform: translateY(-2px);
        }

        .page-btn.active {
            background: #4caf50;
            color: white;
            border-color: #4caf50;
        }

        .page-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* ===== MODAL ===== */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            width: 90%;
            max-width: 600px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            animation: modalFadeIn 0.3s ease;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e0e0e0;
        }

        .modal-title {
            font-size: 20px;
            font-weight: 600;
            color: #2a4620;
        }

        .modal-close {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #f5f9f5;
            border: none;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            background: #e6f2e6;
            transform: rotate(90deg);
        }

        .modal-body {
            margin-bottom: 20px;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .modal-btn {
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .modal-btn.cancel {
            background: #f5f9f5;
            border: 1px solid #b5d8b5;
            color: #2a4620;
        }

        .modal-btn.cancel:hover {
            background: #e6f2e6;
        }

        .modal-btn.confirm {
            background: #f44336;
            border: none;
            color: white;
        }

        .modal-btn.confirm:hover {
            background: #d32f2f;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(244, 67, 54, 0.3);
        }

        /* ===== FOOTER ===== */
        .footer {
            text-align: center;
            padding: 14px 20px;
            font-size: 14px;
            color: #243b02;
            background: #e6e7d4;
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
            
            .filters {
                flex-direction: column;
                align-items: stretch;
            }
            
            .filter-group {
                width: 100%;
            }
            
            .filter-btn {
                align-self: stretch;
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
            
            .page-title {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .table-wrapper {
                overflow-x: scroll;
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
        <div class="header-title">Products Management</div>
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
                <li class="active">All Products</li>
            </ul>

            <div class="sidebar-title">
                <i class="fas fa-shopping-cart"></i>
                Orders
            </div>
            <ul>
                <li><a href="orders.php" style="color: inherit; text-decoration: none;">Manage Orders</a></li>
            </ul>

            <div class="sidebar-title">
                <i class="fas fa-users"></i>
                Users
            </div>
            <ul>
                <li><a href="users.php  " style="color: inherit; text-decoration: none;">Manage Users</a></li>
            </ul>

            <div class="sidebar-title">
                <i class="fas fa-cog"></i>
                Settings
            </div>
            <ul>
                <li><a href="settings.php" style="color: inherit; text-decoration: none;">System Settings</a></li>
            </ul>
        </div>

        <!-- MAIN CONTENT -->
        <div class="main">
            <!-- TABS -->
            <div class="tabs">
                <div class="tab active" onclick="showTab('allProducts', this)">All Products</div>
                <div class="tab" onclick="showTab('addProduct', this)">Add Product</div>
                <div class="tab" onclick="showTab('categories', this)">Categories</div>
                <div class="tab" onclick="showTab('inventory', this)">Inventory</div>
            </div>

            <!-- ALL PRODUCTS TAB -->
            <div id="allProducts" class="tab-content active">
                <div class="page-title">
                    <div class="page-title-left">
                        <i class="fas fa-box"></i>
                        All Products
                    </div>
                    <button class="add-btn">
                        <i class="fas fa-plus"></i>
                        Add New Product
                    </button>
                </div>

                <!-- FILTERS -->
                <div class="filters">
                    <div class="filter-group">
                        <div class="filter-label">Category</div>
                        <select class="filter-select" id="categoryFilter">
                            <option value="all">All Categories</option>
                            <option value="1">Eco-Friendly Bottles</option>
                            <option value="2">Reusable Bags</option>
                            <option value="3">Bamboo Products</option>
                            <option value="4">Solar Gadgets</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <div class="filter-label">Status</div>
                        <select class="filter-select" id="statusFilter">
                            <option value="all">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <div class="filter-label">Price Range</div>
                        <select class="filter-select" id="priceFilter">
                            <option value="all">All Prices</option>
                            <option value="0-10">Under $10</option>
                            <option value="10-25">$10 - $25</option>
                            <option value="25-50">$25 - $50</option>
                            <option value="50+">Above $50</option>
                        </select>
                    </div>
                    
                    <div class="search-box">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" class="search-input" placeholder="Search products...">
                    </div>
                    
                    <button class="filter-btn">Apply Filters</button>
                </div>

                <!-- PRODUCTS TABLE -->
                <div class="products-container">
                    <div class="table-wrapper">
                        <table class="products-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#001</td>
                                    <td><img src="https://picsum.photos/seed/bottle/50/50.jpg" alt="Product" class="product-img"></td>
                                    <td class="product-name">Eco-Friendly Water Bottle</td>
                                    <td><span class="product-category">Bottles</span></td>
                                    <td>$15.99</td>
                                    <td>124</td>
                                    <td><span class="status-badge status-active">Active</span></td>
                                    <td>
                                        <div class="actions">
                                            <button class="action-btn edit" data-id="1">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="action-btn delete" data-id="1">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#002</td>
                                    <td><img src="https://picsum.photos/seed/bag/50/50.jpg" alt="Product" class="product-img"></td>
                                    <td class="product-name">Reusable Shopping Bag</td>
                                    <td><span class="product-category">Bags</span></td>
                                    <td>$12.99</td>
                                    <td>87</td>
                                    <td><span class="status-badge status-active">Active</span></td>
                                    <td>
                                        <div class="actions">
                                            <button class="action-btn edit" data-id="2">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="action-btn delete" data-id="2">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#003</td>
                                    <td><img src="https://picsum.photos/seed/cutlery/50/50.jpg" alt="Product" class="product-img"></td>
                                    <td class="product-name">Bamboo Cutlery Set</td>
                                    <td><span class="product-category">Bamboo</span></td>
                                    <td>$18.99</td>
                                    <td>45</td>
                                    <td><span class="status-badge status-active">Active</span></td>
                                    <td>
                                        <div class="actions">
                                            <button class="action-btn edit" data-id="3">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="action-btn delete" data-id="3">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#004</td>
                                    <td><img src="https://picsum.photos/seed/powerbank/50/50.jpg" alt="Product" class="product-img"></td>
                                    <td class="product-name">Solar Power Bank</td>
                                    <td><span class="product-category">Solar</span></td>
                                    <td>$35.99</td>
                                    <td>0</td>
                                    <td><span class="status-badge status-inactive">Inactive</span></td>
                                    <td>
                                        <div class="actions">
                                            <button class="action-btn edit" data-id="4">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="action-btn delete" data-id="4">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- PAGINATION -->
                <div class="pagination">
                    <button class="page-btn" disabled>
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="page-btn active">1</button>
                    <button class="page-btn">2</button>
                    <button class="page-btn">3</button>
                    <button class="page-btn">4</button>
                    <button class="page-btn">5</button>
                    <button class="page-btn">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>

            <!-- ADD PRODUCT TAB -->
            <div id="addProduct" class="tab-content">
                <div class="page-title">
                    <div class="page-title-left">
                        <i class="fas fa-plus"></i>
                        Add New Product
                    </div>
                </div>

                <div class="inventory-form">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Product Name</label>
                            <input type="text" class="form-input" placeholder="Enter product name">
                        </div>
                        <div class="form-group">
                            <label class="form-label">SKU</label>
                            <input type="text" class="form-input" placeholder="Enter SKU">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Category</label>
                            <select class="form-input">
                                <option>Select Category</option>
                                <option>Eco-Friendly Bottles</option>
                                <option>Reusable Bags</option>
                                <option>Bamboo Products</option>
                                <option>Solar Gadgets</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Price</label>
                            <input type="number" class="form-input" placeholder="Enter price">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Stock Quantity</label>
                            <input type="number" class="form-input" placeholder="Enter stock quantity">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select class="form-input">
                                <option>Active</option>
                                <option>Inactive</option>
                            </select>
                        </div>
                        <div class="form-group" style="grid-column: 1 / -1;">
                            <label class="form-label">Description</label>
                            <textarea class="form-input" rows="4" placeholder="Enter product description"></textarea>
                        </div>
                        <div class="form-group" style="grid-column: 1 / -1;">
                            <label class="form-label">Product Images</label>
                            <input type="file" class="form-input" multiple accept="image/*">
                        </div>
                    </div>
                    <div class="form-actions">
                        <button class="btn btn-cancel">Cancel</button>
                        <button class="btn btn-save">Save Product</button>
                    </div>
                </div>
            </div>

            <!-- CATEGORIES TAB -->
            <div id="categories" class="tab-content">
                <div class="page-title">
                    <div class="page-title-left">
                        <i class="fas fa-tags"></i>
                        Product Categories
                    </div>
                    <button class="add-btn">
                        <i class="fas fa-plus"></i>
                        Add Category
                    </button>
                </div>

                <div class="categories-grid">
                    <div class="category-card">
                        <div class="category-header">
                            <div class="category-name">Eco-Friendly Bottles</div>
                            <div class="category-actions">
                                <button class="action-btn edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="action-btn delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <div class="category-stats">
                            <div class="stat-item">
                                <div class="stat-value">24</div>
                                <div class="stat-label">Products</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">1,234</div>
                                <div class="stat-label">Sold</div>
                            </div>
                        </div>
                    </div>
                    <div class="category-card">
                        <div class="category-header">
                            <div class="category-name">Reusable Bags</div>
                            <div class="category-actions">
                                <button class="action-btn edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="action-btn delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <div class="category-stats">
                            <div class="stat-item">
                                <div class="stat-value">18</div>
                                <div class="stat-label">Products</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">892</div>
                                <div class="stat-label">Sold</div>
                            </div>
                        </div>
                    </div>
                    <div class="category-card">
                        <div class="category-header">
                            <div class="category-name">Bamboo Products</div>
                            <div class="category-actions">
                                <button class="action-btn edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="action-btn delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <div class="category-stats">
                            <div class="stat-item">
                                <div class="stat-value">31</div>
                                <div class="stat-label">Products</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">2,156</div>
                                <div class="stat-label">Sold</div>
                            </div>
                        </div>
                    </div>
                    <div class="category-card">
                        <div class="category-header">
                            <div class="category-name">Solar Gadgets</div>
                            <div class="category-actions">
                                <button class="action-btn edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="action-btn delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <div class="category-stats">
                            <div class="stat-item">
                                <div class="stat-value">12</div>
                                <div class="stat-label">Products</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">567</div>
                                <div class="stat-label">Sold</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- INVENTORY TAB -->
            <div id="inventory" class="tab-content">
                <div class="page-title">
                    <div class="page-title-left">
                        <i class="fas fa-warehouse"></i>
                        Inventory Management
                    </div>
                    <button class="add-btn">
                        <i class="fas fa-plus"></i>
                        Update Stock
                    </button>
                </div>

                <div class="inventory-form">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Select Product</label>
                            <select class="form-input">
                                <option>Select Product</option>
                                <option>Eco-Friendly Water Bottle</option>
                                <option>Reusable Shopping Bag</option>
                                <option>Bamboo Cutlery Set</option>
                                <option>Solar Power Bank</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Current Stock</label>
                            <input type="number" class="form-input" value="124" readonly>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Update Type</label>
                            <select class="form-input">
                                <option>Add Stock</option>
                                <option>Remove Stock</option>
                                <option>Set Stock</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Quantity</label>
                            <input type="number" class="form-input" placeholder="Enter quantity">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Reason</label>
                            <textarea class="form-input" rows="3" placeholder="Enter reason for stock update"></textarea>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button class="btn btn-cancel">Cancel</button>
                        <button class="btn btn-save">Update Stock</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">© 2025 Sustainify. All Rights Reserved</div>

    <!-- DELETE CONFIRMATION MODAL -->
    <div class="modal" id="deleteModal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title">Confirm Delete</div>
                <button class="modal-close" id="closeModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="modal-body">
                <p>Are you sure you want to delete this product? This action cannot be undone.</p>
            </div>
            
            <div class="modal-footer">
                <button class="modal-btn cancel" id="cancelDelete">Cancel</button>
                <button class="modal-btn confirm" id="confirmDelete">Delete</button>
            </div>
        </div>
    </div>

    <script>
        // Tab switching functionality
        function showTab(tabId, tabElement) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabId).classList.add('active');
            
            // Add active class to clicked tab
            tabElement.classList.add('active');
        }

        // Get DOM elements
        const modal = document.getElementById('deleteModal');
        const closeModalBtn = document.getElementById('closeModal');
        const cancelDeleteBtn = document.getElementById('cancelDelete');
        const confirmDeleteBtn = document.getElementById('confirmDelete');
        
        // Product ID to delete
        let productIdToDelete = null;
        
        // Open modal when delete button is clicked
        document.querySelectorAll('.action-btn.delete').forEach(btn => {
            btn.addEventListener('click', function() {
                productIdToDelete = this.getAttribute('data-id');
                modal.classList.add('active');
            });
        });
        
        // Close modal
        function closeModal() {
            modal.classList.remove('active');
            productIdToDelete = null;
        }
        
        closeModalBtn.addEventListener('click', closeModal);
        cancelDeleteBtn.addEventListener('click', closeModal);
        
        // Confirm delete
        confirmDeleteBtn.addEventListener('click', function() {
            if (productIdToDelete) {
                // In a real app, this would send a request to server
                console.log('Deleting product with ID:', productIdToDelete);
                
                // For demo purposes, we'll just show an alert
                alert('Product deleted successfully!');
                
                // Close modal
                closeModal();
            }
        });
        
        // Edit button functionality
        document.querySelectorAll('.action-btn.edit').forEach(btn => {
            btn.addEventListener('click', function() {
                const productId = this.getAttribute('data-id');
                // In a real app, this would navigate to edit page
                console.log('Editing product with ID:', productId);
                alert('Edit functionality would open product edit form');
            });
        });
        
        // Filter functionality
        document.querySelector('.filter-btn').addEventListener('click', function() {
            const categoryFilter = document.getElementById('categoryFilter').value;
            const statusFilter = document.getElementById('statusFilter').value;
            const priceFilter = document.getElementById('priceFilter').value;
            const searchInput = document.querySelector('.search-input').value.toLowerCase();
            
            // In a real app, this would filter products
            console.log('Filters applied:', {
                category: categoryFilter,
                status: statusFilter,
                price: priceFilter,
                search: searchInput
            });
            
            // Show success message
            alert('Filters applied successfully!');
        });
        
        // Add new product button
        document.querySelector('.add-btn').addEventListener('click', function() {
            // Switch to add product tab
            showTab('addProduct', document.querySelector('.tab:nth-child(2)'));
        });
        
        // Pagination
        document.querySelectorAll('.page-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Skip if button is disabled
                if (this.disabled) return;
                
                // Remove active class from all buttons
                document.querySelectorAll('.page-btn').forEach(b => b.classList.remove('active'));
                
                // Add active class to clicked button (if it's a number)
                if (!isNaN(this.textContent)) {
                    this.classList.add('active');
                }
                
                // In a real app, this would load appropriate page of products
                console.log('Page changed to:', this.textContent);
            });
        });
    </script>
</body>
</html>