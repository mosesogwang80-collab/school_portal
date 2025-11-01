<?php
include 'db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$age = $_POST['age'];
$class = $_POST['class'];
// Auto-calculate year of birth
$current_year = date("Y");
$year = $current_year - $age;
$sql = "UPDATE students SET
        name = '$name',
        age = '$age',
        class = '$class',
        year_of_birth = '$year_of_birth'
        WHERE id = '$id'";

if (mysqli_query($conn, $sql)) {
    echo "Student updated successfully!";
    header("Location: students.php"); // Redirect to the student list")
} else {
    echo "Error: " . mysqli_error($conn);
}
?> 