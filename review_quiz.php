<?php
session_start();
if (!isset($_SESSION['username']) || !isset($_GET['title'])) {
    header("Location: student_dashboard.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "youschool");
$quiz_title = $_GET['title'];

// Kunin lahat ng questions sa set na ito
$sql = "SELECT * FROM quizzes WHERE quiz_title = ? ORDER BY id ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $quiz_title);
$stmt->execute();
$questions = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Review: <?php echo htmlspecialchars($quiz_title); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f7f6; padding: 40px; }
        .review-container { max-width: 800px; margin: auto; }
        
        /* FIXED: Added height: auto and overflow handling */
        .q-card { 
            background: white; 
            padding: 25px; 
            border-radius: 15px; 
            margin-bottom: 20px; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.05); 
            height: auto; 
            word-wrap: break-word;
        }

        /* FIXED: Para mag-adjust ang box pababa at hindi lumampas ang text */
        .option { 
            padding: 12px 15px; 
            border-radius: 8px; 
            margin: 8px 0; 
            border: 1px solid #eee; 
            height: auto;               /* Pinapayagan ang box na kumapal */
            min-height: 45px; 
            display: block;             /* Siguradong block level */
            word-wrap: break-word;      /* Break long words */
            overflow-wrap: break-word; 
            word-break: break-all;      /* Eto ang papatay sa "dddddd..." */
            line-height: 1.5;           /* Mas magandang spacing ng lines */
        }

        .correct { background: #d4edda; border-color: #c3e6cb; color: #155724; font-weight: 600; }
        .correct::after { content: " ✔ (Correct Answer)"; font-size: 12px; display: inline-block; margin-left: 5px; }
        
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .btn-back { background: #2e3192; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px; }
        
        h3 { word-wrap: break-word; word-break: break-word; } /* Fix din para sa mahabang question */
    </style>
</head>
<body>

<div class="review-container">
    <div class="header">
        <h1>Review: <?php echo htmlspecialchars($quiz_title); ?></h1>
        <a href="dashboard.php" class="btn-back">Back to Dashboard</a>
    </div>

    <?php 
    $count = 1;
    while($q = $questions->fetch_assoc()): 
        $correctIndex = $q['correct_answer']; 
    ?>
        <div class="q-card">
            <h3><?php echo $count++ . ". " . htmlspecialchars($q['question']); ?></h3>
            <div class="option <?php echo ($correctIndex == 0) ? 'correct' : ''; ?>">A. <?php echo htmlspecialchars($q['option_a']); ?></div>
            <div class="option <?php echo ($correctIndex == 1) ? 'correct' : ''; ?>">B. <?php echo htmlspecialchars($q['option_b']); ?></div>
            <div class="option <?php echo ($correctIndex == 2) ? 'correct' : ''; ?>">C. <?php echo htmlspecialchars($q['option_c']); ?></div>
            <div class="option <?php echo ($correctIndex == 3) ? 'correct' : ''; ?>">D. <?php echo htmlspecialchars($q['option_d']); ?></div>
        </div>
    <?php endwhile; ?>
</div>

</body>
</html>