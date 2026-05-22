<?php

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
$firstname = trim($_POST['firstname']);
$lastname = trim($_POST['lastname']);
$gender = $_POST['gender'];
$birthdate = $_POST['birthdate'];

$usernameInput = trim($_POST['username']);
$email = trim($_POST['email']);

$password_raw = $_POST['password'];
$confirm = $_POST['confirm_password'];

$cellphone = trim($_POST['cellphone']);
$address = trim($_POST['address']);
$street = trim($_POST['street']);
$barangay = trim($_POST['barangay']);
$zipcode = trim($_POST['zipcode']);

// VALIDATION: Password Match
if ($password_raw !== $confirm) {
    die("<script>alert('Passwords do not match!'); window.history.back();</script>");
}

// CHECK IF EMAIL ALREADY EXISTS
$emailEsc = $conn->real_escape_string($email);
$checkEmail = $conn->query("SELECT email FROM user_basic WHERE email='$emailEsc'");
if ($checkEmail->num_rows > 0) {
    die("<script>alert('Email already registered!'); window.location.href='Login.html';</script>");
}

// CHECK IF USERNAME ALREADY EXISTS
$usernameEsc = $conn->real_escape_string($usernameInput);
$checkUser = $conn->query("SELECT username FROM user_basic WHERE username='$usernameEsc'");
if ($checkUser->num_rows > 0) {
    die("<script>alert('Username already taken!'); window.history.back();</script>");
}

// HASH PASSWORD
$hashed = password_hash($password_raw, PASSWORD_DEFAULT);

// ----------------------
// HANDLE PROFILE PICTURE UPLOAD
// ----------------------
$profile_pic = "default.png";  // default profile picture

if (!empty($_FILES['profile_pic']['name'])) {

    $targetDir = "uploads/profile/";
    
    // Create directory if it doesn't exist
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    // Create a unique filename
    $fileName = uniqid() . "_" . basename($_FILES["profile_pic"]["name"]);
    $targetFile = $targetDir . $fileName;

    // Validate File Type (only jpg, jpeg, png)
    $allowed = ['jpg', 'jpeg', 'png'];
    $ext = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        die("<script>alert('Invalid image format! Only JPG, JPEG, PNG allowed.'); window.history.back();</script>");
    }

    // Validate file size (max 5MB)
    if ($_FILES["profile_pic"]["size"] > 5000000) {
        die("<script>alert('File size too large! Max 5MB allowed.'); window.history.back();</script>");
    }

    // Move uploaded file to target directory
    if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $targetFile)) {
        $profile_pic = $fileName;
    } else {
        die("<script>alert('Failed to upload profile picture.'); window.history.back();</script>");
    }
}

// ----------------------
// INSERT DATA INTO DATABASE
// ----------------------
$stmt = $conn->prepare("
    INSERT INTO user_basic 
    (firstname, lastname, gender, birthdate, username, email, password, phone, address, street, barangay, zipcode, profile_pic)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "sssssssssssss",
    $firstname, 
    $lastname, 
    $gender, 
    $birthdate, 
    $usernameInput,
    $email, 
    $hashed,
    $cellphone, 
    $address, 
    $street, 
    $barangay, 
    $zipcode,
    $profile_pic
);

if ($stmt->execute()) {
    echo "<script>alert('Account created successfully!'); window.location.href='Login.html';</script>";
} else {
    echo "<script>alert('Registration failed: " . $stmt->error . "'); window.history.back();</script>";
}

$stmt->close();
$conn->close();

?>