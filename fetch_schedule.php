<?php
header('Content-Type: application/json');
$host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "youschool";
$conn = new mysqli($host, $db_user, $db_pass, $db_name);

$result = $conn->query("SELECT * FROM schedules ORDER BY FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')");
$schedules = [];

while($row = $result->fetch_assoc()) {
    $schedules[] = $row;
}
echo json_encode($schedules);
?>