
<?php
session_start();
include 'db.php';

$success = isset($_GET['success']);
$batch_id = $_GET['batch_id'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Upload Results</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(to right, #e1f5fe, #fffde7);
      padding: 0;
      margin: 0;
    }

    .container {
      max-width: 600px;
      margin: 60px auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #0d47a1;
    }

    label {
      display: block;
      margin-top: 20px;
      font-weight: bold;
      color: #333;
    }

    input, select {
      width: 100%;
      padding: 10px;
      margin-top: 8px;
      border-radius: 5px;
      border: 1px solid #bbb;
    }

    button {
      margin-top: 25px;
      width: 100%;
      padding: 12px;
      background-color: #0d47a1;
      color: white;
      font-size: 16px;
      font-weight: bold;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    button:hover {
      background-color: #08306b;
    }

    .success {
      background: #d4edda;
      color: #155724;
      padding: 12px;
      border-radius: 6px;
      margin-bottom: 20px;
      border: 1px solid #c3e6cb;
    }

    .view-button {
      text-align: center;
      margin-top: 10px;
    }

    .view-button a {
      background: #ffb300;
      color: #212121;
      padding: 10px 18px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
      display: inline-block;
    }

    .view-button a:hover {
      background: #ffa000;
    }
  </style>
</head>
<body>
<div class="container">
  <h2>Upload Student Results</h2>

  <?php if ($success && $batch_id): ?>
    <div class="success">✅ Results uploaded successfully!</div>
    <div class="view-button">
      <a href="view_results.php?batch_id=<?= urlencode($batch_id) ?>&success=1">🔍 View Uploaded Results</a>
    </div>
  <?php endif; ?>

  <form method="POST" action="upload_results_process.php">
    <label for="student_id">Student ID</label>
    <input type="text" name="student_id" required>

    <label for="subject">Subject</label>
    <select name="subject" required>
      <option value="" disabled selected>Select Subject</option>
      <option value="Computer Hardware">Computer Hardware</option>
      <option value="Operating System">Operating System</option>
      <option value="System Administration">System Administration</option>
      <option value="Dynamic Website Designing">Dynamic Website Designing</option>
      <option value="Data Communication">Data Communication</option>
      <option value="IT Project">IT Project</option>
      <option value="Research">Research</option>
      <option value="Computer Architecture">Computer Architecture</option>
      <option value="Computational Maths">Computational Maths</option>
    </select>

    <label for="mark">Mark</label>
    <input type="number" name="mark" min="0" max="100" required>

    <label for="year">Year</label>
    <input type="text" name="year" placeholder="e.g. 2025" required>

    <button type="submit">Upload Result</button>
  </form>
</div>
</body>
</html> 