<?php
include 'db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM teachers WHERE id=$id");
$teacher = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];

    $sql = "UPDATE teachers SET
                name='$name',
                email='$email',
                phone='$phone',
                department='$department'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Teacher updated successfully!'); window.location.href='teachers.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Teacher</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h2>Edit Teacher</h2>
        <form method="POST">
            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" value="<?= $teacher['name'] ?>" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= $teacher['email'] ?>" required>
            </div>
            <div class="mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" value="<?= $teacher['phone'] ?>">
            </div>
            <div class="mb-3">
                <label>Department</label>
                <input type="text" name="department" class="form-control" value="<?= $teacher['department'] ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="teachers.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
</body>
</html> 