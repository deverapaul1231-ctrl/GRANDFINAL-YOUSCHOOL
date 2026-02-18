<?php
session_start();
$conn = new mysqli("localhost", "root", "", "youschool");
?>
<!DOCTYPE html>
<html>
<head>
    <title>YouSchool - My Quizzes</title>
    <style>
        .quiz-item { background: white; padding: 20px; border-radius: 10px; margin: 10px 0; box-shadow: 0 4px 6px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
        .take-btn { background: #4a90e2; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body style="font-family: Arial; background: #f0f2f5; padding: 40px;">
    <h1>Available Quizzes</h1>
    <?php
    $res = $conn->query("SELECT quiz_title, COUNT(*) as items FROM quiz_questions GROUP BY quiz_title");
    while($row = $res->fetch_assoc()):
    ?>
    <div class="quiz-item">
        <div>
            <h3 style="margin:0;"><?php echo htmlspecialchars($row['quiz_title']); ?></h3>
            <small><?php echo $row['items']; ?> Questions</small>
        </div>
        <a href="take_quiz.php?title=<?php echo urlencode($row['quiz_title']); ?>" class="take-btn">Start Quiz</a>
    </div>
    <?php endwhile; ?>
</body>
</html>