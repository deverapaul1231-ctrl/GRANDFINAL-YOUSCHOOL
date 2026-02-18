<?php
// Linisin ang output buffering para siguradong lalabas ang Alert
ob_start();

$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "youschool";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Kunin ang data (linisin para walang spaces)
    $user = trim($_POST['user']);
    $pass = trim($_POST['pass']);

    // SQL query
    $sql = "SELECT * FROM accounts WHERE USERNAME = ? AND PASSWORD = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $user, $pass);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        session_start();
        $_SESSION['username'] = $user;
        echo "<script>alert('Login Successful! Welcome " . $user . "'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Mali ang Username o Password!'); window.location.href='index.php';</script>";
    }
}
ob_end_flush();
?>