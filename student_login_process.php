<?php
session_start();
include('db.php');

// Make sure the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get the posted data safely
    $id = $_POST['student_id'] ?? '';
    $password = $_POST['password'] ?? ''; // year of birth

    // Proceed only if both are filled
    if (!empty($id) && !empty($password)) {
        $sql = "SELECT * FROM students WHERE id = '$id' AND Year_of_Birth = '$password'";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) == 1) {
            $student = mysqli_fetch_assoc($result);
            $_SESSION['student_id'] = $student['id'];
            $_SESSION['student_name'] = $student['name'];
            header("Location: student_dashboard.php");
            exit;
        } else {
            echo "Invalid Student ID or Year of Birth.";
        }
    } else {
        echo "Please fill in both Student ID and Year of Birth.";
    }

} else {
    echo "Access denied.";
}
?> 