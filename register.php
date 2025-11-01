<?php
// register.php
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create User Account</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #4facfe, #00f2fe);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .form-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            width: 320px;
        }

        .form-container h2 {
            text-align: center;
            color: white;
            margin-bottom: 25px;
        }

        .form-container input,
        .form-container select {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
            font-size: 16px;
        }

        .form-container button {
            width: 100%;
            padding: 12px;
            background: #ffc107;
            color: black;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .form-container button:hover {
            background: #e0a800;
        }

        .form-container p {
            text-align: center;
            margin-top: 15px;
            color: white;
        }

        .form-container a {
            color: #fff200;
            text-decoration: none;
            font-weight: bold;
        }

        select {
            background: white;
            color: black;
        }
    </style>
</head>
<body>
    <form class="form-container" method="POST" action="register_process.php">
        <h2>Create Account</h2>

        <input type="text" name="username" placeholder="Username" required>

        <input type="password" name="password" placeholder="Password" required>

        <input type="password" name="confirm_password" placeholder="Confirm Password" required>

        <select name="role" required>
            <option value="">Select Role</option>
            <option value="admin">Admin</option>
            <option value="teacher">Teacher</option>
            <option value="clerk">Clerk</option>
        </select>

        <button type="submit">Register</button>

        <p>Already have an account? <a href="login.php">Login</a></p>
    </form>
</body>
</html> 