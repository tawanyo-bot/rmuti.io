<?php
session_name("ADMINSESSID");
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "คุณไม่มีสิทธิ์เข้าหน้านี้";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    // ป้องกันการลบตัวเอง
    if ($id == $_SESSION['user_id']) {
        echo "<script>alert('ไม่สามารถลบบัญชีของตัวเองได้'); window.location='users.php';</script>";
        exit;
    }

    // ตรวจสอบว่าผู้ใช้นี้มีข้อมูลใน borrow_forms หรือไม่
    $check = $conn->query("SELECT COUNT(*) AS count FROM borrow_forms WHERE user_id = $id");
    $row = $check->fetch_assoc();

    if ($row['count'] > 0) {
        // ถ้ามีข้อมูลฟอร์มอยู่ — ถามย้ำก่อนลบ
        echo "
            <script>
                if (confirm('ผู้ใช้นี้มีประวัติฟอร์มอยู่ จำนวน {$row['count']} รายการ\\nคุณแน่ใจหรือว่าต้องการลบผู้ใช้นี้ (พร้อมข้อมูลฟอร์ม)?')) {
                    window.location = 'delete_user.php?force_delete={$id}';
                } else {
                    window.location = 'users.php';
                }
            </script>
        ";
        exit;
    }

    // ถ้าไม่มีข้อมูลฟอร์ม — ลบได้เลย
    $sql = "DELETE FROM users WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('ลบผู้ใช้เรียบร้อยแล้ว'); window.location='users.php';</script>";
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

// ถ้า confirm แล้ว (แบบ force delete)
if (isset($_GET['force_delete'])) {
    $id = intval($_GET['force_delete']);

    // ลบข้อมูลฟอร์มทั้งหมดก่อน แล้วค่อยลบผู้ใช้
    $conn->query("DELETE FROM borrow_forms WHERE user_id = $id");
    $conn->query("DELETE FROM users WHERE id = $id");

    echo "<script>alert('ลบผู้ใช้และประวัติฟอร์มเรียบร้อยแล้ว'); window.location='users.php';</script>";
}

$conn->close();
?>
