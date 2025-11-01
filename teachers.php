<?php
include 'db.php';

// Search filter
$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}
$sql = "SELECT * FROM teachers
        WHERE name LIKE '%$search%' OR department LIKE '%$search%'
        ORDER BY department, name";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Teachers Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.0/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="d-flex justify-content-between mb-3">
        <h2>Teachers Management</h2>
        <a href="add_teacher.php" class="btn btn-success">+ Add Teacher</a>
    </div>

    <!-- Search -->
    <form method="GET" class="d-flex mb-3">
        <input type="text" name="search" class="form-control me-2" placeholder="Search by name or department" value="<?= $search ?>">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <!-- Export & Print Buttons -->
    <div class="mb-3">
        <button onclick="exportExcel()" class="btn btn-success">Export Excel</button>
        <button onclick="exportPDF()" class="btn btn-danger">Export PDF</button>
        <button onclick="window.print()" class="btn btn-secondary">Print</button>
    </div>

    <table id="teacherTable" class="table table-striped table-bordered shadow">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Department</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                $i = 1;
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>".$i++."</td>
                        <td>".$row['name']."</td>
                        <td>".$row['email']."</td>
                        <td>".$row['phone']."</td>
                        <td>".$row['department']."</td>
                        <td>
                            <a href='edit_teacher.php?id=".$row['id']."' class='btn btn-sm btn-warning'>Edit</a>
                            <a href='delete_teacher.php?id=".$row['id']."' class='btn btn-sm btn-danger' onclick='return confirm(\"Delete this teacher?\")'>Delete</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='text-center'>No teachers found</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <a href="dashboard.php" class="btn btn-primary">⬅ Back to Dashboard</a>
</div>

<script>
function exportExcel() {
    let table = document.getElementById("teacherTable");
    let wb = XLSX.utils.table_to_book(table, {sheet:"Teachers"});
    XLSX.writeFile(wb, "teachers_list.xlsx");
}

function exportPDF() {
    const { jsPDF } = window.jspdf;
    let doc = new jsPDF();
    doc.text("Teachers List", 14, 10);
    doc.autoTable({ html: '#teacherTable' });
    doc.save('teachers_list.pdf');
}
</script>
</body>
</html> 