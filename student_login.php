
<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Student Login</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(to right, #f1f8e9, #e3f2fd);
    }

    .login-box {
      width: 360px;
      margin: 100px auto;
      background: #fff;
      padding: 30px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      border-radius: 10px;
    }

    h2 {
      text-align: center;
      color: #0d47a1;
    }

    input {
      width: 100%;
      padding: 10px;
      margin-top: 12px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    button {
      width: 100%;
      margin-top: 20px;
      padding: 12px;
      background-color: #0d47a1;
      color: #fff;
      font-weight: bold;
      border: none;
      border-radius: 5px;
    }

    .error {
      color: red;
      margin-top: 10px;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Student Login</h2>
    <?php if (isset($_GET['error'])): ?>
      <div class="error">Invalid ID or password</div>
    <?php endif; ?>
    <form method="POST" action="student_login_process.php">
    <input type="text" name="student_id" placeholder="Student ID" required>
    <input type="password" name="password" placeholder="Year of Birth" required>
    <button type="submit" name="login">Login</button>
</form> 
  </div>
</body>
</html> 