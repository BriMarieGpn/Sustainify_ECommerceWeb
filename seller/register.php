<?php
// File: register.php

// Enable error logging but disable display
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/debug.log');
error_reporting(E_ALL);

// Start output buffering immediately
ob_start();

// Set JSON header before ANYTHING else
header('Content-Type: application/json');

// Log to file for debugging
file_put_contents(__DIR__ . '/debug.log', date('[Y-m-d H:i:s] ') . "Script started\n", FILE_APPEND);

try {
    // --- Database Configuration ---
    $dbHost = 'localhost';
    $dbName = 'sustainify';
    $dbUser = 'root';
    $dbPass = '';
    $charset = 'utf8mb4';

    file_put_contents(__DIR__ . '/debug.log', date('[Y-m-d H:i:s] ') . "DB config set\n", FILE_APPEND);

    // --- File Upload Configuration ---
    $targetDir = "uploads/"; // For Gov ID
    $profilePicDir = "profile_pics/"; // For Profile Picture
    $allowedImageTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $allowedFileTypes = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];
    $maxFileSize = 5 * 1024 * 1024; // 5 MB

    $response = ['success' => false, 'message' => 'An unknown error occurred.'];

    // --- 1. Database Connection ---
    $dsn = "mysql:host=$dbHost;dbname=$dbName;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, $dbUser, $dbPass, $options);

    file_put_contents(__DIR__ . '/debug.log', date('[Y-m-d H:i:s] ') . "DB connected\n", FILE_APPEND);

    // --- 2. Check if form was submitted ---
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        file_put_contents(__DIR__ . '/debug.log', date('[Y-m-d H:i:s] ') . "POST request received\n", FILE_APPEND);
        
        // --- 3. Server-Side Validation ---
        $required_fields = [
            'shopName', 'pickupAddress', 'email', 'password', 'phoneNumber', 
            'sellerType', 'lastName', 'firstName', 'businessName', 'generalLocation',
            'registeredAddress', 'zipCode', 'governmentId', 'businessEmail', 'businessPhone'
        ];

        foreach ($required_fields as $field) {
            if (empty($_POST[$field])) {
                throw new Exception("The field '" . htmlspecialchars(ucfirst(str_replace('_', ' ', $field))) . "' is required.");
            }
        }

        if (!isset($_POST['agreement'])) {
            throw new Exception("You must agree to the Terms and Conditions.");
        }

        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format.");
        }
        
        file_put_contents(__DIR__ . '/debug.log', date('[Y-m-d H:i:s] ') . "Validation passed\n", FILE_APPEND);
        
        // --- 4. File Upload Handling ---

        // Handle Profile Picture Upload
        $profilePicture = null;
        if (isset($_FILES['profilePictureUpload']) && $_FILES['profilePictureUpload']['error'] === UPLOAD_ERR_OK) {
            $fileName = basename($_FILES["profilePictureUpload"]["name"]);
            $fileType = mime_content_type($_FILES["profilePictureUpload"]["tmp_name"]);
            $fileSize = $_FILES["profilePictureUpload"]["size"];

            if (!in_array($fileType, $allowedImageTypes)) {
                throw new Exception("Profile picture must be a JPG, PNG, or GIF file.");
            }
            if ($fileSize > $maxFileSize) {
                throw new Exception("Profile picture is too large. Maximum size is 5MB.");
            }

            // Create directory if it doesn't exist
            if (!file_exists($profilePicDir)) {
                mkdir($profilePicDir, 0755, true);
            }

            $uniqueFileName = uniqid('profile_', true) . '.' . pathinfo($fileName, PATHINFO_EXTENSION);
            $targetFilePath = $profilePicDir . $uniqueFileName;

            if (!move_uploaded_file($_FILES["profilePictureUpload"]["tmp_name"], $targetFilePath)) {
                throw new Exception("There was an error uploading your profile picture.");
            }
            $profilePicture = $targetFilePath;
        }

        // Handle Government ID Upload
        $filePath = null;
        if (isset($_FILES['govtFrontUpload']) && $_FILES['govtFrontUpload']['error'] === UPLOAD_ERR_OK) {
            $fileName = basename($_FILES["govtFrontUpload"]["name"]);
            $fileType = mime_content_type($_FILES["govtFrontUpload"]["tmp_name"]);
            $fileSize = $_FILES["govtFrontUpload"]["size"];

            if (!in_array($fileType, $allowedFileTypes)) {
                throw new Exception("Sorry, only JPG, JPEG, PNG, GIF & PDF files are allowed for the Government ID.");
            }
            if ($fileSize > $maxFileSize) {
                throw new Exception("Government ID file is too large. Maximum size is 5MB.");
            }

            // Create directory if it doesn't exist
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            $uniqueFileName = uniqid('govtid_', true) . '.' . pathinfo($fileName, PATHINFO_EXTENSION);
            $targetFilePath = $targetDir . $uniqueFileName;

            if (!move_uploaded_file($_FILES["govtFrontUpload"]["tmp_name"], $targetFilePath)) {
                throw new Exception("There was an error uploading your file.");
            }
            $filePath = $targetFilePath;
        } else {
            throw new Exception("Government ID file is required.");
        }

        file_put_contents(__DIR__ . '/debug.log', date('[Y-m-d H:i:s] ') . "Files uploaded\n", FILE_APPEND);

        // --- 5. Data Preparation & Insertion ---
        $hashedPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO sellers (
            shop_name, pickup_address, email, password_hash, phone_number, seller_type, 
            last_name, first_name, middle_name, suffix, business_name, general_location, 
            registered_address, zip_code, government_id, govt_id_file_path, business_email, 
            business_phone, agreement_accepted, profile_picture
        ) VALUES (
            :shop_name, :pickup_address, :email, :password_hash, :phone_number, :seller_type, 
            :last_name, :first_name, :middle_name, :suffix, :business_name, :general_location, 
            :registered_address, :zip_code, :government_id, :govt_id_file_path, :business_email, 
            :business_phone, :agreement_accepted, :profile_picture
        )";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':shop_name' => $_POST['shopName'],
            ':pickup_address' => $_POST['pickupAddress'],
            ':email' => $_POST['email'],
            ':password_hash' => $hashedPassword,
            ':phone_number' => $_POST['phoneNumber'],
            ':seller_type' => $_POST['sellerType'],
            ':last_name' => $_POST['lastName'],
            ':first_name' => $_POST['firstName'],
            ':middle_name' => $_POST['middleName'] ?? null,
            ':suffix' => $_POST['suffix'] ?? null,
            ':business_name' => $_POST['businessName'],
            ':general_location' => $_POST['generalLocation'],
            ':registered_address' => $_POST['registeredAddress'],
            ':zip_code' => $_POST['zipCode'],
            ':government_id' => $_POST['governmentId'],
            ':govt_id_file_path' => $filePath,
            ':business_email' => $_POST['businessEmail'],
            ':business_phone' => $_POST['businessPhone'],
            ':agreement_accepted' => isset($_POST['agreement']) ? 1 : 0,
            ':profile_picture' => $profilePicture
        ]);

        file_put_contents(__DIR__ . '/debug.log', date('[Y-m-d H:i:s] ') . "Data inserted\n", FILE_APPEND);

        $response['success'] = true;
        $response['message'] = "Registration successful!";
    }
} catch (PDOException $e) {
    file_put_contents(__DIR__ . '/debug.log', date('[Y-m-d H:i:s] ') . "PDOException: " . $e->getMessage() . "\n", FILE_APPEND);
    if ($e->getCode() == 23000) {
        $response['message'] = "This email address is already registered.";
    } else {
        $response['message'] = "Database error: " . $e->getMessage();
    }
} catch (Exception $e) {
    file_put_contents(__DIR__ . '/debug.log', date('[Y-m-d H:i:s] ') . "Exception: " . $e->getMessage() . "\n", FILE_APPEND);
    $response['message'] = "Error: " . $e->getMessage();
} catch (Error $e) {
    file_put_contents(__DIR__ . '/debug.log', date('[Y-m-d H:i:s] ') . "Error: " . $e->getMessage() . "\n", FILE_APPEND);
    $response['message'] = "System error: " . $e->getMessage();
}

// Get any output that might have been generated
 $output = ob_get_contents();

if (!empty($output)) {
    file_put_contents(__DIR__ . '/debug.log', date('[Y-m-d H:i:s] ') . "Unexpected output: " . $output . "\n", FILE_APPEND);
}

// Clean the output buffer
ob_end_clean();

// Send JSON response
 $jsonResponse = json_encode($response);
file_put_contents(__DIR__ . '/debug.log', date('[Y-m-d H:i:s] ') . "JSON response: " . $jsonResponse . "\n", FILE_APPEND);

echo $jsonResponse;
?>