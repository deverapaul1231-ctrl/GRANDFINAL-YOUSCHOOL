<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Pinapayagan ang access mula sa frontend

$conn = new mysqli("localhost", "root", "", "youschool");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Connection failed"]);
    exit();
}

// Query base sa iyong lessons table structure
$sql = "SELECT id, title, type, content, category FROM lessons ORDER BY id DESC";
$result = $conn->query($sql);

$lessons = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // Logic para sa path ng file o link
        $row['full_path'] = ($row['type'] === 'link') ? $row['content'] : 'uploads/' . $row['content'];
        $lessons[] = $row;
    }
}

echo json_encode($lessons);
$conn->close();
?>