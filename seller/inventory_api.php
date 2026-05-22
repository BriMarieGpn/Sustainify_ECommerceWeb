<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Log all requests to a debug file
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
        echo json_encode(getAllProducts($sort, $order));
        break;
        
    case 'getLowStock':
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'name';
        $order = isset($_GET['order']) ? $_GET['order'] : 'ASC';
        echo json_encode(getLowStockProducts($sort, $order));
        break;
        
    case 'getOutOfStock':
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'name';
        $order = isset($_GET['order']) ? $_GET['order'] : 'ASC';
        echo json_encode(getOutOfStockProducts($sort, $order));
        break;
        
    case 'getOnDemand':
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'name';
        $order = isset($_GET['order']) ? $_GET['order'] : 'ASC';
        echo json_encode(getOnDemandProducts($sort, $order));
        break;
        
    case 'getCounts':
        echo json_encode(getProductCounts());
        break;
        
    case 'search':
        $searchTerm = isset($_GET['term']) ? $_GET['term'] : '';
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'name';
        $order = isset($_GET['order']) ? $_GET['order'] : 'ASC';
        echo json_encode(searchProducts($searchTerm, $sort, $order));
        break;
        
    case 'updateStock':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = isset($_POST['productId']) ? (int)$_POST['productId'] : 0;
            $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;
            
            $newStock = updateStock($productId, $quantity);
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
            
            $newStock = setStock($productId, $quantity);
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
            
            $success = updateHandlingTime($productId, $handlingTime);
            echo json_encode(['success' => $success]);
        }
        break;
        
    default:
        echo json_encode(['error' => 'Invalid action', 'received_action' => $action]);
}

 $conn->close();

// Include all the functions from your original API file
// Function to get all products
function getAllProducts($sort = 'name', $order = 'ASC') {
    global $conn;
    
    // Validate sort field
    $allowedSortFields = ['name', 'price', 'stock_quantity'];
    if (!in_array($sort, $allowedSortFields)) {
        $sort = 'name';
    }
    
    // Validate order
    $order = strtoupper($order);
    if ($order !== 'ASC' && $order !== 'DESC') {
        $order = 'ASC';
    }
    
    $sql = "SELECT * FROM products ORDER BY $sort $order";
    $result = $conn->query($sql);
    
    $products = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    return $products;
}

// Function to get low stock products
function getLowStockProducts($sort = 'name', $order = 'ASC') {
    global $conn;
    
    // Validate sort field
    $allowedSortFields = ['name', 'price', 'stock_quantity'];
    if (!in_array($sort, $allowedSortFields)) {
        $sort = 'name';
    }
    
    // Validate order
    $order = strtoupper($order);
    if ($order !== 'ASC' && $order !== 'DESC') {
        $order = 'ASC';
    }
    
    $sql = "SELECT * FROM products WHERE stock_quantity > 0 AND stock_quantity < threshold_quantity ORDER BY $sort $order";
    $result = $conn->query($sql);
    
    $products = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    return $products;
}

// Function to get out of stock products
function getOutOfStockProducts($sort = 'name', $order = 'ASC') {
    global $conn;
    
    // Validate sort field
    $allowedSortFields = ['name', 'price', 'stock_quantity'];
    if (!in_array($sort, $allowedSortFields)) {
        $sort = 'name';
    }
    
    // Validate order
    $order = strtoupper($order);
    if ($order !== 'ASC' && $order !== 'DESC') {
        $order = 'ASC';
    }
    
    $sql = "SELECT * FROM products WHERE stock_quantity = 0 ORDER BY $sort $order";
    $result = $conn->query($sql);
    
    $products = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    return $products;
}

// Function to get on-demand products
function getOnDemandProducts($sort = 'name', $order = 'ASC') {
    global $conn;
    
    // Validate sort field
    $allowedSortFields = ['name', 'price', 'stock_quantity'];
    if (!in_array($sort, $allowedSortFields)) {
        $sort = 'name';
    }
    
    // Validate order
    $order = strtoupper($order);
    if ($order !== 'ASC' && $order !== 'DESC') {
        $order = 'ASC';
    }
    
    $sql = "SELECT * FROM products WHERE handling_time IS NOT NULL AND handling_time != '' ORDER BY $sort $order";
    $result = $conn->query($sql);
    
    $products = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    return $products;
}

// Function to update product stock
function updateStock($productId, $quantity) {
    global $conn;
    
    // Get current stock
    $sql = "SELECT stock_quantity FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $currentStock = $row['stock_quantity'];
    
    // Update stock
    $newStock = $currentStock + $quantity;
    $sql = "UPDATE products SET stock_quantity = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $newStock, $productId);
    $success = $stmt->execute();
    
    $stmt->close();
    
    return $success ? $newStock : false;
}

// Function to set product stock directly
function setStock($productId, $quantity) {
    global $conn;
    
    $sql = "UPDATE products SET stock_quantity = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $quantity, $productId);
    $success = $stmt->execute();
    
    $stmt->close();
    
    return $success ? $quantity : false;
}

// Function to update handling time (ETA)
function updateHandlingTime($productId, $handlingTime) {
    global $conn;
    
    $sql = "UPDATE products SET handling_time = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $handlingTime, $productId);
    $success = $stmt->execute();
    
    $stmt->close();
    
    return $success;
}

// Function to search products
function searchProducts($searchTerm, $sort = 'name', $order = 'ASC') {
    global $conn;
    $searchTerm = "%" . $searchTerm . "%";
    
    // Validate sort field
    $allowedSortFields = ['name', 'price', 'stock_quantity'];
    if (!in_array($sort, $allowedSortFields)) {
        $sort = 'name';
    }
    
    // Validate order
    $order = strtoupper($order);
    if ($order !== 'ASC' && $order !== 'DESC') {
        $order = 'ASC';
    }
    
    $sql = "SELECT * FROM products WHERE name LIKE ? ORDER BY $sort $order";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $searchTerm);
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

// Function to get product counts by status
function getProductCounts() {
    global $conn;
    
    $counts = array();
    
    // Total products
    $sql = "SELECT COUNT(*) as count FROM products";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    $counts['total'] = $row['count'];
    
    // Low stock products
    $sql = "SELECT COUNT(*) as count FROM products WHERE stock_quantity > 0 AND stock_quantity < threshold_quantity";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    $counts['low'] = $row['count'];
    
    // Out of stock products
    $sql = "SELECT COUNT(*) as count FROM products WHERE stock_quantity = 0";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    $counts['out'] = $row['count'];
    
    // On-demand products
    $sql = "SELECT COUNT(*) as count FROM products WHERE handling_time IS NOT NULL AND handling_time != ''";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    $counts['ondemand'] = $row['count'];
    
    return $counts;
}
?>