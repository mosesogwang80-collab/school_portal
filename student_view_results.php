
<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}
$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'];

include 'db.php';

$query = "SELECT * FROM results WHERE student_id = '$student_id'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
  <title>My Results</title>
  <style>
    body {
      background: #e3f2fd;
      font-family: Arial;
    }
    table {
      width: 80%;
      margin: 40px auto;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 12px;
      border: 1px solid #ccc;
      text-align: center;
    }
    th {
      background: #2196f3;
      color: white;
    }
    h2 {
      text-align: center;
      color: #1565c0;
    }
  </style>
</head>
<body>

<h2><?php echo $student_name; ?>'s Results</h2>

<table>
  <tr>
    <th>Subject</th>
    <th>Mark</th>
    <th>Year</th>
    <th>Grade</th>
  </tr>

  <?php
  while ($row = mysqli_fetch_assoc($result)) {
    $grade = '';
    $mark = $row['mark'];
    if ($mark >= 80) $grade = 'A';
    elseif ($mark >= 70) $grade = 'B';
    elseif ($mark >= 60) $grade = 'C';
    elseif ($mark >= 50) $grade = 'D';
    elseif ($mark >= 40) $grade = 'E';
    else $grade = 'F';

    echo "<tr>
            <td>{$row['subject']}</td>
            <td>{$mark}</td>
            <td>{$row['year']}</td>
            <td>$grade</td>
          </tr>";
  }
  ?>
</table>

</body>
</html> 