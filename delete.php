<?php
session_name("ADMINSESSID");
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "คุณไม่มีสิทธิ์เข้าหน้านี้";
    exit;
}

// ตรวจสอบว่ามี id ที่ส่งมาหรือไม่
if(!isset($_GET['id']) || empty($_GET['id'])){
    echo "ไม่พบ ID ที่ต้องการลบ";
    exit;
}

$id = intval($_GET['id']);

// ดึงข้อมูลเก่ามาเพื่อลบไฟล์ที่อัปโหลด (ถ้ามี)
$sql_select = "SELECT idcard_file, house_file, transfer_slip FROM borrow_forms WHERE id = $id";
$result = $conn->query($sql_select);

if($result && $result->num_rows > 0){
    $row = $result->fetch_assoc();

    // ลบไฟล์ที่เกี่ยวข้อง (ถ้ามี)
    foreach(['idcard_file', 'house_file', 'transfer_slip'] as $field){
        if(!empty($row[$field]) && file_exists($row[$field])){
            unlink($row[$field]); // ลบไฟล์ในโฟลเดอร์ uploads
        }
    }

    // ลบข้อมูลออกจากฐานข้อมูล
    $sql_delete = "DELETE FROM borrow_forms WHERE id = $id";
    if($conn->query($sql_delete) === TRUE){
        echo "<script>alert('ลบข้อมูลเรียบร้อยแล้ว'); window.location.href='admin.php';</script>";
        exit;
    } else {
        echo "เกิดข้อผิดพลาดในการลบข้อมูล: " . $conn->error;
    }

} else {
    echo "ไม่พบข้อมูลที่ต้องการลบ";
}

$conn->close();
?>
