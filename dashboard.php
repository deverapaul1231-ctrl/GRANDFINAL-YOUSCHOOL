<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "youschool";
$conn = new mysqli($host, $db_user, $db_pass, $db_name);

$user = $_SESSION['username'];
$sql = "SELECT profile_pic FROM accounts WHERE USERNAME = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $user);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$profile_img = "https://cdn-icons-png.flaticon.com/512/3135/3135715.png"; 
if (!empty($row['profile_pic'])) {
    $profile_img = 'data:image/jpeg;base64,' . base64_encode($row['profile_pic']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YouSchool | Premium Student Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
    :root {
        --primary: #6366f1;
        --secondary: #4f46e5;
        --accent: #10b981;
        --glass: rgba(255, 255, 255, 0.75);
        --glass-border: rgba(255, 255, 255, 0.4);
        --sidebar-bg: #0f172a;
        --bg-gradient: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    }

    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
    
    body { 
        height: 100vh; 
        background: var(--bg-gradient); 
        display: flex; 
        overflow: hidden; 
    }

    /* --- SIDEBAR --- */
    .sidebar {
        width: 280px;
        background: var(--sidebar-bg);
        color: #94a3b8;
        display: flex;
        flex-direction: column;
        padding: 30px 20px;
        z-index: 10;
    }

    .sidebar h1 { 
        color: white; 
        font-size: 26px; 
        font-weight: 800; 
        margin-bottom: 40px; 
        text-align: center;
        letter-spacing: -1px;
    }

    .sidebar button {
        background: transparent;
        color: #94a3b8;
        border: none;
        text-align: left;
        padding: 14px 18px;
        margin-bottom: 8px;
        border-radius: 12px;
        cursor: pointer;
        font-size: 15px;
        font-weight: 500;
        transition: 0.3s;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .sidebar button:hover { background: rgba(255,255,255,0.05); color: white; }
    .sidebar button.active { 
        background: var(--primary); 
        color: white; 
        box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3);
    }

    .btn-logout { 
        margin-top: auto; 
        background: rgba(239, 68, 68, 0.1) !important; 
        color: #f87171 !important; 
        text-decoration: none;
        padding: 14px;
        border-radius: 12px;
        text-align: center;
        font-weight: 600;
    }

    /* --- MAIN CONTENT --- */
    .main-content { 
        flex: 1; 
        padding: 40px; 
        overflow-y: auto; 
        position: relative;
    }

    .blob {
        position: absolute; width: 500px; height: 500px; background: var(--primary);
        filter: blur(120px); opacity: 0.15; z-index: -1; border-radius: 50%;
        top: -100px; right: -100px;
    }

    .header { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        margin-bottom: 40px; 
    }

    /* --- GLASS COMPONENTS --- */
    .glass-card {
        background: var(--glass);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid var(--glass-border);
        border-radius: 24px;
        padding: 35px;
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.08);
    }

    .student-card { display: flex; align-items: center; gap: 40px; transition: 0.4s ease; }
    
    .profile-pic { 
        width: 140px; height: 140px; border-radius: 35px; 
        object-fit: cover; border: 4px solid white;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }

    /* --- GRID & CARDS --- */
    .quiz-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 25px; }

    .quiz-card {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 24px; padding: 30px;
        border: 1px solid #f1f5f9;
        transition: 0.3s;
        text-align: center;
    }
    .quiz-card:hover { transform: translateY(-10px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); }

    /* --- TABLES --- */
    .table-container { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
    table { width: 100%; border-collapse: collapse; }
    th { background: #f8fafc; padding: 18px; text-align: left; color: #64748b; font-size: 13px; text-transform: uppercase; }
    td { padding: 18px; border-bottom: 1px solid #f1f5f9; color: #1e293b; font-size: 15px; }

    /* --- NOTIFICATIONS --- */
    .notification-container { position: relative; cursor: pointer; }
    .notification-dropdown {
        position: absolute; top: 45px; right: 0; width: 300px; 
        background: white; border-radius: 16px; 
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        display: none; z-index: 100; border: 1px solid #e2e8f0;
    }

    /* --- ANIMATIONS --- */
    .loader-bar { width: 100%; height: 8px; background: #e2e8f0; border-radius: 10px; overflow: hidden; margin: 20px 0; }
    .progress { width: 40%; height: 100%; background: var(--primary); animation: loading 1.8s infinite ease-in-out; }
    @keyframes loading { 0% { transform: translateX(-100%); } 100% { transform: translateX(300%); } }

    .lesson-placeholder { display: flex; justify-content: center; align-items: center; height: 50vh; }

    /* ======================================================
       FIX PARA SA QUIZ TEXT OVERFLOW (DITO YUNG DAGDAG)
       ====================================================== */
    
    /* Nilagyan natin ng overflow control yung mga boxes sa Review page */
    .quiz-card, .glass-card, div[class*="option"], .question-container {
        height: auto !important;      /* Para humaba pababa yung box */
        min-height: fit-content;
        word-wrap: break-word;        /* Putulin ang mahabang salita */
        overflow-wrap: break-word;
        word-break: break-all;        /* Siguradong hindi lalampas kahit walang space */
        white-space: normal !important; /* Payagan ang text na mag-next line */
    }

    /* Siguraduhin na ang mga text sa loob ay susunod sa box */
    .quiz-card p, .quiz-card span, .glass-card h1, .glass-card h2, td {
        max-width: 100%;
        word-break: break-word;
        line-height: 1.4;
    }
</style>
</head>
<body>

    <div class="blob"></div>

    <div class="sidebar">
        <h1>YouSchool</h1>
        <button id="nav-home" class="active" onclick="showContent('home')">Dashboard</button>
        <button id="nav-lesson" onclick="showContent('lesson')">My Lessons</button>
        <button id="nav-quiz" onclick="showContent('quiz')">Quizzes</button>
        <button id="nav-grades" onclick="showContent('grades')">Grades</button>
        <button id="nav-schedule" onclick="showContent('schedule')">Schedule</button>
        <a href="logout.php" class="btn-logout" onclick="return confirm('Logout?')">Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h2 id="view-title" style="color: #0f172a; font-size: 28px;">Student Dashboard</h2>
            <div style="display: flex; align-items: center; gap: 20px;">
                <div class="notification-container" onclick="toggleNotifications()">
                    <div style="font-size: 24px;">🔔</div>
                    <span style="position:absolute; top:-5px; right:-5px; background:var(--primary); color:white; font-size:10px; padding:2px 6px; border-radius:50%; font-weight:700;">2</span>
                    <div class="notification-dropdown" id="notifDropdown">
                        <div style="padding:15px; font-weight:700; border-bottom:1px solid #eee;">Notifications</div>
                        <div style="padding:15px; font-size:14px; color:#475569;">New Quiz: PHP Basics added!</div>
                    </div>
                </div>
                <div style="text-align: right;">
                    <p style="font-weight:700; color: #1e293b;"><?php echo date("F d, Y"); ?></p>
                    <p style="font-size: 12px; color: #64748b;">Academic Year 2025-2026</p>
                </div>
            </div>
        </div>

        <div id="main-content-area">
            <div class="glass-card student-card">
                <div style="text-align: center;">
                    <img src="<?php echo $profile_img; ?>" alt="Profile" class="profile-pic">
                    <form action="upload_pic.php" method="POST" enctype="multipart/form-data" style="margin-top: 15px;">
                        <input type="file" name="image" id="fileInput" hidden accept="image/*">
                        <label for="fileInput" style="background:white; padding:6px 12px; border-radius:8px; cursor:pointer; font-size:12px; border:1px solid #e2e8f0;">Choose File</label>
                        <button type="submit" name="submit" style="background:var(--primary); color:white; border:none; padding:6px 12px; border-radius:8px; cursor:pointer; font-size:12px; font-weight:600; margin-left:5px;">Update</button>
                    </form>
                </div>
                <div class="details">
                    <h1 style="color: #0f172a; font-size: 38px;">Welcome, <?php echo htmlspecialchars($user); ?>!</h1>
                    <p style="color: #64748b; font-size: 18px; margin-top: 5px;">We're glad to see you again. Keep up the great work!</p>
                    <div style="display: flex; gap: 15px; margin-top: 25px;">
                        <div style="background: white; padding: 15px 25px; border-radius: 18px; border: 1px solid #e2e8f0;">
                            <label style="font-size: 12px; color: #94a3b8; font-weight: 700; text-transform: uppercase;">Status</label>
                            <p style="color: #10b981; font-weight: 700; font-size: 18px;">● Active</p>
                        </div>
                        <div style="background: white; padding: 15px 25px; border-radius: 18px; border: 1px solid #e2e8f0;">
                            <label style="font-size: 12px; color: #94a3b8; font-weight: 700; text-transform: uppercase;">Year Level</label>
                            <p style="color: #1e293b; font-weight: 700; font-size: 18px;">2nd Year</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
    function showContent(section) {
        const area = document.getElementById('main-content-area');
        const title = document.getElementById('view-title');
        
        document.querySelectorAll('.sidebar button').forEach(btn => btn.classList.remove('active'));
        const activeNav = document.getElementById('nav-' + section);
        if(activeNav) activeNav.classList.add('active');

        if (section === 'home') {
            window.location.href = 'dashboard.php'; 
        } 
        
        else if (section === 'lesson') {
            title.innerText = "My Lessons";
            area.innerHTML = `
                <div class="lesson-placeholder">
                    <div class="glass-card" style="text-align:center; max-width:400px;">
                        <div style="font-size:50px;">📚</div>
                        <h2 style="margin:10px 0;">Syncing Library...</h2>
                        <div class="loader-bar"><div class="progress"></div></div>
                    </div>
                </div>`;

            fetch('fetch_lessons.php').then(res => res.json()).then(data => {
                if (data && data.length > 0) {
                    let gridHTML = `<div class="quiz-grid">`;
                    data.forEach((l) => {
                        const isExt = l.full_path.toLowerCase().startsWith('http');
                        gridHTML += `
                            <div class="quiz-card" style="border-top: 6px solid ${isExt?'#3498db':'#10b981'}">
                                <div style="font-size: 45px; margin-bottom: 15px;">${isExt?'🔗':'📁'}</div>
                                <h3 style="color: #0f172a; margin-bottom: 8px;">${l.title}</h3>
                                <p style="color: #64748b; font-size: 13px; margin-bottom: 20px;">${l.description || 'Module materials.'}</p>
                                <a href="${l.full_path}" ${isExt?'target="_blank"':`download="${l.title}"`} 
                                   style="display: block; background: ${isExt?'#3498db':'#10b981'}; color: white; padding: 12px; border-radius: 12px; text-decoration: none; font-weight: 600; font-size: 14px;">
                                   ${isExt?'OPEN LINK':'DOWNLOAD'}
                                </a>
                            </div>`;
                    });
                    area.innerHTML = gridHTML + `</div>`;
                } else {
                    area.innerHTML = `<div class="lesson-placeholder"><div class="glass-card"><h2>No Lessons Available</h2></div></div>`;
                }
            });
        }

        else if (section === 'quiz') {
            title.innerText = "Quizzes";
            area.innerHTML = `<div class="lesson-placeholder"><div class="glass-card"><h2>Fetching Quizzes...</h2><div class="loader-bar"><div class="progress"></div></div></div></div>`;
            fetch('fetch_quiz_sets.php').then(res => res.json()).then(data => {
                if (data && data.length > 0) {
                    let html = `<div class="quiz-grid">`;
                    data.forEach(q => {
                        let color = q.is_taken ? "#f39c12" : "#6366f1";
                        html += `
                            <div class="quiz-card" style="border-top: 6px solid ${color}">
                                <div style="font-size: 45px; margin-bottom: 15px;">${q.is_taken?'🔍':'✍️'}</div>
                                <h3>${q.quiz_title}</h3>
                                <p style="margin: 15px 0; color:#64748b;">${q.total_items} Items | Status: ${q.is_taken?'Finished':'Open'}</p>
                                <a href="${q.is_taken?'review_quiz.php':'take_quiz.php'}?title=${encodeURIComponent(q.quiz_title)}" 
                                   style="display:block; background:${color}; color:white; padding:12px; border-radius:12px; text-decoration:none; font-weight:600;">
                                   ${q.is_taken?'REVIEW':'ENTER ROOM'}
                                </a>
                            </div>`;
                    });
                    area.innerHTML = html + `</div>`;
                }
            });
        }

        else if (section === 'grades') {
            title.innerText = "Academic Grades";
            area.innerHTML = `<div class="lesson-placeholder"><div class="glass-card"><h2>Loading Records...</h2></div></div>`;
            fetch('fetch_grades.php').then(res => res.json()).then(data => {
                if (data && data.length > 0) {
                    let html = `<div class="table-container"><table><thead><tr><th>Quiz Title</th><th>Score</th><th>Percentage</th><th>Status</th></tr></thead><tbody>`;
                    data.forEach(g => {
                        let pass = g.max_percentage >= 75;
                        html += `<tr>
                            <td style="font-weight:700;">${g.quiz_title}</td>
                            <td>${g.max_score} / ${g.total_questions}</td>
                            <td>${parseFloat(g.max_percentage).toFixed(1)}%</td>
                            <td><span style="color:${pass?'#10b981':'#ef4444'}; font-weight:800;">${pass?'PASSED':'FAILED'}</span></td>
                        </tr>`;
                    });
                    area.innerHTML = html + `</tbody></table></div>`;
                }
            });
        }

        else if (section === 'schedule') {
            title.innerText = "Weekly Schedule";
            area.innerHTML = `<div class="lesson-placeholder"><div class="glass-card"><h2>Loading Schedule...</h2></div></div>`;
            fetch('fetch_schedule.php').then(res => res.json()).then(data => {
                if (data && data.length > 0) {
                    let html = `<div class="table-container"><table><thead><tr><th>Day</th><th>Subject</th><th>Time</th><th>Room</th></tr></thead><tbody>`;
                    data.forEach(s => {
                        html += `<tr>
                            <td style="color:var(--primary); font-weight:800;">${s.day}</td>
                            <td>${s.subject}</td>
                            <td>${s.time_slot}</td>
                            <td>${s.room}</td>
                        </tr>`;
                    });
                    area.innerHTML = html + `</tbody></table></div>`;
                }
            });
        }
    }

    function toggleNotifications() {
        const d = document.getElementById('notifDropdown');
        d.style.display = (d.style.display === "block") ? "none" : "block";
    }

    window.onclick = function(event) {
        if (!event.target.closest('.notification-container')) {
            document.getElementById('notifDropdown').style.display = "none";
        }
    }
</script>
</body>
</html>