<?php
// db.php
$host = "localhost";
$db   = "borrow_forms";
$user = "root";
$pass = "";

// สร้างการเชื่อมต่อ
$conn = new mysqli($host, $user, $pass, $db);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
