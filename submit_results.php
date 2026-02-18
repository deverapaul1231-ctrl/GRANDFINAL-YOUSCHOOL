<?php
session_start();
if (!isset($_SESSION['username']) || !isset($_POST['quiz_title'])) {
    header("Location: dashboard.php");
    exit();
}

$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "youschool";
$conn = new mysqli($host, $db_user, $db_pass, $db_name);

$user = $_SESSION['username'];
$quiz_title = $_POST['quiz_title'];
$answers = $_POST['answer']; // Array ng IDs at piniling sagot ng student

$score = 0;
$total_questions = count($answers);

// 1. I-verify ang bawat sagot sa database
foreach ($answers as $question_id => $student_answer) {
    $sql = "SELECT correct_answer FROM quizzes WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $question_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    // I-compare ang sagot ng student sa correct_answer sa DB
    if ($row && $row['correct_answer'] == $student_answer) {
        $score++;
    }
}

// 2. Kalkulahin ang percentage
$percentage = ($score / $total_questions) * 100;

// 3. I-save sa 'grades' table
$insert_sql = "INSERT INTO grades (username, quiz_title, score, total_questions, percentage) VALUES (?, ?, ?, ?, ?)";
$stmt_insert = $conn->prepare($insert_sql);
$stmt_insert->bind_param("ssiid", $user, $quiz_title, $score, $total_questions, $percentage);
$stmt_insert->execute();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Results</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .result-card { background: white; padding: 50px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); text-align: center; max-width: 400px; width: 90%; }
        .score-circle { width: 120px; height: 120px; background: #f0f2ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 20px auto; border: 5px solid #2e3192; }
        .score-text { font-size: 32px; font-weight: 600; color: #2e3192; }
        h1 { color: #1b1464; margin-bottom: 10px; }
        p { color: #666; margin-bottom: 30px; }
        .btn-home { background: #2e3192; color: white; padding: 12px 30px; border-radius: 10px; text-decoration: none; font-weight: 600; display: inline-block; transition: 0.3s; }
        .btn-home:hover { background: #1b1464; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="result-card">
    <div style="font-size: 60px;">🎉</div>
    <h1>Quiz Completed!</h1>
    <p>You have successfully finished <b><?php echo htmlspecialchars($quiz_title); ?></b>.</p>
    
    <div class="score-circle">
        <div class="score-text"><?php echo $score; ?>/<?php echo $total_questions; ?></div>
    </div>
    
    <p>Percentage: <b><?php echo number_format($percentage, 1); ?>%</b></p>
    
    <a href="dashboard.php" class="btn-home">Back to Dashboard</a>
</div>

</body>
</html>