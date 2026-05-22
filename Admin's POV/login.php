<?php
// Start the session to store user information after login
session_start();

// Include the database configuration file
require_once 'settings.php';

// Initialize variables
 $email = "";
 $password = "";
 $login_err = "";
 $logout_success_msg = "";

// Check for a logout status in the URL
if (isset($_GET["status"]) && $_GET["status"] == "logged_out") {
    $logout_success_msg = "You have been successfully logged out.";
}

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Check if email and password are empty
    if (empty(trim($_POST["email"])) || empty(trim($_POST["password"]))) {
        $login_err = "Please enter both email and password.";
    } else {
        // Sanitize and assign form data to variables
        $email = trim($_POST["email"]);
        $password = trim($_POST["password"]);
    }

    // If there are no validation errors, proceed to check credentials
    if (empty($login_err)) {
        try {
            // Prepare a select statement to prevent SQL injection
            $sql = "SELECT id, email, password, first_name, role, status FROM users WHERE email = :email";
            $stmt = $pdo->prepare($sql);
            
            // Bind parameters
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            
            // Execute the statement
            $stmt->execute();

            // Check if the user exists
            if ($stmt->rowCount() == 1) {
                // Fetch the user's data
                if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $id = $row["id"];
                    $hashed_password = $row["password"];
                    $first_name = $row["first_name"];
                    $role = $row["role"];
                    $status = $row["status"];
                    
                    // Verify the password and check if the account is active
                    if ($status === 'active' && password_verify($password, $hashed_password)) {
                        // Password is correct, so start a new session
                        session_regenerate_id(true); // Prevents session fixation

                        // Store data in session variables
                        $_SESSION["loggedin"] = true;
                        $_SESSION["user_id"] = $id;
                        $_SESSION["user_email"] = $email;
                        $_SESSION["user_first_name"] = $first_name;
                        $_SESSION["user_role"] = $role;

                        // Redirect user to a welcome page or dashboard
                        // You can change "index.php" to whatever page you want
                        header("location: index.php");
                        exit;
                    } else {
                        // Display an error if password is wrong or account is not active
                        $login_err = "Invalid email or password, or your account is not active.";
                    }
                }
            } else {
                // Display an error if email doesn't exist
                $login_err = "Invalid email or password.";
            }
        } catch (PDOException $e) {
            die("An error occurred: " . $e->getMessage());
        }

        // Close the statement
        unset($stmt);
    }

    // Close the connection
    unset($pdo);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Asustainify</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .wrapper { background-color: #fff; padding: 2rem 3rem; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); width: 100%; max-width: 400px; }
        h2 { text-align: center; margin-bottom: 1.5rem; color: #333; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; color: #555; }
        .form-group input { width: 100%; padding: 0.75rem; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .form-group button { width: 100%; padding: 0.75rem; border: none; border-radius: 4px; background-color: #007bff; color: white; font-size: 1rem; font-weight: bold; cursor: pointer; transition: background-color 0.3s; }
        .form-group button:hover { background-color: #0056b3; }
        .error-message { background-color: #f8d7da; color: #721c24; padding: 12px; border: 1px solid #f5c6cb; border-radius: 4px; margin-bottom: 1rem; text-align: center; }
        .success-message { background-color: #d4edda; color: #155724; padding: 12px; border: 1px solid #c3e6cb; border-radius: 4px; margin-bottom: 1rem; text-align: center; }
    </style>
</head>
<body>
    <div class="wrapper">
        <h2>Admin Login</h2>
        <p>Please enter your credentials to continue.</p>

        <?php 
        if (!empty($login_err)) {
            echo '<div class="error-message">' . $login_err . '</div>';
        }
        if (!empty($logout_success_msg)) {
            echo '<div class="success-message">' . $logout_success_msg . '</div>';
        }
        ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>" required>
            </div>    
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
            </div>
            <div class="form-group">
                <button type="submit">Login</button>
            </div>
        </form>
    </div>    
</body>
</html>