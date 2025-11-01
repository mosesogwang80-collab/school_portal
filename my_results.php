
<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

include 'db.php';
$student_id = $_SESSION['student_id'];
$query = "SELECT subject, mark, year FROM results WHERE student_id = $student_id";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Results</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f8ff;
            padding: 40px;
            text-align: center;
        }

        h2 {
            color: #007acc;
        }

        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
        }

        th {
            background-color: #007acc;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        a.btn {
            display: inline-block;
            margin-top: 20px;
            background: #007acc;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
        }

        a.btn:hover {
            background: #005a99;
        }
    </style>
</head>
<body>

<h2><?php echo $_SESSION['student_name']; ?>'s Results</h2>

<table>
    <tr>
        <th>Subject</th>
        <th>Mark</th>
        <th>Year</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['subject']; ?></td>
        <td><?php echo $row['mark']; ?></td>
        <td><?php echo $row['year']; ?></td>
    </tr>
    <?php } ?>
</table>

<a class="btn" href="student_dashboard.php">← Back to Dashboard</a>

</body>
</html> 