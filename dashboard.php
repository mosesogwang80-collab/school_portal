
<?php
session_start();
if ($_SESSION['role'] != 'admin') {
    header("Location: unauthorized.php");
    exit();
}
?> 
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard | School Portal</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #43cea2, #185a9d); /* Green-teal background */
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 30px;
      color: #fff;
    }

    .dashboard-container {
      width: 100%;
      max-width: 1100px;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(12px);
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    }

    .dashboard-container h1 {
      font-size: 2.4rem;
      text-align: center;
      margin-bottom: 10px;
    }

    .dashboard-container p {
      text-align: center;
      font-size: 1.1rem;
      margin-bottom: 30px;
      color: #f0f0f0;
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 25px;
    }

    .card {
      background: rgba(255, 255, 255, 0.15);
      border-radius: 15px;
      padding: 25px;
      text-align: center;
      box-shadow: 0 4px 16px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
      color: #fff;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card h2 {
      font-size: 2rem;
      margin-bottom: 10px;
    }

    .card span {
      font-size: 1rem;
      font-weight: 600;
      color: #f9f9f9;
    }

    .nav-links {
      margin-top: 35px;
      text-align: center;
    }

    .nav-links a {
      display: inline-block;
      margin: 10px;
      padding: 12px 22px;
      background-color: #fbc02d;
      color: #333;
      text-decoration: none;
      border-radius: 8px;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }

    .nav-links a:hover {
      background-color: #f9a825;
    }
  </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
  <div class="dashboard-container">
    <h1>School Portal Dashboard</h1>
    <p>Welcome back, Admin 👋 Here's a quick overview</p>
    <div class="content" style="margin-left:200px; padding:20px;"></div>
    <div class="cards">
      <div class="card">
        <h2>126</h2>
        <span>Total Students</span>
      </div>
      <div class="card">
        <h2>18</h2>
        <span>Lecturers</span>
      </div>
      <div class="card">
        <h2>4</h2>
        <span>Classes</span>
      </div>
      <div class="card">
        <h2>3</h2>
        <span>Admins</span>
      </div>
    </div>

    </div>


    <div class="nav-links">
      <a href="students.php">Go to Students</a>
      <a href="register.php">Register User</a>
      <a href="logout.php">Logout</a>
      <a href="teachers.php">Lecturers</a>
      <a href="my_results.php">My Results</a>
      <a href="upload_results.php">Upload Results</a>
    </div>
  </div>

</body>
</html> 