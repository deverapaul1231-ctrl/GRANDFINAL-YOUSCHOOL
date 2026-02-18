<?php
// 1. Database Connection
$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "youschool";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Logic para sa Admin Registration
if (isset($_POST['admin_register'])) {
    $u = $_POST['admin_user'];
    $p = $_POST['admin_pass'];
    // Sa Admin, pwedeng walang PIN pero para sa consistency ng database mo, lalagyan natin ng default
    $default_pin = 0000; 

    // I-check muna kung existing na ang admin username
    $check = $conn->prepare("SELECT * FROM accounts WHERE USERNAME = ?");
    $check->bind_param("s", $u);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        echo "<script>alert('Admin Username already exists!');</script>";
    } else {
        // INSERT QUERY: Isinesave ang bagong admin sa accounts table
        // Note: Dito mo malalaman na admin siya dahil sa username o special role column
        $sql = "INSERT INTO accounts (USERNAME, PASSWORD, PIN) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $u, $p, $default_pin);

        if ($stmt->execute()) {
            echo "<script>alert('Admin Account Created!'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Error creating admin account.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>YouSchool - Admin Sign Up</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { display: flex; height: 100vh; background-color: #1a1a1a; } /* Dark background para sa Admin */

        /* Side Panel */
        .side-panel {
            width: 40%;
            background: linear-gradient(135deg, #1b1464 0%, #000 100%);
            color: #f1c40f; /* Gold color for Admin feel */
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
            border-top: 5px solid #f1c40f;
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

        .btn-admin-reg {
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

        .btn-admin-reg:hover { background-color: #000; transform: scale(1.02); }

        .footer { text-align: center; margin-top: 20px; font-size: 14px; }
        .footer a { color: #1b1464; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <div class="side-panel">
        <h1>ADMIN</h1>
        <p>Restricted Access: System Registration</p>
    </div>

    <div class="form-section">
        <div class="admin-card">
            <h2>Create Admin Account</h2>
            <form method="POST">
                <div class="input-group">
                    <label>Admin Username</label>
                    <input type="text" name="admin_user" placeholder="Create username" required>
                </div>

                <div class="input-group">
                    <label>Admin Password</label>
                    <input type="password" name="admin_pass" placeholder="Create password" required>
                </div>

                <button type="submit" name="admin_register" class="btn-admin-reg">REGISTER ADMIN</button>
            </form>
            <div class="footer">
                Already an admin? <a href="index.php">Login here</a>
            </div>
        </div>
    </div>

</body>
</html>