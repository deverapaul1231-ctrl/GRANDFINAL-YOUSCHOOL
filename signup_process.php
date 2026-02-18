<?php
$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "youschool";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $u = $_POST['new_user'];
    $p = $_POST['new_pass'];
    $pin = $_POST['new_pin'];

    // 1. I-check muna kung existing na ang username (Parang validation sa Java)
    $checkQuery = "SELECT * FROM accounts WHERE USERNAME = ?";
    $stmtCheck = $conn->prepare($checkQuery);
    $stmtCheck->bind_param("s", $u);
    $stmtCheck->execute();
    $result = $stmtCheck->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Username already exists!'); window.location.href='signup.php';</script>";
    } else {
        // 2. Kapag wala pang kapareho, i-insert na sa database
        // Base sa youschool.sql mo: USERNAME, PASSWORD, PIN, profile_pic
        $sql = "INSERT INTO accounts (USERNAME, PASSWORD, PIN) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $u, $p, $pin); // 'ssi' means string, string, integer

        if ($stmt->execute()) {
            echo "<script>alert('Registration Successful!'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Error during registration.'); window.location.href='signup.php';</script>";
        }
    }
}
?>
