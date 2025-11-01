<?php
include "db.php";

// Default query
$sql = "SELECT * FROM students";

// If search is used
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $sql = "SELECT * FROM students
            WHERE name LIKE '%$search%'
               OR age LIKE '%$search%'
               OR class LIKE '%$search%'";
}

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Students List</title>
  <style>
    body {
        background-color: purple;
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 1000px;
        margin: 40px auto;
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }

    h1 {
        text-align: center;
        margin-bottom: 20px;
        color: black;
    }

    /* Buttons */
    .add-student-btn {
        background-color: blue;
        color: white;
        border: none;
        padding: 10px 18px;
        border-radius: 6px;
        cursor: pointer;
        margin-bottom: 15px;
    }

    .edit-btn {
        background-color: green;
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 6px;
        cursor: pointer;
    }

    .delete-btn {
        background-color: red;
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 6px;
        cursor: pointer;
    }

    .export-btn {
        background-color: green;
        color: white;
        border: none;
        padding: 8px 14px;
        border-radius: 6px;
        cursor: pointer;
        margin-right: 5px;
    }

    .search-btn {
        background-color: yellow;
        color: black;
        border: none;
        padding: 8px 14px;
        border-radius: 6px;
        cursor: pointer;
    }

    .back-btn {
        background-color: purple;
        color: white;
        border: none;
        padding: 10px 18px;
        border-radius: 6px;
        cursor: pointer;
        margin-top: 20px;
    }

    /* Table */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    table th, table td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: left;
    }

    table th {
        background-color: #f2f2f2;
    }

    /* Search form */
    .search-form {
        margin-bottom: 20px;
    }
    .search-form input {
        padding: 8px;
        border-radius: 6px;
        border: 1px solid #ccc;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Students List</h1>

    <!-- Search form on top -->
    <form method="GET" action="" class="search-form">
        <input type="text" name="search" placeholder="Search by name, age, class" value="<?php if(isset($_GET['search'])) echo $_GET['search']; ?>">
        <button type="submit" class="search-btn">Search</button>
    </form>

    <!-- Add Student button -->
    <button class="add-student-btn" onclick="window.location.href='add_student.php'">Add Student</button>

    <!-- Export buttons -->
    <div style="margin: 15px 0;">
        <button class="export-btn">Print</button>
        <button class="export-btn">Export Excel</button>
        <button class="export-btn">Export PDF</button>
    </div>

    <!-- Students table -->
    <table>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Age</th>
        <th>Class</th>
        <th>Year</th>
        <th>Actions</th>
      </tr>
      <?php
      if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>{$row['id']}</td>
                      <td>{$row['name']}</td>
                      <td>{$row['age']}</td>
                      <td>{$row['class']}</td>
                      <td>{$row['year']}</td>
                      <td>
                        <button class='edit-btn' onclick=\"window.location.href='edit_student.php?id={$row['id']}'\">Edit</button>
                        <button class='delete-btn' onclick=\"window.location.href='delete_student.php?id={$row['id']}'\">Delete</button>
                      </td>
                    </tr>";
          }
      } else {
          echo "<tr><td colspan='6'>No students found</td></tr>";
      }
      ?>
    </table>

    <!-- Back to dashboard -->
    <button class="back-btn" onclick="window.location.href='dashboard.php'">Back to Dashboard</button>
  </div>
</body>
</html> 