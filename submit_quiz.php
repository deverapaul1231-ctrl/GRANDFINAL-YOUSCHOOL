<?php
session_start();
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "youschool");

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!empty($data) && isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    $title = $data['quiz_title'];
    $score = $data['score'];
    $total = $data['total_questions'];
    $percent = ($score / $total) * 100;

    // Check muna kung may existing result na para sa quiz na ito
    $check = $conn->prepare("SELECT id FROM quiz_results WHERE username = ? AND quiz_title = ?");
    $check->bind_param("ss", $username, $title);
    $check->execute();
    $existing = $check->get_result();

    if ($existing->num_rows > 0) {
        // Update kung gusto mong palitan ang lumang score
        $stmt = $conn->prepare("UPDATE quiz_results SET score = ?, total_questions = ?, percentage = ? WHERE username = ? AND quiz_title = ?");
        $stmt->bind_param("iidss", $score, $total, $percent, $username, $title);
    } else {
        // Insert kung bago
        $stmt = $conn->prepare("INSERT INTO quiz_results (username, quiz_title, score, total_questions, percentage) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiid", $username, $title, $score, $total, $percent);
    }

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "score" => $score, "percent" => $percent]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid data"]);
}
?>