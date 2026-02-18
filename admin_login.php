<?php
session_start();

// 1. Database Connection
$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "youschool";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Login Logic
if (isset($_POST['admin_login'])) {
    $u = $_POST['admin_user'];
    $p = $_POST['admin_pass'];

    // Query to find the user
    $stmt = $conn->prepare("SELECT * FROM accounts WHERE USERNAME = ? AND PASSWORD = ?");
    $stmt->bind_param("ss", $u, $p);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Check if the user is actually an admin
        // (Assuming 'admin' username or you can add a 'role' column in your DB)
        if ($u === 'admin' || (isset($row['role']) && $row['role'] === 'admin')) {
            $_SESSION['username'] = $u;
            $_SESSION['role'] = 'admin';
            header("Location: admin_panel.php");
            exit();
        } else {
            echo "<script>alert('Access Denied: You do not have administrator privileges.');</script>";
        }
    } else {
        echo "<script>alert('Invalid Username or Password!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>YouSchool - Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { display: flex; height: 100vh; background-color: #1a1a1a; }

        /* Side Panel */
        .side-panel {
            width: 40%;
            background: linear-gradient(135deg, #000 0%, #1b1464 100%);
            color: #f1c40f;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            text-align: center;
        }

        .side-panel h1 { font-size: 3rem; margin-bottom: 15px; }

        /* Form Area */
        .form-section {
            width: 60%;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f4f7f6;
        }

        .admin-card {
            background: white;
            padding: 45px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 400px;
            border-bottom: 5px solid #1b1464; /* Reverse accent for login */
        }

        .admin-card h2 { color: #1b1464; margin-bottom: 25px; text-align: center; }

        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        .input-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
        }

        .btn-admin-login {
            width: 100%;
            padding: 15px;
            background-color: #1b1464;
            color: #f1c40f;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-admin-login:hover { background-color: #000; transform: translateY(-2px); }

        .footer { text-align: center; margin-top: 20px; font-size: 14px; }
        .footer a { color: #1b1464; text-decoration: none; font-weight: bold; }
        
        .security-badge {
            margin-top: 20px;
            font-size: 11px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

    <div class="side-panel">
        <h1>SECURE</h1>
        <p>Administrative Control Center Login</p>
    </div>

    <div class="form-section">
        <div class="admin-card">
            <h2>Admin Login</h2>
            <form method="POST">
                <div class="input-group">
                    <label>Username</label>
                    <input type="text" name="admin_user" placeholder="Enter admin username" required>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="admin_pass" placeholder="Enter password" required>
                </div>

                <button type="submit" name="admin_login" class="btn-admin-login">ACCESS DASHBOARD</button>
            </form>
            
            <div class="footer">
                Need a new admin key? <a href="admin_signup.php">Register here</a>
            </div>
            
            <div class="security-badge">
                🔒 Protected by YouSchool Security
            </div>
        </div>
    </div>

</body>
</html>