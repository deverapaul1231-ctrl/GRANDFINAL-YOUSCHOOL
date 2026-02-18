<?php
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "youschool");

if ($conn->connect_error) {
    echo json_encode(["error" => "Connection failed"]);
    exit();
}

if (isset($_GET['title'])) {
    $title = $_GET['title'];
    // Ginamit ang prepare statement para safe sa special characters
    $stmt = $conn->prepare("SELECT * FROM quizzes WHERE quiz_title = ?");
    $stmt->bind_param("s", $title);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = [];
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);
} else {
    echo json_encode([]);
}
$conn->close();
?>