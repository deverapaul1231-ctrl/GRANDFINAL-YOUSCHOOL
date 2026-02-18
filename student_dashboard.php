<?php
session_start();
// Security Check: Siguraduhin na student ang nakapasok
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: index.php");
    exit();
}

// Database Connection
$conn = new mysqli("localhost", "root", "", "youschool");
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>YouSchool - Student Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f0f2f5; display: flex; flex-direction: column; min-height: 100vh; }
        
        /* Navigation Bar */
        .navbar { background: #1b1464; color: white; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; }
        .navbar h2 { font-size: 20px; }
        .logout-btn { color: #ff4757; text-decoration: none; font-weight: 600; }

        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; width: 100%; }
        
        .welcome-msg { margin-bottom: 30px; }
        .welcome-msg h1 { color: #1b1464; }

        /* Quiz Banner */
        .quiz-banner {
            background: linear-gradient(135deg, #1b1464, #3498db);
            color: white;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(27, 20, 100, 0.2);
        }
        .quiz-banner h2 { font-size: 28px; margin-bottom: 10px; }
        .quiz-banner p { font-size: 16px; opacity: 0.9; margin-bottom: 20px; }

        .btn-start {
            background: #27ae60;
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 30px;
            font-weight: 600;
            font-size: 18px;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
            cursor: pointer;
        }
        .btn-start:hover { background: #219150; transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }

        /* Stats/Info Section */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center; }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>YouSchool Student</h2>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="container">
        <div class="welcome-msg">
            <h1>Hello, <?php echo htmlspecialchars($username); ?>! 👋</h1>
            <p>Welcome to your learning dashboard.</p>
        </div>

        <div class="quiz-banner">
            <h2>📝 Ready for a Quiz?</h2>
            <p>Check if your teacher has posted a new challenge for you today.</p>
            
            <?php
            // I-check kung may laman ang quizzes table
            $check_quiz = $conn->query("SELECT id FROM quizzes LIMIT 1");
            if ($check_quiz->num_rows > 0) {
                echo '<a href="take_quiz.php" class="btn-start">Start Taking Quiz Now</a>';
            } else {
                echo '<div style="background: rgba(255,255,255,0.1); padding: 10px; border-radius: 10px;">
                        <em>No quiz available at the moment. Please wait for your teacher.</em>
                      </div>';
            }
            ?>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>My Profile</h3>
                <p>Status: <span style="color: green;">Active Student</span></p>
            </div>
            <div class="stat-card">
                <h3>Lessons</h3>
                <p>Check your modules here.</p>
            </div>
        </div>
    </div>

</body>
</html>