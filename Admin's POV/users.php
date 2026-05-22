<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sustainify - Admin - Users Management</title>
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
            color: #4a6f12;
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
            cursor:pointer;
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
            background: #4a6f12;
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
            align-items: flex-end;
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

        /* ===== USERS TABLE ===== */
        .users-container {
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

        .users-table {
            width: 100%;
            border-collapse: collapse;
        }

        .users-table th {
            background: #4a6f12;
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            color: #ffffff;
            font-size: 14px;
            position: sticky;
            top: 0;
        }

        .users-table td {
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 14px;
            color: #2e3a2f;
        }

        .users-table tr:hover {
            background: #f5f9f5;
        }

        .user-id {
            font-weight: 600;
            color: #2e3a2f;
        }

        .user-name {
            font-weight: 600;
            color: #2e3a2f;
        }

        .user-email {
            color: #2e3a2f;
        }

        .role-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }

        .role-admin {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .role-customer {
            background: #e3f2fd;
            color: #1565c0;
        }

        .role-seller {
            background: #fff8e1;
            color: #f57f17;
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

        .status-banned {
            background: #ffebee;
            color: #c62828;
        }

        .status-suspended {
            background: #fff8e1;
            color: #f57f17;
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

        .action-btn.ban {
            color: #f44336;
        }

        .action-btn.suspend {
            color: #ff9800;
        }

        .action-btn.activate {
            color: #4caf50;
        }

        /* ===== USER PROFILE ===== */
        .profile-container {
            background: #fff;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            border: 1px solid #d9e7d9;
            overflow: hidden;
        }

        .profile-header {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e0e0e0;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #e0e0e0;
            margin-right: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 36px;
            font-weight: 700;
            color: #4caf50;
        }

        .profile-info {
            flex: 1;
        }

        .profile-name {
            font-size: 24px;
            font-weight: 700;
            color: #2a4620;
            margin-bottom: 5px;
        }

        .profile-email {
            font-size: 16px;
            color: #2e3a2f;
            margin-bottom: 5px;
        }

        .profile-role {
            display: inline-block;
            margin-bottom: 5px;
        }

        .profile-status {
            display: inline-block;
        }

        .profile-section {
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #2a4620;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 10px;
            color: #4caf50;
        }

        .address-list {
            background: #f5f9f5;
            border-radius: 8px;
            padding: 15px;
        }

        .address-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .address-item:last-child {
            border-bottom: none;
        }

        .address-info {
            flex: 1;
        }

        .address-type {
            font-weight: 600;
            color: #2a4620;
            margin-bottom: 5px;
        }

        .address-text {
            color: #2e3a2f;
        }

        .address-actions {
            display: flex;
            gap: 10px;
        }

        .address-btn {
            padding: 5px 10px;
            background: #4caf50;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .address-btn:hover {
            background: #388e3c;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(76, 175, 80, 0.3);
        }

        .address-btn.delete {
            background: #f44336;
        }

        .address-btn.delete:hover {
            background: #d32f2f;
        }

        .order-history {
            background: #f5f9f5;
            border-radius: 8px;
            padding: 15px;
        }

        .order-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .order-id {
            font-weight: 600;
            color: #2a4620;
            width: 120px;
        }

        .order-date {
            color: #2e3a2f;
            width: 120px;
        }

        .order-total {
            font-weight: 600;
            color: #2e3a2f;
            width: 100px;
        }

        .order-status {
            width: 120px;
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
        <div class="header-title">Users Management</div>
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
                <li class="active">Manage Users</li>
            </ul>

            <div class="sidebar-title">
                <i class="fas fa-cog"></i>
                Settings
            </div>
            <ul>
                <li><a href="settings.html" style="color: inherit; text-decoration: none;">System Settings</a></li>
            </ul>
        </div>

        <!-- MAIN CONTENT -->
        <div class="main">
            <!-- TABS -->
            <div class="tabs">
                <div class="tab active" onclick="showTab('allUsers', this)">All Users</div>
                <div class="tab" onclick="showTab('userProfile', this)">User Profile</div>
            </div>

            <!-- ALL USERS TAB -->
            <div id="allUsers" class="tab-content active">
                <div class="page-title">
                    <div class="page-title-left">
                        <i class="fas fa-users"></i>
                        All Users
                    </div>
                    <button class="add-btn">
                        <i class="fas fa-plus"></i>
                        Add New User
                    </button>
                </div>

                <!-- FILTERS -->
                <div class="filters">
                    <div class="filter-group">
                        <div class="filter-label">Role</div>
                        <select class="filter-select" id="roleFilter">
                            <option value="all">All Roles</option>
                            <option value="admin">Admin</option>
                            <option value="customer">Customer</option>
                            <option value="seller">Seller</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <div class="filter-label">Status</div>
                        <select class="filter-select" id="statusFilter">
                            <option value="all">All Status</option>
                            <option value="active">Active</option>
                            <option value="banned">Banned</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>
                    
                    <div class="search-box">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" class="search-input" placeholder="Search users...">
                    </div>
                    
                    <button class="filter-btn">Apply Filters</button>
                </div>

                <!-- USERS TABLE -->
                <div class="users-container">
                    <div class="table-wrapper">
                        <table class="users-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Account Status</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="user-id">#001</td>
                                    <td class="user-name">John Doe</td>
                                    <td class="user-email">john.doe@example.com</td>
                                    <td><span class="role-badge role-customer">Customer</span></td>
                                    <td><span class="status-badge status-active">Active</span></td>
                                    <td>June 15, 2023</td>
                                    <td>
                                        <div class="actions">
                                            <button class="action-btn view" data-id="1">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="action-btn ban" data-id="1">
                                                <i class="fas fa-ban"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="user-id">#002</td>
                                    <td class="user-name">Sarah Miller</td>
                                    <td class="user-email">sarah.miller@example.com</td>
                                    <td><span class="role-badge role-seller">Seller</span></td>
                                    <td><span class="status-badge status-active">Active</span></td>
                                    <td>June 14, 2023</td>
                                    <td>
                                        <div class="actions">
                                            <button class="action-btn view" data-id="2">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="action-btn suspend" data-id="2">
                                                <i class="fas fa-pause"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="user-id">#003</td>
                                    <td class="user-name">Michael Johnson</td>
                                    <td class="user-email">michael.johnson@example.com</td>
                                    <td><span class="role-badge role-customer">Customer</span></td>
                                    <td><span class="status-badge status-banned">Banned</span></td>
                                    <td>June 13, 2023</td>
                                    <td>
                                        <div class="actions">
                                            <button class="action-btn view" data-id="3">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="action-btn activate" data-id="3">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="user-id">#004</td>
                                    <td class="user-name">Emily Brown</td>
                                    <td class="user-email">emily.brown@example.com</td>
                                    <td><span class="role-badge role-seller">Seller</span></td>
                                    <td><span class="status-badge status-suspended">Suspended</span></td>
                                    <td>June 12, 2023</td>
                                    <td>
                                        <div class="actions">
                                            <button class="action-btn view" data-id="4">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="action-btn activate" data-id="4">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="user-id">#005</td>
                                    <td class="user-name">David Wilson</td>
                                    <td class="user-email">david.wilson@example.com</td>
                                    <td><span class="role-badge role-admin">Admin</span></td>
                                    <td><span class="status-badge status-active">Active</span></td>
                                    <td>June 10, 2023</td>
                                    <td>
                                        <div class="actions">
                                            <button class="action-btn view" data-id="5">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="action-btn suspend" data-id="5">
                                                <i class="fas fa-pause"></i>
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

            <!-- USER PROFILE TAB -->
            <div id="userProfile" class="tab-content">
                <div class="page-title">
                    <div class="page-title-left">
                        <i class="fas fa-user-circle"></i>
                        User Profile
                    </div>
                </div>

                <div class="profile-container">
                    <div class="profile-header">
                        <div class="profile-avatar">JD</div>
                        <div class="profile-info">
                            <div class="profile-name">John Doe</div>
                            <div class="profile-email">john.doe@example.com</div>
                            <div class="profile-role">
                                <span class="role-badge role-customer">Customer</span>
                            </div>
                            <div class="profile-status">
                                <span class="status-badge status-active">Active</span>
                            </div>
                        </div>
                    </div>

                    <div class="profile-section">
                        <div class="section-title">
                            <i class="fas fa-envelope"></i>
                            Contact Information
                        </div>
                        <div class="address-list">
                            <div class="address-item">
                                <div class="address-info">
                                    <div class="address-type">Email</div>
                                    <div class="address-text">john.doe@example.com</div>
                                </div>
                            </div>
                            <div class="address-item">
                                <div class="address-info">
                                    <div class="address-type">Phone</div>
                                    <div class="address-text">+1 234 567 8901</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="profile-section">
                        <div class="section-title">
                            <i class="fas fa-map-marker-alt"></i>
                            Addresses
                        </div>
                        <div class="address-list">
                            <div class="address-item">
                                <div class="address-info">
                                    <div class="address-type">Home Address</div>
                                    <div class="address-text">123 Main St, Anytown, CA 12345, USA</div>
                                </div>
                                <div class="address-actions">
                                    <button class="address-btn">Edit</button>
                                    <button class="address-btn delete">Delete</button>
                                </div>
                            </div>
                            <div class="address-item">
                                <div class="address-info">
                                    <div class="address-type">Work Address</div>
                                    <div class="address-text">456 Business Ave, Worktown, NY 67890, USA</div>
                                </div>
                                <div class="address-actions">
                                    <button class="address-btn">Edit</button>
                                    <button class="address-btn delete">Delete</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="profile-section">
                        <div class="section-title">
                            <i class="fas fa-shopping-cart"></i>
                            Order History
                        </div>
                        <div class="order-history">
                            <div class="order-item">
                                <div class="order-id">#ORD-001</div>
                                <div class="order-date">June 15, 2023</div>
                                <div class="order-total">$45.99</div>
                                <div class="order-status">
                                    <span class="status-badge status-delivered">Delivered</span>
                                </div>
                            </div>
                            <div class="order-item">
                                <div class="order-id">#ORD-005</div>
                                <div class="order-date">June 10, 2023</div>
                                <div class="order-total">$89.99</div>
                                <div class="order-status">
                                    <span class="status-badge status-delivered">Delivered</span>
                                </div>
                            </div>
                            <div class="order-item">
                                <div class="order-id">#ORD-008</div>
                                <div class="order-date">May 28, 2023</div>
                                <div class="order-total">$32.99</div>
                                <div class="order-status">
                                    <span class="status-badge status-shipped">Shipped</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">© 2025 Sustainify. All Rights Reserved</div>

    <!-- ACTION MODAL -->
    <div class="modal" id="actionModal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title" id="modalTitle">Confirm Action</div>
                <button class="modal-close" id="closeModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="modal-body">
                <p id="modalMessage">Are you sure you want to perform this action?</p>
            </div>
            
            <div class="modal-footer">
                <button class="modal-btn cancel" id="cancelAction">Cancel</button>
                <button class="modal-btn confirm" id="confirmAction">Confirm</button>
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
        const modal = document.getElementById('actionModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalMessage = document.getElementById('modalMessage');
        const closeModalBtn = document.getElementById('closeModal');
        const cancelActionBtn = document.getElementById('cancelAction');
        const confirmActionBtn = document.getElementById('confirmAction');
        
        // User ID and action type
        let userIdToAction = null;
        let actionType = null;
        
        // View user profile
        document.querySelectorAll('.action-btn.view').forEach(btn => {
            btn.addEventListener('click', function() {
                userIdToAction = this.getAttribute('data-id');
                // Switch to user profile tab
                showTab('userProfile', document.querySelector('.tab:nth-child(2)'));
            });
        });
        
        // Ban user
        document.querySelectorAll('.action-btn.ban').forEach(btn => {
            btn.addEventListener('click', function() {
                userIdToAction = this.getAttribute('data-id');
                actionType = 'ban';
                
                modalTitle.textContent = 'Confirm Ban';
                modalMessage.textContent = 'Are you sure you want to ban this user? This action cannot be undone.';
                modal.classList.add('active');
            });
        });
        
        // Suspend user
        document.querySelectorAll('.action-btn.suspend').forEach(btn => {
            btn.addEventListener('click', function() {
                userIdToAction = this.getAttribute('data-id');
                actionType = 'suspend';
                
                modalTitle.textContent = 'Confirm Suspend';
                modalMessage.textContent = 'Are you sure you want to suspend this user?';
                modal.classList.add('active');
            });
        });
        
        // Activate user
        document.querySelectorAll('.action-btn.activate').forEach(btn => {
            btn.addEventListener('click', function() {
                userIdToAction = this.getAttribute('data-id');
                actionType = 'activate';
                
                modalTitle.textContent = 'Confirm Activation';
                modalMessage.textContent = 'Are you sure you want to activate this user?';
                modal.classList.add('active');
            });
        });
        
        // Close modal
        function closeModal() {
            modal.classList.remove('active');
            userIdToAction = null;
            actionType = null;
        }
        
        closeModalBtn.addEventListener('click', closeModal);
        cancelActionBtn.addEventListener('click', closeModal);
        
        // Confirm action
        confirmActionBtn.addEventListener('click', function() {
            if (userIdToAction && actionType) {
                // In a real app, this would send a request to server
                console.log('Performing action:', actionType);
                console.log('User ID:', userIdToAction);
                
                // For demo purposes, we'll just show an alert
                alert(`User ${actionType}d successfully!`);
                
                // Close modal
                closeModal();
            }
        });
        
        // Filter functionality
        document.querySelector('.filter-btn').addEventListener('click', function() {
            const roleFilter = document.getElementById('roleFilter').value;
            const statusFilter = document.getElementById('statusFilter').value;
            const searchInput = document.querySelector('.search-input').value.toLowerCase();
            
            // In a real app, this would filter users
            console.log('Filters applied:', {
                role: roleFilter,
                status: statusFilter,
                search: searchInput
            });
            
            // Show success message
            alert('Filters applied successfully!');
        });
        
        // Add new user button
        document.querySelector('.add-btn').addEventListener('click', function() {
            // In a real app, this would open add user form
            alert('Add User functionality would open user creation form');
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
                
                // In a real app, this would load appropriate page of users
                console.log('Page changed to:', this.textContent);
            });
        });
    </script>
</body>
</html>