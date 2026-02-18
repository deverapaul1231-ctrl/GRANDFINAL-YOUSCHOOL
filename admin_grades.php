<?php
session_start();
// Check kung Admin ang naka-login
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "youschool");

// Kunin lahat ng records mula sa grades table
$sql = "SELECT * FROM grades ORDER BY date_taken DESC";
$result = $conn->query($sql);

// Para sa Dashboard Card Stat
$res_stat = $conn->query("SELECT COUNT(*) as total FROM grades");
$data_stat = $res_stat->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher's Gradebook - YouSchool</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { display: flex; height: 100vh; background-color: #f4f7f6; overflow: hidden; }

        /* SIDEBAR - Fixed to left */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #1b1464 0%, #2e3192 100%);
            color: white; padding: 20px; display: flex; flex-direction: column;
            flex-shrink: 0;
        }
        .sidebar h1 { font-size: 24px; text-align: center; margin-bottom: 30px; border-bottom: 1px solid rgba(255,255,255,0.2); padding-bottom: 10px; }
        .sidebar button {
            background: transparent; color: white; border: none; text-align: left;
            padding: 12px 15px; margin: 5px 0; border-radius: 8px; cursor: pointer; transition: 0.3s; width: 100%;
        }
        .sidebar button:hover { background: rgba(255,255,255,0.1); }
        .btn-logout { margin-top: auto; background: #e74c3c; color: white; padding: 12px; text-decoration: none; border-radius: 8px; text-align: center; }

        /* MAIN CONTENT AREA */
        .main-content { flex: 1; padding: 30px; overflow-y: auto; }
        
        /* DASHBOARD CARD */
        .stat-card {
            background: white; padding: 20px; border-radius: 15px; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.05); border-left: 5px solid #27ae60;
            max-width: 300px; margin-bottom: 30px;
        }

        /* TABLE STYLING */
        .admin-container { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        
        table { width: 100%; border-collapse: collapse; }
        th { background: #1b1464; color: white; padding: 15px; text-align: left; }
        td { padding: 15px; border-bottom: 1px solid #eee; font-size: 14px; }
        tr:hover { background: #f9f9f9; }

        .status { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .pass { background: #d4edda; color: #155724; }
        .fail { background: #f8d7da; color: #721c24; }
        
        .search-bar { padding: 12px; width: 100%; max-width: 400px; border: 1px solid #ddd; border-radius: 10px; margin-bottom: 20px; outline: none; }
        .search-bar:focus { border-color: #2e3192; }

        .btn-print { background:#2e3192; color:white; border:none; padding:10px 20px; border-radius:8px; cursor:pointer; font-weight: 600; }
        .btn-delete { color: #e74c3c; text-decoration: none; font-size: 18px; transition: 0.3s; }
        .btn-delete:hover { opacity: 0.7; }

        @media print {
            .sidebar, .search-bar, .btn-print, .btn-delete, .stat-card { display: none; }
            body { background: white; }
            .admin-container { box-shadow: none; padding: 0; }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h1>YouSchool Admin</h1>
        <button onclick="location.href='admin_dashboard.php'">🏠 Dashboard</button>
        <button onclick="location.href='manage_quizzes.php'">📝 Manage Quizzes</button>
        <button onclick="location.href='admin_grades.php'" style="background: #27ae60; font-weight: 600; margin-top: 10px;">📊 Student Grades</button>
        <button onclick="location.href='manage_users.php'">👥 Manage Users</button>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>

    <div class="main-content">
        <h2>Admin Overview</h2>
        
        <div class="stat-card">
            <h4 style="color: #777; font-size: 11px; text-transform: uppercase;">Total Exams Completed</h4>
            <h2 style="color: #1b1464; margin: 5px 0;"><?php echo $data_stat['total']; ?></h2>
            <span style="font-size: 12px; color: #27ae60; font-weight: 600;">Updated just now</span>
        </div>

        <div class="admin-container">
            <div class="header">
                <div>
                    <h1 style="color: #1b1464;">Class Record</h1>
                    <p style="font-size: 13px; color: #777;">Official list of student quiz performances</p>
                </div>
                <button onclick="window.print()" class="btn-print">🖨️ Print to PDF</button>
            </div>

            <input type="text" id="searchInput" class="search-bar" placeholder="🔍 Search student name or quiz title..." onkeyup="filterTable()">

            <table id="gradesTable">
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Quiz Title</th>
                        <th>Score</th>
                        <th>Percentage</th>
                        <th>Date Taken</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($row['username']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['quiz_title']); ?></td>
                            <td><?php echo $row['score'] . " / " . $row['total_questions']; ?></td>
                            <td><?php echo number_format($row['percentage'], 1); ?>%</td>
                            <td><?php echo date("M d, Y | h:i A", strtotime($row['date_taken'])); ?></td>
                            <td>
                                <span class="status <?php echo ($row['percentage'] >= 75) ? 'pass' : 'fail'; ?>">
                                    <?php echo ($row['percentage'] >= 75) ? 'PASSED' : 'FAILED'; ?>
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <a href="delete_grade.php?id=<?php echo $row['id']; ?>" 
                                   class="btn-delete" 
                                   onclick="return confirm('Sigurado ka bang buburahin ang record na ito?')">🗑️</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" style="text-align: center; padding: 40px; color: #999;">No records found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function filterTable() {
            let input = document.getElementById("searchInput").value.toUpperCase();
            let table = document.getElementById("gradesTable");
            let tr = table.getElementsByTagName("tr");

            for (let i = 1; i < tr.length; i++) {
                let tdName = tr[i].getElementsByTagName("td")[0];
                let tdQuiz = tr[i].getElementsByTagName("td")[1];
                if (tdName || tdQuiz) {
                    let textValue = (tdName.textContent || tdName.innerText) + (tdQuiz.textContent || tdQuiz.innerText);
                    tr[i].style.display = textValue.toUpperCase().indexOf(input) > -1 ? "" : "none";
                }
            }
        }
    </script>

</body>
</html>