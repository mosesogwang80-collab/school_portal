<?php
include 'db.php';

$id = $_GET['id'];
$sql = "DELETE FROM teachers WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Teacher deleted successfully!'); window.location.href='teachers.php';</script>";
} else {
    echo "Error: " . $conn->error;
}
?> 