<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $class = $_POST['class'];

    // Automatically calculate year of birth
    $year_of_birth = date("Y") - $age;

    $stmt = $conn->prepare("INSERT INTO students (name, age, class, year) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sisi", $name, $age, $class, $year_of_birth);

    if ($stmt->execute()) {
        header("Location: students.php?success=Student added successfully");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?> 