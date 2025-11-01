<?php
session_start();
include 'db.php'; // Database connection

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Function to convert marks to grade points
function getGradePoint($mark) {
    if($mark >= 70) return 5.0;
    if($mark >= 60) return 4.0;
    if($mark >= 50) return 3.0;
    if($mark >= 45) return 2.0;
    if($mark >= 40) return 1.0;
    return 0.0;
}

// Handle filters
$year_filter = isset($_GET['year']) ? intval($_GET['year']) : '';
$sort_by = isset($_GET['sort']) ? $_GET['sort'] : 'subject';

// Build query dynamically
$sql = "SELECT subject, mark, year FROM results WHERE student_id = ?";
$params = [$student_id];
$types = "i";

if($year_filter){
    $sql .= " AND year = ?";
    $params[] = $year_filter;
    $types .= "i";
}

$sql .= " ORDER BY $sort_by ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

// Calculate GPA for table & prepare chart data
$totalPoints = 0;
$count = 0;
$marks_data = [];

while($row = $result->fetch_assoc()) {
    $count++;
    $gradePoint = getGradePoint($row['mark']);
    $totalPoints += $gradePoint;
    $row['gradePoint'] = $gradePoint;
    $marks_data[] = $row;
}

// Calculate GPA per year for line chart
$gpa_per_year = [];
$years_query = $conn->query("SELECT DISTINCT year FROM results WHERE student_id = $student_id ORDER BY year ASC");

while($y = $years_query->fetch_assoc()) {
    $year = $y['year'];
    $marks_query = $conn->query("SELECT mark FROM results WHERE student_id = $student_id AND year = $year");
   
    $totalPointsYear = 0;
    $countYear = 0;
    while($row = $marks_query->fetch_assoc()) {
        $totalPointsYear += getGradePoint($row['mark']);
        $countYear++;
    }
    $gpa_per_year[$year] = $countYear ? round($totalPointsYear / $countYear, 2) : 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Results</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial; margin: 30px; background-color: #f7f9fc; }
        table { border-collapse: collapse; width: 100%; max-width: 700px; margin-bottom: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        th, td { padding: 12px 15px; text-align: left; }
        th { background-color: #2e7d32; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        tr.low-mark { background-color: #ffcccc; }
        .totals { font-weight: bold; font-size: 18px; }
        a.back-btn { display: inline-block; padding: 10px 20px; background-color: #2e7d32; color: white; text-decoration: none; border-radius: 5px; margin-top: 10px; }
        a.back-btn:hover { background-color: #1b4d1b; }
        form { margin-bottom: 20px; }
        select { padding: 5px; margin-right: 10px; }
        button { padding: 5px 10px; background-color: #2e7d32; color: white; border: none; border-radius: 3px; cursor: pointer; }
        button:hover { background-color: #1b4d1b; }
        .charts { max-width: 700px; margin-bottom: 20px; }
    </style>
</head>
<body>

<h2>My Results</h2>

<!-- Filter & Sort Form -->
<form method="GET">
    <label>Year:
        <select name="year">
            <option value="">All</option>
            <?php
            $years = $conn->query("SELECT DISTINCT year FROM results WHERE student_id = $student_id ORDER BY year ASC");
            while($y = $years->fetch_assoc()){
                $selected = ($year_filter == $y['year']) ? 'selected' : '';
                echo "<option value='{$y['year']}' $selected>{$y['year']}</option>";
            }
            ?>
        </select>
    </label>

    <label>Sort By:
        <select name="sort">
            <option value="subject" <?php if($sort_by=='subject') echo 'selected'; ?>>Subject</option>
            <option value="mark" <?php if($sort_by=='mark') echo 'selected'; ?>>Mark</option>
        </select>
    </label>
    <button type="submit">Apply</button>
</form>

<!-- Results Table -->
<table>
    <thead>
        <tr>
            <th>Subject</th>
            <th>Mark</th>
            <th>Year</th>
            <th>Grade Point</th>
        </tr>
    </thead>
    <tbody>
        <?php if(count($marks_data) > 0): ?>
            <?php foreach($marks_data as $row): ?>
                <?php $low_mark = ($row['mark'] < 50) ? 'low-mark' : ''; ?>
                <tr class="<?php echo $low_mark; ?>">
                    <td><?php echo htmlspecialchars($row['subject']); ?></td>
                    <td><?php echo htmlspecialchars($row['mark']); ?></td>
                    <td><?php echo htmlspecialchars($row['year']); ?></td>
                    <td><?php echo $row['gradePoint']; ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">No results found</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php if(count($marks_data) > 0): ?>
<p class="totals">
    GPA: <?php echo round($totalPoints / count($marks_data), 2); ?>
</p>
<?php endif; ?>

<!-- Charts -->
<div class="charts">
    <h3>Marks per Subject</h3>
    <canvas id="marksChart" width="600" height="300"></canvas>
</div>

<div class="charts">
    <h3>GPA Progress Across Years</h3>
    <canvas id="gpaChart" width="600" height="300"></canvas>
</div>

<script>
// Marks Bar Chart
const marksCtx = document.getElementById('marksChart').getContext('2d');
const marksData = {
    labels: <?php echo json_encode(array_column($marks_data, 'subject')); ?>,
    datasets: [{
        label: 'Marks',
        data: <?php echo json_encode(array_column($marks_data, 'mark')); ?>,
        backgroundColor: 'rgba(46, 125, 50, 0.7)'
    }]
};
new Chart(marksCtx, {
    type: 'bar',
    data: marksData,
    options: { scales: { y: { beginAtZero: true, max: 100 } } }
});

// GPA Line Chart
const gpaCtx = document.getElementById('gpaChart').getContext('2d');
const gpaData = {
    labels: <?php echo json_encode(array_keys($gpa_per_year)); ?>,
    datasets: [{
        label: 'GPA per Year',
        data: <?php echo json_encode(array_values($gpa_per_year)); ?>,
        borderColor: 'rgba(46, 125, 50, 0.9)',
        backgroundColor: 'rgba(46, 125, 50, 0.3)',
        fill: true,
        tension: 0.2
    }]
};
new Chart(gpaCtx, {
    type: 'line',
    data: gpaData,
    options: {
        scales: { y: { beginAtZero: true, max: 5 } },
        responsive: true,
        plugins: { legend: { display: true } }
    }
});
</script>

<!-- Download/Print Button -->
<button onclick="window.print()">Download / Print Results</button>

<a href="student_dashboard.php" class="back-btn">Back to Dashboard</a>

</body>
</html> 