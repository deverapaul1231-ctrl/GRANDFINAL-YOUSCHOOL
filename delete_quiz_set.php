<?php
$conn = new mysqli("localhost", "root", "", "youschool");

if (isset($_GET['title'])) {
    $title = $_GET['title'];
    $stmt = $conn->prepare("DELETE FROM quizzes WHERE quiz_title = ?");
    $stmt->bind_param("s", $title);
    if($stmt->execute()) {
        echo "success";
    }
}
$conn->close();
?>