<?php
session_start();

 $servername = "localhost";
 $username = "root";
 $password = "";
 $dbname = "sustainify";

// CONNECT TO DATABASE
 $conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("<script>alert('Database Connection Failed: " . $conn->connect_error . "'); window.history.back();</script>");
}

// GET POST DATA
 $loginInput = trim($_POST['login_input']); // Can be email or username
 $password_raw = $_POST['password'];

// VALIDATION: Check if fields are empty
if (empty($loginInput) || empty($password_raw)) {
    die("<script>alert('Please fill in all fields!'); window.history.back();</script>");
}

// QUERY TO CHECK IF USER EXISTS (by email or username)
 $loginEsc = $conn->real_escape_string($loginInput);
 $stmt = $conn->prepare("SELECT id, username, email, password, firstname, lastname, profile_pic FROM user_basic WHERE email=? OR username=?");
 $stmt->bind_param("ss", $loginEsc, $loginEsc);
 $stmt->execute();
 $result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("<script>alert('Invalid email/username or password!'); window.history.back();</script>");
}

 $user = $result->fetch_assoc();

// VERIFY PASSWORD
if (!password_verify($password_raw, $user['password'])) {
    die("<script>alert('Invalid email/username or password!'); window.history.back();</script>");
}

// LOGIN SUCCESSFUL - SET SESSION VARIABLES
 $_SESSION['user_id'] = $user['id'];
 $_SESSION['username'] = $user['username'];
 $_SESSION['email'] = $user['email'];
 $_SESSION['firstname'] = $user['firstname'];
 $_SESSION['lastname'] = $user['lastname'];
 $_SESSION['profile_pic'] = $user['profile_pic'];
 $_SESSION['logged_in'] = true;

// REDIRECT TO HOMEPAGE
echo "<script>window.location.href='Homepage.html';</script>";

 $stmt->close();
 $conn->close();
?>