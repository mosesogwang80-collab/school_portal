
<?php
include 'db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
  die("Student ID missing.");
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

if (!$student) {
  die("Student not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Edit Student | School Portal</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #a18cd1, #fbc2eb); /* Beautiful purple-pink gradient */
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 30px;
    }

    .form-container {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(12px);
      border-radius: 20px;
      padding: 35px 40px;
      width: 100%;
      max-width: 500px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      color: #333;
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      font-size: 2rem;
      color: #3e206d;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: bold;
      margin-top: 20px;
    }

    input[type="text"],
    input[type="number"] {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 10px;
      font-size: 1rem;
      background: rgba(255,255,255,0.9);
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    input:focus {
      outline: none;
      background-color: white;
    }

    button {
      width: 100%;
      padding: 14px;
      background: #8e24aa;
      border: none;
      border-radius: 10px;
      font-weight: bold;
      font-size: 1rem;
      color: white;
      cursor: pointer;
      margin-top: 25px;
      transition: background 0.3s ease;
    }

    button:hover {
      background: #6a1b9a;
    }

    .back-link {
      margin-top: 20px;
      text-align: center;
    }

    .back-link a {
      text-decoration: none;
      color: #3e206d;
      font-weight: bold;
    }

    .back-link a:hover {
      text-decoration: underline;
    }

    .msg {
      text-align: center;
      color: green;
      font-weight: bold;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>

  <div class="form-container">
    <h2>Edit Student</h2>

    <?php
    if (isset($_GET['msg'])) {
        echo "<div class='msg'>" . htmlspecialchars($_GET['msg']) . "</div>";
    }
    ?>

    <form action="edit_student_process.php" method="post">
      <input type="hidden" name="id" value="<?= $student['id'] ?>" />

      <label for="name">Student Name</label>
      <input type="text" name="name" id="name" value="<?= htmlspecialchars($student['name']) ?>" required />

      <label for="age">Age</label>
      <input type="number" name="age" id="age" value="<?= $student['age'] ?>" required />

      <label for="class">Class</label>
      <input type="text" name="class" id="class" value="<?= htmlspecialchars($student['class']) ?>" required />

      <button type="submit">Update Student</button>
    </form>

    <div class="back-link">
      <a href="students.php">&larr; Back to Student List</a>
    </div>
  </div>

</body>
</html> 