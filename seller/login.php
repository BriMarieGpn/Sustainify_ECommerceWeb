<?php
// File: login.php
session_start();
header('Content-Type: application/json');

 $dbHost = 'localhost'; $dbName = 'sustainify'; $dbUser = 'root'; $dbPass = '';
 $response = ['success' => false, 'message' => 'An unknown error occurred.'];

try {
    $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (\PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    $response['message'] = "Database connection error. Please try again later.";
    echo json_encode($response); exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = json_decode(file_get_contents('php://input'), true);
    $email = $data['username'] ?? '';
    $password = $data['password'] ?? '';

    if (empty($email) || empty($password)) {
        $response['message'] = "Email and password are required.";
    } else {
        try {
            $query = "SELECT id, shop_name, email, password_hash FROM sellers WHERE email = :email LIMIT 1";
            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['loggedin'] = true;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['shop_name'] = $user['shop_name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['username'] = $user['email']; // Store email as 'username'
                
                $response['success'] = true;
                $response['message'] = "Login successful!";
                // IMPORTANT: Make sure this redirect is correct
                $response['redirect'] = 'basic-business.html';
            } else {
                $response['message'] = "Invalid email or password.";
            }
        } catch (\PDOException $e) {
            error_log("Login query failed: " . $e->getMessage());
            $response['message'] = "An error occurred. Please try again.";
        }
    }
}
echo json_encode($response);
?>