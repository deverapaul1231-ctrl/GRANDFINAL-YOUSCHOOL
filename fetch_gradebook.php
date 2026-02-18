<?php
session_start();
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "youschool");

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed"]));
}

// 1. Kunin lahat ng unique na Quiz Titles para sa columns
$quiz_query = $conn->query("SELECT DISTINCT quiz_title FROM quizzes");
$all_quizzes = [];
while($q = $quiz_query->fetch_assoc()) {
    $all_quizzes[] = $q['quiz_title'];
}

// 2. Kunin lahat ng STUDENTS mula sa accounts table (liban sa admin)
$students_query = $conn->query("SELECT USERNAME FROM accounts WHERE LOWER(USERNAME) != 'admin'");

$students_data = [];
while($student = $students_query->fetch_assoc()) {
    $username = $student['USERNAME'];
    $student_record = [
        'username' => $username,
        'grades' => []
    ];

    // 3. Hanapin ang score sa 'quiz_results' table
    foreach($all_quizzes as $title) {
        $score_stmt = $conn->prepare("SELECT score, total_questions FROM quiz_results WHERE username = ? AND quiz_title = ? ORDER BY id DESC LIMIT 1");
        $score_stmt->bind_param("ss", $username, $title);
        $score_stmt->execute();
        $res = $score_stmt->get_result()->fetch_assoc();

        if($res) {
            $raw_score = $res['score'];
            $total = $res['total_questions'];
            
            // Philippine Base-60 Computation: (Raw / Total * 40) + 60
            $transmuted = ($total > 0) ? (($raw_score / $total) * 40) + 60 : 60;

            $student_record['grades'][] = [
                'quiz_title' => $title,
                'score' => $raw_score,
                'total_items' => $total,
                'transmuted_grade' => round($transmuted, 2)
            ];
        }
    }
    $students_data[] = $student_record;
}

echo json_encode([
    'quizzes' => $all_quizzes,
    'students' => $students_data
]);
?>