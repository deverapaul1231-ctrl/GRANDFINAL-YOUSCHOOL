<?php
session_start();
header('Content-Type: application/json'); // Ilagay sa taas para iwas error sa JSON

// 1. Connection check
$conn = new mysqli("localhost", "root", "", "youschool");
if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed"]));
}

// 2. Siguraduhing may session
if (!isset($_SESSION['username'])) {
    die(json_encode(["error" => "No session found"]));
}

$username = $_SESSION['username'];

// 3. Kunin ang listahan ng quizzes (Dapat ito yung table ng mga QUESTIONS/TITLES)
// Kung 'quizzes' ang tawag sa table kung nasaan ang mga tanong, tama ito.
$result = $conn->query("SELECT quiz_title, COUNT(*) as total_items FROM quizzes GROUP BY quiz_title");

$quizzes = [];
while ($row = $result->fetch_assoc()) {
    $current_quiz = $row['quiz_title'];

    // 4. Check kung ang CURRENT USER ay may record na sa quiz_results
    // PAALALA: Siguraduhin na 'username' ang column name sa quiz_results table mo!
    $stmt = $conn->prepare("SELECT id FROM quiz_results WHERE username = ? AND quiz_title = ?");
    $stmt->bind_param("ss", $username, $current_quiz);
    $stmt->execute();
    $taken_check = $stmt->get_result();
    
    // Magiging true lang kung ang student na ito ay may entry na para sa quiz na ito
    $row['is_taken'] = ($taken_check->num_rows > 0);
    
    $quizzes[] = $row;
}

echo json_encode($quizzes);
?>