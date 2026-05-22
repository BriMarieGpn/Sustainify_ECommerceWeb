<?php
// Database configuration
 $host = 'localhost';
 $username = 'root';
 $password = '';
 $database = 'sustainify';

// Create connection
 $conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get product ID from request
 $product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Query to get product details
 $sql = "SELECT * FROM products WHERE id = $product_id";
 $result = $conn->query($sql);

 $product = null;
if ($result->num_rows > 0) {
    $product = $result->fetch_assoc();
}

 $conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sustainify - Product Name</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=stylesheet" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    /* Reset and base styles */
    * {
        color: #2e3a2f !important;
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Roboto', Arial, sans-serif;
    }

    body {
        background: #f0faf0;
        overflow-x: hidden;
    }

    /* Animation keyframes */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    @keyframes slideDown {
        from { 
            opacity: 0;
            transform: translateY(-20px);
        }
        to { 
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes slideUp {
        from { 
            opacity: 0;
            transform: translateY(20px);
        }
        to { 
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }

    /* Header styles - matching homepage */
    header {
        background: #a5d6a7;
        padding: 10px 20px;
        display: flex;
        flex-direction: column;
        gap: 5px;
        border-bottom: 1px solid #8bc34a;
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
        animation: slideDown 0.5s ease;
    }

    .header-row1 {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header-row1 .start-follow {
        font-size: 14px;
        font-weight: 500;
        transition: color 0.3s ease;
    }
    
    .header-row1 .start-follow:hover {
        color: #145214 !important;
    }

    .header-row1 .username-dawg {
        display: flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        padding: 5px 10px;
        border-radius: 20px;
        transition: background-color 0.3s ease;
    }
    
    .header-row1 .username-dawg:hover {
        background-color: rgba(255, 255, 255, 0.3);
    }

    .header-row2 {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .logo-box {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .logo-box img {
        width: 80%;
        height: 80%;
        object-fit: contain;
    }

    .header-title {
        font-size: 24px;
        font-weight: bold;
        margin-left: 10px;
        font-family: 'Montserrat', sans-serif;
        cursor: pointer;
        transition: color 0.3s ease;
    }
    
    .header-title:hover {
        color: #145214 !important;
    }

    .searchbar {
        flex: 1;
        display: flex;
        margin-left: 20px;
        margin-right: 20px;
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transition: box-shadow 0.3s ease;
    }
    
    .searchbar:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .searchbar input {
        flex: 1;
        padding: 12px 15px;
        border: none;
        background: white;
        font-size: 14px;
        outline: none;
    }

    .searchbar button {
        padding: 12px 20px;
        border: none;
        background: #4caf50;
        cursor: pointer;
        color: white;
        font-weight: bold;
        transition: background-color 0.3s ease;
    }
    
    .searchbar button:hover {
        background: #388e3c;
    }

    /* Fixed cart icon styling */
    .cart-container {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: transform 0.3s ease;
    }
    
    .cart-container:hover {
        transform: scale(1.1);
    }
    
    .cart-icon {
        font-size: 24px;
        background: #28bb2d;
        color: white !important;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 6px rgba(76, 175, 80, 0.4);
        transition: box-shadow 0.3s ease;
    }
    
    .cart-container:hover .cart-icon {
        box-shadow: 0 6px 10px rgba(76, 175, 80, 0.7);
    }
    
    .cart-count {
        position: absolute;
        top: -5px;
        right: -5px;
        background: #ff5252;
        color: white !important;
        font-size: 11px;
        font-weight: bold;
        min-width: 18px;
        height: 18px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 4px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        animation: pulse 2s infinite;
    }

    /* Breadcrumb navigation */
    .breadcrumb {
        padding: 15px 20px;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        color: #4a6f12 !important;
    }
    
    .breadcrumb a {
        color: #4a6f12 !important;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .breadcrumb a:hover {
        color: #145214 !important;
        text-decoration: underline;
    }
    
    .breadcrumb .separator {
        color: #8bc34a !important;
    }

    /* Main content styles */
    main {
        padding: 0 20px 40px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .product-container {
        display: flex;
        gap: 30px;
        margin-top: 20px;
        animation: fadeIn 0.7s ease;
    }

    /* Product gallery */
    .product-gallery {
        flex: 1;
        max-width: 500px;
    }

    .main-image-container {
        position: relative;
        width: 100%;
        aspect-ratio: 1 / 1;
        overflow: hidden;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        margin-bottom: 15px;
        background: #f5f5f5;
        cursor: zoom-in;
    }

    .main-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .main-image-container:hover .main-image {
        transform: scale(1.05);
    }

    .zoom-badge {
        position: absolute;
        bottom: 10px;
        right: 10px;
        background: rgba(0, 0, 0, 0.5);
        color: white !important;
        padding: 5px 10px;
        border-radius: 15px;
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .thumbnail-gallery {
        display: flex;
        gap: 10px;
        overflow-x: auto;
        padding: 5px 0;
        scrollbar-width: thin;
        scrollbar-color: #a5d6a7 #f0faf0;
    }

    .thumbnail-gallery::-webkit-scrollbar {
        height: 6px;
    }

    .thumbnail-gallery::-webkit-scrollbar-track {
        background: #f0faf0;
        border-radius: 3px;
    }

    .thumbnail-gallery::-webkit-scrollbar-thumb {
        background: #a5d6a7;
        border-radius: 3px;
    }

    .thumbnail {
        width: 80px;
        height: 80px;
        border-radius: 8px;
        overflow: hidden;
        cursor: pointer;
        border: 2px solid transparent;
        transition: border-color 0.3s ease, transform 0.3s ease;
        flex-shrink: 0;
    }

    .thumbnail:hover {
        transform: scale(1.05);
    }

    .thumbnail.active {
        border-color: #4caf50;
    }

    .thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Product information */
    .product-info {
        flex: 1;
        padding: 0 10px;
    }

    .product-name {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 10px;
        font-family: 'Montserrat', sans-serif;
        line-height: 1.3;
    }

    .product-rating {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
    }

    .stars {
        color: #ffc107 !important;
        font-size: 16px;
    }

    .rating-count {
        font-size: 14px;
        color: #666 !important;
    }

    .product-price {
        font-size: 24px;
        font-weight: 700;
        color: #4caf50 !important;
        margin-bottom: 20px;
    }

    .original-price {
        text-decoration: line-through;
        color: #999 !important;
        font-size: 16px;
        font-weight: 400;
        margin-left: 10px;
    }

    .discount-badge {
        display: inline-block;
        background: #ff5252;
        color: white !important;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 500;
        margin-left: 10px;
    }

    /* Product options */
    .option-group {
        margin-bottom: 20px;
    }

    .option-label {
        font-weight: 600;
        margin-bottom: 10px;
        font-size: 16px;
        display: block;
    }

    .option-values {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .option-value {
        padding: 8px 15px;
        border: 1px solid #ddd;
        border-radius: 30px;
        cursor: pointer;
        transition: all 0.3s ease;
        background: white;
        font-size: 14px;
        font-weight: 500;
    }

    .option-value:hover {
        border-color: #4caf50;
        transform: translateY(-2px);
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
    }

    .option-value.selected {
        background: #4caf50;
        color: white !important;
        border-color: #4caf50;
    }

    /* Quantity selector */
    .quantity-selector {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .quantity-label {
        font-weight: 600;
        font-size: 16px;
    }

    .quantity-control {
        display: flex;
        align-items: center;
        border: 1px solid #ddd;
        border-radius: 30px;
        overflow: hidden;
    }

    .quantity-btn {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f5f5f5;
        border: none;
        cursor: pointer;
        transition: background 0.3s ease;
        color: #2e3a2f !important;
    }

    .quantity-btn:hover {
        background: #e0e0e0;
    }

    .quantity-input {
        width: 50px;
        height: 36px;
        text-align: center;
        border: none;
        border-left: 1px solid #ddd;
        border-right: 1px solid #ddd;
        font-weight: 500;
        font-size: 16px;
    }

    /* Action buttons */
    .action-buttons {
        display: flex;
        gap: 15px;
        margin-bottom: 30px;
    }

    .action-btn {
        flex: 1;
        padding: 12px 20px;
        border: none;
        border-radius: 30px;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .add-to-cart {
        background: #f5f5f5;
        color: #2e3a2f !important;
        border: 1px solid #ddd;
    }

    .add-to-cart:hover {
        background: #e0e0e0;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .buy-now {
        background: #4caf50;
        color: white !important;
    }

    .buy-now:hover {
        background: #388e3c;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);
    }

    /* Product details tabs */
    .product-details {
        margin-top: 40px;
    }

    .tabs {
        display: flex;
        border-bottom: 1px solid #ddd;
        margin-bottom: 20px;
    }

    .tab {
        padding: 12px 20px;
        font-weight: 600;
        cursor: pointer;
        position: relative;
        transition: color 0.3s ease;
    }

    .tab:hover {
        color: #4caf50 !important;
    }

    .tab.active {
        color: #4caf50 !important;
    }

    .tab.active::after {
        content: '';
        position: absolute;
        bottom: -1px;
        left: 0;
        width: 100%;
        height: 3px;
        background: #4caf50;
    }

    .tab-content {
        display: none;
        animation: fadeIn 0.5s ease;
    }

    .tab-content.active {
        display: block;
    }

    /* Seller info */
    .seller-info {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        margin-bottom: 20px;
    }

    .seller-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 15px;
    }

    .seller-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        overflow: hidden;
        border: 2px solid #a5d6a7;
    }

    .seller-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .seller-details {
        flex: 1;
    }

    .seller-name {
        font-weight: 600;
        font-size: 18px;
        margin-bottom: 5px;
    }

    .seller-rating {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 14px;
    }

    .seller-actions {
        display: flex;
        gap: 10px;
    }

    .seller-btn {
        padding: 8px 15px;
        border-radius: 30px;
        border: 1px solid #ddd;
        background: white;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .seller-btn:hover {
        background: #f5f5f5;
        transform: translateY(-2px);
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
    }

    .chat-btn {
        background: #4caf50;
        color: white !important;
        border-color: #4caf50;
    }

    .chat-btn:hover {
        background: #388e3c;
    }

    /* Product specifications */
    .spec-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .spec-table tr {
        border-bottom: 1px solid #f0f0f0;
    }

    .spec-table tr:last-child {
        border-bottom: none;
    }

    .spec-table td {
        padding: 12px 0;
        font-size: 14px;
    }

    .spec-table td:first-child {
        font-weight: 600;
        width: 30%;
    }

    /* Product description */
    .product-description {
        line-height: 1.6;
        font-size: 15px;
    }

    .product-description p {
        margin-bottom: 15px;
    }

    .product-description ul {
        margin-left: 20px;
        margin-bottom: 15px;
    }

    .product-description li {
        margin-bottom: 5px;
    }

    /* Product reviews */
    .reviews-summary {
        display: flex;
        gap: 30px;
        margin-bottom: 30px;
    }

    .overall-rating {
        text-align: center;
        padding: 20px;
        background: #f5f5f5;
        border-radius: 10px;
        min-width: 150px;
    }

    .rating-number {
        font-size: 36px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .rating-stars {
        color: #ffc107 !important;
        margin-bottom: 5px;
    }

    .rating-count {
        font-size: 14px;
        color: #666 !important;
    }

    .rating-breakdown {
        flex: 1;
    }

    .rating-bar {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
    }

    .rating-label {
        width: 40px;
        font-size: 14px;
    }

    .rating-progress {
        flex: 1;
        height: 8px;
        background: #e0e0e0;
        border-radius: 4px;
        overflow: hidden;
    }

    .rating-fill {
        height: 100%;
        background: #ffc107;
    }

    .rating-percent {
        width: 40px;
        text-align: right;
        font-size: 14px;
    }

    .review-list {
        margin-top: 20px;
    }

    .review-item {
        padding: 20px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .review-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .reviewer-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .reviewer-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        overflow: hidden;
    }

    .reviewer-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .reviewer-name {
        font-weight: 600;
    }

    .review-date {
        font-size: 14px;
        color: #999 !important;
    }

    .review-rating {
        color: #ffc107 !important;
        font-size: 14px;
        margin-bottom: 10px;
    }

    .review-content {
        line-height: 1.5;
        font-size: 15px;
    }

    .review-images {
        display: flex;
        gap: 10px;
        margin-top: 10px;
    }

    .review-image {
        width: 80px;
        height: 80px;
        border-radius: 8px;
        overflow: hidden;
        cursor: pointer;
    }

    .review-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .review-image:hover img {
        transform: scale(1.05);
    }

    /* Similar products */
    .similar-products {
        margin-top: 40px;
    }

    .section-title {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 20px;
        position: relative;
        padding-left: 15px;
    }

    .section-title::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 4px;
        height: 20px;
        background: #4caf50;
        border-radius: 2px;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
    }

    .product-card {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .product-image {
        width: 100%;
        aspect-ratio: 1 / 1;
        background: #f5f5f5;
        position: relative;
        overflow: hidden;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .product-card:hover .product-image img {
        transform: scale(1.05);
    }

    .product-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        background: #ff5252;
        color: white !important;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 500;
    }

    .product-info {
        padding: 15px;
    }

    .product-title {
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 8px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .product-price {
        font-size: 16px;
        font-weight: 700;
        color: #4caf50 !important;
    }

    .product-rating {
        display: flex;
        align-items: center;
        gap: 5px;
        margin-top: 5px;
        font-size: 12px;
    }

    /* Footer styles - matching homepage */
    footer {
        background: #a5d6a7;
        padding: 40px 40px 20px 40px;
        text-decoration: none;
        margin-top: 40px;
        border-top: none;
        color: #2e3a2f;
        font-size: 14px;
        font-weight: 400;
        font-family: 'Roboto', Arial, sans-serif;
        display: flex;
        flex-wrap: wrap;
        gap: 20px 10px;
        align-items: flex-start;
        box-shadow: 0 -3px 6px rgba(0, 0, 0, 0.1);
        transition: background-color 0.3s ease;
    }
    
    footer:hover {
        background-color: #8bc34a;
    }

    footer > div.footer-section {
        width: 23%;
        display: flex;
        text-decoration: none;
        flex-direction: column;
    }
    
    footer > div.footer-section.follow-us {
        margin-left: auto;
    }

    footer h3 {
        font-weight: 700;
        font-size: 13px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    footer ul {
        list-style-type: none;
        padding-left: 0;
        margin: 0;
    }

    footer ul li {
        margin: 5px 0;
        font-weight: 400;
        cursor: pointer;
        transition: transform 0.3s ease;
    }
    
    footer ul li:hover {
        transform: translateX(5px);
        color: #145214 !important;
    }

    .payment-logos {
        display: grid;
        grid-template-columns: repeat(3, auto);
        grid-template-rows: repeat(3, auto);
        gap: 8px 40px;
        justify-content: start;
        align-items: center;
    }

    .payment-logos img {
        height: 115px;
        width: auto;
        object-fit: contain;
        cursor: pointer;
        filter: none;
        transition: transform 0.3s ease;
    }
    
    .payment-logos img:hover {
        transform: scale(1.1);
    }

    .footer-separator {
        border-top: 1px solid #2e3a2f;
        margin: 15px 0 10px 0;
        width: 100%;
        opacity: 0.6;
    }

    footer p.copyright {
        text-align: left;
        font-size: 13px;
        margin: 0;
        color: #2e3a2f;
        opacity: 0.8;
        font-weight: 400;
        width: 100%;
    }

    /* Modal for image zoom */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }

    .modal.active {
        display: flex;
    }

    .modal-image {
        max-width: 90%;
        max-height: 90%;
        object-fit: contain;
        animation: fadeIn 0.3s ease;
    }

    .modal-close {
        position: absolute;
        top: 20px;
        right: 20px;
        color: white !important;
        font-size: 24px;
        cursor: pointer;
        background: rgba(0, 0, 0, 0.5);
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Responsive adjustments */
    @media (max-width: 992px) {
        .product-container {
            flex-direction: column;
        }
        
        .product-gallery {
            max-width: 100%;
        }
        
        .reviews-summary {
            flex-direction: column;
            gap: 20px;
        }
    }
    
    @media (max-width: 768px) {
        .product-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .header-row2 {
            flex-direction: column;
        }
        
        .searchbar {
            width: 100%;
            margin: 10px 0;
        }
    }
    
    @media (max-width: 480px) {
        .product-grid {
            grid-template-columns: 1fr;
        }
        
        .tabs {
            overflow-x: auto;
        }
        
        .seller-actions {
            flex-direction: column;
            width: 100%;
        }
        
        .seller-btn {
            width: 100%;
        }
    }
</style>
</head>
<body>

<header>
    <div class="header-row1">
        <div class="start-follow">Start Selling | Follow us on</div>
        <div class="username-dawg" aria-label="User profile" onclick="window.location.href='My Account.html'">
            <div role="img" aria-label="User icon" onclick="window.location.href='My Account.html'">👤</div>
            <p>Buyer</p>
        </div>
    </div>

    <div class="header-row2">
        <div style="display:flex;align-items:center;">
            <div class="logo-box" onclick="window.location.href='Homepage.html'">
                <img src="logoW.png" alt="Sustainify Logo">
            </div>
            <div class="header-title" onclick="window.location.href='Homepage.html'">Sustainify</div>
        </div>
        <div class="searchbar">
            <input type="text" placeholder="Search...">
            <button>Search</button>
        </div>
        <div class="cart-container" aria-label="Shopping cart" onclick="window.location.href='Cart.html'">
            <div class="cart-icon">🛒</div>
            <div class="cart-count" id="cartCount">0</div>
        </div>
    </div>
</header>

<!-- Breadcrumb navigation -->
<div class="breadcrumb">
    <a href="Homepage.html">Home</a>
    <span class="separator">›</span>
    <a href="#">All Products</a>
    <span class="separator">›</span>
    <span>Product Name</span>
</div>

<main>
    <div class="product-container">
        <!-- Product Gallery -->
        <div class="product-gallery">
            <div class="main-image-container" id="mainImageContainer">
                <img src="https://picsum.photos/seed/product1/500/500.jpg" alt="Product Name" class="main-image" id="mainImage">
                <div class="zoom-badge">
                    <i class="fas fa-search-plus"></i> Click to zoom
                </div>
            </div>
            <div class="thumbnail-gallery">
                <div class="thumbnail active" data-image="https://picsum.photos/seed/product1/500/500.jpg">
                    <img src="https://picsum.photos/seed/product1/80/80.jpg" alt="Product thumbnail 1">
                </div>
                <div class="thumbnail" data-image="https://picsum.photos/seed/product2/500/500.jpg">
                    <img src="https://picsum.photos/seed/product2/80/80.jpg" alt="Product thumbnail 2">
                </div>
                <div class="thumbnail" data-image="https://picsum.photos/seed/product3/500/500.jpg">
                    <img src="https://picsum.photos/seed/product3/80/80.jpg" alt="Product thumbnail 3">
                </div>
                <div class="thumbnail" data-image="https://picsum.photos/seed/product4/500/500.jpg">
                    <img src="https://picsum.photos/seed/product4/80/80.jpg" alt="Product thumbnail 4">
                </div>
                <div class="thumbnail" data-image="https://picsum.photos/seed/product5/500/500.jpg">
                    <img src="https://picsum.photos/seed/product5/80/80.jpg" alt="Product thumbnail 5">
                </div>
            </div>
        </div>

        <!-- Product Information -->
        <div class="product-info">
            <h1 class="product-name">Eco-Friendly Reusable Shopping Bag</h1>
            
            <div class="product-rating">
                <div class="stars">★★★★★</div>
                <span class="rating-count">(128 reviews)</span>
            </div>
            
            <div class="product-price">
                ₱299
                <span class="original-price">₱399</span>
                <span class="discount-badge">-25%</span>
            </div>
            
            <!-- Product Options -->
            <div class="option-group">
                <label class="option-label">Color:</label>
                <div class="option-values">
                    <div class="option-value selected">Black</div>
                    <div class="option-value">Green</div>
                    <div class="option-value">Beige</div>
                    <div class="option-value">Blue</div>
                </div>
            </div>
            
            <div class="option-group">
                <label class="option-label">Size:</label>
                <div class="option-values">
                    <div class="option-value selected">Small</div>
                    <div class="option-value">Medium</div>
                    <div class="option-value">Large</div>
                </div>
            </div>
            
            <!-- Quantity Selector -->
            <div class="quantity-selector">
                <span class="quantity-label">Quantity:</span>
                <div class="quantity-control">
                    <button class="quantity-btn" id="decreaseQty">-</button>
                    <input type="number" class="quantity-input" id="quantityInput" value="1" min="1">
                    <button class="quantity-btn" id="increaseQty">+</button>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="action-buttons">
                <button class="action-btn add-to-cart" id="addToCartBtn">
                    <i class="fas fa-shopping-cart"></i> Add to Cart
                </button>
                <button class="action-btn buy-now" id="buyNowBtn">
                    <i class="fas fa-bolt"></i> Buy Now
                </button>
            </div>
        </div>
    </div>

    <!-- Product Details Tabs -->
    <div class="product-details">
        <div class="tabs">
            <div class="tab active" data-tab="description">Description</div>
            <div class="tab" data-tab="specification">Specification</div>
            <div class="tab" data-tab="reviews">Reviews (128)</div>
            <div class="tab" data-tab="shipping">Shipping & Returns</div>
        </div>
        
        <!-- Description Tab -->
        <div class="tab-content active" id="description">
            <div class="product-description">
                <p>Our eco-friendly reusable shopping bag is the perfect companion for your sustainable lifestyle. Made from 100% recycled materials, this bag is not only stylish but also helps reduce plastic waste.</p>
                
                <h3>Key Features:</h3>
                <ul>
                    <li>Durable and long-lasting material</li>
                    <li>Folds into a compact pouch for easy storage</li>
                    <li>Machine washable for easy cleaning</li>
                    <li>Can hold up to 20kg of groceries</li>
                    <li>Water-resistant coating</li>
                </ul>
                
                <p>By choosing this reusable shopping bag, you're not just making a purchase - you're making a statement about your commitment to protecting our planet. Join the thousands of satisfied customers who have already made the switch to sustainable shopping.</p>
            </div>
        </div>
        
        <!-- Specification Tab -->
        <div class="tab-content" id="specification">
            <div class="seller-info">
                <div class="seller-header">
                    <div class="seller-avatar">
                        <img src="https://picsum.photos/seed/seller/60/60.jpg" alt="Seller Avatar">
                    </div>
                    <div class="seller-details">
                        <div class="seller-name">EcoLiving Store</div>
                        <div class="seller-rating">
                            <div class="stars">★★★★★</div>
                            <span>4.8 (1,245 reviews)</span>
                        </div>
                    </div>
                    <div class="seller-actions">
                        <button class="seller-btn chat-btn">Chat Now</button>
                        <button class="seller-btn">View Shop</button>
                    </div>
                </div>
                
                <table class="spec-table">
                    <tr>
                        <td>Brand</td>
                        <td>EcoLiving</td>
                    </tr>
                    <tr>
                        <td>Material</td>
                        <td>100% Recycled Polyester</td>
                    </tr>
                    <tr>
                        <td>Dimensions</td>
                        <td>38cm x 42cm (Small), 45cm x 50cm (Medium), 52cm x 58cm (Large)</td>
                    </tr>
                    <tr>
                        <td>Weight</td>
                        <td>80g (Small), 100g (Medium), 120g (Large)</td>
                    </tr>
                    <tr>
                        <td>Capacity</td>
                        <td>15kg (Small), 18kg (Medium), 20kg (Large)</td>
                    </tr>
                    <tr>
                        <td>Origin</td>
                        <td>Philippines</td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- Reviews Tab -->
        <div class="tab-content" id="reviews">
            <div class="reviews-summary">
                <div class="overall-rating">
                    <div class="rating-number">4.8</div>
                    <div class="rating-stars">★★★★★</div>
                    <div class="rating-count">Based on 128 reviews</div>
                </div>
                
                <div class="rating-breakdown">
                    <div class="rating-bar">
                        <div class="rating-label">5★</div>
                        <div class="rating-progress">
                            <div class="rating-fill" style="width: 75%"></div>
                        </div>
                        <div class="rating-percent">75%</div>
                    </div>
                    <div class="rating-bar">
                        <div class="rating-label">4★</div>
                        <div class="rating-progress">
                            <div class="rating-fill" style="width: 15%"></div>
                        </div>
                        <div class="rating-percent">15%</div>
                    </div>
                    <div class="rating-bar">
                        <div class="rating-label">3★</div>
                        <div class="rating-progress">
                            <div class="rating-fill" style="width: 7%"></div>
                        </div>
                        <div class="rating-percent">7%</div>
                    </div>
                    <div class="rating-bar">
                        <div class="rating-label">2★</div>
                        <div class="rating-progress">
                            <div class="rating-fill" style="width: 2%"></div>
                        </div>
                        <div class="rating-percent">2%</div>
                    </div>
                    <div class="rating-bar">
                        <div class="rating-label">1★</div>
                        <div class="rating-progress">
                            <div class="rating-fill" style="width: 1%"></div>
                        </div>
                        <div class="rating-percent">1%</div>
                    </div>
                </div>
            </div>
            
            <div class="review-list">
                <div class="review-item">
                    <div class="review-header">
                        <div class="reviewer-info">
                            <div class="reviewer-avatar">
                                <img src="https://picsum.photos/seed/reviewer1/40/40.jpg" alt="Reviewer">
                            </div>
                            <div>
                                <div class="reviewer-name">Maria Santos</div>
                                <div class="review-date">2 weeks ago</div>
                            </div>
                        </div>
                        <div class="review-rating">★★★★★</div>
                    </div>
                    <div class="review-content">
                        This is exactly what I was looking for! The bag is sturdy, spacious, and folds up nicely when not in use. I love that it's made from recycled materials. Highly recommend!
                    </div>
                    <div class="review-images">
                        <div class="review-image">
                            <img src="https://picsum.photos/seed/review1/80/80.jpg" alt="Review image">
                        </div>
                        <div class="review-image">
                            <img src="https://picsum.photos/seed/review2/80/80.jpg" alt="Review image">
                        </div>
                    </div>
                </div>
                
                <div class="review-item">
                    <div class="review-header">
                        <div class="reviewer-info">
                            <div class="reviewer-avatar">
                                <img src="https://picsum.photos/seed/reviewer2/40/40.jpg" alt="Reviewer">
                            </div>
                            <div>
                                <div class="reviewer-name">John Reyes</div>
                                <div class="review-date">1 month ago</div>
                            </div>
                        </div>
                        <div class="review-rating">★★★★☆</div>
                    </div>
                    <div class="review-content">
                        Great quality bag! It holds a lot of groceries and the material feels durable. My only small complaint is that it took a while to arrive, but it was worth the wait.
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Shipping & Returns Tab -->
        <div class="tab-content" id="shipping">
            <div class="product-description">
                <h3>Shipping Information</h3>
                <p>We offer nationwide shipping across the Philippines. Orders are typically processed within 1-2 business days and delivered within 3-5 business days, depending on your location.</p>
                
                <h3>Shipping Rates</h3>
                <ul>
                    <li>Metro Manila: ₱50 for orders below ₱500, FREE for orders ₱500 and above</li>
                    <li>Luzon: ₱80 for orders below ₱500, FREE for orders ₱500 and above</li>
                    <li>Visayas & Mindanao: ₱100 for orders below ₱500, FREE for orders ₱500 and above</li>
                </ul>
                
                <h3>Return Policy</h3>
                <p>We want you to be completely satisfied with your purchase. If for any reason you're not happy with your order, you may return it within 30 days of delivery for a full refund or exchange.</p>
                
                <p>To be eligible for a return, your item must be unused and in the same condition that you received it. It must also be in the original packaging.</p>
            </div>
        </div>
    </div>
    
    <!-- Similar Products -->
    <div class="similar-products">
        <h2 class="section-title">You Might Also Like</h2>
        <div class="product-grid">
            <div class="product-card">
                <div class="product-image">
                    <img src="https://picsum.photos/seed/similar1/200/200.jpg" alt="Similar Product 1">
                    <div class="product-badge">-20%</div>
                </div>
                <div class="product-info">
                    <div class="product-title">Reusable Produce Bags Set</div>
                    <div class="product-price">₱199</div>
                    <div class="product-rating">
                        <div class="stars">★★★★☆</div>
                        <span>(89)</span>
                    </div>
                </div>
            </div>
            
            <div class="product-card">
                <div class="product-image">
                    <img src="https://picsum.photos/seed/similar2/200/200.jpg" alt="Similar Product 2">
                    <div class="product-badge">New</div>
                </div>
                <div class="product-info">
                    <div class="product-title">Bamboo Cutlery Set</div>
                    <div class="product-price">₱249</div>
                    <div class="product-rating">
                        <div class="stars">★★★★★</div>
                        <span>(156)</span>
                    </div>
                </div>
            </div>
            
            <div class="product-card">
                <div class="product-image">
                    <img src="https://picsum.photos/seed/similar3/200/200.jpg" alt="Similar Product 3">
                </div>
                <div class="product-info">
                    <div class="product-title">Stainless Steel Water Bottle</div>
                    <div class="product-price">₱349</div>
                    <div class="product-rating">
                        <div class="stars">★★★★☆</div>
                        <span>(67)</span>
                    </div>
                </div>
            </div>
            
            <div class="product-card">
                <div class="product-image">
                    <img src="https://picsum.photos/seed/similar4/200/200.jpg" alt="Similar Product 4">
                    <div class="product-badge">-15%</div>
                </div>
                <div class="product-info">
                    <div class="product-title">Beeswax Food Wraps</div>
                    <div class="product-price">₱299</div>
                    <div class="product-rating">
                        <div class="stars">★★★★★</div>
                        <span>(112)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<footer>
    <div class="footer-section">
        <h3>Customer Service</h3>
        <ul>
            <li>Addresses</li>
            <li>Payment Methods</li>
            <li>Sustainify Coins</li>
            <li>Return & Refund</li>
        </ul>
    </div>
    <div class="footer-section">
        <h3>About Sustainify</h3>
        <ul>
            <li><a href="aboutus.html">About Us</a></li>
            <li><a href="policies.html">Policies</a></li>
            <li>Flash Deals</li>
            <li><a href="contactus.html">Contact Us</a></li>
        </ul>
    </div>
    <div class="footer-section">
        <strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;PAYMENT</strong>
        <div class="payment-logos" aria-label="Payment methods">
            <a href="#" aria-label="GCash"><img src="logo2.webp" alt="GCash" style="width: 200px; height: 100px;"/></a>
        </div>
    </div>
    <div class="footer-section follow-us">
        <h3>Follow Us</h3>
        <ul>
            <li>Facebook</li>
            <li>Instagram</li>
        </ul>
    </div>
    <div class="footer-separator"></div>
    <p class="copyright">© 2025 Sustainify. All Rights Reserved</p>
</footer>

<!-- Image Zoom Modal -->
<div class="modal" id="imageModal">
    <div class="modal-close" id="modalClose">&times;</div>
    <img src="" alt="Product Image" class="modal-image" id="modalImage">
</div>

<script>
// DOM Elements
const mainImage = document.getElementById('mainImage');
const mainImageContainer = document.getElementById('mainImageContainer');
const thumbnails = document.querySelectorAll('.thumbnail');
const imageModal = document.getElementById('imageModal');
const modalImage = document.getElementById('modalImage');
const modalClose = document.getElementById('modalClose');
const quantityInput = document.getElementById('quantityInput');
const decreaseQty = document.getElementById('decreaseQty');
const increaseQty = document.getElementById('increaseQty');
const addToCartBtn = document.getElementById('addToCartBtn');
const buyNowBtn = document.getElementById('buyNowBtn');
const tabs = document.querySelectorAll('.tab');
const tabContents = document.querySelectorAll('.tab-content');
const optionValues = document.querySelectorAll('.option-value');

// Thumbnail click event
thumbnails.forEach(thumbnail => {
    thumbnail.addEventListener('click', function() {
        // Remove active class from all thumbnails
        thumbnails.forEach(t => t.classList.remove('active'));
        
        // Add active class to clicked thumbnail
        this.classList.add('active');
        
        // Change main image
        const imageSrc = this.getAttribute('data-image');
        mainImage.src = imageSrc;
    });
});

// Image zoom functionality
mainImageContainer.addEventListener('click', function() {
    modalImage.src = mainImage.src;
    imageModal.classList.add('active');
});

modalClose.addEventListener('click', function() {
    imageModal.classList.remove('active');
});

imageModal.addEventListener('click', function(e) {
    if (e.target === imageModal) {
        imageModal.classList.remove('active');
    }
});

// Quantity controls
decreaseQty.addEventListener('click', function() {
    let quantity = parseInt(quantityInput.value);
    if (quantity > 1) {
        quantityInput.value = quantity - 1;
    }
});

increaseQty.addEventListener('click', function() {
    let quantity = parseInt(quantityInput.value);
    quantityInput.value = quantity + 1;
});

// Option selection
optionValues.forEach(option => {
    option.addEventListener('click', function() {
        // Get all options in the same group
        const parent = this.parentElement;
        const siblings = parent.querySelectorAll('.option-value');
        
        // Remove selected class from all siblings
        siblings.forEach(sibling => sibling.classList.remove('selected'));
        
        // Add selected class to clicked option
        this.classList.add('selected');
    });
});

// Tab functionality
tabs.forEach(tab => {
    tab.addEventListener('click', function() {
        // Get target tab content
        const targetId = this.getAttribute('data-tab');
        const targetContent = document.getElementById(targetId);
        
        // Remove active class from all tabs and tab contents
        tabs.forEach(t => t.classList.remove('active'));
        tabContents.forEach(tc => tc.classList.remove('active'));
        
        // Add active class to clicked tab and corresponding content
        this.classList.add('active');
        targetContent.classList.add('active');
    });
});

// Add to cart functionality
addToCartBtn.addEventListener('click', function() {
    // Get selected options
    const selectedColor = document.querySelector('.option-group:nth-child(1) .option-value.selected').textContent;
    const selectedSize = document.querySelector('.option-group:nth-child(2) .option-value.selected').textContent;
    const quantity = quantityInput.value;
    
    // Show success message
    showNotification('Product added to cart successfully!');
    
    // Update cart count
    updateCartCount();
});

// Buy now functionality
buyNowBtn.addEventListener('click', function() {
    // Get selected options
    const selectedColor = document.querySelector('.option-group:nth-child(1) .option-value.selected').textContent;
    const selectedSize = document.querySelector('.option-group:nth-child(2) .option-value.selected').textContent;
    const quantity = quantityInput.value;
    
    // Redirect to checkout page
    window.location.href = 'checkout.html';
});

// Show notification function
function showNotification(message) {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = 'notification';
    notification.textContent = message;
    
    // Style the notification
    notification.style.position = 'fixed';
    notification.style.bottom = '20px';
    notification.style.right = '20px';
    notification.style.background = '#4caf50';
    notification.style.color = 'white';
    notification.style.padding = '15px 20px';
    notification.style.borderRadius = '5px';
    notification.style.boxShadow = '0 3px 10px rgba(0, 0, 0, 0.2)';
    notification.style.zIndex = '1000';
    notification.style.animation = 'slideUp 0.3s ease';
    
    // Add to DOM
    document.body.appendChild(notification);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideDown 0.3s ease';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// Update cart count function
function updateCartCount() {
    const cartCount = document.getElementById('cartCount');
    let count = parseInt(cartCount.textContent);
    cartCount.textContent = count + 1;
}

// Review image zoom
document.querySelectorAll('.review-image img').forEach(img => {
    img.addEventListener('click', function() {
        modalImage.src = this.src.replace('/80/80', '/500/500');
        imageModal.classList.add('active');
    });
});

// Product card click
document.querySelectorAll('.product-card').forEach(card => {
    card.addEventListener('click', function() {
        // In a real application, this would navigate to the product page
        showNotification('Navigating to product page...');
    });
});

// Initialize animations on page load
document.addEventListener('DOMContentLoaded', function() {
    // Add staggered animation to product cards
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach((card, index) => {
        card.style.animation = `fadeIn 0.5s ease ${index * 0.1}s forwards`;
        card.style.opacity = '0';
    });
});
</script>

</body>
</html>