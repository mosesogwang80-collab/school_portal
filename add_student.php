
<?php
// add_student.php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: unauthorized.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Student</title>
    <style>
        body {
            background: #f0f4f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            max-width: 550px;
            margin: 60px auto;
            padding: 30px;
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 0 12px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
            color: #555;
        }

        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 10px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            background: #f9f9f9;
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            margin-top: 25px;
            border: none;
            border-radius: 10px;
            background-color: #4CAF50;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #4CAF50;
            font-weight: bold;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Add New Student</h2>

    <form action="add_student_process.php" method="POST">
        <label for="name">Full Name:</label>
        <input type="text" name="name" id="name" required>

        <label for="age">Age:</label>
        <input type="number" name="age" id="age" required oninput="calculateYearOfBirth()">

        <label for="semester">Semester:</label>
        <select name="semester" id="semester" onchange="autoFillClass()" required>
            <option value="">-- Select Semester --</option>
            <option value="Year 1 - Semester 1">Year 1 - Semester 1</option>
            <option value="Year 1 - Semester 2">Year 1 - Semester 2</option>
            <option value="Year 2 - Semester 1">Year 2 - Semester 1</option>
            <option value="Year 2 - Semester 2">Year 2 - Semester 2</option>
            <option value="Year 3 - Semester 1">Year 3 - Semester 1</option>
            <option value="Year 3 - Semester 2">Year 3 - Semester 2</option>
        </select>

        <label for="class">Class:</label>
        <input type="text" name="class" id="class" readonly required>

        <input type="hidden" name="year_of_birth" id="year_of_birth">

        <input type="submit" value="Register Student">
    </form>

    <a href="students.php" class="back-link">← Back to Student List</a>
</div>

<script>
    function calculateYearOfBirth() {
        const age = parseInt(document.getElementById("age").value);
        const currentYear = new Date().getFullYear();
        if (!isNaN(age)) {
            document.getElementById("year_of_birth").value = currentYear - age;
        } else {
            document.getElementById("year_of_birth").value = '';
        }
    }

    function autoFillClass() {
        const semester = document.getElementById("semester").value;
        const classInput = document.getElementById("class");

        if (semester.includes("Year 1")) classInput.value = "Year 1";
        else if (semester.includes("Year 2")) classInput.value = "Year 2";
        else if (semester.includes("Year 3")) classInput.value = "Year 3";
        else classInput.value = "";
    }
</script>

</body>
</html> 