<?php
// Logic remains untouched as per your request
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "youschool";
$conn = new mysqli($host, $db_user, $db_pass, $db_name);

// Logic Handlers (Unchanged)
if (isset($_GET['delete'])) {
    $userToDelete = $_GET['delete'];
    if ($userToDelete !== 'admin') {
        $stmt = $conn->prepare("DELETE FROM accounts WHERE USERNAME = ?");
        $stmt->bind_param("s", $userToDelete);
        $stmt->execute();
        echo "<script>alert('User Deleted!'); window.location.href='admin_panel.php';</script>";
    }
}

if (isset($_POST['add_schedule'])) {
    $day = $_POST['day']; $subject = $_POST['subject']; $time = $_POST['time_slot']; $room = $_POST['room'];
    $stmt = $conn->prepare("INSERT INTO schedules (day, subject, time_slot, room) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $day, $subject, $time, $room);
    $stmt->execute();
    header("Location: admin_panel.php?sched_success=1");
    exit();
}

if (isset($_GET['delete_sched'])) {
    $id = $_GET['delete_sched'];
    $conn->query("DELETE FROM schedules WHERE id = $id");
    header("Location: admin_panel.php?sched_deleted=1");
    exit();
}

if (isset($_POST['upload_lesson'])) {
    $title = $_POST['lesson_title']; $category = $_POST['category']; $type = $_POST['lesson_type'];
    if ($type === 'link') {
        $content = $_POST['canva_link'];
        $stmt = $conn->prepare("INSERT INTO lessons (title, type, content, category) VALUES (?, 'link', ?, ?)");
        $stmt->bind_param("sss", $title, $content, $category);
        $stmt->execute();
    } else {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $file_name = time() . "_" . basename($_FILES["lesson_file"]["name"]);
        $target_file = $target_dir . $file_name;
        if (move_uploaded_file($_FILES["lesson_file"]["tmp_name"], $target_file)) {
            $db_content = "uploads/" . $file_name;
            $stmt = $conn->prepare("INSERT INTO lessons (title, type, content, category) VALUES (?, 'file', ?, ?)");
            $stmt->bind_param("sss", $title, $db_content, $category);
            $stmt->execute();
        }
    }
    header("Location: admin_panel.php?lesson_success=1");
    exit();
}

if (isset($_GET['delete_lesson'])) {
    $id = $_GET['delete_lesson'];
    $res = $conn->query("SELECT content, type FROM lessons WHERE id = $id");
    if($row = $res->fetch_assoc()) {
        if($row['type'] == 'file' && file_exists($row['content'])) { @unlink($row['content']); }
        $conn->query("DELETE FROM lessons WHERE id = $id");
    }
    header("Location: admin_panel.php?lesson_deleted=1");
    exit();
}

$search_query = isset($_GET['search']) ? $_GET['search'] : "";
if ($search_query != "") {
    $search_term = "%$search_query%";
    $stmt = $conn->prepare("SELECT * FROM accounts WHERE USERNAME LIKE ? AND LOWER(USERNAME) != 'admin'");
    $stmt->bind_param("s", $search_term);
    $stmt->execute(); 
    $user_result = $stmt->get_result();
} else {
    $user_result = $conn->query("SELECT * FROM accounts WHERE LOWER(USERNAME) != 'admin'");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YouSchool - Premium Admin Terminal</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --admin-bg: #0f172a;
            --sidebar-bg: #1e293b;
            --accent-blue: #6366f1;
            --accent-green: #10b981;
            --accent-red: #ef4444;
            --glass-card: rgba(30, 41, 59, 0.7);
            --text-main: #f8fafc;
            --text-dim: #94a3b8;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        body { 
            display: flex; 
            height: 100vh; 
            background: radial-gradient(circle at top right, #1e1b4b, #0f172a);
            color: var(--text-main);
            overflow: hidden; 
        }

        /* Sidebar - Darker & Aesthetic */
        .sidebar { 
            width: 280px; 
            background: var(--sidebar-bg); 
            border-right: 1px solid rgba(255,255,255,0.05);
            display: flex; 
            flex-direction: column; 
            padding: 30px 20px; 
            flex-shrink: 0;
            box-shadow: 10px 0 30px rgba(0,0,0,0.2);
        }

        .sidebar h1 { 
            font-size: 24px; 
            font-weight: 800;
            margin-bottom: 40px; 
            text-align: center; 
            color: var(--accent-blue);
            letter-spacing: -1px;
        }

        .sidebar button, .sidebar a { 
            background: transparent; 
            color: var(--text-dim); 
            border: none; 
            text-align: left; 
            text-decoration: none; 
            padding: 14px 18px; 
            border-radius: 12px; 
            margin-bottom: 8px; 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
            cursor: pointer; 
            font-size: 14px; 
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar button:hover, .sidebar a:hover { 
            background: rgba(255,255,255,0.03); 
            color: white; 
            transform: translateX(5px);
        }

        .sidebar button.active { 
            background: var(--accent-blue); 
            color: white; 
            box-shadow: 0 10px 20px -5px rgba(99, 102, 241, 0.4);
        }

        /* Main Content */
        .main-content { 
            flex: 1; 
            padding: 40px; 
            overflow-y: auto; 
            background: transparent;
        }

        .header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .admin-card { 
            background: var(--glass-card); 
            backdrop-filter: blur(10px);
            padding: 30px; 
            border-radius: 20px; 
            border: 1px solid rgba(255,255,255,0.05);
            margin-bottom: 25px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        /* Professional Tables */
        table { width: 100%; border-collapse: collapse; }
        th { 
            background: rgba(0,0,0,0.2); 
            color: var(--text-dim); 
            text-align: left; 
            padding: 16px; 
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 1px;
            font-weight: 700;
        }
        td { padding: 16px; border-bottom: 1px solid rgba(255,255,255,0.03); font-size: 14px; color: var(--text-main); }
        tr:hover td { background: rgba(255,255,255,0.02); }

        /* Excel Gradebook Dark Mode */
        .excel-table { border: 1px solid rgba(255,255,255,0.1); }
        .excel-table th, .excel-table td { border: 1px solid rgba(255,255,255,0.1); }
        .excel-table th { background: #1e293b; }

        /* Forms & Inputs */
        .form-control { 
            width: 100%; 
            padding: 12px 16px; 
            border-radius: 10px; 
            border: 1px solid rgba(255,255,255,0.1); 
            background: rgba(0,0,0,0.2);
            color: white;
            margin-top: 8px; 
            outline: none; 
            transition: 0.3s;
        }
        .form-control:focus { border-color: var(--accent-blue); background: rgba(0,0,0,0.3); }
        label { font-size: 12px; color: var(--text-dim); font-weight: 600; }

        /* Custom Buttons */
        .btn-search { 
            padding: 12px 24px; 
            background: var(--accent-blue); 
            color: white; 
            border: none; 
            border-radius: 10px; 
            cursor: pointer; 
            font-weight: 700; 
            transition: 0.3s;
        }
        .btn-search:hover { transform: translateY(-2px); box-shadow: 0 8px 15px rgba(99, 102, 241, 0.3); }

        .btn-view { background: var(--accent-green); color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-size: 12px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        .btn-delete { background: var(--accent-red); padding: 8px 16px; border-radius: 8px; color: white; text-decoration: none; font-size: 12px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        
        /* Quiz Option Pill UI */
        .quiz-option-row { display: flex; align-items: center; gap: 15px; margin-bottom: 12px; }
        .opt-label { background: var(--sidebar-bg); border: 1px solid var(--accent-blue); color: var(--accent-blue); width: 35px; height: 35px; border-radius: 10px; display: flex; justify-content: center; align-items: center; font-weight: 800; }

        /* Modal Overlay */
        #overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); backdrop-filter: blur(5px); display: none; z-index: 999; }
        #details-panel { 
            position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); 
            width: 700px; max-height: 85vh; 
            background: var(--sidebar-bg); border: 1px solid rgba(255,255,255,0.1);
            color: white; z-index: 1000; display: none; border-radius: 24px; padding: 35px; 
            overflow-y: auto; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); 
        }

        code { background: rgba(255,255,255,0.1); padding: 4px 8px; border-radius: 5px; color: var(--accent-green); font-family: monospace; }
        
        /* Scrollbar Fix */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
    </style>
</head>
<body>

    <div id="overlay" onclick="closeModal()"></div>

    <div class="sidebar">
        <h1>YouSchool <span style="color:white">Admin</span></h1>
        <button id="nav-users" onclick="showSection('users')" class="active">🛡️ Account Registry</button>
        <button id="nav-lessons" onclick="showSection('lessons')">📚 Curriculum Content</button>
        <button id="nav-schedule" onclick="showSection('schedule')">🕒 Class Scheduling</button>
        <button id="nav-quiz-making" onclick="showSection('quiz-making')">✍️ Quiz Designer</button>
        <button id="nav-view-quizzes" onclick="showSection('view-quizzes')">📂 Quiz Archive</button>
        <button id="nav-gradebook" onclick="showSection('gradebook')">📊 Academic Ledger</button>
        <div style="height:1px; background:rgba(255,255,255,0.05); margin: 20px 0;"></div>
        <a href="admin_signup.php">➕ New Administrator</a>
        <a href="logout.php" style="margin-top: auto; color: var(--accent-red); background: rgba(239, 68, 68, 0.05);">🚪 Terminate Session</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h2 id="section-title" style="font-weight: 700; letter-spacing: -0.5px;">Account Management</h2>
            <div style="text-align: right; background: rgba(255,255,255,0.03); padding: 10px 20px; border-radius: 15px; border: 1px solid rgba(255,255,255,0.05);">
                <span style="font-weight: 600; color: white;">Master: <?php echo $_SESSION['username']; ?></span><br>
                <small style="color: var(--accent-green); font-weight: 700;">● SYSTEM ONLINE</small>
            </div>
        </div>

        <div id="dynamic-area">
            <form method="GET" action="admin_panel.php" style="display: flex; gap: 15px; margin-bottom: 30px;">
                <input type="text" name="search" class="form-control" style="width: 350px; margin-top:0;" placeholder="Search registry..." value="<?php echo htmlspecialchars($search_query); ?>">
                <button type="submit" class="btn-search">Query Database</button>
            </form>
            <div class="admin-card">
                <table>
                    <thead><tr><th>Identified Student</th><th>Access PIN</th><th>Operations</th></tr></thead>
                    <tbody>
                        <?php while($row = $user_result->fetch_assoc()): ?>
                        <tr>
                            <td><strong style="color:white;"><?php echo $row['USERNAME']; ?></strong></td>
                            <td><code><?php echo $row['PIN']; ?></code></td>
                            <td>
                                <a href="edit_user.php?user=<?php echo urlencode($row['USERNAME']); ?>" class="btn-view" style="background:#f59e0b; color:white;">Configure</a>
                                <a href="admin_panel.php?delete=<?php echo urlencode($row['USERNAME']); ?>" class="btn-delete" onclick="return confirm('Destroy record?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="details-panel">
            <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid rgba(255,255,255,0.1); padding-bottom:15px; margin-bottom:20px;">
                <h3 id="details-title" style="color:var(--accent-blue);"></h3>
                <button onclick="closeModal()" style="color:var(--text-dim); border:none; background:none; cursor:pointer; font-size:24px;">&times;</button>
            </div>
            <div id="details-content"></div>
        </div>
    </div>

<script>
    // JS LOGIC (Completely preserved as per your request)
    let quizLimit = 0, currentQuestionNum = 1, quizTitle = "", temporaryQuizData = [];

    function closeModal() {
        document.getElementById('details-panel').style.display = 'none';
        document.getElementById('overlay').style.display = 'none';
    }

    function showSection(section) {
        const area = document.getElementById('dynamic-area');
        const title = document.getElementById('section-title');
        closeModal();

        document.querySelectorAll('.sidebar button').forEach(btn => btn.classList.remove('active'));
        if(document.getElementById('nav-'+section)) document.getElementById('nav-'+section).classList.add('active');

        if (section === 'users') {
            window.location.href = 'admin_panel.php';
        }
        else if (section === 'lessons') {
            title.innerText = "Curriculum Manager";
            area.innerHTML = `
                <div class="admin-card">
                    <h3 style="margin-bottom:20px">Deploy New Lesson</h3>
                    <form method="POST" enctype="multipart/form-data" style="margin-top:15px; display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                        <div><label>Title</label><input type="text" name="lesson_title" class="form-control" required></div>
                        <div><label>Category</label><input type="text" name="category" class="form-control" required></div>
                        <div><label>Type</label><select name="lesson_type" id="l_type" class="form-control" onchange="toggleLInput()"><option value="file">Local File</option><option value="link">Cloud Link (Canva)</option></select></div>
                        <div id="f-area"><label>Attachment</label><input type="file" name="lesson_file" class="form-control"></div>
                        <div id="l-area" style="display:none;"><label>Link URL</label><input type="url" name="canva_link" class="form-control"></div>
                        <div style="grid-column: span 2;"><button type="submit" name="upload_lesson" class="btn-search" style="width:100%; background:var(--accent-green);">Initiate Upload</button></div>
                    </form>
                </div>
                <div class="admin-card">
                    <table>
                        <thead><tr><th>Title</th><th>Format</th><th>Action</th></tr></thead>
                        <tbody><?php 
                            $l_res = $conn->query("SELECT * FROM lessons ORDER BY id DESC");
                            while($l = $l_res->fetch_assoc()){
                                echo "<tr><td>{$l['title']}</td><td><span class='key-badge' style='background:rgba(99,102,241,0.1); color:#818cf8; padding:2px 8px; border-radius:5px;'>{$l['type']}</span></td><td><a href='admin_panel.php?delete_lesson={$l['id']}' class='btn-delete'>Purge</a></td></tr>";
                            }
                        ?></tbody>
                    </table>
                </div>`;
        }
        else if (section === 'schedule') {
            title.innerText = "Institutional Schedule";
            area.innerHTML = `
                <div class="admin-card">
                    <form method="POST" style="display:grid; grid-template-columns: repeat(4, 1fr) auto; gap:15px; align-items:end;">
                        <div><label>Day</label><select name="day" class="form-control"><option>Monday</option><option>Tuesday</option><option>Wednesday</option><option>Thursday</option><option>Friday</option></select></div>
                        <div><label>Subject</label><input type="text" name="subject" class="form-control" required></div>
                        <div><label>Time Slot</label><input type="text" name="time_slot" class="form-control" required></div>
                        <div><label>Room</label><input type="text" name="room" class="form-control" required></div>
                        <button type="submit" name="add_schedule" class="btn-search" style="background:var(--accent-green);">Assign</button>
                    </form>
                    <table style="margin-top:30px;">
                        <thead><tr><th>Day</th><th>Subject</th><th>Timeline</th><th>Room</th><th>Action</th></tr></thead>
                        <tbody><?php 
                            $s_res = $conn->query("SELECT * FROM schedules ORDER BY FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday')");
                            while($s = $s_res->fetch_assoc()){
                                echo "<tr><td><strong>{$s['day']}</strong></td><td>{$s['subject']}</td><td>{$s['time_slot']}</td><td>{$s['room']}</td><td><a href='admin_panel.php?delete_sched={$s['id']}' class='btn-delete'>Revoke</a></td></tr>";
                            }
                        ?></tbody>
                    </table>
                </div>`;
        }
        else if (section === 'quiz-making') {
            title.innerText = "Advanced Quiz Designer";
            area.innerHTML = `
                <div class="admin-card" style="text-align:center; padding: 50px; max-width: 600px; margin: auto; border-top: 5px solid var(--accent-blue);">
                    <div id="quiz-flow">
                        <h2 style="margin-bottom:30px; font-weight:800;">Initiate Assessment</h2>
                        <div style="text-align:left; margin-bottom:20px;">
                            <label>Quiz Nomenclature</label>
                            <input type="text" id="quiz-title-input" class="form-control" placeholder="e.g. Midterm Physics Evaluation">
                        </div>
                        <div style="text-align:left; margin-bottom:30px;">
                            <label>Item Quantity</label>
                            <input type="number" id="limit-input" class="form-control" value="5">
                        </div>
                        <button class="btn-search" style="width:100%; padding:16px;" onclick="proceedToQuestions()">Start Designer</button>
                    </div>
                </div>`;
        }
        else if (section === 'view-quizzes') {
            title.innerText = "Secure Quiz Archive";
            area.innerHTML = `<div class="admin-card"><table><thead><tr><th>Evaluation Title</th><th>Items</th><th>Action</th></tr></thead><tbody id="quiz-sets-body"></tbody></table></div>`;
            refreshQuizList();
        }
        else if (section === 'gradebook') {
            title.innerText = "Master Academic Ledger";
            area.innerHTML = `
                <div class="admin-card" style="overflow-x: auto;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:20px;">
                        <p style="font-size:13px; color:var(--text-dim);">Standards: <span style="color:var(--accent-green);">PASS (≥75%)</span> | <span style="color:var(--accent-red);">DEFICIENT (<75%)</span></p>
                        <button class="btn-view" onclick="window.print()" style="background:var(--sidebar-bg); border: 1px solid rgba(255,255,255,0.1)">🖨️ Generate PDF Report</button>
                    </div>
                    <table class="excel-table">
                        <thead><tr id="gb-header"><th>Accessing Data...</th></tr></thead>
                        <tbody id="gb-body"></tbody>
                    </table>
                </div>`;
            fetchGradebookData();
        }
    }

    // Logic Functions (Unchanged)
    function toggleLInput() {
        const type = document.getElementById('l_type').value;
        document.getElementById('f-area').style.display = type === 'file' ? 'block' : 'none';
        document.getElementById('l-area').style.display = type === 'link' ? 'block' : 'none';
    }

    function proceedToQuestions() {
        quizTitle = document.getElementById('quiz-title-input').value;
        quizLimit = parseInt(document.getElementById('limit-input').value);
        if(!quizTitle || quizLimit < 1) return alert("Validation Failed: All fields required.");
        currentQuestionNum = 1; temporaryQuizData = [];
        renderQuestionForm();
    }

    function renderQuestionForm() {
    document.getElementById('quiz-flow').innerHTML = `
        <div style="text-align:left;">
            <h4 style="color:var(--accent-blue); margin-bottom:20px; font-weight:800;">Designing Item ${currentQuestionNum} / ${quizLimit}</h4>
            <textarea id="q-text" class="form-control" style="height:100px; margin-bottom:20px;" placeholder="Input question prompt..."></textarea>
            
            <div class="quiz-option-row"><div class="opt-label">A</div><input type="text" id="optA" class="form-control" placeholder="Option A"></div>
            <div class="quiz-option-row"><div class="opt-label">B</div><input type="text" id="optB" class="form-control" placeholder="Option B"></div>
            <div class="quiz-option-row"><div class="opt-label">C</div><input type="text" id="optC" class="form-control" placeholder="Option C"></div>
            <div class="quiz-option-row"><div class="opt-label">D</div><input type="text" id="optD" class="form-control" placeholder="Option D"></div>
            
            <div style="margin-top:20px; background:rgba(16, 185, 129, 0.05); padding:15px; border-radius:12px; border:1px solid rgba(16, 185, 129, 0.2);">
                <label style="color:var(--accent-green)">Designated Correct Key:</label>
                <select id="correct-ans" class="form-control" style="border-color: var(--accent-green);">
                    <option value="" disabled selected>-- Select Correct Answer --</option>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                </select>
            </div>
            <br>
            <button class="btn-search" style="width:100%; background:var(--accent-blue); padding:18px" onclick="saveItem()">${currentQuestionNum < quizLimit ? 'Commit & Next' : 'Finalize Selection'}</button>
        </div>`;
}

   function saveItem() {
    const qText = document.getElementById('q-text').value;
    const a = document.getElementById('optA').value;
    const b = document.getElementById('optB').value;
    const c = document.getElementById('optC').value;
    const d = document.getElementById('optD').value;
    const correct = document.getElementById('correct-ans').value;

    // Validation: Check kung may kulang
    if (!qText || !a || !b || !c || !d || !correct) {
        alert("Wait! Please fill in all options and select the correct answer.");
        return;
    }

    temporaryQuizData.push({ 
        title: quizTitle, 
        question: qText, 
        a: a, 
        b: b, 
        c: c, 
        d: d, 
        correct: correct 
    });

    if(currentQuestionNum < quizLimit) { 
        currentQuestionNum++; 
        renderQuestionForm(); 
    } else {
        // Final save to database
        fetch('save_quiz_set.php', { 
            method: 'POST', 
            headers: {'Content-Type': 'application/json'}, 
            body: JSON.stringify(temporaryQuizData) 
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === "success") {
                alert("System: Quiz set integrated into archive."); 
                showSection('view-quizzes');
            } else {
                alert("Error saving: " + data.message);
            }
        });
    }
}

    function refreshQuizList() {
        fetch('fetch_quiz_sets.php').then(res => res.json()).then(data => {
            document.getElementById('quiz-sets-body').innerHTML = data.map(set => `
                <tr>
                    <td><strong style="color:white">${set.quiz_title}</strong></td>
                    <td><span style="color:var(--text-dim)">${set.total_items} Items</span></td>
                    <td>
                        <button class="btn-view" onclick="viewQuiz('${set.quiz_title}')">Review Schema</button> 
                        <button class="btn-delete" onclick="deleteSet('${set.quiz_title}')">Expunge</button>
                    </td>
                </tr>`).join('');
        });
    }

    function viewQuiz(title) {
        const content = document.getElementById('details-content');
        const panel = document.getElementById('details-panel');
        const overlay = document.getElementById('overlay');

        document.getElementById('details-title').innerText = "Schema Review: " + title;
        panel.style.display = "block";
        overlay.style.display = "block";
        content.innerHTML = "<p style='text-align:center;'>Accessing archive...</p>";

        fetch('get_set_items.php?title=' + encodeURIComponent(title))
        .then(res => res.json())
        .then(data => {
            if (data.length === 0) { content.innerHTML = "Void set."; return; }
            let html = '<div style="display:flex; flex-direction:column; gap:15px;">';
            data.forEach((item, i) => {
                let ans = item.correct_answer;
                const correctStyle = "background:rgba(16, 185, 129, 0.1); border:1px solid var(--accent-green); color:var(--accent-green); font-weight:700;";
                html += `
                    <div style="border:1px solid rgba(255,255,255,0.05); padding:20px; border-radius:15px; background:rgba(0,0,0,0.2);">
                        <p style="margin-bottom:15px"><strong style="color:var(--accent-blue)">#${i + 1}</strong> ${item.question}</p>
                        <div style="display:grid; gap:8px;">
                            <div style="padding:10px; border-radius:8px; ${(ans=='A'||ans=='1')?correctStyle:'border:1px solid rgba(255,255,255,0.05);'}">A. ${item.option_a}</div>
                            <div style="padding:10px; border-radius:8px; ${(ans=='B'||ans=='2')?correctStyle:'border:1px solid rgba(255,255,255,0.05);'}">B. ${item.option_b}</div>
                            <div style="padding:10px; border-radius:8px; ${(ans=='C'||ans=='3')?correctStyle:'border:1px solid rgba(255,255,255,0.05);'}">C. ${item.option_c}</div>
                            <div style="padding:10px; border-radius:8px; ${(ans=='D'||ans=='4')?correctStyle:'border:1px solid rgba(255,255,255,0.05);'}">D. ${item.option_d}</div>
                        </div>
                    </div>`;
            });
            content.innerHTML = html + "</div>";
        });
    }

    function deleteSet(title) {
        if (confirm("DANGER: This will permanently expunge '" + title + "'. Continue?")) {
            fetch('delete_quiz_set.php?title=' + encodeURIComponent(title))
            .then(() => { alert("Archive updated: Set removed."); refreshQuizList(); });
        }
    }

    function fetchGradebookData() {
        fetch('fetch_gradebook.php') 
        .then(res => res.json())
        .then(data => {
            const header = document.getElementById('gb-header');
            const body = document.getElementById('gb-body');
            let headerHTML = `<th style="text-align:left; min-width:200px; padding:16px;">Student Identity</th>`;
            data.quizzes.forEach(q => { headerHTML += `<th style="text-align:center; padding:16px;">${q}</th>`; });
            headerHTML += `<th style="text-align:center; padding:16px; background:var(--accent-blue); color:white;">Aggregate</th>`;
            header.innerHTML = headerHTML;
            body.innerHTML = data.students.map(student => {
                let totalTransmuted = 0, count = 0;
                let rowHTML = `<tr><td style="text-align:left; padding:16px;"><strong>${student.username}</strong></td>`;
                data.quizzes.forEach(qTitle => {
                    let gradeObj = student.grades.find(g => g.quiz_title === qTitle);
                    if(gradeObj) {
                        let grade = gradeObj.transmuted_grade;
                        totalTransmuted += grade; count++;
                        let color = grade >= 75 ? "var(--accent-green)" : "var(--accent-red)";
                        rowHTML += `<td style="text-align:center; padding:12px;">
                            <span style="color:${color}; font-weight:800; font-size:16px;">${grade}%</span><br>
                            <small style="color:var(--text-dim); font-size:10px;">RAW: ${gradeObj.score}/${gradeObj.total_items}</small></td>`;
                    } else { rowHTML += `<td style="text-align:center; color:rgba(255,255,255,0.1); font-style:italic;">---</td>`; }
                });
                let finalAvg = count > 0 ? (totalTransmuted / count).toFixed(2) : "0.00";
                let avgColor = finalAvg >= 75 ? "var(--accent-green)" : "var(--accent-red)";
                rowHTML += `<td style="font-weight:900; text-align:center; color:${avgColor}; padding:12px; background:rgba(255,255,255,0.02); font-size:16px;">${finalAvg}%</td></tr>`;
                return rowHTML;
            }).join('');
        });
    }
</script>
</body>
</html>