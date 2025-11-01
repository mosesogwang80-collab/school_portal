<?php
include 'db.php';

$input = 'admin';

$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $input);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    echo "Admin user found! Username: ";
    $user = $result->fetch_assoc();
    echo $user['username'];
} else {
    echo "Admin user NOT found!";
}
?> 