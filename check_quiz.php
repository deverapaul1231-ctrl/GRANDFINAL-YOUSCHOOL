<?php
// check_quiz.php
$conn = new mysqli("localhost", "root", "", "youschool");
$result = $conn->query("SELECT id FROM quizzes LIMIT 1");
$response = ['hasQuiz' => ($result->num_rows > 0)];
echo json_encode($response);
?>