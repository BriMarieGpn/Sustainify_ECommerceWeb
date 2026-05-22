<?php
// For backward compatibility with seller files
// This file just redirects to the root config.php

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include root config
require_once '../config.php';

// Set seller-specific session variables if needed
if (isset($_SESSION['role']) && $_SESSION['role'] == 'seller' && !isset($_SESSION['shop_name'])) {
    $sellerInfo = getSellerInfo($_SESSION['user_id']);
    if ($sellerInfo) {
        $_SESSION['shop_name'] = $sellerInfo['shop_name'];
    }
}
?>