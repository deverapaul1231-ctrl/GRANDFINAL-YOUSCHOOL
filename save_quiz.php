<?php
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "youschool");

$data = json_decode(file_get_contents('php://input'), true);

if ($data) {
    foreach ($data as $item) {
        $stmt = $conn->prepare("INSERT INTO quiz_questions (quiz_title, question, choice_a, choice_b, choice_c, choice_d, correct_answer) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", 
            $item['title'], 
            $item['question'], 
            $item['choice_a'], 
            $item['choice_b'], 
            $item['choice_c'], 
            $item['choice_d'], 
            $item['correct_answer']
        );
        $stmt->execute();
    }
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error']);
}
?>