<?php
// ✅ สำหรับ USER เท่านั้น
session_name("USERSESSID");
session_start();
include 'db.php';

// ตรวจสอบสิทธิ์การเข้าถึง
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    echo "คุณไม่มีสิทธิ์เข้าหน้านี้";
    exit;
}

$user_id = $_SESSION['user_id'];
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    echo "ไม่พบ ID ที่ต้องการลบ";
    exit;
}

// ตรวจสอบว่าฟอร์มนี้เป็นของผู้ใช้คนนี้จริงไหม
// ✅ แก้ไข: เปลี่ยนจาก transfer_slip เป็น bookbank_file
$stmt = $conn->prepare("SELECT idcard_file, house_file, bookbank_file FROM borrow_forms WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();

    // ✅ ลบไฟล์แนบ (แก้ไขให้ใช้ bookbank_file แทน transfer_slip)
    $uploadDir = __DIR__ . '/uploads/';
    
    if (!empty($row['idcard_file']) && file_exists($uploadDir . $row['idcard_file'])) {
        unlink($uploadDir . $row['idcard_file']);
    }
    
    if (!empty($row['house_file']) && file_exists($uploadDir . $row['house_file'])) {
        unlink($uploadDir . $row['house_file']);
    }
    
    if (!empty($row['bookbank_file']) && file_exists($uploadDir . $row['bookbank_file'])) {
        unlink($uploadDir . $row['bookbank_file']);
    }

    // ✅ ลบข้อมูลในฐานข้อมูล
    $delete = $conn->prepare("DELETE FROM borrow_forms WHERE id = ? AND user_id = ?");
    $delete->bind_param("ii", $id, $user_id);
    $delete->execute();

    if ($delete->affected_rows > 0) {
        echo "<script>alert('ลบข้อมูลเรียบร้อยแล้ว'); window.location.href='history.php';</script>";
    } else {
        echo "เกิดข้อผิดพลาดในการลบข้อมูล";
    }
} else {
    echo "ไม่พบข้อมูลที่คุณสามารถลบได้";
}

$conn->close();
?>