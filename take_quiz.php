<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: index.php"); exit(); }

$conn = new mysqli("localhost", "root", "", "youschool");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_GET['title'])) {
    die("Error: Quiz title is missing.");
}

$quiz_title = $_GET['title'];

$sql = "SELECT * FROM quizzes WHERE quiz_title = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database Error: " . $conn->error); 
}

$stmt->bind_param("s", $quiz_title);
$stmt->execute();
$questions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

if (empty($questions)) {
    echo "No questions found for this quiz: " . htmlspecialchars($quiz_title);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taking Quiz: <?php echo htmlspecialchars($quiz_title); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #f8fafc; 
            padding: 20px; 
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .quiz-container { 
            max-width: 650px; 
            width: 100%;
            margin: auto; 
            background: white; 
            padding: 35px; 
            border-radius: 24px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
            height: auto; 
        }

        .question { display: none; }
        .question.active { display: block; }

        /* FIXED: Text Wrap and Box Thickness */
        .option { 
            display: flex; 
            align-items: flex-start;
            background: #f1f5f9; 
            padding: 18px; 
            margin: 12px 0; 
            border-radius: 12px; 
            cursor: pointer; 
            transition: 0.2s; 
            border: 2px solid transparent; 
            height: auto; 
            word-break: break-all; /* Eto ang fix sa ddddd... */
            white-space: normal;
        }

        .option:hover { background: #e2e8f0; border-color: #6366f1; }
        .option input { margin-right: 12px; margin-top: 5px; flex-shrink: 0; }

        .question p {
            font-size: 19px; 
            font-weight: 700; 
            margin-bottom: 25px;
            color: #0f172a;
            line-height: 1.5;
            word-break: break-word;
        }

        /* BUTTONS */
        .controls {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
            gap: 15px;
        }

        .btn {
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            border: none;
        }

        .btn-next { background: #6366f1; color: white; }
        .btn-next:hover { background: #4f46e5; transform: translateY(-2px); }

        .btn-prev { background: #e2e8f0; color: #475569; }
        .btn-prev:hover { background: #cbd5e1; }

        .progress-text { font-size: 14px; color: #64748b; margin-bottom: 10px; display: block; font-weight: 600; }
    </style>
</head>
<body>
    <div class="quiz-container">
        <span class="progress-text" id="progress">Question 1 of <?php echo count($questions); ?></span>
        <h2 style="color: #6366f1; margin-bottom: 15px;"><?php echo htmlspecialchars($quiz_title); ?></h2>
        
        <form id="quizForm">
            <?php foreach($questions as $index => $q): ?>
                <div class="question <?php echo $index === 0 ? 'active' : ''; ?>" id="q-<?php echo $index; ?>">
                    <p><?php echo htmlspecialchars($q['question']); ?></p>
                    
                    <label class="option"><input type="radio" name="ans-<?php echo $index; ?>" value="1" <?php echo isset($_SESSION['ans-'.$index]) && $_SESSION['ans-'.$index] == '1' ? 'checked' : ''; ?>> <span><?php echo htmlspecialchars($q['option_a']); ?></span></label>
                    <label class="option"><input type="radio" name="ans-<?php echo $index; ?>" value="2"> <span><?php echo htmlspecialchars($q['option_b']); ?></span></label>
                    <label class="option"><input type="radio" name="ans-<?php echo $index; ?>" value="3"> <span><?php echo htmlspecialchars($q['option_c']); ?></span></label>
                    <label class="option"><input type="radio" name="ans-<?php echo $index; ?>" value="4"> <span><?php echo htmlspecialchars($q['option_d']); ?></span></label>
                    
                    <input type="hidden" id="correct-<?php echo $index; ?>" value="<?php echo htmlspecialchars($q['correct_answer']); ?>">
                </div>
            <?php endforeach; ?>

            <div class="controls">
                <button type="button" class="btn btn-prev" id="prevBtn" onclick="prevQuestion()" style="visibility: hidden;">Previous</button>
                <button type="button" class="btn btn-next" id="nextBtn" onclick="nextQuestion()">Next Question</button>
            </div>
        </form>
    </div>

    <script>
        let currentQ = 0;
        const totalQ = <?php echo count($questions); ?>;

        function updateUI() {
            // Update Progress Text
            document.getElementById('progress').innerText = `Question ${currentQ + 1} of ${totalQ}`;

            // Show/Hide Previous Button
            document.getElementById('prevBtn').style.visibility = (currentQ === 0) ? 'hidden' : 'visible';

            // Change Next Button Text
            if (currentQ === totalQ - 1) {
                document.getElementById('nextBtn').innerText = "Finish Quiz";
                document.getElementById('nextBtn').style.background = "#10b981"; // Green for finish
            } else {
                document.getElementById('nextBtn').innerText = "Next Question";
                document.getElementById('nextBtn').style.background = "#6366f1";
            }
        }

        function nextQuestion() {
            const selected = document.querySelector(`input[name="ans-${currentQ}"]:checked`);
            
            if(!selected) {
                alert("Pumili ka muna ng sagot!");
                return;
            }

            if (currentQ === totalQ - 1) {
                // FINISH LOGIC
                if(confirm("Tapos mo na ang lahat. I-submit na ba ang iyong mga sagot?")) {
                    calculateAndSave();
                }
            } else {
                // NEXT LOGIC
                document.getElementById(`q-${currentQ}`).classList.remove('active');
                currentQ++;
                document.getElementById(`q-${currentQ}`).classList.add('active');
                updateUI();
            }
        }

        function prevQuestion() {
            if (currentQ > 0) {
                document.getElementById(`q-${currentQ}`).classList.remove('active');
                currentQ--;
                document.getElementById(`q-${currentQ}`).classList.add('active');
                updateUI();
            }
        }

        function calculateAndSave() {
            let finalScore = 0;
            
            // Loop sa lahat ng questions para makuha ang score
            for(let i = 0; i < totalQ; i++) {
                const ans = document.querySelector(`input[name="ans-${i}"]:checked`);
                const correct = document.getElementById(`correct-${i}`).value;
                if(ans && ans.value == correct) {
                    finalScore++;
                }
            }

            const data = {
                quiz_title: <?php echo json_encode($quiz_title); ?>,
                score: finalScore,
                total_questions: totalQ
            };

            fetch('submit_quiz.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
            .then(res => res.json())
            .then(res => {
                if(res.status === "success") {
                    alert(`Quiz Finished! Your Score: ${finalScore}/${totalQ}`);
                    window.location.href = 'dashboard.php'; 
                } else {
                    alert("Error saving score: " + (res.message || "Unknown error"));
                }
            })
            .catch(err => {
                console.error("Error:", err);
                alert("Critical error connecting to the server.");
            });
        }
    </script>
</body>
</html>