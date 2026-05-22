<?php
// File: product_api.php
// Description: An API for sellers to manage their own products.

// Enable error reporting for debugging (remove on production server)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session to check authentication
session_start();

// Log all requests to a debug file (remove on production server)
 $logData = date('[Y-m-d H:i:s]') . " REQUEST RECEIVED\n";
 $logData .= "METHOD: " . $_SERVER['REQUEST_METHOD'] . "\n";
 $logData .= "GET data: " . json_encode($_GET) . "\n";
 $logData .= "POST data: " . json_encode($_POST) . "\n";
 $logData .= "RAW INPUT: " . file_get_contents('php://input') . "\n";
 $logData .= "----------------------------------------\n";
file_put_contents('api_debug.log', $logData, FILE_APPEND);

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sustainify');

// Create connection
 $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Connection failed: ' . $conn->connect_error]));
}

// Set charset
 $conn->set_charset("utf8mb4");

// Set response header
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized access. Please log in.']);
    exit();
}

// Get seller ID from session email to ensure user can only access their own data
 $email = $_SESSION['username'];
 $sql = "SELECT id FROM sellers WHERE email = ?";
 $stmt = $conn->prepare($sql);
 $stmt->bind_param("s", $email);
 $stmt->execute();
 $result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Seller not found.']);
    exit();
}

 $seller = $result->fetch_assoc();
 $sellerId = $seller['id'];
 $stmt->close();

// Get the action from the request
 $action = '';
if (isset($_GET['action'])) {
    $action = $_GET['action'];
} elseif (isset($_POST['action'])) {
    $action = $_POST['action'];
}

// Log the action we're using
file_put_contents('api_debug.log', "DETERMINED ACTION: " . $action . "\n", FILE_APPEND);

// Handle API requests
switch ($action) {
    case 'getAll':
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'name';
        $order = isset($_GET['order']) ? $_GET['order'] : 'ASC';
        echo json_encode(getAllProducts($sort, $order, $sellerId));
        break;
        
    case 'getLowStock':
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'name';
        $order = isset($_GET['order']) ? $_GET['order'] : 'ASC';
        echo json_encode(getLowStockProducts($sort, $order, $sellerId));
        break;
        
    case 'getOutOfStock':
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'name';
        $order = isset($_GET['order']) ? $_GET['order'] : 'ASC';
        echo json_encode(getOutOfStockProducts($sort, $order, $sellerId));
        break;
        
    case 'getOnDemand':
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'name';
        $order = isset($_GET['order']) ? $_GET['order'] : 'ASC';
        echo json_encode(getOnDemandProducts($sort, $order, $sellerId));
        break;
        
    case 'getCounts':
        echo json_encode(getProductCounts($sellerId));
        break;
        
    case 'search':
        $searchTerm = isset($_GET['term']) ? $_GET['term'] : '';
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'name';
        $order = isset($_GET['order']) ? $_GET['order'] : 'ASC';
        echo json_encode(searchProducts($searchTerm, $sort, $order, $sellerId));
        break;
        
    case 'updateStock':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = isset($_POST['productId']) ? (int)$_POST['productId'] : 0;
            $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;
            
            $newStock = updateStock($productId, $quantity, $sellerId);
            if ($newStock !== false) {
                echo json_encode(['success' => true, 'newStock' => $newStock]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update stock']);
            }
        }
        break;
        
    case 'setStock':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = isset($_POST['productId']) ? (int)$_POST['productId'] : 0;
            $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;
            
            $newStock = setStock($productId, $quantity, $sellerId);
            if ($newStock !== false) {
                echo json_encode(['success' => true, 'newStock' => $newStock]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to set stock']);
            }
        }
        break;
        
    case 'updateHandlingTime':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = isset($_POST['productId']) ? (int)$_POST['productId'] : 0;
            $handlingTime = isset($_POST['handlingTime']) ? $_POST['handlingTime'] : '';
            
            $success = updateHandlingTime($productId, $handlingTime, $sellerId);
            echo json_encode(['success' => $success]);
        }
        break;
        
    default:
        echo json_encode(['error' => 'Invalid action', 'received_action' => $action]);
}

 $conn->close();

// --- FUNCTIONS ---

// Function to get all products for a specific seller
function getAllProducts($sort = 'name', $order = 'ASC', $sellerId) {
    global $conn;
    
    $allowedSortFields = ['name', 'price', 'stock_quantity'];
    if (!in_array($sort, $allowedSortFields)) {
        $sort = 'name';
    }
    
    $order = strtoupper($order);
    if ($order !== 'ASC' && $order !== 'DESC') {
        $order = 'ASC';
    }
    
    // SECURITY: Only fetch products belonging to the logged-in seller
    $sql = "SELECT * FROM products WHERE seller_id = ? ORDER BY $sort $order";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $sellerId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $products = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    $stmt->close();
    return $products;
}

