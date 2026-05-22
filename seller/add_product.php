<?php
// add_product.php (Simplified Version)

error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', 'php_errors.log');

session_start();
header('Content-Type: application/json');

function sendJsonResponse($success, $message) {
    echo json_encode(['success' => $success, 'message' => $message]);
    exit();
}

// 1. Authorization Check
if (!isset($_SESSION['username'])) {
    sendJsonResponse(false, 'User not logged in.');
}

// 2. Database Connection
 $servername = "localhost";
 $dbuser = "root";
 $dbpass = "";
 $dbname = "sustainify";

 $conn = new mysqli($servername, $dbuser, $dbpass, $dbname);
if ($conn->connect_error) {
    sendJsonResponse(false, 'Database connection failed.');
}

// 3. Get the Shop Name from the `sellers` table using the session email
 $sessionEmail = $_SESSION['username'];
 $shopName = null;

 $stmt = $conn->prepare("SELECT shop_name FROM sellers WHERE email = ?");
 $stmt->bind_param("s", $sessionEmail);
 $stmt->execute();
 $result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $shopName = $row['shop_name'];
} else {
    // If no shop name is found, we can't proceed.
    sendJsonResponse(false, 'Could not verify your shop. Please log out and log back in.');
}
 $stmt->close();

// 4. Get Form Data Directly (No more lookups needed!)
 $productName = trim($_POST['productName'] ?? '');
 $category = trim($_POST['category'] ?? ''); // This is now the final category value
 $brand = trim($_POST['brand'] ?? '');
 $price = trim($_POST['price'] ?? '');
 $description = trim($_POST['description'] ?? '');
 $weight = trim($_POST['weight'] ?? '');
 $length = trim($_POST['length'] ?? '');
 $width = trim($_POST['width'] ?? '');
 $height = trim($_POST['height'] ?? '');
 $color = trim($_POST['color'] ?? '');
 $material = trim($_POST['material'] ?? '');
 $warranty = trim($_POST['warranty'] ?? '');
 $stockQuantity = intval($_POST['stockQuantity'] ?? 1);
 $thresholdQuantity = intval($_POST['thresholdQuantity'] ?? 1);
 $ecoFriendly = isset($_POST['ecoFriendly']) ? 1 : 0;
 $shippingWeight = trim($_POST['shippingWeight'] ?? '');
 $shippingLength = trim($_POST['shippingLength'] ?? '');
 $shippingWidth = trim($_POST['shippingWidth'] ?? '');
 $shippingHeight = trim($_POST['shippingHeight'] ?? '');
 $handlingTime = trim($_POST['handlingTime'] ?? '');
 $shippingCost = floatval($_POST['shippingCost'] ?? 0);

// 5. Validate Inputs
if (empty($productName) || empty($price) || empty($shopName)) {
    sendJsonResponse(false, 'Product Name, Price, and a valid Shop are required.');
}

if (!is_numeric($price) || $price <= 0) {
    sendJsonResponse(false, 'Price must be a valid positive number.');
}

// 6. Handle Image Upload (No changes here)
 $imagePath = ''; 
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = 'uploads/products/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
    $fileType = finfo_file($fileInfo, $_FILES['image']['tmp_name']);
    finfo_close($fileInfo);

    if (!in_array($fileType, $allowedTypes)) {
        sendJsonResponse(false, 'Invalid file type.');
    }
    
    $fileExtension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $fileName = time() . '_' . uniqid() . '.' . $fileExtension;
    $targetFile = $uploadDir . $fileName;
    
    if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
        sendJsonResponse(false, 'Failed to upload image.');
    }
    
    $imagePath = $targetFile;
}

// 7. Insert Data into Database (Simplified Query)
try {
    // The SQL now uses the new column names: shop_name and category
    $sql = "INSERT INTO products (
                shop_name, name, category, brand, price, description, weight, length, width, height, 
                color, material, warranty, image, stock_quantity, threshold_quantity, eco_friendly, 
                shipping_weight, shipping_length, shipping_width, shipping_height, handling_time, shipping_cost
            ) VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
            )";

    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    // The bind_param types are now all strings except for the numeric values
    $stmt->bind_param(
        "ssssssdddsssssdiissssdi", 
        $shopName, $productName, $category, $brand, $price, $description, $weight, $length, $width, $height, 
        $color, $material, $warranty, $imagePath, $stockQuantity, $thresholdQuantity, $ecoFriendly, 
        $shippingWeight, $shippingLength, $shippingWidth, $shippingHeight, $handlingTime, $shippingCost
    );

    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }

    sendJsonResponse(true, 'Product added successfully!');
    
} catch (Exception $e) {
    error_log("Add Product Database Error: " . $e->getMessage());
    sendJsonResponse(false, 'An error occurred while saving the product.');
} finally {
    if (isset($stmt)) {
        $stmt->close();
    }
    $conn->close();
}
?>