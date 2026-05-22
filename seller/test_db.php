<?php
// --- EDIT THESE VALUES ---
$servername = "localhost";
$username = "root";          // <-- The username from your config file
$password = "";              // <-- The password from your config file (keep empty quotes if there is no password)
$dbname = "sustainify";          // <-- A database you know exists (e.g., 'mysql' or your app's database)
// ------------------------

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully to MariaDB!";
$conn->close();
?>