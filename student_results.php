
<?php
session_start();
if (!isset($_SESSION['student_id'])) {
  header("Location: student_login.php");
  exit();
}

include 'db.php';

$student_id = $_SESSION['student_id'];
$query = "SELECT subject, mark, year FROM results WHERE student_id = '$student_id'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
  <title>My Academic Results</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #f3e5f5, #e1f5fe);
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 900px;
      margin: 60px auto;
      background-color: #ffffff;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }

    h2 {
      text-align: center;
      color: #6a1b9a;
      margin-bottom: 30px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }

    th, td {
      padding: 14px;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #6a1b9a;
      color: white;
    }

    tr:hover {
      background-color: #f1f8e9;
    }

    .no-results {
      text-align: center;
      padding: 20px;
      font-size: 18px;
      color: #757575;
    }

    .btn {
      display: inline-block;
      text-decoration: none;
      background-color: #3949ab;
      color: white;
      padding: 12px 20px;
      border-radius: 8px;
      font-weight: bold;
      transition: 0.3s;
    }

    .btn:hover {
      background-color: #1a237e;
    }

    .btn-container {
      text-align: center;
    }

    @media screen and (max-width: 600px) {
      .container {
        margin: 20px;
        padding: 20px;
      }
      table, th, td {
        font-size: 14px;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <h2>📚 <?= htmlspecialchars($_SESSION['student_name']); ?>'s Academic Results</h2>

  <?php if (mysqli_num_rows($result) > 0): ?>
    <table>
      <thead>
        <tr>
          <th>Subject</th>
          <th>Mark</th>
          <th>Year</th>
        </tr>
      </thead>
      <tbody>
        <tbody>
<?php while ($row = mysqli_fetch_assoc($result)):
    $mark = $row['mark'];
    if ($mark >= 90) {
        $grade = 'A'; $remark = 'Excellent';
    } elseif ($mark >= 80) {
        $grade = 'B'; $remark = 'Very Good';
    } elseif ($mark >= 70) {
        $grade = 'C'; $remark = 'Good';
    } elseif ($mark >= 60) {
        $grade = 'D'; $remark = 'Fair';
    } else {
        $grade = 'F'; $remark = 'Fail';
    }
?>
  <tr>
    <td><?= htmlspecialchars($row['subject']) ?></td>
    <td><?= $mark ?></td>
    <td><?= $grade ?></td>
    <td><?= $remark ?></td>
    <td><?= htmlspecialchars($row['year']) ?></td>
  </tr>
<?php endwhile; ?>
</tbody> 
    </table>
  <?php else: ?>
    <div class="no-results">No results found yet.</div>
  <?php endif; ?>

  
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
</div>

</body>
</html> 