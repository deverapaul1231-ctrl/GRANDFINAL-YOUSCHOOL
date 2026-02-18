<?php
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "youschool");

$jsonData = file_get_contents('php://input');
$quizData = json_decode($jsonData, true);

if (!empty($quizData)) {
    $stmt = $conn->prepare("INSERT INTO quizzes (quiz_title, question, option_a, option_b, option_c, option_d, correct_answer) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    foreach ($quizData as $item) {
        $stmt->bind_param("sssssss", 
            $item['title'], 
            $item['question'], 
            $item['a'], 
            $item['b'], 
            $item['c'], 
            $item['d'], 
            $item['correct']
        );
        $stmt->execute();
    }
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => "No data received"]);
}
?>