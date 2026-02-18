<?php
$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "youschool";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Logic para sa Registration
if (isset($_POST['register'])) {
    $u = $_POST['new_user'];
    $p = $_POST['new_pass'];
    $pin = $_POST['new_pin'];

    // I-check kung may kaparehong username
    $check = $conn->prepare("SELECT * FROM accounts WHERE USERNAME = ?");
    $check->bind_param("s", $u);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        $error = "Username already taken!";
    } else {
        // Insert sa database (base sa youschool.sql mo)
        $sql = "INSERT INTO accounts (USERNAME, PASSWORD, PIN) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $u, $p, $pin);

        if ($stmt->execute()) {
            echo "<script>alert('Account Created Successfully!'); window.location.href='index.php';</script>";
        } else {
            $error = "Error creating account.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YouSchool - Create Account</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { display: flex; height: 100vh; background: #f0f2f5; overflow: hidden; }

        /* --- SIDEBAR (Kapareho ng Login) --- */
        .sidebar { 
            width: 35%; 
            background: linear-gradient(135deg, #2e3192 0%, #1b1464 100%); 
            display: flex; 
            flex-direction: column; 
            justify-content: center; 
            align-items: center; 
            color: white; 
            text-align: center; 
            padding: 20px; 
            z-index: 1; 
        }
        .sidebar h1 { font-size: 4rem; margin-bottom: 10px; animation: float 5s ease-in-out infinite; text-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }

        /* --- SIGNUP SECTION --- */
        .signup-section { 
            width: 65%; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            background: url('https://www.transparenttextures.com/patterns/cubes.png'); 
        }
        
        .signup-card { 
            background: rgba(255, 255, 255, 0.9); 
            backdrop-filter: blur(10px); 
            padding: 40px 45px; 
            border-radius: 30px; 
            box-shadow: 0 20px 50px rgba(0,0,0,0.1); 
            width: 100%; 
            max-width: 450px; 
            border: 1px solid rgba(255,255,255,0.4); 
            opacity: 0;
            transform: translateY(40px);
            animation: cardEntrance 0.8s ease-out forwards;
        }

        @keyframes cardEntrance {
            to { opacity: 1; transform: translateY(0); }
        }

        /* Form elements */
        .input-group { margin-bottom: 18px; text-align: left; }
        .input-group label { display: block; margin-bottom: 6px; font-weight: 600; color: #444; font-size: 13px; }
        .input-group input { 
            width: 100%; 
            padding: 12px 18px; 
            border: 2px solid #edf2f7; 
            border-radius: 14px; 
            outline: none; 
            transition: 0.3s; 
            font-size: 14px;
        }
        .input-group input:focus { border-color: #28a745; box-shadow: 0 0 0 4px rgba(40, 167, 69, 0.1); }

        .btn-register { 
            width: 100%; 
            padding: 16px; 
            background: linear-gradient(to right, #28a745, #1e7e34); 
            color: white; 
            border: none; 
            border-radius: 14px; 
            font-weight: 600; 
            cursor: pointer; 
            transition: 0.3s; 
            font-size: 16px;
            letter-spacing: 1px;
            margin-top: 10px;
        }
        .btn-register:hover { transform: scale(1.02); filter: brightness(1.1); box-shadow: 0 10px 20px rgba(40, 167, 69, 0.2); }

        .back-link { text-align: center; margin-top: 20px; font-size: 14px; color: #718096; }
        .back-link a { color: #2e3192; text-decoration: none; font-weight: 700; transition: 0.3s; }
        .back-link a:hover { color: #1b1464; text-decoration: underline; }

        .error-msg { background: #fff5f5; color: #c53030; padding: 12px; border-radius: 10px; text-align: center; margin-bottom: 20px; font-size: 13px; border: 1px solid #feb2b2; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h1>Join Us</h1>
        <p>Start your journey with YouSchool</p>
    </div>

    <div class="signup-section">
        <div class="signup-card">
            <h2 style="text-align: center; margin-bottom: 25px; color: #1b1464; font-weight: 600;">Sign Up</h2>
            
            <?php if (isset($error)): ?>
                <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="input-group">
                    <label>Desired Username</label>
                    <input type="text" name="new_user" placeholder="Username" required>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="new_pass" placeholder="Password" required>
                </div>

                <div class="input-group">
                    <label>Set 4-Digit PIN</label>
                    <input type="number" name="new_pin" placeholder="e.g. 1234" oninput="if(this.value.length > 4) this.value = this.value.slice(0,4);" required>
                </div>

                <button type="submit" name="register" class="btn-register">CREATE ACCOUNT</button>
            </form>

            <div class="back-link">
                Already have an account? <a href="index.php">Go to Login</a>
            </div>
        </div>
    </div>

</body>
</html>