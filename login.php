<?php
// login.php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>School Portal Login</title>
  <style>
    body {
        margin: 0;
        padding: 0;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #6a11cb, #2575fc); /* 💜💙 Beautiful background */
    }

    .login-container {
        background: white;
        padding: 40px;
        border-radius: 16px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.3);
        width: 380px;
        text-align: center;
    }

    .login-container img {
        width: 80px;
        height: 80px;
        margin-bottom: 10px;
    }

    .school-name {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 15px;
        color: #444;
    }

    .login-container h2 {
        margin-bottom: 20px;
        color: #333;
    }

    .login-container input[type="text"],
    .login-container input[type="password"] {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 16px;
    }

    .login-container button {
        width: 100%;
        padding: 12px;
        margin-top: 15px;
        background: #2575fc;
        border: none;
        border-radius: 8px;
        color: white;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }

    .login-container button:hover {
        background: #1a5bcc;
    }

    .extra-links {
        margin-top: 15px;
        font-size: 14px;
    }

    .extra-links a {
        color: #2575fc;
        text-decoration: none;
    }
    .extra-links a:hover {
        text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="school-name">Makerere Institute of Technology</div>
    <h2>School Portal Login</h2>

    <form action="login_process.php" method="POST">
      <input type="text" name="username" placeholder="Enter Username" required>
      <input type="password" name="password" placeholder="Enter Password" required>
      <button type="submit">Login</button>
    </form>

    <div class="extra-links">
      <p>Don’t have an account? <a href="register.php">Register</a></p>
    </div>
  </div>
</body>
</html> 