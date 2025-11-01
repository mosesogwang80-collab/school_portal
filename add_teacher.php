<?php
include 'db.php'; // connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];

    $sql = "INSERT INTO teachers (name, email, phone, department)
            VALUES ('$name', '$email', '$phone', '$department')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Teacher added successfully!'); window.location.href='teachers.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Teacher</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h2 class="text-center mb-4">Add Teacher</h2>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Department</label>
                <select name="department" class="form-select" required>
                    <option value="">-- Select Department --</option>
                    <option>Computer Science</option>
                    <option>Mathematics</option>
                    <option>Information Technology</option>
                    <option>Physics</option>
                    <option>Business Studies</option>
                </select>
            </div>
            <div class="d-flex justify-content-between">
                <a href="dashboard.php" class="btn btn-secondary">⬅ Back</a>
                <button type="submit" class="btn btn-primary">Save Teacher</button>
            </div>
        </form>
    </div>
</div>
</body>
</html> 