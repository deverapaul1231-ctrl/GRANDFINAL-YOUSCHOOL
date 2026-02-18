<?php
session_start();
header('Content-Type: application/json');

$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "youschool";
$conn = new mysqli($host, $db_user, $db_pass, $db_name);

// Siguraduhin na may naka-login na user
if (!isset($_SESSION['username'])) {
    echo json_encode([]);
    exit();
}

$user = $_SESSION['username'];

/**
 * In-update ang table name sa 'quiz_results' at column names 
 * para magtugma sa iyong submit_quiz.php logic.
 */
$sql = "SELECT quiz_title, score as max_score, total_questions, percentage as max_percentage 
        FROM quiz_results 
        WHERE username = ? 
        ORDER BY id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $user);
$stmt->execute();
$result = $stmt->get_result();

$grades = [];
while ($row = $result->fetch_assoc()) {
    $grades[] = $row;
}

echo json_encode($grades); 
?>