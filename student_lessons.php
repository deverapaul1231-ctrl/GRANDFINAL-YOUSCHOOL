<?php
session_start();
$conn = new mysqli("localhost", "root", "", "youschool");
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Lessons</title>
    <style>
        .card { background: white; padding: 15px; margin: 10px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-left: 5px solid #3498db; }
        .btn { background: #2ecc71; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body style="font-family: sans-serif; background: #f4f4f4; padding: 20px;">
    <h2>📚 Available Lessons</h2>
    <?php
    $res = $conn->query("SELECT * FROM lessons ORDER BY date_uploaded DESC");
    while($row = $res->fetch_assoc()) {
        echo "<div class='card'>";
        echo "<h3>" . htmlspecialchars($row['title']) . "</h3>";
        echo "<p>Category: " . htmlspecialchars($row['category']) . " | Type: " . strtoupper($row['type']) . "</p>";
        echo "<a href='" . $row['content'] . "' target='_blank' class='btn'>Open Lesson</a>";
        echo "</div>";
    }
    ?>
</body>
</html>