<?php
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "youschool");

if (isset($_GET['title'])) {
    $title = $_GET['title'];
    $stmt = $conn->prepare("SELECT * FROM quiz_questions WHERE quiz_title = ?");
    $stmt->bind_param("s", $title);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    echo json_encode($items);
}
?>