// Function to get low stock products for a specific seller
function getLowStockProducts($sort = 'name', $order = 'ASC', $sellerId) {
    global $conn;
    
    $allowedSortFields = ['name', 'price', 'stock_quantity'];
    if (!in_array($sort, $allowedSortFields)) {
        $sort = 'name';
    }
    
    $order = strtoupper($order);
    if ($order !== 'ASC' && $order !== 'DESC') {
        $order = 'ASC';
    }
    
    // SECURITY: Only fetch products belonging to the logged-in seller
    $sql = "SELECT * FROM products WHERE seller_id = ? AND stock_quantity > 0 AND stock_quantity < threshold_quantity ORDER BY $sort $order";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $sellerId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $products = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    $stmt->close();
    return $products;
}

// Function to get out of stock products for a specific seller
function getOutOfStockProducts($sort = 'name', $order = 'ASC', $sellerId) {
    global $conn;
    
    $allowedSortFields = ['name', 'price', 'stock_quantity'];
    if (!in_array($sort, $allowedSortFields)) {
        $sort = 'name';
    }
    
    $order = strtoupper($order);
    if ($order !== 'ASC' && $order !== 'DESC') {
        $order = 'ASC';
    }
    
    // SECURITY: Only fetch products belonging to the logged-in seller
    $sql = "SELECT * FROM products WHERE seller_id = ? AND stock_quantity = 0 ORDER BY $sort $order";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $sellerId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $products = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    $stmt->close();
    return $products;
}

// Function to get on-demand products for a specific seller
function getOnDemandProducts($sort = 'name', $order = 'ASC', $sellerId) {
    global $conn;
    
    $allowedSortFields = ['name', 'price', 'stock_quantity'];
    if (!in_array($sort, $allowedSortFields)) {
        $sort = 'name';
    }
    
    $order = strtoupper($order);
    if ($order !== 'ASC' && $order !== 'DESC') {
        $order = 'ASC';
    }
    
    // SECURITY: Only fetch products belonging to the logged-in seller
    $sql = "SELECT * FROM products WHERE seller_id = ? AND handling_time IS NOT NULL AND handling_time != '' ORDER BY $sort $order";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $sellerId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $products = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    $stmt->close();
    return $products;
}

// Function to update product stock for a specific seller
function updateStock($productId, $quantity, $sellerId) {
    global $conn;
    
    // SECURITY: First, verify the product belongs to this seller
    $sql = "SELECT stock_quantity FROM products WHERE id = ? AND seller_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $productId, $sellerId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $stmt->close();
        return false; // Product not found or doesn't belong to seller
    }
    
    $row = $result->fetch_assoc();
    $currentStock = $row['stock_quantity'];
    
    // Update stock
    $newStock = $currentStock + $quantity;
    $sql = "UPDATE products SET stock_quantity = ? WHERE id = ? AND seller_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iii", $newStock, $productId, $sellerId);
    $success = $stmt->execute();
    
    $stmt->close();
    
    return $success ? $newStock : false;
}

// Function to set product stock directly for a specific seller
function setStock($productId, $quantity, $sellerId) {
    global $conn;
    
    // SECURITY: Ensure the product belongs to the seller before updating
    $sql = "UPDATE products SET stock_quantity = ? WHERE id = ? AND seller_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iii", $quantity, $productId, $sellerId);
    $success = $stmt->execute();
    
    $stmt->close();
    
    return $success ? $quantity : false;
}

// Function to update handling time (ETA) for a specific seller
function updateHandlingTime($productId, $handlingTime, $sellerId) {
    global $conn;
    
    // SECURITY: Ensure the product belongs to the seller before updating
    $sql = "UPDATE products SET handling_time = ? WHERE id = ? AND seller_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sii", $handlingTime, $productId, $sellerId);
    $success = $stmt->execute();
    
    $stmt->close();
    
    return $success;
}

// Function to search products for a specific seller
function searchProducts($searchTerm, $sort = 'name', $order = 'ASC', $sellerId) {
    global $conn;
    $searchTerm = "%" . $searchTerm . "%";
    
    $allowedSortFields = ['name', 'price', 'stock_quantity'];
    if (!in_array($sort, $allowedSortFields)) {
        $sort = 'name';
    }
    
    $order = strtoupper($order);
    if ($order !== 'ASC' && $order !== 'DESC') {
        $order = 'ASC';
    }
    
    // SECURITY: Only search within the seller's own products
    $sql = "SELECT * FROM products WHERE seller_id = ? AND name LIKE ? ORDER BY $sort $order";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $sellerId, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $products = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    $stmt->close();
    return $products;
}

// Function to get product counts by status for a specific seller
function getProductCounts($sellerId) {
    global $conn;
    
    $counts = array();
    
    // Total products
    $sql = "SELECT COUNT(*) as count FROM products WHERE seller_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $sellerId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $counts['total'] = $row['count'];
    
    // Low stock products
    $sql = "SELECT COUNT(*) as count FROM products WHERE seller_id = ? AND stock_quantity > 0 AND stock_quantity < threshold_quantity";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $sellerId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $counts['low'] = $row['count'];
    
    // Out of stock products
    $sql = "SELECT COUNT(*) as count FROM products WHERE seller_id = ? AND stock_quantity = 0";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $sellerId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $counts['out'] = $row['count'];
    
    // On-demand products
    $sql = "SELECT COUNT(*) as count FROM products WHERE seller_id = ? AND handling_time IS NOT NULL AND handling_time != ''";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $sellerId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $counts['ondemand'] = $row['count'];
    
    $stmt->close();
    return $counts;
}
?>