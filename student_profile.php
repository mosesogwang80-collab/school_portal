
<?php
session_start();
include 'db.php';

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    echo "Access denied. Please login.";
    exit();
}

$student_id = $_SESSION['student_id'];

// Get student details from the database
$query = "SELECT * FROM students WHERE id = '$student_id'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 1) {
    $student = mysqli_fetch_assoc($result);
} else {
    echo "Student not found.";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <style>
        body {
            font-family: Arial;
            background: linear-gradient(to right, #a1ffce, #faffd1);
            padding: 20px;
        }
        .profile {
            background: white;
            border: 2px solid green;
            border-radius: 12px;
            padding: 30px;
            width: 400px;
            margin: auto;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .profile h2 {
            color: purple;
        }
        .profile p {
            font-size: 18px;
            color: #333;
        }
    </style>
</head>
<body>

<div class="profile">
    <h2>Hello, <?php echo $student['name']; ?></h2>
    <p><strong>ID:</strong> <?php echo $student['id']; ?></p>
    <p><strong>Age:</strong> <?php echo $student['age']; ?></p>
    <p><strong>Class:</strong> <?php echo $student['class']; ?></p>
    <p><strong>Year of Birth:</strong> <?php echo $student['year']; ?></p>
</div>
<div class="mt-3 text-center">
  <a href="student_dashboard.php" class="btn btn-dashboard">← Back to Dashboard</a>
</div>

<style>
  .btn-dashboard {
    background: linear-gradient(135deg, #006400, #008000); /* Deep green gradient */
    color: white !important;
    font-weight: bold;
    border: none;
    padding: 10px 20px;
    border-radius: 30px;
    box-shadow: 0 4px 15px rgba(0, 100, 0, 0.5);
    transition: all 0.3s ease;
  }
  .btn-dashboard:hover {
    background: linear-gradient(135deg, #228B22, #32CD32); /* Lighter green hover */
    transform: scale(1.05);
    box-shadow: 0 6px 20px rgba(34, 139, 34, 0.6);
  }
</style> 
</body>
</html> 