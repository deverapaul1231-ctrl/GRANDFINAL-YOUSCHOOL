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

if (isset($_POST['submit'])) {
    $user = $_SESSION['username'];
    
    // I-check kung may file na pinili
    if (!empty($_FILES["image"]["name"])) {
        // Kunin ang info ng file
        $fileName = basename($_FILES["image"]["name"]);
        $fileType = pathinfo($fileName, PATHINFO_EXTENSION);
        
        // payagan lang ang mga image formats
        $allowTypes = array('jpg', 'png', 'jpeg', 'gif');
        if (in_array($fileType, $allowTypes)) {
            $image = $_FILES['image']['tmp_name'];
            $imgContent = file_get_contents($image); // Dito kinukuha ang binary data ng image
            
            // SQL Query para i-update ang profile_pic (mediumblob)
            $sql = "UPDATE accounts SET profile_pic = ? WHERE USERNAME = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("bs", $null, $user); // 'b' para sa blob
            $stmt->send_long_data(0, $imgContent); // Ipadala ang binary data
            
            if ($stmt->execute()) {
                echo "<script>alert('Profile picture updated successfully!'); window.location.href='dashboard.php';</script>";
            } else {
                echo "<script>alert('File upload failed, please try again.'); window.location.href='dashboard.php';</script>";
            }
        } else {
            echo "<script>alert('Sorry, only JPG, JPEG, PNG, & GIF files are allowed.'); window.location.href='dashboard.php';</script>";
        }
    } else {
        echo "<script>alert('Please select an image file to upload.'); window.location.href='dashboard.php';</script>";
    }
}
?>