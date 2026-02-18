<?php
// 1. Database Connection
$conn = new mysqli("localhost", "root", "", "youschool");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $desc = $conn->real_escape_string($_POST['description']);
    $type = $_POST['upload_type'];
    $final_content = "";

    if ($type == 'file') {
        // --- HANDLE FILE UPLOAD ---
        $target_dir = "uploads/";
        
        // Siguraduhin na existing ang uploads folder
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_name = time() . "_" . basename($_FILES["lesson_file"]["name"]); // Nilagyan ng timestamp para unique
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES["lesson_file"]["tmp_name"], $target_file)) {
            $final_content = $file_name; //Filename lang ang isesave
        } else {
            die("Error: Failed to upload file. Check folder permissions.");
        }
    } else {
        // --- HANDLE LINK ---
        $final_content = $conn->real_escape_string($_POST['lesson_link']);
    }

    // 2. Insert to Database
    if (!empty($final_content)) {
        // Siguraduhin na 'file_name' ang column name sa table mo
        $sql = "INSERT INTO lessons (title, description, file_name, date_uploaded) 
                VALUES ('$title', '$desc', '$final_content', NOW())";
        
        if ($conn->query($sql) === TRUE) {
            echo "<script>
                alert('Success! New lesson added.');
                window.location.href='admin_upload.php';
            </script>";
        } else {
            echo "Database Error: " . $conn->error;
        }
    } else {
        echo "Error: Empty content.";
    }
}

$conn->close();
?>