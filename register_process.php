<?php
include 'db.php'; // Make sure db.php connects to your database

$username = trim($_POST['username']);
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];
$role = $_POST['role'];

// Basic validation
if ($password !== $confirm) {
    echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
    exit();
}

// plain text for now
$hashed_password = $password;

// Insert user into database
$sql = "INSERT INTO users (username, password, role)
        VALUES ('$username', '$hashed', '$role')";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Account created successfully!'); window.location.href='login.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?> 