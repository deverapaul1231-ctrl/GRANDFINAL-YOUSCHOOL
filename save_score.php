<?php
session_start();
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "youschool");

$data = json_decode(file_get_contents('php://input'), true);

if (isset($_SESSION['username']) && !empty($data)) {
    $user = $_SESSION['username'];
    $title = $data['quiz_title'];
    $score = $data['score'];
    $total = $data['total_questions'];
    $percent = ($score / $total) * 100;

    $stmt = $conn->prepare("INSERT INTO quiz_results (username, quiz_title, score, total_questions, percentage) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiid", $user, $title, $score, $total, $percent);
    $stmt->execute();
    echo json_encode(["status" => "success"]);
}
?>