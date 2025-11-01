
<?php
session_start();
echo "<pre>";
print_r($_SESSION);
echo "</pre>";
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input = $_POST['username']; // this is either username or student ID
    $password = $_POST['password'];

    // Try to login as Admin (check from users table)
    $admin_query = "SELECT * FROM users WHERE username='$input' AND password='$password'";
    $admin_result = mysqli_query($conn, $admin_query);

    if (mysqli_num_rows($admin_result) == 1) {
        $admin = mysqli_fetch_assoc($admin_result);
        $_SESSION['username'] = $admin['username'];
        $_SESSION['role'] = $admin['role'];
        header("Location: dashboard.php"); // Admin dashboard
        exit();
    }

    // Try to login as Student (check from students table)
    $student_query = "SELECT * FROM students WHERE id='$input' AND year='$password'";
    $student_result = mysqli_query($conn, $student_query);

    if (mysqli_num_rows($student_result) == 1) {
        $student = mysqli_fetch_assoc($student_result);
        $_SESSION['student_id'] = $student['id'];
        $_SESSION['student_name'] = $student['name'];
        $_SESSION['role'] = 'student';
        header("Location: student_dashboard.php"); // Student dashboard
        exit();
    }

    // If no match found
    echo "Invalid username or password";
}
?> 