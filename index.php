<?php
session_start();

$host = "localhost"; 
$db_user = "root"; 
$db_pass = ""; 
$db_name = "youschool";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error_message = "";

if (isset($_POST['login'])) {
    $role = $_POST['role']; 
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    if ($role === "admin") {
        $sql = "SELECT * FROM accounts WHERE USERNAME = ? AND PASSWORD = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $user, $pass);
    } else {
        $pin = $_POST['pin'];
        $sql = "SELECT * FROM accounts WHERE USERNAME = ? AND PASSWORD = ? AND PIN = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $user, $pass, $pin);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['username'] = $user;
        $_SESSION['role'] = $role;
        $target_page = ($role === "admin") ? "admin_panel.php" : "dashboard.php";
        
        echo "
        <!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <link href='https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap' rel='stylesheet'>
            <style>
                body { margin: 0; background: #1b1464; height: 100vh; display: flex; justify-content: center; align-items: center; overflow: hidden; font-family: 'Poppins', sans-serif; }
                .bg-decor { position: absolute; width: 100%; height: 100%; background: linear-gradient(135deg, #2e3192 0%, #1b1464 100%); z-index: -1; }
                .circle { position: absolute; background: rgba(255, 255, 255, 0.05); border-radius: 50%; animation: floatCircles 10s infinite ease-in-out; }
                @keyframes floatCircles { 0%, 100% { transform: translateY(0) scale(1); } 50% { transform: translateY(-50px) scale(1.1); } }
                .main-wrapper { text-align: center; animation: fadeOut 0.8s ease-in-out forwards; animation-delay: 2.5s; }
                .welcome-text { color: white; font-size: 5.5rem; opacity: 0; transform: translateY(30px); animation: slideUpFade 1s forwards ease-out; letter-spacing: 8px; text-shadow: 0 15px 30px rgba(0,0,0,0.3); }
                .loader-bar { width: 0; height: 4px; background: white; margin: 20px auto; border-radius: 10px; animation: loadProgress 2s forwards ease-in-out; animation-delay: 0.5s; }
                @keyframes slideUpFade { to { opacity: 1; transform: translateY(0); } }
                @keyframes loadProgress { to { width: 300px; } }
                @keyframes fadeOut { to { opacity: 0; transform: scale(1.05); filter: blur(10px); } }
            </style>
        </head>
        <body>
            <div class='bg-decor'>
                <div class='circle' style='width: 200px; height: 200px; top: 10%; left: 10%;'></div>
                <div class='circle' style='width: 150px; height: 150px; bottom: 15%; right: 15%;'></div>
            </div>
            <div class='main-wrapper'>
                <div class='welcome-text'>YouSchool</div>
                <div class='loader-bar'></div>
            </div>
            <script>setTimeout(function() { window.location.href = '$target_page'; }, 3200);</script>
        </body>
        </html>";
        exit(); 
    } else {
        $error_message = "Invalid " . ucfirst($role) . " credentials!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YouSchool - Login Selection</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { display: flex; height: 100vh; background: #f0f2f5; overflow: hidden; }

        .sidebar { width: 35%; background: linear-gradient(135deg, #2e3192 0%, #1b1464 100%); display: flex; flex-direction: column; justify-content: center; align-items: center; color: white; text-align: center; padding: 20px; z-index: 1; }
        .sidebar h1 { font-size: 4rem; margin-bottom: 10px; animation: float 5s ease-in-out infinite; text-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }

        .login-section { width: 65%; display: flex; justify-content: center; align-items: center; background: url('https://www.transparenttextures.com/patterns/cubes.png'); }
        
        .login-card { 
            background: rgba(255, 255, 255, 0.9); 
            backdrop-filter: blur(10px); 
            padding: 50px 40px; 
            border-radius: 30px; 
            box-shadow: 0 20px 50px rgba(0,0,0,0.1); 
            width: 100%; 
            max-width: 450px; 
            border: 1px solid rgba(255,255,255,0.4); 
            opacity: 0;
            transform: translateY(40px);
            animation: cardEntrance 0.8s ease-out forwards;
        }

        @keyframes cardEntrance { to { opacity: 1; transform: translateY(0); } }

        .role-selector { display: flex; background: #eef0f5; padding: 6px; border-radius: 15px; margin-bottom: 30px; }
        .role-btn { flex: 1; padding: 12px; border: none; border-radius: 12px; cursor: pointer; font-weight: 600; color: #7d8da1; transition: 0.3s; background: transparent; }
        .role-btn.active { background: #ffffff; color: #2e3192; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }

        .input-group { margin-bottom: 20px; text-align: left; }
        .input-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #444; font-size: 13px; }
        .input-group input { width: 100%; padding: 14px 18px; border: 2px solid #edf2f7; border-radius: 14px; outline: none; transition: 0.3s; }
        .input-group input:focus { border-color: #2e3192; box-shadow: 0 0 0 4px rgba(46, 49, 146, 0.1); }

        #pin-group { transition: all 0.4s ease; overflow: hidden; }

        .btn-login { width: 100%; padding: 16px; background: linear-gradient(to right, #2e3192, #1b1464); color: white; border: none; border-radius: 14px; font-weight: 600; cursor: pointer; transition: 0.3s; margin-bottom: 20px; }
        .btn-login:hover { transform: scale(1.02); filter: brightness(1.1); }

        /* Style para sa "Create Account" */
        .signup-link { text-align: center; font-size: 14px; color: #718096; }
        .signup-link a { color: #2e3192; text-decoration: none; font-weight: 700; transition: 0.3s; }
        .signup-link a:hover { text-decoration: underline; color: #1b1464; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h1>YouSchool</h1>
        <p>Digital Campus Connection</p>
    </div>
    <div class="login-section">
        <div class="login-card">
            <h2 style="text-align: center; margin-bottom: 30px; color: #1b1464;">Sign In</h2>
            <?php if ($error_message): ?>
                <div style="color: #e53e3e; text-align: center; margin-bottom: 20px;"><?php echo $error_message; ?></div>
            <?php endif; ?>
            <div class="role-selector">
                <button type="button" class="role-btn active" id="btn-student" onclick="selectRole('student')">Student</button>
                <button type="button" class="role-btn" id="btn-admin" onclick="selectRole('admin')">Admin</button>
            </div>
            <form method="POST">
                <input type="hidden" name="role" id="role-input" value="student">
                <div class="input-group"><label>Username</label><input type="text" name="user" required></div>
                <div class="input-group"><label>Password</label><input type="password" name="pass" required></div>
                <div class="input-group" id="pin-group"><label>Security PIN</label><input type="number" name="pin"></div>
                
                <button type="submit" name="login" class="btn-login">SIGN IN</button>
                
                <div class="signup-link" id="student-signup">
                    Don't have an account? <a href="signup.php">Create Account</a>
                </div>
            </form>
        </div>
    </div>
    <script>
        function selectRole(role) {
            document.getElementById('role-input').value = role;
            document.getElementById('btn-student').classList.toggle('active', role === 'student');
            document.getElementById('btn-admin').classList.toggle('active', role === 'admin');
            
            const pinGroup = document.getElementById('pin-group');
            const signupLink = document.getElementById('student-signup');
            
            if(role === 'admin') {
                pinGroup.style.maxHeight = "0";
                pinGroup.style.opacity = "0";
                pinGroup.style.marginBottom = "0";
                signupLink.style.display = "none"; // Itago ang signup link kapag admin
            } else {
                pinGroup.style.maxHeight = "100px";
                pinGroup.style.opacity = "1";
                pinGroup.style.marginBottom = "20px";
                signupLink.style.display = "block"; // Ipakita ang signup link kapag student
            }
        }
    </script>
</body>
</html>