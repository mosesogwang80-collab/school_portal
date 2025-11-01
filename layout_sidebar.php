
<!-- layout_sidebar.php -->
<div class="sidebar">
  <h2>📘 School Portal</h2>
  <a href="dashboard.php">🏠 Dashboard</a>
  <a href="students.php">👨‍🎓 Students</a>
  <a href="add_student.php">➕ Add Student</a>
  <a href="register.php">📝 Register</a>
  <a href="logout.php">🚪 Logout</a>
</div>

<style>
  body {
    display: flex;
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #f7f9fc;
  }

  .sidebar {
    width: 220px;
    min-height: 100vh;
    background: #6a1b9a; /* Deep purple */
    padding: 30px 20px;
    box-shadow: 2px 0 12px rgba(0,0,0,0.1);
    color: white;
    position: fixed;
  }

  .sidebar h2 {
    margin-bottom: 30px;
    font-size: 1.6rem;
    color: #fff;
    text-align: center;
  }

  .sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    font-weight: 500;
    margin: 15px 0;
    font-size: 1rem;
    transition: all 0.3s;
    padding: 8px;
    border-radius: 8px;
  }

  .sidebar a:hover {
    background: rgba(255, 255, 255, 0.2);
  }

  .main {
    margin-left: 240px;
    padding: 40px;
    width: 100%;
  }

  @media(max-width: 768px) {
    .sidebar {
      display: none;
    }

    .main {
      margin-left: 0;
      padding: 20px;
    }
  }
</style> 