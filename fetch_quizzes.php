<?php
// fetch_quizzes.php
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "youschool");

// Kunin lahat ng quiz questions
$result = $conn->query("SELECT id, question, option_a, option_b, option_c, option_d FROM quizzes ORDER BY id DESC");
$quizzes = [];

while($row = $result->fetch_assoc()) {
    $quizzes[] = $row;
}

echo json_encode($quizzes);
?>