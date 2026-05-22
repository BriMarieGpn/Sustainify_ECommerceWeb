<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sustainify - Admin - Orders Management</title>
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
 .top-header {
    height: 76px;
    background: #e6e7d4;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 30px;
    box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
    position: relative;
    z-index: 100;
}

.logo-area {
    display: flex;
    align-items: center;
    gap: 12px;
}

.main-logo {
    height: 100px;  
    width: auto;   
}

.header-title {
    position: relative; 
    font-size: 22px;
    font-weight: 700;
    color: #2e3a2f;
    font-family: 'Montserrat', sans-serif;
    margin: 0 auto; 
}

.admin-user {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
}

@keyframes leaf-sway {
    0%, 100% { transform: rotate(0deg); }
    50% { transform: rotate(10deg); }
}

.brand {
    font-size: 22px;
    font-weight: 700;
    color: #2e3a2f;
    font-family: 'Montserrat', sans-serif;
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

.admin-user {
    font-size: 16px;
    color: #2e3a2f;
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: color 0.3s ease;
}

.admin-user:hover {
    color: #145214;
}

.admin-dot {
    width: 18px;
    height: 18px;
    background: #4caf50;
    border-radius: 50%;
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
    padding: 20px;
    box-shadow: 3px 0 6px rgba(0, 0, 0, 0.05);


    height: auto;
    min-height: 100%;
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

        .export-btn {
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

        .export-btn:hover {
            background: #388e3c;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(76, 175, 80, 0.3);
        }

        .export-btn i {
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

        /* ===== ORDERS TABLE ===== */
        .orders-container {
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

        .orders-table {
            width: 100%;
            border-collapse: collapse;
        }

        .orders-table th {
            background: #4a6f12;
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            color: #ffffff;
            font-size: 14px;
            position: sticky;
            top: 0;
        }

        .orders-table td {
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 14px;
            color: #2e3a2f;
        }

        .orders-table tr:hover {
            background: #f5f9f5;
        }

        .order-id {
            font-weight: 600;
            color: #2e3a2f;
        }

        .customer-name {
            font-weight: 600;
            color: #3a332e;
        }

        .payment-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }

        .payment-paid {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .payment-pending {
            background: #fff8e1;
            color: #f57f17;
        }

        .payment-failed {
            background: #ffebee;
            color: #c62828;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }

        .status-pending {
            background: #fff8e1;
            color: #f57f17;
        }

        .status-processing {
            background: #e3f2fd;
            color: #1565c0;
        }

        .status-shipped {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .status-delivered {
            background: #e0f2f1;
            color: #00695c;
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

        .action-btn.view {
            color: #4caf50;
        }

        .action-btn.update {
            color: #2196f3;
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
            max-height: 80vh;
            overflow-y: auto;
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

        .order-details {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .detail-row {
            display: flex;
            border-bottom: 1px solid #f0f0f0;
            padding-bottom: 10px;
        }

        .detail-label {
            width: 150px;
            font-weight: 600;
            color: #2a4620;
        }

        .detail-value {
            flex: 1;
            color: #2e3a2f;
        }

        .order-items {
            margin-top: 20px;
        }

        .order-item {
            display: flex;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .item-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            margin-right: 15px;
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-weight: 600;
            color: #2e3a2f;
            margin-bottom: 5px;
        }

        .item-meta {
            font-size: 14px;
            color: #666;
        }

        .item-price {
            font-weight: 600;
            color: #2e3a2f;
        }

        .update-status {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }

        .update-group {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .update-label {
            width: 150px;
            font-weight: 600;
            color: #2a4620;
        }

        .update-select {
            flex: 1;
            padding: 8px 12px;
            border: 1px solid #b5d8b5;
            border-radius: 6px;
            background: #fff;
            font-size: 14px;
            color: #2e3a2f;
            outline: none;
            transition: all 0.3s ease;
        }

        .update-select:focus {
            border-color: #4caf50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.3);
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

        .modal-btn.update {
            background: #4caf50;
            border: none;
            color: white;
        }

        .modal-btn.update:hover {
            background: #388e3c;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(76, 175, 80, 0.3);
        }

        /* ===== FOOTER ===== */
        .footer {
            text-align: center;
            padding: 14px 20px;
            font-size: 14px;
            color: #2e3a2f;
            background: #ebe8ca;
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

<div class="top-header">
    <div class="logo-area">
        <img src="Slogo-removebg-preview.png" class="main-logo">
        <div class="brand">Sustainify Admin</div>
    </div>

    <div class="header-title">Orders Management</div>

    <div class="admin-user">
        <div class="admin-dot"></div>
        Admin User
    </div>
</div>
    <div class="layout">
        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="sidebar-title">
                <i class="fas fa-box"></i>
                Products
            </div>
            <ul>
                <li><a href="products.php" style="color: inherit; text-decoration: none;">Manage Products</a></li>
            </ul>

            <div class="sidebar-title">
                <i class="fas fa-shopping-cart"></i>
                Orders
            </div>
            <ul>
                <li class="active">All Orders</li>
                <li><a href="orders.php#pending" style="color: inherit; text-decoration: none;">Pending Orders</a></li>
                <li><a href="orders.php#processing" style="color: inherit; text-decoration: none;">Processing Orders</a></li>
                <li><a href="orders.php#shipped" style="color: inherit; text-decoration: none;">Shipped Orders</a></li>
                <li><a href="orders.php#delivered" style="color: inherit; text-decoration: none;">Delivered Orders</a></li>
            </ul>

            <div class="sidebar-title">
                <i class="fas fa-users"></i>
                Users
            </div>
            <ul>
                <li><a href="users.php" style="color: inherit; text-decoration: none;">Manage Users</a></li>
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
                <div class="tab active" onclick="showTab('allOrders', this)">All Orders</div>
                <div class="tab" onclick="showTab('pendingOrders', this)">Pending Orders</div>
                <div class="tab" onclick="showTab('processingOrders', this)">Processing Orders</div>
                <div class="tab" onclick="showTab('shippedOrders', this)">Shipped Orders</div>
                <div class="tab" onclick="showTab('deliveredOrders', this)">Delivered Orders</div>
            </div>

            <!-- ALL ORDERS TAB -->
            <div id="allOrders" class="tab-content active">
                <div class="page-title">
                    <div class="page-title-left">
                        <i class="fas fa-shopping-cart"></i>
                        All Orders
                    </div>
                    <button class="export-btn">
                        <i class="fas fa-download"></i>
                        Export Orders
                    </button>
                </div>

                <!-- FILTERS -->
                <div class="filters">
                    <div class="filter-group">
                        <div class="filter-label">Payment Status</div>
                        <select class="filter-select" id="paymentFilter">
                            <option value="all">All Status</option>
                            <option value="paid">Paid</option>
                            <option value="pending">Pending</option>
                            <option value="failed">Failed</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <div class="filter-label">Date Range</div>
                        <select class="filter-select" id="dateFilter">
                            <option value="all">All Time</option>
                            <option value="today">Today</option>
                            <option value="week">This Week</option>
                            <option value="month">This Month</option>
                            <option value="quarter">This Quarter</option>
                        </select>
                    </div>
                    
                    <div class="search-box">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" class="search-input" placeholder="Search orders...">
                    </div>
                    
                    <button class="filter-btn">Apply Filters</button>
                </div>

                <!-- ORDERS TABLE -->
                <div class="orders-container">
                    <div class="table-wrapper">
                        <table class="orders-table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer Name</th>
                                    <th>Total Amount</th>
                                    <th>Payment Status</th>
                                    <th>Order Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="order-id">#ORD-001</td>
                                    <td class="customer-name">John Doe</td>
                                    <td>$45.99</td>
                                    <td><span class="payment-badge payment-paid">Paid</span></td>
                                    <td><span class="status-badge status-pending">Pending</span></td>
                                    <td>June 15, 2023</td>
                                    <td>
                                        <div class="actions">
                                            <button class="action-btn view" data-id="1">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="action-btn update" data-id="1">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="order-id">#ORD-002</td>
                                    <td class="customer-name">Sarah Miller</td>
                                    <td>$28.99</td>
                                    <td><span class="payment-badge payment-paid">Paid</span></td>
                                    <td><span class="status-badge status-processing">Processing</span></td>
                                    <td>June 14, 2023</td>
                                    <td>
                                        <div class="actions">
                                            <button class="action-btn view" data-id="2">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="action-btn update" data-id="2">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="order-id">#ORD-003</td>
                                    <td class="customer-name">Michael Johnson</td>
                                    <td>$67.99</td>
                                    <td><span class="payment-badge payment-paid">Paid</span></td>
                                    <td><span class="status-badge status-shipped">Shipped</span></td>
                                    <td>June 13, 2023</td>
                                    <td>
                                        <div class="actions">
                                            <button class="action-btn view" data-id="3">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="action-btn update" data-id="3">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="order-id">#ORD-004</td>
                                    <td class="customer-name">Emily Brown</td>
                                    <td>$52.99</td>
                                    <td><span class="payment-badge payment-pending">Pending</span></td>
                                    <td><span class="status-badge status-pending">Pending</span></td>
                                    <td>June 12, 2023</td>
                                    <td>
                                        <div class="actions">
                                            <button class="action-btn view" data-id="4">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="action-btn update" data-id="4">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="order-id">#ORD-005</td>
                                    <td class="customer-name">David Wilson</td>
                                    <td>$89.99</td>
                                    <td><span class="payment-badge payment-paid">Paid</span></td>
                                    <td><span class="status-badge status-delivered">Delivered</span></td>
                                    <td>June 10, 2023</td>
                                    <td>
                                        <div class="actions">
                                            <button class="action-btn view" data-id="5">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="order-id">#ORD-006</td>
                                    <td class="customer-name">Lisa Thompson</td>
                                    <td>$35.99</td>
                                    <td><span class="payment-badge payment-failed">Failed</span></td>
                                    <td><span class="status-badge status-pending">Pending</span></td>
                                    <td>June 9, 2023</td>
                                    <td>
                                        <div class="actions">
                                            <button class="action-btn view" data-id="6">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="action-btn update" data-id="6">
                                                <i class="fas fa-sync-alt"></i>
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

            <!-- PENDING ORDERS TAB -->
            <div id="pendingOrders" class="tab-content">
                <div class="page-title">
                    <div class="page-title-left">
                        <i class="fas fa-clock"></i>
                        Pending Orders
                    </div>
                </div>

                <div class="orders-container">
                    <div class="table-wrapper">
                        <table class="orders-table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer Name</th>
                                    <th>Total Amount</th>
                                    <th>Payment Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="order-id">#ORD-001</td>
                                    <td class="customer-name">John Doe</td>
                                    <td>$45.99</td>
                                    <td><span class="payment-badge payment-paid">Paid</span></td>
                                    <td>June 15, 2023</td>
                                    <td>
                                        <div class="actions">
                                            <button class="action-btn view" data-id="1">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="action-btn update" data-id="1">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="order-id">#ORD-004</td>
                                    <td class="customer-name">Emily Brown</td>
                                    <td>$52.99</td>
                                    <td><span class="payment-badge payment-pending">Pending</span></td>
                                    <td>June 12, 2023</td>
                                    <td>
                                        <div class="actions">
                                            <button class="action-btn view" data-id="4">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="action-btn update" data-id="4">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- PROCESSING ORDERS TAB -->
            <div id="processingOrders" class="tab-content">
                <div class="page-title">
                    <div class="page-title-left">
                        <i class="fas fa-cogs"></i>
                        Processing Orders
                    </div>
                </div>

                <div class="orders-container">
                    <div class="table-wrapper">
                        <table class="orders-table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer Name</th>
                                    <th>Total Amount</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="order-id">#ORD-002</td>
                                    <td class="customer-name">Sarah Miller</td>
                                    <td>$28.99</td>
                                    <td>June 14, 2023</td>
                                    <td>
                                        <div class="actions">
                                            <button class="action-btn view" data-id="2">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="action-btn update" data-id="2">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- SHIPPED ORDERS TAB -->
            <div id="shippedOrders" class="tab-content">
                <div class="page-title">
                    <div class="page-title-left">
                        <i class="fas fa-truck"></i>
                        Shipped Orders
                    </div>
                </div>

                <div class="orders-container">
                    <div class="table-wrapper">
                        <table class="orders-table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer Name</th>
                                    <th>Total Amount</th>
                                    <th>Tracking Number</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="order-id">#ORD-003</td>
                                    <td class="customer-name">Michael Johnson</td>
                                    <td>$67.99</td>
                                    <td>TRK123456789</td>
                                    <td>June 13, 2023</td>
                                    <td>
                                        <div class="actions">
                                            <button class="action-btn view" data-id="3">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="action-btn update" data-id="3">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- DELIVERED ORDERS TAB -->
            <div id="deliveredOrders" class="tab-content">
                <div class="page-title">
                    <div class="page-title-left">
                        <i class="fas fa-check-circle"></i>
                        Delivered Orders
                    </div>
                </div>

                <div class="orders-container">
                    <div class="table-wrapper">
                        <table class="orders-table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer Name</th>
                                    <th>Total Amount</th>
                                    <th>Delivery Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="order-id">#ORD-005</td>
                                    <td class="customer-name">David Wilson</td>
                                    <td>$89.99</td>
                                    <td>June 10, 2023</td>
                                    <td>
                                        <div class="actions">
                                            <button class="action-btn view" data-id="5">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">© 2025 Sustainify. All Rights Reserved</div>

    <!-- ORDER DETAILS MODAL -->
    <div class="modal" id="orderModal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title">Order Details</div>
                <button class="modal-close" id="closeModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="modal-body">
                <div class="order-details">
                    <div class="detail-row">
                        <div class="detail-label">Order ID:</div>
                        <div class="detail-value">#ORD-001</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Customer Name:</div>
                        <div class="detail-value">John Doe</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Email:</div>
                        <div class="detail-value">john.doe@example.com</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Phone:</div>
                        <div class="detail-value">+1 234 567 8901</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Shipping Address:</div>
                        <div class="detail-value">123 Main St, Anytown, CA 12345, USA</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Payment Method:</div>
                        <div class="detail-value">Credit Card</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Payment Status:</div>
                        <div class="detail-value"><span class="payment-badge payment-paid">Paid</span></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Order Status:</div>
                        <div class="detail-value"><span class="status-badge status-pending">Pending</span></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Order Date:</div>
                        <div class="detail-value">June 15, 2023</div>
                    </div>
                </div>
                
                <div class="order-items">
                    <h3>Order Items</h3>
                    <div class="order-item">
                        <img src="https://picsum.photos/seed/bottle/60/60.jpg" alt="Product" class="item-image">
                        <div class="item-details">
                            <div class="item-name">Eco-Friendly Water Bottle</div>
                            <div class="item-meta">SKU: EF-001 | Quantity: 2</div>
                        </div>
                        <div class="item-price">$31.98</div>
                    </div>
                    <div class="order-item">
                        <img src="https://picsum.photos/seed/straw/60/60.jpg" alt="Product" class="item-image">
                        <div class="item-details">
                            <div class="item-name">Reusable Metal Straws</div>
                            <div class="item-meta">SKU: EF-005 | Quantity: 1</div>
                        </div>
                        <div class="item-price">$8.99</div>
                    </div>
                    <div class="order-item">
                        <img src="https://picsum.photos/seed/lunchbox/60/60.jpg" alt="Product" class="item-image">
                        <div class="item-details">
                            <div class="item-name">Eco Lunch Box</div>
                            <div class="item-meta">SKU: EF-006 | Quantity: 1</div>
                        </div>
                        <div class="item-price">$22.99</div>
                    </div>
                </div>
                
                <div class="update-status">
                    <h3>Update Order Status</h3>
                    <div class="update-group">
                        <div class="update-label">Order Status:</div>
                        <select class="update-select" id="orderStatusUpdate">
                            <option value="pending">Pending</option>
                            <option value="processing">Processing</option>
                            <option value="shipped">Shipped</option>
                            <option value="delivered">Delivered</option>
                        </select>
                    </div>
                    <div class="update-group">
                        <div class="update-label">Tracking Number:</div>
                        <input type="text" class="update-select" placeholder="Enter tracking number (if applicable)">
                    </div>
                </div>
            </div>
            
            <div class="modal-footer">
                <button class="modal-btn cancel" id="cancelView">Close</button>
                <button class="modal-btn update" id="updateOrder">Update Order</button>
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
        const modal = document.getElementById('orderModal');
        const closeModalBtn = document.getElementById('closeModal');
        const cancelViewBtn = document.getElementById('cancelView');
        const updateOrderBtn = document.getElementById('updateOrder');
        
        // Order ID to view/update
        let orderIdToView = null;
        
        // Open modal when view button is clicked
        document.querySelectorAll('.action-btn.view').forEach(btn => {
            btn.addEventListener('click', function() {
                orderIdToView = this.getAttribute('data-id');
                modal.classList.add('active');
            });
        });
        
        // Open modal when update button is clicked
        document.querySelectorAll('.action-btn.update').forEach(btn => {
            btn.addEventListener('click', function() {
                orderIdToView = this.getAttribute('data-id');
                modal.classList.add('active');
            });
        });
        
        // Close modal
        function closeModal() {
            modal.classList.remove('active');
            orderIdToView = null;
        }
        
        closeModalBtn.addEventListener('click', closeModal);
        cancelViewBtn.addEventListener('click', closeModal);
        
        // Update order
        updateOrderBtn.addEventListener('click', function() {
            if (orderIdToView) {
                const statusUpdate = document.getElementById('orderStatusUpdate').value;
                const trackingNumber = document.querySelector('input[placeholder="Enter tracking number (if applicable)"]').value;
                
                // In a real app, this would send a request to server
                console.log('Updating order with ID:', orderIdToView);
                console.log('New status:', statusUpdate);
                console.log('Tracking number:', trackingNumber);
                
                // For demo purposes, we'll just show an alert
                alert('Order updated successfully!');
                
                // Close modal
                closeModal();
            }
        });
        
        // Export orders button
        document.querySelector('.export-btn').addEventListener('click', function() {
            // In a real app, this would export orders
            alert('Export functionality would download orders data');
        });
        
        // Filter functionality
        document.querySelector('.filter-btn').addEventListener('click', function() {
            const paymentFilter = document.getElementById('paymentFilter').value;
            const dateFilter = document.getElementById('dateFilter').value;
            const searchInput = document.querySelector('.search-input').value.toLowerCase();
            
            // In a real app, this would filter orders
            console.log('Filters applied:', {
                payment: paymentFilter,
                date: dateFilter,
                search: searchInput
            });
            
            // Show success message
            alert('Filters applied successfully!');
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
                
                // In a real app, this would load appropriate page of orders
                console.log('Page changed to:', this.textContent);
            });
        });
    </script>
</body>
</html>