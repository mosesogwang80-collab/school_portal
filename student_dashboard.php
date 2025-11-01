
<?php
session_start();
$student_name = isset($_SESSION['student_name']) ? $_SESSION['student_name'] : 'Student';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #32CD32, #800080, #B22222);
            font-family: 'Segoe UI', sans-serif;
            color: #333;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dashboard-box {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 40px;
            width: 90%;
            max-width: 500px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
            text-align: center;
        }

        h1 {
            color: #4B0082;
            margin-bottom: 10px;
        }

        h2 {
            color: #006400;
            margin-bottom: 30px;
        }

        form {
            margin: 15px 0;
        }

        .btn {
            padding: 12px 24px;
            background-color: #8A2BE2;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: bold;
            width: 80%;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #B22222;
        }

        .logout-btn {
            margin-top: 30px;
            background-color: #228B22;
        }

        .logout-btn:hover {
            background-color: #800000;
        }
    </style>
</head>
<body>
    <div class="dashboard-box">
        <h1>Welcome, Student</h1>
        <h2>Hello, <?php echo htmlspecialchars($student_name); ?> 👋</h2>

        <form action="view_results.php" method="get">
            <button class="btn" type="submit">📊 View My Results</button>
        </form>

        <form action="student_profile.php" method="get">
            <button class="btn" type="submit">👤 My Profile</button>
        </form>
        <form action="messages.php" method="get">
    <button type="submit" class="dashboard-btn">📩 Messages</button>
</form> 

        <form action="logout.php" method="get">
            <button class="btn logout-btn" type="submit">🚪 Logout</button>
        </form>
    </div>
</body>
</html> 