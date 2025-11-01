<?php
session_start();
include 'db.php';

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch messages
$sql = "SELECT title, message, created_at FROM messages WHERE target_audience='all' OR target_audience='student' ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Messages from Registrar/Admin</title>
    <style>
        body { font-family: Arial; margin: 30px; background-color: #f7f9fc; }
        h2 { color: #2e7d32; }
        .message-container { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
        .message-card {
            background-color: white;
            padding: 20px;
            border-left: 5px solid #2e7d32;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .message-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }
        .message-title { font-weight: bold; font-size: 18px; margin-bottom: 5px; }
        .message-date { color: gray; font-size: 12px; margin-bottom: 10px; }
        .message-text { font-size: 14px; line-height: 1.5; }
        a.back-btn { display: inline-block; padding: 10px 20px; background-color: #2e7d32; color: white; text-decoration: none; border-radius: 5px; margin-top: 20px; }
        a.back-btn:hover { background-color: #1b4d1b; }
    </style>
</head>
<body>
    <h2>📩 Messages from Registrar/Admin</h2>

    <div class="message-container">
    <?php if($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="message-card">
                <div class="message-title"><?php echo htmlspecialchars($row['title']); ?></div>
                <div class="message-date"><?php echo date('d M Y, H:i', strtotime($row['created_at'])); ?></div>
                <div class="message-text"><?php echo nl2br(htmlspecialchars($row['message'])); ?></div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No messages yet.</p>
    <?php endif; ?>
    </div>

    <a href="student_dashboard.php" class="back-btn">Back to Dashboard</a>
</body>
</html> 