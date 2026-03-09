<?php
session_start();

// ล้างข้อมูลทั้งหมดใน session
session_unset(); // ลบค่าทั้งหมดใน $_SESSION
session_destroy(); // ปิด session ปัจจุบัน

// ส่งกลับไปหน้า login.php
header("Location: login.php");
exit();
?>
