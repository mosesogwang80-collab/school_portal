<!-- sidebar.php -->
<div class="sidebar" id="sidebar">
  <h4 class="text-center text-white mb-4">🏫 School Portal</h4>
  <a href="dashboard.php">🏠 Dashboard</a>
  <a href="students.php">👨‍🎓 Students</a>
  <a href="add_student.php">➕ Add Student</a>
  <a href="upload_results.php">📊 Results</a>
  <a href="view_results.php">📊 View Results</a>
  <a href="register.php">🧑‍💻 Register User</a>
  <a href="logout.php">🚪 Logout</a>
</div>

<button class="toggle-btn d-md-none" onclick="toggleSidebar()">☰ Menu</button>

<style>
.sidebar {
  height: 100vh;
  width: 150px;
  position: fixed;
  top: 0;
  left: 0;
  background: #1e3a8a;
  color: #fff;
  padding-top: 25px;
  transition: all 0.3s ease;
  z-index: 1000;
}
.sidebar a {
  display: block;
  padding: 12px 25px;
  color: #fff;
  text-decoration: none;
  font-size: 15px;
}
.sidebar a:hover {
  background: #2563eb;
}
.toggle-btn {
  position: fixed;
  top: 15px;
  left: 15px;
  background: #1e3a8a;
  color: #fff;
  border: none;
  padding: 8px 12px;
  border-radius: 4px;
  z-index: 1100;
}
@media (max-width: 768px) {
  .sidebar {
    left: -150px;
  }
  .sidebar.active {
    left: 0;
  }
}
</style>

<script>
function toggleSidebar() {
  document.getElementById('sidebar').classList.toggle('active');
}
</script> 