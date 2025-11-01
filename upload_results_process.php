
<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'];
    $subject = $_POST['subject'];
    $mark = $_POST['mark'];
    $year = $_POST['year'];

    // Create a batch ID using timestamp and student ID
    $batch_id = uniqid('batch_');

    $sql = "INSERT INTO results (student_id, subject, mark, year, batch_id)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssiss", $student_id, $subject, $mark, $year, $batch_id);

    if ($stmt->execute()) {
        header("Location: upload_results.php?success=1&batch_id=$batch_id");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?> 